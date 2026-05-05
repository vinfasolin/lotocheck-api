<?php

namespace Tests\Feature\Games;

use App\Enums\AuthProviderEnum;
use App\Enums\LotteryTypeEnum;
use App\Models\LotteryGame;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CheckGameTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_check_own_mega_sena_game(): void
    {
        Http::fake([
            '*megasena/latest' => Http::response([
                'loteria' => 'megasena',
                'concurso' => 3003,
                'data' => '02/05/2026',
                'dezenas' => ['08', '24', '27', '37', '47', '55'],
                'premiacoes' => [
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
            ]),
        ]);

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
            ->postJson("/api/v1/games/{$game->id}/check");

        $response->assertOk()
            ->assertJsonPath('message', 'Jogo conferido com sucesso.')
            ->assertJsonCount(1, 'checks')
            ->assertJsonPath('checks.0.game.id', $game->id)
            ->assertJsonPath('checks.0.result.lottery_type', 'megasena')
            ->assertJsonPath('checks.0.result.contest_number', 3003)
            ->assertJsonPath('checks.0.checked_numbers', ['08', '24', '27', '37', '47', '55'])
            ->assertJsonPath('checks.0.drawn_numbers', ['08', '24', '27', '37', '47', '55'])
            ->assertJsonPath('checks.0.hit_numbers', ['08', '24', '27', '37', '47', '55'])
            ->assertJsonPath('checks.0.hits_count', 6)
            ->assertJsonPath('checks.0.prize_label', '6 acertos')
            ->assertJsonPath('checks.0.has_prize', true)
            ->assertJsonPath('checks.0.is_mirror', false);

        $this->assertDatabaseHas('lottery_results', [
            'lottery_type' => 'megasena',
            'contest_number' => 3003,
        ]);

        $this->assertDatabaseHas('game_checks', [
            'lottery_game_id' => $game->id,
            'contest_number' => 3003,
            'hits_count' => 6,
            'has_prize' => true,
            'is_mirror' => false,
        ]);

        $this->assertDatabaseHas('lottery_games', [
            'id' => $game->id,
            'last_checked_contest' => 3003,
        ]);
    }

    public function test_user_can_check_lotomania_game_with_mirror(): void
    {
        Http::fake([
            '*lotomania/latest' => Http::response([
                'loteria' => 'lotomania',
                'concurso' => 2918,
                'data' => '29/04/2026',
                'dezenas' => [
                    '07', '08', '09', '10', '14',
                    '20', '26', '29', '38', '42',
                    '47', '56', '68', '72', '84',
                    '85', '86', '87', '91', '99',
                ],
                'premiacoes' => [
                    [
                        'descricao' => '20 acertos',
                        'faixa' => 1,
                        'ganhadores' => 0,
                        'valorPremio' => 0,
                    ],
                    [
                        'descricao' => '19 acertos',
                        'faixa' => 2,
                        'ganhadores' => 2,
                        'valorPremio' => 75938.71,
                    ],
                    [
                        'descricao' => '18 acertos',
                        'faixa' => 3,
                        'ganhadores' => 24,
                        'valorPremio' => 3955.14,
                    ],
                    [
                        'descricao' => '17 acertos',
                        'faixa' => 4,
                        'ganhadores' => 286,
                        'valorPremio' => 331.89,
                    ],
                    [
                        'descricao' => '16 acertos',
                        'faixa' => 5,
                        'ganhadores' => 1744,
                        'valorPremio' => 54.42,
                    ],
                    [
                        'descricao' => '15 acertos',
                        'faixa' => 6,
                        'ganhadores' => 8048,
                        'valorPremio' => 11.79,
                    ],
                    [
                        'descricao' => '0 acertos',
                        'faixa' => 7,
                        'ganhadores' => 0,
                        'valorPremio' => 0,
                    ],
                ],
            ]),
        ]);

        $user = User::query()->create([
            'name' => 'Vinicius Fasolin',
            'email' => 'vinicius.fasolin.teste@gmail.com',
            'password' => bcrypt('Senha123'),
            'provider' => AuthProviderEnum::Email,
        ]);

        $numbers = array_map(
            static fn (int $number): string => str_pad((string) $number, 2, '0', STR_PAD_LEFT),
            range(0, 49)
        );

        $mirrorNumbers = array_map(
            static fn (int $number): string => str_pad((string) $number, 2, '0', STR_PAD_LEFT),
            range(50, 99)
        );

        $game = LotteryGame::query()->create([
            'user_id' => $user->id,
            'lottery_type' => LotteryTypeEnum::Lotomania,
            'name' => 'Minha Lotomania com espelho',
            'numbers' => $numbers,
            'mirror_numbers' => $mirrorNumbers,
            'use_mirror' => true,
            'notify_by_email' => false,
            'alert_email' => null,
            'is_active' => true,
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this
            ->withHeader('Authorization', "Bearer {$token}")
            ->postJson("/api/v1/games/{$game->id}/check");

        $response->assertOk()
            ->assertJsonPath('message', 'Jogo conferido com sucesso.')
            ->assertJsonCount(2, 'checks')
            ->assertJsonPath('checks.0.game.id', $game->id)
            ->assertJsonPath('checks.0.result.lottery_type', 'lotomania')
            ->assertJsonPath('checks.0.result.contest_number', 2918)
            ->assertJsonPath('checks.0.hits_count', 11)
            ->assertJsonPath('checks.0.has_prize', false)
            ->assertJsonPath('checks.0.is_mirror', false)
            ->assertJsonPath('checks.1.game.id', $game->id)
            ->assertJsonPath('checks.1.result.lottery_type', 'lotomania')
            ->assertJsonPath('checks.1.result.contest_number', 2918)
            ->assertJsonPath('checks.1.hits_count', 9)
            ->assertJsonPath('checks.1.has_prize', false)
            ->assertJsonPath('checks.1.is_mirror', true);

        $this->assertDatabaseHas('game_checks', [
            'lottery_game_id' => $game->id,
            'contest_number' => 2918,
            'hits_count' => 11,
            'has_prize' => false,
            'is_mirror' => false,
        ]);

        $this->assertDatabaseHas('game_checks', [
            'lottery_game_id' => $game->id,
            'contest_number' => 2918,
            'hits_count' => 9,
            'has_prize' => false,
            'is_mirror' => true,
        ]);

        $this->assertDatabaseHas('lottery_games', [
            'id' => $game->id,
            'last_checked_contest' => 2918,
        ]);
    }

    public function test_user_cannot_check_another_user_game(): void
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
            ->postJson("/api/v1/games/{$game->id}/check");

        $response->assertForbidden();

        $this->assertDatabaseMissing('game_checks', [
            'lottery_game_id' => $game->id,
        ]);
    }

    public function test_unauthenticated_user_cannot_check_game(): void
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
            'numbers' => ['08', '24', '27', '37', '47', '55'],
            'mirror_numbers' => null,
            'use_mirror' => false,
            'notify_by_email' => false,
            'alert_email' => null,
            'is_active' => true,
        ]);

        $response = $this->postJson("/api/v1/games/{$game->id}/check");

        $response->assertUnauthorized();

        $this->assertDatabaseMissing('game_checks', [
            'lottery_game_id' => $game->id,
        ]);
    }
}