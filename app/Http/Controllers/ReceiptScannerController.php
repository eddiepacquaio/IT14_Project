<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use thiagoalessio\TesseractOCR\TesseractOCR;

class ReceiptScannerController extends Controller
{
    // Display the receipt scanner
    public function index()
    {
        return view('receipts.scanner');
    }

    // Upload receipt and read it using OCR
    public function scan(Request $request)
    {
        $request->validate([
            'receipt' => 'required|image|mimes:jpg,jpeg,png,webp|max:10240',
        ]);

        $path = $request->file('receipt')->store('receipts', 'public');

        try {
            $fullPath = Storage::disk('public')->path($path);

            $ocr = new TesseractOCR($fullPath);

            // psm(6) reads the receipt as one block of text, line by line
            $text = $ocr->lang('eng')->psm(6)->run();

            $items = $this->extractItems($text);

            return view('receipts.review', [
                'items' => $items,
                'ocrText' => $text,
                'receiptPath' => $path,
            ]);

        } catch (\Throwable $e) {
            Storage::disk('public')->delete($path);

            if ($request->ajax()) {
                return response()->json(['message' => 'OCR failed: ' . $e->getMessage()], 422);
            }

            return back()->withErrors([
                'receipt' => 'OCR failed: ' . $e->getMessage()
            ]);
        }
    }

    // Extract possible product names and quantities
    private function extractItems($text)
    {
        $items = [];
        $skip = '/total|vat|tin\b|bill|date|payment|transaction|change|thank|come again|street|city|cash|receipt|invoice/i';

        // Currency symbol / OCR junk before a price: ₱, P, PHP, etc.
        $cur = '[^\d\s]{0,3}';
        $num = '(\d[\d,]*\.\d{2})';

        foreach (preg_split('/\r\n|\r|\n/', $text) as $line) {
            $line = trim($line);
            if ($line === '' || preg_match($skip, $line)) continue;

            // Format 1: "2 Milk 1L 54.00 108.00"  (qty first)
            if (preg_match('/^(\d{1,3})\s+(.+?)\s+' . $cur . $num . '(?:\s+' . $cur . $num . ')?$/u', $line, $m)) {
                $qty = max(1, (int) $m[1]);
                $name = $m[2];
                $price = (float) str_replace(',', '', $m[3]);
                if (!isset($m[4])) $price = round($price / $qty, 2);

            // Format 2: "Milk 1L   2   P54.00   P108.00"  (name first, like SM receipts)
            } elseif (preg_match('/^(.+?)\s+(\d{1,3})\s+' . $cur . $num . '(?:\s+' . $cur . $num . ')?$/u', $line, $m)) {
                $name = $m[1];
                $qty = max(1, (int) $m[2]);
                $price = (float) str_replace(',', '', $m[3]);
                if (!isset($m[4])) $price = round($price / $qty, 2);

            // Format 3: "2 Milk"  (qty + name only)
            } elseif (preg_match('/^(\d{1,3})\s+([A-Za-z].+)$/', $line, $m)) {
                $qty = max(1, (int) $m[1]);
                $price = 0;
                $name = $m[2];

            } else {
                continue;
            }

            $items[] = ['name' => trim($name), 'quantity' => $qty, 'price' => $price];
        }

        return $items;
    }

    // Import reviewed items into the products table, then go to Inventory
    public function import(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string|max:255',
            'items.*.category' => 'required|string|max:255',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.package_price' => 'required|numeric|min:0',
            'items.*.per_pack' => 'required|numeric|min:0.01',
        ]);

        $userId = auth()->id() ?? session('user_id');
        abort_unless($userId, 403);

        // Make SQLite wait for a competing writer instead of "database is locked"
        if (DB::connection()->getDriverName() === 'sqlite') {
            DB::statement('PRAGMA busy_timeout = 5000');
        }

        try {
            DB::transaction(function () use ($request, $userId) {
                foreach ($request->items as $item) {
                    $name = trim($item['name']);
                    $category = trim($item['category']);
                    $price = round((float) $item['price'], 2);
                    $qty = (float) $item['quantity'];
                    $action = $item['action'] ?? '';

                    $matches = Product::where('user_id', $userId)
                        ->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
                        ->whereRaw('LOWER(category) = ?', [mb_strtolower($category)])
                        ->get();

                    $same = $matches->first(fn ($p) => abs($p->unit_price - $price) < 0.005);
                    $target = $same ?: (in_array($action, ['update', 'keep']) ? $matches->first() : null);

                    if ($target) {
                        if (!$same && $action === 'update') {
                            DB::table('products')->where('id', $target->id)->update([
                                'unit_price' => $price,
                                'item_price' => $item['package_price'],
                                'measurement_value' => $item['per_pack'],
                            ]);
                        }

                        $before = (float) $target->stock_quantity;
                        $target->increment('stock_quantity', $qty);

                        StockMovement::create([
                            'product_id'   => $target->id,
                            'type'         => 'import',
                            'quantity'     => $qty,
                            'stock_before' => $before,
                            'stock_after'  => $before + $qty,
                            'note'         => 'Imported from receipt scan',
                        ]);
                        continue;
                    }

                    $productId = DB::table('products')->insertGetId([
                        'user_id' => $userId,
                        'name' => $name,
                        'category' => $category,
                        'unit' => 'pcs',
                        'measurement_value' => $item['per_pack'],
                        'item_price' => $item['package_price'],
                        'unit_price' => $price,
                        'stock_quantity' => $qty,
                        'low_stock_threshold' => 5,
                        'created_at' => now(),
                    ]);

                    StockMovement::create([
                        'product_id'   => $productId,
                        'type'         => 'import',
                        'quantity'     => $qty,
                        'stock_before' => 0,
                        'stock_after'  => $qty,
                        'note'         => 'Imported from receipt scan',
                    ]);
                }
            }, 3);
        } catch (\Throwable $e) {
            Log::error('Receipt import failed: ' . $e->getMessage());

            $msg = $e instanceof \Illuminate\Database\QueryException
                ? 'The database is busy or rejected the data. Please try again.'
                : 'Import failed. Please check your items and try again.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $msg], 500);
            }

            return back()->withInput()->withErrors(['items' => $msg]);
        }

        if ($request->expectsJson()) {
            return response()->json(['redirect' => route('inventory.index')]);
        }

        return redirect()->route('inventory.index')->with('success', 'Receipt items imported!');
    }
}