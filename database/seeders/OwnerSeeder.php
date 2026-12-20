<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class OwnerSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
            ['phone_number' => '09535589100'],
            [
                'store_name' => env('OWNER_STORE', 'My Store'),
                'owner_name' => env('OWNER_NAME', 'Store Owner'),
                'pin_code'   => Hash::make(env('OWNER_PASSWORD', 'ChangeMe123')),
            ]
        );
    }
}