<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('debtors', 'password')) {
            Schema::table('debtors', function (Blueprint $table) {
                $table->string('password')->nullable();
            });
        }

        if (!Schema::hasColumn('debtors', 'id_number')) {
            Schema::table('debtors', function (Blueprint $table) {
                $table->string('id_number', 100)->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('debtors', 'password')) {
            Schema::table('debtors', function (Blueprint $table) {
                $table->dropColumn('password');
            });
        }

        if (Schema::hasColumn('debtors', 'id_number')) {
            Schema::table('debtors', function (Blueprint $table) {
                $table->dropColumn('id_number');
            });
        }
    }
};