<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('stock_history')) return;
        Schema::create('stock_history', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id')->index();
            $t->string('product_name');
            $t->decimal('quantity', 12, 2);
            $t->string('source');
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('stock_history'); }
};