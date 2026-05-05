<?php

namespace Database\Seeders;

use App\Enums\AuthProviderEnum;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'demo@lotocheck.local'],
            [
                'name' => 'Usuário Demo',
                'password' => 'Password123',
                'provider' => AuthProviderEnum::Email,
                'email_verified_at' => now(),
            ]
        );
    }
}
