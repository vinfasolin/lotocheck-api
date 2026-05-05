<?php

namespace Tests\Feature\Games;

use App\Enums\AuthProviderEnum;
use App\Enums\LotteryTypeEnum;
use App\Models\LotteryGame;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListGameTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_list_only_own_games(): void
    {
        $user = User::query()->create([
            'name' => 'Vinicius Fasolin',
            'email' => 'vinicius.fasolin.teste@gmail.com',
            'password' => bcrypt('Senha123'),
            'provider' => AuthProviderEnum::Email,
        ]);

        $otherUser = User::query()->create([
            'name' => 'Outro Usuário',
            'email' => 'outro.usuario.teste@gmail.com',
            'password' => bcrypt('Senha123'),
            'provider' => AuthProviderEnum::Email,
        ]);

        LotteryGame::query()->create([
            'user_id' => $user->id,
            'lottery_type' => LotteryTypeEnum::MegaSena,
            'name' => 'Minha Mega',
            'numbers' => ['01', '02', '03', '04', '05', '06'],
            'mirror_numbers' => null,
            'use_mirror' => false,
            'notify_by_email' => true,
            'alert_email' => 'vinicius.fasolin.teste@gmail.com',
            'is_active' => true,
        ]);

        LotteryGame::query()->create([
            'user_id' => $user->id,
            'lottery_type' => LotteryTypeEnum::Quina,
            'name' => 'Minha Quina',
            'numbers' => ['01', '02', '03', '04', '05'],
            'mirror_numbers' => null,
            'use_mirror' => false,
            'notify_by_email' => false,
            'alert_email' => null,
            'is_active' => true,
        ]);

        LotteryGame::query()->create([
            'user_id' => $otherUser->id,
            'lottery_type' => LotteryTypeEnum::MegaSena,
            'name' => 'Mega de outro usuário',
            'numbers' => ['08', '24', '27', '37', '47', '55'],
            'mirror_numbers' => null,
            'use_mirror' => false,
            'notify_by_email' => false,
            'alert_email' => null,
            'is_active' => true,
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this
            ->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/v1/games');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'lottery_type',
                        'lottery_label',
                        'name',
                        'numbers',
                        'mirror_numbers',
                        'use_mirror',
                        'notify_by_email',
                        'alert_email',
                        'is_active',
                        'last_checked_contest',
                        'created_at',
                        'updated_at',
                    ],
                ],
                'links',
                'meta',
            ])
            ->assertJsonCount(2, 'data');

        $names = collect($response->json('data'))->pluck('name')->all();

        $this->assertContains('Minha Mega', $names);
        $this->assertContains('Minha Quina', $names);
        $this->assertNotContains('Mega de outro usuário', $names);
    }

    public function test_user_can_show_own_game(): void
    {
        $user = User::query()->create([
            'name' => 'Vinicius Fasolin',
            'email' => 'vinicius.fasolin.teste@gmail.com',
            'password' => bcrypt('Senha123'),
            'provider' => AuthProviderEnum::Email,
        ]);

        $game = LotteryGame::query()->create([
            'user_id' => $user->id,
            'lottery_type' => LotteryTypeEnum::MegaSena,
            'name' => 'Minha Mega',
            'numbers' => ['01', '02', '03', '04', '05', '06'],
            'mirror_numbers' => null,
            'use_mirror' => false,
            'notify_by_email' => true,
            'alert_email' => 'vinicius.fasolin.teste@gmail.com',
            'is_active' => true,
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this
            ->withHeader('Authorization', "Bearer {$token}")
            ->getJson("/api/v1/games/{$game->id}");

        $response->assertOk()
            ->assertJsonStructure([
                'game' => [
                    'id',
                    'lottery_type',
                    'lottery_label',
                    'name',
                    'numbers',
                    'mirror_numbers',
                    'use_mirror',
                    'notify_by_email',
                    'alert_email',
                    'is_active',
                    'last_checked_contest',
                    'created_at',
                    'updated_at',
                ],
            ])
            ->assertJsonPath('game.id', $game->id)
            ->assertJsonPath('game.lottery_type', 'megasena')
            ->assertJsonPath('game.lottery_label', 'Mega-Sena')
            ->assertJsonPath('game.name', 'Minha Mega')
            ->assertJsonPath('game.numbers', ['01', '02', '03', '04', '05', '06']);
    }

    public function test_user_cannot_show_another_user_game(): void
    {
        $owner = User::query()->create([
            'name' => 'Dono do Jogo',
            'email' => 'dono.teste@gmail.com',
            'password' => bcrypt('Senha123'),
            'provider' => AuthProviderEnum::Email,
        ]);

        $otherUser = User::query()->create([
            'name' => 'Outro Usuário',
            'email' => 'outro.usuario.teste@gmail.com',
            'password' => bcrypt('Senha123'),
            'provider' => AuthProviderEnum::Email,
        ]);

        $game = LotteryGame::query()->create([
            'user_id' => $owner->id,
            'lottery_type' => LotteryTypeEnum::MegaSena,
            'name' => 'Jogo privado',
            'numbers' => ['08', '24', '27', '37', '47', '55'],
            'mirror_numbers' => null,
            'use_mirror' => false,
            'notify_by_email' => false,
            'alert_email' => null,
            'is_active' => true,
        ]);

        $token = $otherUser->createToken('test-token')->plainTextToken;

        $response = $this
            ->withHeader('Authorization', "Bearer {$token}")
            ->getJson("/api/v1/games/{$game->id}");

        $response->assertForbidden();
    }

    public function test_unauthenticated_user_cannot_list_games(): void
    {
        $response = $this->getJson('/api/v1/games');

        $response->assertUnauthorized();
    }
}