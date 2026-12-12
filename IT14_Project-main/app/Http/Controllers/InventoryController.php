<?php

namespace App\Http\Controllers;

use App\Services\InventoryCategoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class InventoryController extends Controller
{
    public function __construct(private readonly InventoryCategoryService $categories)
    {
    }

    /**
     * Get the currently logged-in user's ID.
     */
    private function currentUserId()
    {
        return Auth::id() ?? session('user_id');
    }

    /**
     * DISPLAY INVENTORY
     */
    public function index(Request $request)
    {
        $userId = $this->currentUserId();

        if (!$userId) {
            return redirect('/login');
        }

        $userId = (int) $userId;
        $this->categories->ensureDefaults($userId);
        $search = trim((string) $request->query('search', ''));
        $categoryId = filter_var($request->query('category_id'), FILTER_VALIDATE_INT);
        $categoryIds = DB::table('categories')
            ->where('user_id', $userId)
            ->pluck('id')
            ->map(fn ($id): int => (int) $id)
            ->all();

        if (! $categoryId || ! in_array($categoryId, $categoryIds, true)) {
            $categoryId = null;
        }

        $sortBy = in_array($request->query('sort'), ['name', 'stock'], true)
            ? $request->query('sort')
            : 'name';
        $sortDirection = $request->query('direction') === 'desc' ? 'desc' : 'asc';
        $initialStockFilter = in_array(
            $request->query('filter'),
            ['all', 'in', 'low', 'out'],
            true
        ) ? $request->query('filter') : 'all';

        $query = DB::table('products')
            ->leftJoin('categories', function ($join) use ($userId): void {
                $join->on('products.category_id', '=', 'categories.id')
                    ->where('categories.user_id', '=', $userId);
            })
            ->where('products.user_id', $userId);

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('products.name', 'like', "%{$search}%")
                    ->orWhere('categories.name', 'like', "%{$search}%")
                    ->orWhere('products.category', 'like', "%{$search}%");
            });
        }

        if ($categoryId !== null) {
            $query->where('products.category_id', $categoryId);
        }

        $products = $query
            ->select([
                'products.*',
                'categories.name as category_name',
                'categories.icon as category_icon',
                'categories.color as category_color',
                'categories.image_path as category_image_path',
            ])
            ->orderBy($sortBy === 'stock' ? 'products.stock_quantity' : 'products.name', $sortDirection)
            ->orderBy('products.name')
            ->get();

        $categories = DB::table('categories')
            ->where('categories.user_id', $userId)
            ->select('categories.*')
            ->selectSub(function ($subQuery) use ($userId): void {
                $subQuery->from('products')
                    ->selectRaw('count(*)')
                    ->whereColumn('products.category_id', 'categories.id')
                    ->where('products.user_id', $userId);
            }, 'product_count')
            ->orderBy('categories.name')
            ->get();

        $allProductsCount = DB::table('products')
            ->where('user_id', $userId)
            ->count();
        $activeCategory = $categoryId === null
            ? null
            : $categories->firstWhere('id', $categoryId);

        return view('inventory.index', compact(
            'products',
            'search',
            'categories',
            'allProductsCount',
            'categoryId',
            'activeCategory',
            'sortBy',
            'sortDirection',
            'initialStockFilter'
        ));
    }

    /**
     * SHOW EDIT PRODUCT FORM
     */
    public function edit($id)
    {
        $userId = $this->currentUserId();

        if (!$userId) {
            return redirect('/login');
        }

        $product = DB::table('products')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$product) {
            return redirect()
                ->route('inventory.index')
                ->with('error', 'Product not found.');
        }

        $this->categories->ensureDefaults((int) $userId);
        $categories = DB::table('categories')
            ->where('user_id', $userId)
            ->orderBy('name')
            ->get();

        return view('inventory.edit', compact('product', 'categories'));
    }

    /**
     * UPDATE PRODUCT
     */
    public function update(Request $request, $id)
    {
        $userId = $this->currentUserId();

        if (!$userId) {
            return redirect('/login');
        }

        $product = DB::table('products')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$product) {
            return redirect()
                ->route('inventory.index')
                ->with('error', 'Product not found.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->where('user_id', $userId),
            ],
            'category' => ['nullable', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:50'],
            'measurement_value' => ['nullable', 'numeric', 'min:0'],
            'item_price' => ['required', 'numeric', 'min:0'],
            'unit_price' => ['nullable', 'numeric', 'min:0'],
            'stock_quantity' => ['required', 'numeric', 'min:0'],
            'low_stock_threshold' => ['nullable', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
        ]);

        $stock = (float) $validated['stock_quantity'];

        if ($validated['unit'] === 'piece' && floor($stock) != $stock) {
            return back()
                ->withErrors([
                    'stock_quantity' =>
                        'Products measured by piece must have a whole-number stock quantity.',
                ])
                ->withInput();
        }

        $storedImagePath = null;
        $replacedImagePath = null;

        try {
            if ($request->hasFile('image')) {
                $storedImagePath = $request->file('image')->store('products', 'public');

                if ($storedImagePath === false) {
                    throw new RuntimeException('Unable to save the product image.');
                }
            }

            DB::transaction(function () use (
                $userId,
                $id,
                $validated,
                $stock,
                $storedImagePath,
                &$replacedImagePath
            ): void {
                $currentProduct = DB::table('products')
                    ->where('id', $id)
                    ->where('user_id', $userId)
                    ->lockForUpdate()
                    ->first();

                if (!$currentProduct) {
                    throw ValidationException::withMessages([
                        'product' => 'This product is no longer available in your inventory.',
                    ]);
                }

                $stockBefore = (float) $currentProduct->stock_quantity;
                $stockAfter = (float) $stock;
                $category = $this->categories->resolve(
                    (int) $userId,
                    isset($validated['category_id']) ? (int) $validated['category_id'] : null,
                    $validated['category'] ?? null
                );
                $imagePath = $storedImagePath
                    ?? (!empty($validated['remove_image']) ? null : $currentProduct->image_path);
                if ($imagePath !== $currentProduct->image_path) {
                    $replacedImagePath = $currentProduct->image_path;
                }

                DB::table('products')
                    ->where('id', $id)
                    ->where('user_id', $userId)
                    ->update([
                        'name' => trim($validated['name']),
                        'category_id' => $category->id,
                        'category' => $category->name,
                        'unit' => $validated['unit'],
                        'measurement_value' =>
                            ($validated['measurement_value'] ?? '') === ''
                                ? null
                                : (float) $validated['measurement_value'],
                        'item_price' => (float) $validated['item_price'],
                        'unit_price' =>
                            ($validated['unit_price'] ?? '') === ''
                                ? (float) $validated['item_price']
                                : (float) $validated['unit_price'],
                        'stock_quantity' => $stockAfter,
                        'low_stock_threshold' =>
                            (float) ($validated['low_stock_threshold'] ?? 5),
                        'image_path' => $imagePath,
                    ]);

                if ($stockBefore !== $stockAfter) {
                    $this->recordStockMovement(
                        (int) $userId,
                        (int) $id,
                        $currentProduct->name,
                        'adjustment',
                        abs($stockAfter - $stockBefore),
                        $stockBefore,
                        $stockAfter,
                        'Stock quantity changed from the product edit form.'
                    );
                }
            });
        } catch (Throwable $exception) {
            if ($storedImagePath) {
                Storage::disk('public')->delete($storedImagePath);
            }

            throw $exception;
        }

        if ($replacedImagePath) {
            Storage::disk('public')->delete($replacedImagePath);
        }

        return redirect()
            ->route('inventory.index')
            ->with('success', 'Product updated successfully!');
    }

    /**
     * DELETE PRODUCT
     */
    public function destroy($id)
    {
        $userId = $this->currentUserId();

        if (!$userId) {
            return redirect('/login');
        }

        $product = DB::table('products')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$product) {
            return redirect()
                ->route('inventory.index')
                ->with('error', 'Product not found.');
        }

        DB::transaction(function () use ($id, $userId): void {
            $currentProduct = DB::table('products')
                ->where('id', $id)
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->first();

            if (!$currentProduct) {
                throw ValidationException::withMessages([
                    'product' => 'This product is no longer available in your inventory.',
                ]);
            }

            $stock = (float) $currentProduct->stock_quantity;

            $this->recordStockMovement(
                (int) $userId,
                (int) $id,
                $currentProduct->name,
                'product_removed',
                $stock,
                $stock,
                0,
                'Remaining stock removed with the product.'
            );

            DB::table('products')
                ->where('id', $id)
                ->where('user_id', $userId)
                ->delete();
        });

        return redirect()
            ->route('inventory.index')
            ->with('success', 'Product deleted successfully!');
    }

    private function recordStockMovement(
        int $userId,
        ?int $productId,
        string $productName,
        string $type,
        float $quantity,
        float $stockBefore,
        float $stockAfter,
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
}
