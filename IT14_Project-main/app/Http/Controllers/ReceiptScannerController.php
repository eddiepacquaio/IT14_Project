<?php

namespace App\Http\Controllers;

use App\Services\InventoryCategoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use thiagoalessio\TesseractOCR\TesseractOCR;

class ReceiptScannerController extends Controller
{
    public function __construct(private readonly InventoryCategoryService $categories)
    {
    }

    /**
     * Get logged-in user's ID.
     */
    private function getUserId()
    {
        return session('user_id');
    }

    /**
     * Display receipt scanner page.
     */
    public function index()
    {
        if (! $this->getUserId()) {
            return redirect('/login');
        }

        return view('receipts.scanner', [
            'products' => session('receipt_products', []),
            'ocrText' => session('receipt_ocr_text', ''),
            'ocrTotal' => session('receipt_ocr_total'),
        ]);
    }

    /**
     * Scan uploaded or captured receipt.
     */
    public function scan(Request $request)
    {
        if (! $this->getUserId()) {
            return redirect('/login');
        }

        $request->validate([
            'receipt' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $path = null;

        try {
            $file = $request->file('receipt');

            $path = $file->store('receipts', 'local');

            $fullPath = Storage::disk('local')->path($path);

            $ocr = new TesseractOCR($fullPath);

            $executable = config('services.tesseract.executable');

            if ($executable) {
                $ocr->executable($executable);
            }

            $ocr->lang('eng');

            $text = $ocr->run();

            if (trim($text) === '') {
                return redirect()
                    ->route('receipt.index')
                    ->with(
                        'error',
                        'No readable text was found. Please upload a clearer receipt.'
                    );
            }

            $rows = $this->extractProducts($text);
            $total = $this->extractReceiptTotal($text);

            if (empty($rows)) {
                return redirect()
                    ->route('receipt.index')
                    ->with(
                        'error',
                        'No products could be detected. Please enter products manually.'
                    )
                    ->with([
                        'receipt_ocr_text' => $text,
                        'receipt_ocr_total' => $total,
                    ]);
            }

            session([
                'receipt_products' => $rows,
                'receipt_ocr_text' => $text,
                'receipt_ocr_total' => $total,
            ]);

            return redirect()
                ->route('receipt.index')
                ->with(
                    'success',
                    'Receipt scanned successfully! Review the detected products before importing.'
                );

        } catch (\Throwable $e) {

            report($e);

            return redirect()
                ->route('receipt.index')
                ->with(
                    'error',
                    'Receipt scanning failed. Please check your Tesseract installation and try again.'
                );

        } finally {

            if ($path) {
                Storage::disk('local')->delete($path);
            }
        }
    }

    private function extractReceiptTotal(string $text): ?float
    {
        foreach (preg_split('/\r\n|\r|\n/', $text) as $line) {
            if (preg_match(
                '/^\s*(?:grand\s*total|total(?:\s+(?:amount\s+due|amount|due))?|amount\s+due)\s*[:\-]?\s*(?:₱|PHP|P)?\s*([\d,]+(?:\.\d{1,2})?)/iu',
                $line,
                $matches
            )) {
                return round((float) str_replace(',', '', $matches[1]), 2);
            }
        }

        return null;
    }

    /**
     * Extract product information from OCR text.
     */
    private function extractProducts($text)
    {
        $rows = [];

        $lines = preg_split('/\r\n|\r|\n/', $text);

        foreach ($lines as $line) {

            $line = trim($line);

            if ($line === '' || strlen($line) < 3) {
                continue;
            }

            // Skip receipt summary information.
            if (preg_match(
                '/bill\s*(no|number)|invoice|receipt|date\s*:|time\s*:|cashier|customer|subtotal|grand\s*total|total\s*amount|cash|change|vat|tax|discount|tendered|balance|thank\s*you/i',
                $line
            )) {
                continue;
            }

            // Skip date-only lines.
            if (preg_match(
                '/^\d{1,4}[-\/]\d{1,2}[-\/]\d{1,4}$/',
                $line
            )) {
                continue;
            }

            $line = preg_replace('/\bX(?=\s*\d)/i', 'x', $line);

            $name = '';
            $quantity = 1;
            $price = 0;

            /*
             * Product Name 2x25.00
             * Product Name 2 X 25.00
             */
            $compact = '/^(.+?)\s+(\d+(?:\.\d+)?)\s*[x×]\s*[₱P]?\s*([\d,]+(?:\.\d{1,2})?)$/iu';

            if (preg_match($compact, $line, $matches)) {
                $name = trim($matches[1]);
                $quantity = (float) $matches[2];
                $price = (float) str_replace(',', '', $matches[3]);
            } else {
                /*
                 * Pattern 1:
                 * Product Name 2 100.00
                 * Product Name 2 x 100.00
                 */
                $pattern = '/^(.+?)\s+(\d+(?:\.\d+)?)\s*(?:x|×)?\s*[₱P]?\s*([\d,]+(?:\.\d{1,2})?)$/iu';

                if (preg_match($pattern, $line, $matches)) {
                    $name = trim($matches[1]);
                    $quantity = (float) $matches[2];
                    $price = (float) str_replace(',', '', $matches[3]);
                } else {

                /*
                 * Pattern 2:
                 * Product Name 100.00
                 * Default quantity is 1.
                 */
                    $fallback = '/^(.+?)\s+[₱P]?\s*([\d,]+\.\d{2})$/iu';

                    if (! preg_match($fallback, $line, $matches)) {
                        continue;
                    }

                    $name = trim($matches[1]);
                    $quantity = 1;
                    $price = (float) str_replace(',', '', $matches[2]);
                }
            }

            $name = preg_replace('/\s+/', ' ', $name);

            $name = trim($name, " \t\n\r\0\x0B-:");

            // Reject invalid product names.
            if (
                strlen($name) < 2 ||
                $quantity <= 0 ||
                $price < 0 ||
                preg_match(
                    '/^(bill|date|time|invoice|receipt|total|subtotal|cash|change|vat|tax|discount|amount|qty|quantity)\b/i',
                    $name
                )
            ) {
                continue;
            }

            $rows[] = [
                'name' => $name,
                'quantity' => $quantity,
                'price' => $price,
                'selling_price' => $price,
                'package_price' => '',
                'category' => 'Uncategorized',
                'measurement_value' => null,
                'unit' => 'Piece',
                'low_stock_threshold' => 5,
            ];
        }

        return $rows;
    }

    /**
     * Import scanned products into inventory.
     */
    public function import(Request $request)
    {
        $userId = $this->getUserId();

        if (! $userId) {
            return redirect('/login');
        }

        $products = session('receipt_products', []);

        if (empty($products)) {
            return redirect()
                ->route('receipt.index')
                ->with(
                    'error',
                    'There are no scanned products to import.'
                );
        }

        $validator = Validator::make($request->all(), [

            'products' => 'required|array|min:1',

            'import_mode' => 'sometimes|in:add_new,update_stock',

            'products.*.name' => 'required|string|max:255',

            'products.*.category' => 'nullable|string|max:100',

            'products.*.measurement_value' => 'nullable|numeric|min:0',

            'products.*.unit' => 'required|string|max:50',

            'products.*.selling_price' => 'required|numeric|min:0',

            'products.*.package_price' => 'nullable|numeric|min:0',

            'products.*.quantity' => 'required|numeric|min:0|max:2147483647',

            'products.*.low_stock_threshold' => 'required|integer|min:0',

        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('receipt.index')
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();
        $importMode = $validated['import_mode'] ?? 'update_stock';

        try {
            $imported = 0;
            $updated = 0;
            $skipped = 0;

            DB::transaction(function () use (
                $validated,
                $userId,
                $importMode,
                &$imported,
                &$updated,
                &$skipped
            ): void {
                $existingProducts = DB::table('products')
                    ->where('user_id', $userId)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();
                $productsByName = [];

                foreach ($existingProducts as $product) {
                    $key = $this->productNameKey($product->name);

                    if (!array_key_exists($key, $productsByName)) {
                        $productsByName[$key] = $product;
                    }
                }

                foreach ($validated['products'] as $item) {
                    $name = trim($item['name']);
                    $quantity = (float) $item['quantity'];
                    $sellingPrice = (float) $item['selling_price'];
                    $packagePrice =
                        isset($item['package_price']) &&
                        $item['package_price'] !== ''
                            ? (float) $item['package_price']
                            : $sellingPrice;
                    $category = ! empty($item['category'])
                        ? trim($item['category'])
                        : 'Uncategorized';
                    $unit = $item['unit'] ?? 'Piece';
                    $measurementValue =
                        isset($item['measurement_value']) &&
                        $item['measurement_value'] !== ''
                            ? (float) $item['measurement_value']
                            : null;
                    $lowStockThreshold =
                        (int) $item['low_stock_threshold'];
                    $nameKey = $this->productNameKey($name);
                    $product = $productsByName[$nameKey] ?? null;

                    if ($product) {
                        if ($importMode === 'add_new') {
                            $skipped++;
                            continue;
                        }

                        $stockBefore = (float) $product->stock_quantity;
                        $stockAfter = $stockBefore + $quantity;

                        if ($stockAfter > 2147483647) {
                            throw ValidationException::withMessages([
                                'products' => "{$name} would exceed the maximum stock value.",
                            ]);
                        }

                        DB::table('products')
                            ->where('id', $product->id)
                            ->where('user_id', $userId)
                            ->update(['stock_quantity' => $stockAfter]);

                        DB::table('stock_movements')->insert([
                            'user_id' => $userId,
                            'product_id' => $product->id,
                            'product_name' => $product->name,
                            'movement_type' => 'receipt_import',
                            'quantity' => $quantity,
                            'stock_before' => $stockBefore,
                            'stock_after' => $stockAfter,
                            'notes' => 'Stock added from a scanned receipt.',
                            'created_at' => now(),
                        ]);

                        $product->stock_quantity = $stockAfter;
                        $updated++;
                    } else {
                        $categoryRecord = $this->categories->resolve(
                            (int) $userId,
                            null,
                            $category
                        );
                        $productId = DB::table('products')->insertGetId([
                            'user_id' => $userId,
                            'name' => $name,
                            'category_id' => $categoryRecord->id,
                            'category' => $categoryRecord->name,
                            'unit' => $unit,
                            'measurement_value' => $measurementValue,
                            'unit_price' => $sellingPrice,
                            'item_price' => $packagePrice,
                            'stock_quantity' => $quantity,
                            'low_stock_threshold' => $lowStockThreshold,
                            'created_at' => now(),
                        ]);

                        if ($quantity > 0) {
                            DB::table('stock_movements')->insert([
                                'user_id' => $userId,
                                'product_id' => $productId,
                                'product_name' => $name,
                                'movement_type' => 'receipt_import',
                                'quantity' => $quantity,
                                'stock_before' => 0,
                                'stock_after' => $quantity,
                                'notes' => 'Product and initial stock added from a scanned receipt.',
                                'created_at' => now(),
                            ]);
                        }

                        $imported++;
                        $productsByName[$nameKey] = (object) [
                            'id' => $productId,
                            'name' => $name,
                            'stock_quantity' => $quantity,
                        ];
                    }
                }
            });

            // Clear scanned receipt data.
            session()->forget([
                'receipt_products',
                'receipt_ocr_text',
                'receipt_ocr_total',
            ]);

            return redirect()
                ->route('inventory.index')
                ->with(
                    'success',
                    "Receipt processed: {$imported} new product(s) added, {$updated} stock update(s) applied, and {$skipped} existing match(es) skipped."
                );

        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {

            report($e);

            return redirect()
                ->route('receipt.index')
                ->with(
                    'error',
                    'Import failed. Please check your inventory database columns.'
                );
        }
    }

    private function productNameKey(string $name): string
    {
        $normalized = mb_strtolower(trim($name));
        $key = (string) preg_replace('/[^\p{L}\p{N}]+/u', '', $normalized);

        return $key !== '' ? $key : $normalized;
    }
}
