<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class InventoryCategoryService
{
    private const DEFAULT_CATEGORIES = [
        ['name' => 'Beverages', 'icon' => 'bottle', 'color' => '#3b82f6'],
        ['name' => 'Snacks', 'icon' => 'cookie', 'color' => '#f59e0b'],
        ['name' => 'Canned Goods', 'icon' => 'can', 'color' => '#64748b'],
        ['name' => 'Grocery Essentials', 'icon' => 'basket', 'color' => '#22c55e'],
        ['name' => 'Personal Care', 'icon' => 'care', 'color' => '#ec4899'],
        ['name' => 'Household Items', 'icon' => 'house', 'color' => '#8b5cf6'],
        ['name' => 'Bread and Bakery', 'icon' => 'bread', 'color' => '#d97706'],
        ['name' => 'Instant Food', 'icon' => 'bowl', 'color' => '#ef4444'],
        ['name' => 'Frozen Goods', 'icon' => 'snowflake', 'color' => '#06b6d4'],
        ['name' => 'Dairy Products', 'icon' => 'dairy', 'color' => '#eab308'],
        ['name' => 'Other', 'icon' => 'tag', 'color' => '#64748b'],
    ];

    public function iconOptions(): array
    {
        return [
            'bottle' => ['label' => 'Bottle', 'class' => 'fa-solid fa-bottle-water'],
            'cookie' => ['label' => 'Snack', 'class' => 'fa-solid fa-cookie-bite'],
            'can' => ['label' => 'Can', 'class' => 'fa-solid fa-box-open'],
            'basket' => ['label' => 'Basket', 'class' => 'fa-solid fa-basket-shopping'],
            'care' => ['label' => 'Personal care', 'class' => 'fa-solid fa-pump-soap'],
            'house' => ['label' => 'House', 'class' => 'fa-solid fa-house'],
            'bread' => ['label' => 'Bread', 'class' => 'fa-solid fa-bread-slice'],
            'bowl' => ['label' => 'Meal', 'class' => 'fa-solid fa-bowl-food'],
            'snowflake' => ['label' => 'Frozen', 'class' => 'fa-solid fa-snowflake'],
            'dairy' => ['label' => 'Dairy', 'class' => 'fa-solid fa-cow'],
            'tag' => ['label' => 'Tag', 'class' => 'fa-solid fa-tag'],
        ];
    }

    public function defaults(): array
    {
        return self::DEFAULT_CATEGORIES;
    }

    public function ensureDefaults(int $userId): void
    {
        $needsInitialization = DB::table('users')
            ->where('id', $userId)
            ->whereNull('categories_initialized_at')
            ->exists();

        if (! $needsInitialization) {
            return;
        }

        DB::transaction(function () use ($userId): void {
            $user = DB::table('users')
                ->where('id', $userId)
                ->lockForUpdate()
                ->first();

            if (! $user || $user->categories_initialized_at !== null) {
                return;
            }

            $timestamp = now();
            $rows = array_map(fn (array $category): array => [
                'user_id' => $userId,
                'name' => $category['name'],
                'name_key' => $this->nameKey($category['name']),
                'icon' => $category['icon'],
                'color' => $category['color'],
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ], self::DEFAULT_CATEGORIES);

            DB::table('categories')->insertOrIgnore($rows);
            DB::table('users')
                ->where('id', $userId)
                ->update(['categories_initialized_at' => $timestamp]);
        });
    }

    public function nameKey(string $name): string
    {
        $normalized = preg_replace('/\s+/u', ' ', trim($name)) ?? trim($name);

        return mb_strtolower($normalized, 'UTF-8');
    }

    public function resolve(
        int $userId,
        ?int $categoryId = null,
        ?string $categoryName = null
    ): object {
        $this->ensureDefaults($userId);

        if ($categoryId !== null) {
            $category = DB::table('categories')
                ->where('id', $categoryId)
                ->where('user_id', $userId)
                ->first();

            if (! $category) {
                throw ValidationException::withMessages([
                    'category_id' => 'Choose a category from your store.',
                ]);
            }

            return $category;
        }

        $name = trim(preg_replace('/\s+/u', ' ', (string) $categoryName) ?? (string) $categoryName);

        if ($name === '' || mb_strtolower($name, 'UTF-8') === 'uncategorized') {
            $name = 'Other';
        }

        $nameKey = $this->nameKey($name);
        $category = DB::table('categories')
            ->where('user_id', $userId)
            ->where('name_key', $nameKey)
            ->first();

        if ($category) {
            return $category;
        }

        $default = collect(self::DEFAULT_CATEGORIES)
            ->first(fn (array $item): bool => $this->nameKey($item['name']) === $nameKey);

        DB::table('categories')->insertOrIgnore([
            'user_id' => $userId,
            'name' => $name,
            'name_key' => $nameKey,
            'icon' => $default['icon'] ?? 'tag',
            'color' => $default['color'] ?? '#64748b',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $category = DB::table('categories')
            ->where('user_id', $userId)
            ->where('name_key', $nameKey)
            ->first();

        if (! $category) {
            throw new RuntimeException('Unable to resolve the product category.');
        }

        return $category;
    }
}
