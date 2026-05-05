<?php

namespace Tests\Feature\Auth;

use App\Enums\AuthProviderEnum;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginWithEmailTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_with_email_and_password(): void
    {
        User::query()->create([
            'name' => 'Vinicius Fasolin',
            'email' => 'vinicius.fasolin.teste@gmail.com',
            'password' => Hash::make('Senha123'),
            'provider' => AuthProviderEnum::Email,
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'vinicius.fasolin.teste@gmail.com',
            'password' => 'Senha123',
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'message',
                'token_type',
                'token',
                'user' => [
                    'id',
                    'name',
                    'email',
                    'provider',
                    'avatar_url',
                    'last_login_at',
                    'created_at',
                ],
            ])
            ->assertJsonPath('message', 'Login realizado com sucesso.')
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonPath('user.email', 'vinicius.fasolin.teste@gmail.com')
            ->assertJsonPath('user.provider', 'email');

        $this->assertNotEmpty($response->json('token'));
    }

    public function test_user_cannot_login_with_invalid_password(): void
    {
        User::query()->create([
            'name' => 'Vinicius Fasolin',
            'email' => 'vinicius.fasolin.teste@gmail.com',
            'password' => Hash::make('Senha123'),
            'provider' => AuthProviderEnum::Email,
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'vinicius.fasolin.teste@gmail.com',
            'password' => 'senha-incorreta',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['email'])
            ->assertJsonPath('message', 'As credenciais informadas são inválidas.');
    }
}