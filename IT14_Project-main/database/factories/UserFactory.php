<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'phone_number' => fake()->unique()->numerify('09#########'),
            'pin_code' => static::$password ??= Hash::make('password'),
            'store_name' => fake()->company(),
            'owner_name' => fake()->name(),
            'firebase_uid' => null,
            'theme_preference' => 'light',
        ];
    }
}
