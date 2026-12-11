<?php

namespace App\Http\Controllers;

use App\Services\InventoryCategoryService;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;
use ZipArchive;

class InventoryBulkController extends Controller
{
    public function __construct(private readonly InventoryCategoryService $categories)
    {
    }

    private const MAX_PRODUCTS_PER_IMPORT = 500;

    private const MAX_STOCK = 2147483647;

    private const MAX_PRICE = 9999999999.99;

    private function currentUserId(): ?int
    {
        $userId = Auth::id() ?? session('user_id');

        return $userId ? (int) $userId : null;
    }

    public function create()
    {
        if (! $this->currentUserId()) {
            return redirect('/login');
        }

        $userId = (int) $this->currentUserId();
        $this->categories->ensureDefaults($userId);
        $categories = DB::table('categories')
            ->where('user_id', $userId)
            ->orderBy('name')
            ->get();

        return view('inventory.bulk-create', compact('categories'));
    }

    public function store(Request $request)
    {
        $userId = $this->currentUserId();

        if (! $userId) {
            return redirect('/login');
        }

        $validated = $request->validate([
            'products' => ['required', 'array', 'min:1', 'max:100'],
            'products.*.name' => ['required', 'string', 'max:255'],
            'products.*.category_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->where('user_id', $userId),
            ],
            'products.*.category' => ['nullable', 'string', 'max:255'],
            'products.*.selling_price' => [
                'required',
                'numeric',
                'min:0',
                'max:'.self::MAX_PRICE,
            ],
            'products.*.stock_quantity' => [
                'required',
                'integer',
                'min:0',
                'max:'.self::MAX_STOCK,
            ],
            'products.*.image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],
        ], [
            'products.required' => 'Add at least one product before saving.',
            'products.*.name.required' => 'Enter a name for every product.',
            'products.*.selling_price.required' => 'Enter a selling price for every product.',
            'products.*.stock_quantity.required' => 'Enter an initial stock quantity for every product.',
            'products.*.image.image' => 'Each product image must be a valid image file.',
        ]);

        $this->ensureNamesAvailable($validated['products'], $userId, 'products');

