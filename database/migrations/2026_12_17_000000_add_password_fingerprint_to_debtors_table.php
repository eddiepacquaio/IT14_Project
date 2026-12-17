<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('debtors', function (Blueprint $table) {
            $table->string('password_fingerprint', 64)->nullable();
            $table->unique(['user_id', 'password_fingerprint'], 'debtors_user_password_fp_unique');
        });
    }

    public function down(): void
    {
        Schema::table('debtors', function (Blueprint $table) {
            $table->dropUnique('debtors_user_password_fp_unique');
            $table->dropColumn('password_fingerprint');
        });
    }
};