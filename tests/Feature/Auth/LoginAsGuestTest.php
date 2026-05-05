<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginAsGuestTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_as_guest(): void
    {
        $response = $this->postJson('/api/v1/auth/guest', [
            'name' => 'Visitante Teste',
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
            ->assertJsonPath('message', 'Acesso visitante realizado com sucesso.')
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonPath('user.name', 'Visitante Teste')
            ->assertJsonPath('user.email', null)
            ->assertJsonPath('user.provider', 'guest');

        $this->assertNotEmpty($response->json('token'));
    }

    public function test_guest_login_requires_name(): void
    {
        $response = $this->postJson('/api/v1/auth/guest', [
            'name' => '',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['name']);
    }
}