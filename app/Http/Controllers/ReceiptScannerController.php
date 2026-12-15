<?php

namespace App\Http\Controllers;


use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use thiagoalessio\TesseractOCR\TesseractOCR;

class ReceiptScannerController extends Controller
{
    // Display the receipt scanner
    public function index()
    {
        return view('receipts.index');
    }

    // Upload receipt and read it using OCR
    public function scan(Request $request)
    {
        $request->validate([
            'receipt' => 'required|image|mimes:jpg,jpeg,png|max:10240',
        ]);

        $path = $request->file('receipt')->store('receipts', 'public');

        try {
            $fullPath = Storage::disk('public')->path($path);

            $ocr = new TesseractOCR($fullPath);
            $ocr->executable('C:\Program Files\Tesseract-OCR\tesseract.exe');

            $text = $ocr->lang('eng')->run();

            $items = $this->extractItems($text);

            return view('receipts.index', [
                'items' => $items,
                'ocrText' => $text,
                'receiptPath' => $path,
            ]);

        } catch (\Throwable $e) {
            Storage::disk('public')->delete($path);

            return back()->withErrors([
                'receipt' => 'OCR failed: ' . $e->getMessage()
            ]);
        }
    }

    // Extract possible product names and quantities
    private function extractItems($text)
    {
        $items = [];
        $lines = preg_split('/\r\n|\r|\n/', $text);

        foreach ($lines as $line) {
            $line = trim($line);

            if ($line === '' || strlen($line) < 3) {
                continue;
            }

            // Skip common receipt headings and totals
            if (preg_match('/receipt|invoice|subtotal|grand total|total|cash|change|vat|thank you/i', $line)) {
                continue;
            }

            $quantity = 1;
            $name = $line;

            // Detect quantities at the beginning, such as:
            // 2 x Coca Cola
            // 2 Coca Cola
            if (preg_match('/^(\d+(?:\.\d+)?)\s*(?:x|X|\*|\s)\s*(.+)$/', $line, $matches)) {
                $quantity = (float) $matches[1];
                $name = trim($matches[2]);
            }

            // Remove a possible price at the end of the line
            $name = preg_replace('/\s+₱?\s*\d+[,.]?\d*\s*$/', '', $name);
            $name = trim($name, " \t\n\r\0\x0B-:");

            if (strlen($name) < 2 || !preg_match('/[a-zA-Z]/', $name)) {
                continue;
            }

            $items[] = [
                'name' => $name,
                'quantity' => max(1, $quantity),
            ];
        }

        return $items;
    }

    // Import reviewed items into inventory
    public function import(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string|max:255',
            'items.*.quantity' => 'required|numeric|min:0.01',
        ]);

        DB::transaction(function () use ($request) {
            foreach ($request->items as $item) {
                $name = trim($item['name']);
                $quantity = (float) $item['quantity'];

                $product = Product::whereRaw(
                    'LOWER(name) = ?',
                    [mb_strtolower($name)]
                )->first();

                if ($product) {
                    // Add quantity to existing stock
                    $product->increment('stock_quantity', $quantity);
                } else {
                    // Create a new product
                    Product::create([
                        'name' => $name,
                        'category' => 'Uncategorized',
                        'unit' => 'pcs',
                        'measurement_value' => 1,
                        'item_price' => 0,
                        'unit_price' => 0,
                        'stock_quantity' => $quantity,
                        'low_stock_threshold' => 5,
                    ]);
                }
            }
        });

        return redirect()
            ->route('inventory.index')
            ->with('success', 'Receipt items successfully imported into inventory!');
    }
}
