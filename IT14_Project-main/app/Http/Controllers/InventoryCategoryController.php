<?php

namespace App\Http\Controllers;

use App\Services\InventoryCategoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use RuntimeException;
use Throwable;

class InventoryCategoryController extends Controller
{
    public function __construct(private readonly InventoryCategoryService $categories) {}

    public function index(Request $request)
    {
        $userId = $this->currentUserId();

        if (! $userId) {
            return redirect('/login');
        }

        $this->categories->ensureDefaults($userId);
        $search = trim((string) $request->query('search', ''));
        $query = DB::table('categories')
            ->where('categories.user_id', $userId);

        if ($search !== '') {
            $query->where('categories.name', 'like', "%{$search}%");
        }

        $categories = $query
            ->select('categories.*')
            ->selectSub(function ($subQuery) use ($userId): void {
                $subQuery->from('products')
                    ->selectRaw('count(*)')
                    ->whereColumn('products.category_id', 'categories.id')
                    ->where('products.user_id', $userId);
            }, 'product_count')
            ->orderBy('categories.name')
            ->get();

        return view('inventory.categories', [
            'categories' => $categories,
            'search' => $search,
            'iconOptions' => $this->categories->iconOptions(),
        ]);
    }

    public function store(Request $request)
    {
        $userId = $this->currentUserId();

        if (! $userId) {
            return redirect('/login');
        }

        $validated = $this->validatedInput($request);
        $nameKey = $this->categories->nameKey($validated['name']);

        if ($this->nameExists($userId, $nameKey)) {
            return back()
                ->withErrors(['name' => 'A category with this name already exists.'])
                ->withInput();
        }

        $imagePath = null;

        try {
            $imagePath = $this->storePhoto($request);

            DB::table('categories')->insert([
                'user_id' => $userId,
                'name' => $validated['name'],
                'name_key' => $nameKey,
                'icon' => $validated['icon'],
                'color' => '#64748b',
                'image_path' => $imagePath,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (Throwable $exception) {
            if ($imagePath !== null) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $exception;
        }

        return redirect()
            ->route('inventory.categories.index')
            ->with('success', 'Category added successfully.');
    }

    public function update(Request $request, int $id)
    {
        $userId = $this->currentUserId();

        if (! $userId) {
            return redirect('/login');
        }

        $category = DB::table('categories')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        abort_unless($category, 404);

        $validated = $this->validatedInput($request);
        $nameKey = $this->categories->nameKey($validated['name']);

        if ($this->nameExists($userId, $nameKey, $id)) {
            return back()
                ->withErrors(['name' => 'A category with this name already exists.'])
                ->withInput();
        }

        $oldImagePath = $category->image_path;
        $newImagePath = null;
        $imagePath = $oldImagePath;

        try {
            if ($request->hasFile('photo')) {
                $newImagePath = $this->storePhoto($request);
                $imagePath = $newImagePath;
            } elseif ($validated['remove_image'] ?? false) {
                $imagePath = null;
            }

            DB::transaction(function () use ($id, $userId, $validated, $nameKey, $imagePath): void {
                DB::table('categories')
                    ->where('id', $id)
                    ->where('user_id', $userId)
                    ->update([
                        'name' => $validated['name'],
                        'name_key' => $nameKey,
                        'icon' => $validated['icon'],
                        'image_path' => $imagePath,
                        'updated_at' => now(),
                    ]);

                DB::table('products')
                    ->where('user_id', $userId)
                    ->where('category_id', $id)
                    ->update(['category' => $validated['name']]);
            });
        } catch (Throwable $exception) {
            if ($newImagePath !== null) {
                Storage::disk('public')->delete($newImagePath);
            }

            throw $exception;
        }

        if ($oldImagePath !== null && $oldImagePath !== $imagePath) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()
            ->route('inventory.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(int $id)
    {
        $userId = $this->currentUserId();

        if (! $userId) {
            return redirect('/login');
        }

        $category = DB::table('categories')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        abort_unless($category, 404);

        $productCount = DB::table('products')
            ->where('category_id', $id)
            ->count();

        if ($productCount > 0) {
            return back()->with(
                'error',
                "This category contains {$productCount} products. Reassign them before deleting it."
            );
        }

        $deleted = DB::table('categories')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->delete();

        if ($deleted && $category->image_path !== null) {
            Storage::disk('public')->delete($category->image_path);
        }

        return redirect()
            ->route('inventory.categories.index')
            ->with('success', 'Category deleted successfully.');
    }

    private function validatedInput(Request $request): array
    {
        $name = $request->input('name');

        if (is_string($name)) {
            $request->merge([
                'name' => preg_replace('/\s+/u', ' ', trim($name)),
            ]);
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'icon' => ['required', Rule::in(array_keys($this->categories->iconOptions()))],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_image' => ['sometimes', 'boolean'],
        ], [
            'icon.in' => 'Choose one of the available category icons.',
            'photo.image' => 'Choose a valid category photo.',
            'photo.mimes' => 'Category photos must be JPG, PNG, or WebP images.',
            'photo.max' => 'Category photos must be 4 MB or smaller.',
        ]);
    }

    private function storePhoto(Request $request): ?string
    {
        $photo = $request->file('photo');

        if ($photo === null) {
            return null;
        }

        $path = $photo->store('categories', 'public');

        if (! is_string($path) || $path === '') {
            throw new RuntimeException('Unable to save the category photo.');
        }

        return $path;
    }

    private function nameExists(int $userId, string $nameKey, ?int $exceptId = null): bool
    {
        return DB::table('categories')
            ->where('user_id', $userId)
            ->where('name_key', $nameKey)
            ->when($exceptId !== null, fn ($query) => $query->where('id', '!=', $exceptId))
            ->exists();
    }

    private function currentUserId(): ?int
    {
        $userId = Auth::id() ?? session('user_id');

        return $userId ? (int) $userId : null;
    }
}
