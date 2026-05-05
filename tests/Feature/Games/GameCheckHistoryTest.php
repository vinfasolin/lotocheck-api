<?php

namespace Tests\Feature\Checks;

use App\Enums\AuthProviderEnum;
use App\Enums\LotteryTypeEnum;
use App\Models\GameCheck;
use App\Models\LotteryGame;
use App\Models\LotteryResult;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GameCheckHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_list_only_own_check_history(): void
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

        $result = LotteryResult::query()->create([
            'lottery_type' => LotteryTypeEnum::MegaSena,
            'contest_number' => 3003,
            'draw_date' => '2026-05-02',
            'numbers' => ['08', '24', '27', '37', '47', '55'],
            'prizes' => [
                [
                    'descricao' => '6 acertos',
                    'faixa' => 1,
                    'ganhadores' => 0,
                    'valorPremio' => 0,
                ],
                [
                    'descricao' => '5 acertos',
                    'faixa' => 2,
                    'ganhadores' => 17,
                    'valorPremio' => 61173.63,
                ],
                [
                    'descricao' => '4 acertos',
                    'faixa' => 3,
                    'ganhadores' => 1682,
                    'valorPremio' => 1019.14,
                ],
            ],
            'raw_payload' => [],
            'synced_at' => now(),
        ]);

        $ownGame = LotteryGame::query()->create([
            'user_id' => $user->id,
            'lottery_type' => LotteryTypeEnum::MegaSena,
            'name' => 'Minha Mega',
            'numbers' => ['08', '24', '27', '37', '47', '55'],
            'mirror_numbers' => null,
            'use_mirror' => false,
            'notify_by_email' => false,
            'alert_email' => null,
            'is_active' => true,
            'last_checked_contest' => 3003,
        ]);

        $otherGame = LotteryGame::query()->create([
            'user_id' => $otherUser->id,
            'lottery_type' => LotteryTypeEnum::MegaSena,
            'name' => 'Mega de outro usuário',
            'numbers' => ['08', '24', '27', '37', '47', '55'],
            'mirror_numbers' => null,
            'use_mirror' => false,
            'notify_by_email' => false,
            'alert_email' => null,
            'is_active' => true,
            'last_checked_contest' => 3003,
        ]);

        GameCheck::query()->create([
            'lottery_game_id' => $ownGame->id,
            'lottery_result_id' => $result->id,
            'contest_number' => 3003,
            'checked_numbers' => ['08', '24', '27', '37', '47', '55'],
            'drawn_numbers' => ['08', '24', '27', '37', '47', '55'],
            'hit_numbers' => ['08', '24', '27', '37', '47', '55'],
            'hits_count' => 6,
            'prize_label' => '6 acertos',
            'prize_amount' => 0,
            'has_prize' => true,
            'is_mirror' => false,
            'notified_at' => now(),
            'checked_at' => now(),
        ]);

        GameCheck::query()->create([
            'lottery_game_id' => $otherGame->id,
            'lottery_result_id' => $result->id,
            'contest_number' => 3003,
            'checked_numbers' => ['08', '24', '27', '37', '47', '55'],
            'drawn_numbers' => ['08', '24', '27', '37', '47', '55'],
            'hit_numbers' => ['08', '24', '27', '37', '47', '55'],
            'hits_count' => 6,
            'prize_label' => '6 acertos',
            'prize_amount' => 0,
            'has_prize' => true,
            'is_mirror' => false,
            'notified_at' => now(),
            'checked_at' => now(),
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this
            ->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/v1/checks/history');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'game',
                        'result',
                        'contest_number',
                        'checked_numbers',
                        'drawn_numbers',
                        'hit_numbers',
                        'hits_count',
                        'prize_label',
                        'prize_amount',
                        'has_prize',
                        'is_mirror',
                        'notified_at',
                        'checked_at',
                    ],
                ],
                'links',
                'meta',
            ])
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.game.id', $ownGame->id)
            ->assertJsonPath('data.0.game.name', 'Minha Mega')
            ->assertJsonPath('data.0.contest_number', 3003)
            ->assertJsonPath('data.0.hits_count', 6)
            ->assertJsonPath('data.0.has_prize', true);
    }

    public function test_user_can_list_only_own_winner_checks(): void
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

        $result = LotteryResult::query()->create([
            'lottery_type' => LotteryTypeEnum::MegaSena,
            'contest_number' => 3003,
            'draw_date' => '2026-05-02',
            'numbers' => ['08', '24', '27', '37', '47', '55'],
            'prizes' => [],
            'raw_payload' => [],
            'synced_at' => now(),
        ]);

        $winnerGame = LotteryGame::query()->create([
            'user_id' => $user->id,
            'lottery_type' => LotteryTypeEnum::MegaSena,
            'name' => 'Minha Mega premiada',
            'numbers' => ['08', '24', '27', '37', '47', '55'],
            'mirror_numbers' => null,
            'use_mirror' => false,
            'notify_by_email' => false,
            'alert_email' => null,
            'is_active' => true,
        ]);

        $loserGame = LotteryGame::query()->create([
            'user_id' => $user->id,
            'lottery_type' => LotteryTypeEnum::MegaSena,
            'name' => 'Minha Mega sem prêmio',
            'numbers' => ['01', '02', '03', '04', '05', '06'],
            'mirror_numbers' => null,
            'use_mirror' => false,
            'notify_by_email' => false,
            'alert_email' => null,
            'is_active' => true,
        ]);

        $otherWinnerGame = LotteryGame::query()->create([
            'user_id' => $otherUser->id,
            'lottery_type' => LotteryTypeEnum::MegaSena,
            'name' => 'Mega premiada de outro usuário',
            'numbers' => ['08', '24', '27', '37', '47', '55'],
            'mirror_numbers' => null,
            'use_mirror' => false,
            'notify_by_email' => false,
            'alert_email' => null,
            'is_active' => true,
        ]);

        GameCheck::query()->create([
            'lottery_game_id' => $winnerGame->id,
            'lottery_result_id' => $result->id,
            'contest_number' => 3003,
            'checked_numbers' => ['08', '24', '27', '37', '47', '55'],
            'drawn_numbers' => ['08', '24', '27', '37', '47', '55'],
            'hit_numbers' => ['08', '24', '27', '37', '47', '55'],
            'hits_count' => 6,
            'prize_label' => '6 acertos',
            'prize_amount' => 0,
            'has_prize' => true,
            'is_mirror' => false,
            'notified_at' => now(),
            'checked_at' => now(),
        ]);

        GameCheck::query()->create([
            'lottery_game_id' => $loserGame->id,
            'lottery_result_id' => $result->id,
            'contest_number' => 3003,
            'checked_numbers' => ['01', '02', '03', '04', '05', '06'],
            'drawn_numbers' => ['08', '24', '27', '37', '47', '55'],
            'hit_numbers' => [],
            'hits_count' => 0,
            'prize_label' => null,
            'prize_amount' => null,
            'has_prize' => false,
            'is_mirror' => false,
            'notified_at' => null,
            'checked_at' => now(),
        ]);

        GameCheck::query()->create([
            'lottery_game_id' => $otherWinnerGame->id,
            'lottery_result_id' => $result->id,
            'contest_number' => 3003,
            'checked_numbers' => ['08', '24', '27', '37', '47', '55'],
            'drawn_numbers' => ['08', '24', '27', '37', '47', '55'],
            'hit_numbers' => ['08', '24', '27', '37', '47', '55'],
            'hits_count' => 6,
            'prize_label' => '6 acertos',
            'prize_amount' => 0,
            'has_prize' => true,
            'is_mirror' => false,
            'notified_at' => now(),
            'checked_at' => now(),
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this
            ->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/v1/checks/winners');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.game.id', $winnerGame->id)
            ->assertJsonPath('data.0.game.name', 'Minha Mega premiada')
            ->assertJsonPath('data.0.has_prize', true)
            ->assertJsonPath('data.0.prize_label', '6 acertos');

        $names = collect($response->json('data'))->pluck('game.name')->all();

        $this->assertContains('Minha Mega premiada', $names);
        $this->assertNotContains('Minha Mega sem prêmio', $names);
        $this->assertNotContains('Mega premiada de outro usuário', $names);
    }

    public function test_unauthenticated_user_cannot_access_check_history(): void
    {
        $response = $this->getJson('/api/v1/checks/history');

        $response->assertUnauthorized();
    }

    public function test_unauthenticated_user_cannot_access_winner_checks(): void
    {
        $response = $this->getJson('/api/v1/checks/winners');

        $response->assertUnauthorized();
    }
}