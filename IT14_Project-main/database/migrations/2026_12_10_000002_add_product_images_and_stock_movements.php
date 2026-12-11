<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('image_path')->nullable();
        });

        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->foreignId('product_id')
                ->nullable()
                ->constrained('products')
                ->nullOnDelete();
            $table->string('product_name');
            $table->string('movement_type', 40);
            $table->decimal('quantity', 12, 2);
            $table->decimal('stock_before', 12, 2);
            $table->decimal('stock_after', 12, 2);
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['user_id', 'created_at']);
            $table->index(['product_id', 'created_at']);
        });

        DB::table('products')
            ->where('stock_quantity', '>', 0)
            ->orderBy('id')
            ->chunk(500, function ($products): void {
                $createdAt = now();
                $movements = $products->map(function ($product) use ($createdAt): array {
                    $stock = max(0, (float) $product->stock_quantity);

                    return [
                        'user_id' => $product->user_id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'movement_type' => 'opening_stock',
                        'quantity' => $stock,
                        'stock_before' => 0,
                        'stock_after' => $stock,
                        'notes' => 'Opening balance when stock movement tracking was introduced.',
                        'created_at' => $createdAt,
                    ];
                })->all();

                if ($movements !== []) {
                    DB::table('stock_movements')->insert($movements);
                }
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('image_path');
        });
    }
};
