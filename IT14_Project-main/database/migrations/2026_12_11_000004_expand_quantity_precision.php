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
            $table->decimal('stock_quantity', 12, 2)->default(0)->change();
            $table->decimal('low_stock_threshold', 12, 2)->default(5)->change();
        });

        Schema::table('sale_items', function (Blueprint $table) {
            $table->decimal('quantity', 12, 2)->default(1)->change();
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->decimal('quantity', 12, 2)->nullable()->change();
        });
    }

    public function down(): void
    {
        foreach ([
            ['products', 'stock_quantity'],
            ['products', 'low_stock_threshold'],
            ['sale_items', 'quantity'],
            ['transactions', 'quantity'],
        ] as [$table, $column]) {
            $this->ensureWholeNumbersBeforeRollback($table, $column);
        }

        Schema::table('products', function (Blueprint $table) {
            $table->integer('stock_quantity')->default(0)->change();
            $table->integer('low_stock_threshold')->default(5)->change();
        });

        Schema::table('sale_items', function (Blueprint $table) {
            $table->integer('quantity')->default(1)->change();
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->integer('quantity')->nullable()->change();
        });
    }

    private function ensureWholeNumbersBeforeRollback(string $table, string $column): void
    {
        DB::table($table)
            ->select(['id', $column])
            ->orderBy('id')
            ->chunkById(500, function ($rows) use ($table, $column): void {
                foreach ($rows as $row) {
                    $value = $row->{$column};

                    if ($value !== null && floor((float) $value) !== (float) $value) {
                        throw new RuntimeException(
                            "Cannot roll back {$table}.{$column} to an integer while fractional values exist."
                        );
                    }
                }
            });
    }
};
