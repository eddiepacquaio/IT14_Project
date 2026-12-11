<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['phone_number' => '09123456789'],
            [
                'pin_code' => Hash::make('password'),
                'store_name' => 'Test Store',
                'owner_name' => 'Test User',
            ]
        );
    }
}