        $storedImages = [];
        $createdCount = 0;

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                $userId,
                &$storedImages,
                &$createdCount
            ): void {
                $this->ensureNamesAvailable(
                    $validated['products'],
                    $userId,
                    'products'
                );

                foreach ($validated['products'] as $index => $product) {
                    $name = trim($product['name']);
                    $stock = (int) $product['stock_quantity'];
                    $price = round((float) $product['selling_price'], 2);
                    $category = $this->categories->resolve(
                        (int) $userId,
                        isset($product['category_id']) ? (int) $product['category_id'] : null,
                        $product['category'] ?? null
                    );
                    $imagePath = null;
                    $image = $request->file("products.{$index}.image");

                    if ($image instanceof UploadedFile) {
                        $imagePath = $image->store('products', 'public');

                        if ($imagePath === false) {
                            throw new RuntimeException('Unable to save a product image.');
                        }

                        $storedImages[] = $imagePath;
                    }

                    $productId = $this->insertProduct(
                        $userId,
                        $name,
                        $category,
                        $price,
                        $stock,
                        $imagePath
                    );

                    if ($stock > 0) {
                        $this->recordMovement(
                            $userId,
                            $productId,
                            $name,
                            'initial_stock',
                            $stock,
                            0,
                            $stock,
                            'Initial stock entered during bulk product creation.'
                        );
                    }

                    $createdCount++;
                }
            });
        } catch (Throwable $exception) {
            foreach ($storedImages as $imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $exception;
        }

        return redirect()
            ->route('inventory.index')
            ->with('success', "{$createdCount} products added successfully.");
    }

    public function restock()
    {
        $userId = $this->currentUserId();

        if (! $userId) {
            return redirect('/login');
        }

        $products = DB::table('products')
            ->where('user_id', $userId)
            ->orderBy('name')
            ->get();

        return view('inventory.bulk-restock', compact('products'));
    }

    public function previewRestock(Request $request)
    {
        $userId = $this->currentUserId();

        if (! $userId) {
            return redirect('/login');
        }

        [$selected, $quantities, $products] = $this->validatedRestockInput($request, $userId);
        $entries = [];

        foreach ($selected as $productId) {
            $product = $products->get($productId);
            $quantity = $quantities[$productId];
            $stockBefore = (int) $product->stock_quantity;

            if ($stockBefore + $quantity > self::MAX_STOCK) {
                throw ValidationException::withMessages([
                    "quantities.{$productId}" => "{$product->name} would exceed the maximum stock value.",
                ]);
            }

            $entries[] = [
                'product_id' => $productId,
                'name' => $product->name,
                'unit' => $product->unit,
                'stock_before' => $stockBefore,
                'quantity' => $quantity,
                'stock_after' => $stockBefore + $quantity,
            ];
        }

        return view('inventory.bulk-restock-confirmation', compact('entries'));
    }

    public function storeRestock(Request $request)
    {
        $userId = $this->currentUserId();

        if (! $userId) {
            return redirect('/login');
        }

        [$selected, $quantities] = $this->validatedRestockInput($request, $userId, false);
        $validated = $request->validate([
            'stock_before' => ['required', 'array'],
            'stock_before.*' => [
                'required',
                'integer',
                'min:0',
                'max:'.self::MAX_STOCK,
            ],
        ]);
        $expectedStock = $validated['stock_before'];

        $restockedCount = 0;

        DB::transaction(function () use (
            $selected,
            $quantities,
            $expectedStock,
            $userId,
            &$restockedCount
        ): void {
            foreach ($selected as $productId) {
                $product = DB::table('products')
                    ->where('id', $productId)
                    ->where('user_id', $userId)
                    ->lockForUpdate()
                    ->first();

                if (! $product) {
                    throw ValidationException::withMessages([
                        'selected' => 'A selected product is no longer available in your inventory.',
                    ]);
                }

                $quantity = $quantities[$productId];
                $stockBefore = (int) $product->stock_quantity;

                if (
                    ! array_key_exists((string) $productId, $expectedStock)
                    || $stockBefore !== (int) $expectedStock[$productId]
                ) {
                    throw ValidationException::withMessages([
                        'selected' => 'Inventory changed after the summary was shown. Review the updated stock and confirm again.',
                    ]);
                }

                $stockAfter = $stockBefore + $quantity;

                if ($stockAfter > self::MAX_STOCK) {
                    throw ValidationException::withMessages([
                        "quantities.{$productId}" => "{$product->name} would exceed the maximum stock value.",
                    ]);
                }

                DB::table('products')
                    ->where('id', $productId)
                    ->where('user_id', $userId)
                    ->update(['stock_quantity' => $stockAfter]);

                $this->recordMovement(
                    $userId,
                    $productId,
                    $product->name,
                    'bulk_restock',
                    $quantity,
                    $stockBefore,
                    $stockAfter,
                    'Bulk restock confirmed by the store owner.'
                );

                $restockedCount++;
            }
        });

        return redirect()
            ->route('inventory.index')
            ->with('success', "{$restockedCount} products restocked successfully.");
    }

    public function import()
    {
        if (! $this->currentUserId()) {
            return redirect('/login');
        }

        return view('inventory.import');
    }

    public function importTemplate()
    {
        if (! $this->currentUserId()) {
            return redirect('/login');
        }

        return response()->streamDownload(function (): void {
            $output = fopen('php://output', 'wb');

            if ($output === false) {
                throw new RuntimeException('Unable to create the import template.');
            }

            fputcsv($output, [
                'product_name',
                'category',
                'selling_price',
                'initial_stock_quantity',
            ]);
            fputcsv($output, ['Sample Rice', 'Grocery Essentials', '25.00', '10']);
            fclose($output);
        }, 'tracktally-product-import-template.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function previewImport(Request $request)
    {
        $userId = $this->currentUserId();

        if (! $userId) {
            return redirect('/login');
        }

        $validated = $request->validate([
            'file' => ['required', 'file', 'max:10240'],
        ]);
        $file = $validated['file'];
        $extension = strtolower($file->getClientOriginalExtension());

        if (! in_array($extension, ['csv', 'txt', 'xlsx'], true)) {
            throw ValidationException::withMessages([
                'file' => 'Choose a CSV file or an Excel .xlsx workbook.',
            ]);
        }

        $records = $extension === 'xlsx'
            ? $this->readXlsx($file)
            : $this->readCsv($file);

        $previewRows = $this->validateImportRecords($records, $userId);
        $validRows = array_values(array_map(
            fn (array $row): array => $row['product'],
            array_filter($previewRows, fn (array $row): bool => $row['errors'] === [])
        ));
        $invalidCount = count($previewRows) - count($validRows);
        $token = (string) Str::uuid();

        session()->put("inventory_import_previews.{$token}", [
            'rows' => $previewRows,
            'valid_rows' => $validRows,
            'invalid_count' => $invalidCount,
        ]);

        return view('inventory.import-preview', [
            'rows' => $previewRows,
            'validCount' => count($validRows),
            'invalidCount' => $invalidCount,
            'token' => $token,
        ]);
    }

    public function storeImport(string $token)
    {
        $userId = $this->currentUserId();

        if (! $userId) {
            return redirect('/login');
        }

        $preview = session()->get("inventory_import_previews.{$token}");

        if (! $preview) {
            return redirect()
                ->route('inventory.import')
                ->withErrors(['file' => 'This import preview has expired. Upload the file again.']);
        }

        if ($preview['invalid_count'] > 0 || $preview['valid_rows'] === []) {
            return redirect()
                ->route('inventory.import')
                ->withErrors(['file' => 'Correct or remove the invalid rows, then preview the file again.']);
        }

        try {
            DB::transaction(function () use ($preview, $userId): void {
                $this->ensureNamesAvailable(
                    $preview['valid_rows'],
                    $userId,
                    'import'
                );

                foreach ($preview['valid_rows'] as $product) {
                    $stock = (int) $product['stock_quantity'];
                    $productId = $this->insertProduct(
                        $userId,
                        $product['name'],
                        $this->categories->resolve($userId, null, $product['category']),
                        (float) $product['selling_price'],
                        $stock
                    );

                    if ($stock > 0) {
                        $this->recordMovement(
                            $userId,
                            $productId,
                            $product['name'],
                            'initial_stock',
                            $stock,
                            0,
                            $stock,
                            'Initial stock imported from a reviewed file.'
                        );
                    }
                }
            });
        } catch (ValidationException $exception) {
            return redirect()
                ->route('inventory.import')
                ->withErrors($exception->errors());
        }

        session()->forget("inventory_import_previews.{$token}");

        return redirect()
            ->route('inventory.index')
            ->with('success', count($preview['valid_rows']).' imported products added successfully.');
    }

    public function stockHistory()
    {
        $userId = $this->currentUserId();

        if (! $userId) {
            return redirect('/login');
        }

        $movements = DB::table('stock_movements')
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(250)
            ->get();

        return view('inventory.stock-history', compact('movements'));
    }

    private function validatedRestockInput(
        Request $request,
        int $userId,
        bool $includeProducts = true
    ): array {
        $validated = $request->validate([
            'selected' => ['required', 'array', 'min:1', 'max:1000'],
            'selected.*' => ['required', 'integer', 'distinct', 'min:1'],
            'quantities' => ['required', 'array'],
            'quantities.*' => ['required', 'integer', 'min:1', 'max:'.self::MAX_STOCK],
        ], [
            'selected.required' => 'Select at least one product to restock.',
            'quantities.*.required' => 'Enter a restock quantity for every selected product.',
            'quantities.*.min' => 'Restock quantities must be at least one.',
        ]);

        $selected = array_map('intval', $validated['selected']);
        $quantities = [];

        foreach ($selected as $productId) {
            if (! array_key_exists((string) $productId, $validated['quantities'])) {
                throw ValidationException::withMessages([
                    "quantities.{$productId}" => 'Enter a quantity for every selected product.',
                ]);
            }

            $quantities[$productId] = (int) $validated['quantities'][(string) $productId];
        }

        $products = collect();

        if ($includeProducts) {
            $products = DB::table('products')
                ->where('user_id', $userId)
                ->whereIn('id', $selected)
                ->get()
                ->keyBy('id');

            if ($products->count() !== count($selected)) {
                throw ValidationException::withMessages([
                    'selected' => 'One or more selected products do not belong to your store.',
                ]);
            }
        } else {
            $ownedCount = DB::table('products')
                ->where('user_id', $userId)
                ->whereIn('id', $selected)
                ->count();

            if ($ownedCount !== count($selected)) {
                throw ValidationException::withMessages([
                    'selected' => 'One or more selected products do not belong to your store.',
                ]);
            }
        }

        return [$selected, $quantities, $products];
    }

    private function ensureNamesAvailable(array $products, int $userId, string $field): void
    {
        $existingNames = DB::table('products')
            ->where('user_id', $userId)
            ->pluck('name')
            ->map(fn (string $name): string => $this->productNameKey($name))
            ->all();
        $existingNames = array_fill_keys($existingNames, true);
        $seen = [];
        $errors = [];

        foreach ($products as $index => $product) {
            $name = trim((string) ($product['name'] ?? ''));
            $key = $this->productNameKey($name);

            if ($key === '') {
                continue;
            }

            if (isset($existingNames[$key])) {
                $errors["{$field}.{$index}.name"] = "{$name} matches an existing product. Bulk add and import never overwrite existing products.";
            } elseif (isset($seen[$key])) {
                $errors["{$field}.{$index}.name"] = "{$name} is repeated in this submission.";
            }

            $seen[$key] = true;
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    private function validateImportRecords(array $records, int $userId): array
    {
        if ($records === []) {
            throw ValidationException::withMessages([
                'file' => 'The file contains no product rows to import.',
            ]);
        }

        $existingNames = DB::table('products')
            ->where('user_id', $userId)
            ->pluck('name')
            ->map(fn (string $name): string => $this->productNameKey($name))
            ->all();
        $existingNames = array_fill_keys($existingNames, true);
        $seen = [];
        $previewRows = [];

        foreach ($records as $record) {
            $values = $record['values'];
            $name = trim((string) ($values['product_name'] ?? $values['name'] ?? ''));
            $category = trim((string) ($values['category'] ?? ''));
            $priceValue = trim((string) ($values['selling_price'] ?? $values['price'] ?? ''));
            $stockValue = trim((string) (
                $values['initial_stock_quantity']
                ?? $values['stock_quantity']
                ?? ''
            ));
            $errors = [];
            $key = $this->productNameKey($name);
            $price = is_numeric($priceValue) ? (float) $priceValue : null;
            $stock = is_numeric($stockValue) ? (float) $stockValue : null;

            if ($name === '') {
                $errors[] = 'Product name is required.';
            } elseif (mb_strlen($name) > 255) {
                $errors[] = 'Product name must be 255 characters or fewer.';
            }

            if ($price === null || ! is_finite($price) || $price < 0 || $price > self::MAX_PRICE) {
                $errors[] = 'Selling price must be a valid non-negative amount.';
            }

            if (
                $stock === null
                || ! is_finite($stock)
                || $stock < 0
                || floor($stock) !== $stock
                || $stock > self::MAX_STOCK
            ) {
                $errors[] = 'Initial stock must be a whole number from 0 to '.number_format(self::MAX_STOCK).'.';
            }

            if (mb_strlen($category) > 255) {
                $errors[] = 'Category must be 255 characters or fewer.';
            }

            if ($key !== '' && isset($existingNames[$key])) {
                $errors[] = 'Possible duplicate: a product with this name already exists in your inventory. It will not be overwritten.';
            } elseif ($key !== '' && isset($seen[$key])) {
                $errors[] = 'Possible duplicate: this product name appears more than once in the file.';
            }

            if ($key !== '') {
                $seen[$key] = true;
            }

            $valid = $errors === [];
            $previewRows[] = [
                'row_number' => $record['row_number'],
                'name' => $name,
                'category' => $category,
                'selling_price' => $priceValue,
                'stock_quantity' => $stockValue,
                'errors' => $errors,
                'product' => $valid ? [
                    'name' => $name,
                    'category' => $category === '' ? null : $category,
                    'selling_price' => round($price, 2),
                    'stock_quantity' => (int) $stock,
                ] : null,
            ];
        }

        return $previewRows;
    }

    private function readCsv(UploadedFile $file): array
    {
        $handle = fopen($file->getRealPath(), 'rb');

        if ($handle === false) {
            throw ValidationException::withMessages([
                'file' => 'The CSV file could not be opened.',
            ]);
        }

        try {
            $header = fgetcsv($handle, 0, ',', '"', '\\');

            if (! is_array($header)) {
                throw ValidationException::withMessages([
                    'file' => 'The CSV file is empty.',
                ]);
            }

            $headers = $this->normalizeHeaders($header);
            $this->assertImportHeaders($headers);
            $records = [];
            $line = 1;

            while (($cells = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
                $line++;

                if ($this->isBlankRow($cells)) {
                    continue;
                }

                $records[] = [
                    'row_number' => $line,
                    'values' => $this->mapImportCells($headers, $cells),
                ];

                if (count($records) > self::MAX_PRODUCTS_PER_IMPORT) {
                    throw ValidationException::withMessages([
                        'file' => 'Import files are limited to '.self::MAX_PRODUCTS_PER_IMPORT.' product rows.',
                    ]);
                }
            }

            return $records;
        } finally {
            fclose($handle);
        }
    }

    private function readXlsx(UploadedFile $file): array
    {
        if (! class_exists(ZipArchive::class)) {
            throw ValidationException::withMessages([
                'file' => 'Excel import requires the PHP ZIP extension.',
            ]);
        }

        $zip = new ZipArchive;

        if ($zip->open($file->getRealPath()) !== true) {
            throw ValidationException::withMessages([
                'file' => 'The Excel workbook is invalid or could not be opened.',
            ]);
        }

        try {
            $sharedStrings = $this->readSharedStrings($zip);
            $sheetPath = $this->firstWorksheetPath($zip);
            $sheetXml = $this->readZipXml($zip, $sheetPath, 'worksheet');
            $sheet = $this->parseXml($sheetXml, 'The first worksheet is invalid.');
            $sheetRows = $sheet->xpath('//*[local-name()="sheetData"]/*[local-name()="row"]') ?: [];
            $rows = [];

            foreach ($sheetRows as $sheetRow) {
                $cells = [];

                foreach ($sheetRow->xpath('./*[local-name()="c"]') ?: [] as $cell) {
                    $reference = (string) $cell['r'];
                    $column = $this->excelColumnIndex($reference);
                    $type = (string) $cell['t'];
                    $value = '';

                    if ($type === 'inlineStr') {
                        $textNodes = $cell->xpath('.//*[local-name()="t"]') ?: [];
                        $value = implode('', array_map(
                            fn ($textNode): string => (string) $textNode,
                            $textNodes
                        ));
                    } else {
                        $valueNodes = $cell->xpath('./*[local-name()="v"]') ?: [];
                        $value = isset($valueNodes[0]) ? (string) $valueNodes[0] : '';

                        if ($type === 's' && $value !== '') {
                            $value = $sharedStrings[(int) $value] ?? '';
                        }
                    }

                    $cells[$column] = $value;
                }

                if ($cells === []) {
                    $rows[] = [];
                } else {
                    ksort($cells);
                    $lastColumn = max(array_keys($cells));
                    $rows[] = array_replace(array_fill(0, $lastColumn + 1, ''), $cells);
                }

                if (count($rows) > self::MAX_PRODUCTS_PER_IMPORT + 1) {
                    throw ValidationException::withMessages([
                        'file' => 'Import files are limited to '.self::MAX_PRODUCTS_PER_IMPORT.' product rows.',
                    ]);
                }
            }

            if ($rows === []) {
                throw ValidationException::withMessages([
                    'file' => 'The Excel workbook has no rows in its first worksheet.',
                ]);
            }

            $headers = $this->normalizeHeaders(array_shift($rows));
            $this->assertImportHeaders($headers);
            $records = [];

            foreach ($rows as $index => $cells) {
                if ($this->isBlankRow($cells)) {
                    continue;
                }

                $records[] = [
                    'row_number' => $index + 2,
                    'values' => $this->mapImportCells($headers, $cells),
                ];
            }

            return $records;
        } finally {
            $zip->close();
        }
    }

    private function readSharedStrings(ZipArchive $zip): array
    {
        $xml = $zip->getFromName('xl/sharedStrings.xml');

        if ($xml === false) {
            return [];
        }

        $sharedStrings = $this->parseXml($xml, 'The Excel workbook has invalid shared strings.');
        $entries = $sharedStrings->xpath('//*[local-name()="si"]') ?: [];

        return array_map(function ($entry): string {
            $textNodes = $entry->xpath('.//*[local-name()="t"]') ?: [];

            return implode('', array_map(
                fn ($textNode): string => (string) $textNode,
                $textNodes
            ));
        }, $entries);
    }

    private function firstWorksheetPath(ZipArchive $zip): string
    {
        $workbookXml = $zip->getFromName('xl/workbook.xml');
        $relationshipsXml = $zip->getFromName('xl/_rels/workbook.xml.rels');

        if ($workbookXml !== false && $relationshipsXml !== false) {
            $workbook = $this->parseXml($workbookXml, 'The Excel workbook is invalid.');
            $relationships = $this->parseXml($relationshipsXml, 'The Excel workbook relationships are invalid.');
            $sheets = $workbook->xpath('//*[local-name()="sheets"]/*[local-name()="sheet"]') ?: [];
            $relationshipId = isset($sheets[0])
                ? (string) $sheets[0]->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships')->id
                : '';

            foreach ($relationships->xpath('//*[local-name()="Relationship"]') ?: [] as $relationship) {
                if ((string) $relationship['Id'] !== $relationshipId) {
                    continue;
                }

                $target = ltrim((string) $relationship['Target'], '/');
                $path = str_starts_with($target, 'xl/')
                    ? $target
                    : 'xl/'.$target;

                if (str_starts_with($path, 'xl/worksheets/') && str_ends_with($path, '.xml')) {
                    return $path;
                }
            }
        }

        if ($zip->locateName('xl/worksheets/sheet1.xml') !== false) {
            return 'xl/worksheets/sheet1.xml';
        }

        throw ValidationException::withMessages([
            'file' => 'The Excel workbook does not contain a readable first worksheet.',
        ]);
    }

    private function readZipXml(ZipArchive $zip, string $path, string $label): string
    {
        $stats = $zip->statName($path);

        if ($stats === false || $stats['size'] > 20 * 1024 * 1024) {
            throw ValidationException::withMessages([
                'file' => "The Excel {$label} is missing or too large to read.",
            ]);
        }

        $xml = $zip->getFromName($path);

        if ($xml === false) {
            throw ValidationException::withMessages([
                'file' => "The Excel {$label} could not be read.",
            ]);
        }

        return $xml;
    }

    private function parseXml(string $xml, string $message): \SimpleXMLElement
    {
        $previousErrorSetting = libxml_use_internal_errors(true);

        try {
            $parsed = simplexml_load_string($xml, \SimpleXMLElement::class, LIBXML_NONET);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousErrorSetting);
        }

        if (! $parsed instanceof \SimpleXMLElement) {
            throw ValidationException::withMessages(['file' => $message]);
        }

        return $parsed;
    }

    private function normalizeHeaders(array $headers): array
    {
        return array_map(function ($header): string {
            $header = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header);
            $header = mb_strtolower(trim($header));

            return trim((string) preg_replace('/[\s-]+/', '_', $header), '_');
        }, $headers);
    }

    private function assertImportHeaders(array $headers): void
    {
        $hasName = in_array('product_name', $headers, true) || in_array('name', $headers, true);
        $hasPrice = in_array('selling_price', $headers, true) || in_array('price', $headers, true);
        $hasStock = in_array('initial_stock_quantity', $headers, true)
            || in_array('stock_quantity', $headers, true);

        if (! $hasName || ! $hasPrice || ! $hasStock) {
            throw ValidationException::withMessages([
                'file' => 'Required columns: product_name, selling_price, and initial_stock_quantity. Use the downloadable template.',
            ]);
        }
    }

    private function mapImportCells(array $headers, array $cells): array
    {
        $values = [];

        foreach ($headers as $index => $header) {
            $values[$header] = trim((string) ($cells[$index] ?? ''));
        }

        return $values;
    }

    private function isBlankRow(array $cells): bool
    {
        foreach ($cells as $cell) {
            if (trim((string) $cell) !== '') {
                return false;
            }
        }

        return true;
    }

    private function excelColumnIndex(string $reference): int
    {
        $letters = strtoupper((string) preg_replace('/[^A-Z]/i', '', $reference));
        $index = 0;

        foreach (str_split($letters) as $letter) {
            $index = ($index * 26) + ord($letter) - 64;
        }

        return max(0, $index - 1);
    }

    private function insertProduct(
        int $userId,
        string $name,
        object $category,
        float $sellingPrice,
        int $stock,
        ?string $imagePath = null
    ): int {
        return (int) DB::table('products')->insertGetId([
            'user_id' => $userId,
            'name' => $name,
            'category_id' => $category->id,
            'category' => $category->name,
            'unit' => 'piece',
            'measurement_value' => null,
            'unit_price' => $sellingPrice,
            'item_price' => $sellingPrice,
            'stock_quantity' => $stock,
            'low_stock_threshold' => 5,
            'image_path' => $imagePath,
            'created_at' => now(),
        ]);
    }

    private function recordMovement(
        int $userId,
        ?int $productId,
        string $productName,
        string $type,
        int $quantity,
        int $stockBefore,
        int $stockAfter,
        ?string $notes = null
    ): void {
        DB::table('stock_movements')->insert([
            'user_id' => $userId,
            'product_id' => $productId,
            'product_name' => $productName,
            'movement_type' => $type,
            'quantity' => $quantity,
            'stock_before' => $stockBefore,
            'stock_after' => $stockAfter,
            'notes' => $notes,
            'created_at' => now(),
        ]);
    }

    private function productNameKey(string $name): string
    {
        $normalized = mb_strtolower(trim($name));

        return (string) preg_replace('/[^\p{L}\p{N}]+/u', '', $normalized);
    }
}
