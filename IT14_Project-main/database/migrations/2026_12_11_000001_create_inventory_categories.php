<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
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

    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('categories_initialized_at')->nullable();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->cascadeOnDelete();
            $table->string('name');
            $table->string('name_key');
            $table->string('icon', 40)->default('tag');
            $table->string('color', 7)->default('#64748b');
            $table->timestamps();
            $table->unique(['user_id', 'name_key']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories')
                ->restrictOnDelete();
        });

        $owners = DB::table('users')->pluck('id')->map(fn ($id): ?int => (int) $id)->all();
        $owners[] = null;

        foreach ($owners as $ownerId) {
            foreach (self::DEFAULT_CATEGORIES as $category) {
                $this->ensureCategory($ownerId, $category['name'], $category['icon'], $category['color']);
            }
        }

        DB::table('users')
            ->whereNull('categories_initialized_at')
            ->update(['categories_initialized_at' => now()]);

        DB::table('products')
            ->select(['id', 'user_id', 'category'])
            ->orderBy('id')
            ->chunkById(500, function ($products): void {
                foreach ($products as $product) {
                    $legacyName = trim((string) $product->category);
                    $categoryName = $legacyName === ''
                        || mb_strtolower($legacyName, 'UTF-8') === 'uncategorized'
                        ? 'Other'
                        : $legacyName;
                    $metadata = $this->metadataFor($categoryName);
                    $categoryId = $this->ensureCategory(
                        $product->user_id === null ? null : (int) $product->user_id,
                        $categoryName,
                        $metadata['icon'],
                        $metadata['color']
                    );

                    DB::table('products')
                        ->where('id', $product->id)
                        ->update(['category_id' => $categoryId]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
        });

        Schema::dropIfExists('categories');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('categories_initialized_at');
        });
    }

    private function ensureCategory(?int $ownerId, string $name, string $icon, string $color): int
    {
        $name = trim(preg_replace('/\s+/u', ' ', $name) ?? $name);
        $nameKey = mb_strtolower($name, 'UTF-8');
        $query = DB::table('categories')->where('name_key', $nameKey);

        if ($ownerId === null) {
            $query->whereNull('user_id');
        } else {
            $query->where('user_id', $ownerId);
        }

        $category = $query->first();

        if ($category) {
            return (int) $category->id;
        }

        $categoryId = DB::table('categories')->insertGetId([
            'user_id' => $ownerId,
            'name' => $name,
            'name_key' => $nameKey,
            'icon' => $icon,
            'color' => $color,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return (int) $categoryId;
    }

    private function metadataFor(string $name): array
    {
        $nameKey = mb_strtolower(trim($name), 'UTF-8');

        foreach (self::DEFAULT_CATEGORIES as $category) {
            if (mb_strtolower($category['name'], 'UTF-8') === $nameKey) {
                return $category;
            }
        }

        return ['icon' => 'tag', 'color' => '#64748b'];
    }
};
