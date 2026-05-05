<?php

namespace Database\Factories;

use App\Enums\AuthProviderEnum;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => Hash::make('Password123'),
            'provider' => AuthProviderEnum::Email,
            'remember_token' => Str::random(10),
        ];
    }
}
