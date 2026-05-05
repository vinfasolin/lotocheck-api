<?php

namespace Tests\Feature\Checks;

use App\Enums\AuthProviderEnum;
use App\Enums\LotteryTypeEnum;
use App\Models\LotteryGame;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CheckMyGamesTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_check_all_own_active_games(): void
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

            '*' => Http::response([], 200),
        ]);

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

        $megaGame = LotteryGame::query()->create([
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

        $lotomaniaNumbers = array_map(
            static fn (int $number): string => str_pad((string) $number, 2, '0', STR_PAD_LEFT),
            range(0, 49)
        );

        $lotomaniaMirrorNumbers = array_map(
            static fn (int $number): string => str_pad((string) $number, 2, '0', STR_PAD_LEFT),
            range(50, 99)
        );

        $lotomaniaGame = LotteryGame::query()->create([
            'user_id' => $user->id,
            'lottery_type' => LotteryTypeEnum::Lotomania,
            'name' => 'Minha Lotomania com espelho',
            'numbers' => $lotomaniaNumbers,
            'mirror_numbers' => $lotomaniaMirrorNumbers,
            'use_mirror' => true,
            'notify_by_email' => false,
            'alert_email' => null,
            'is_active' => true,
        ]);

        $inactiveGame = LotteryGame::query()->create([
            'user_id' => $user->id,
            'lottery_type' => LotteryTypeEnum::MegaSena,
            'name' => 'Minha Mega inativa',
            'numbers' => ['01', '02', '03', '04', '05', '06'],
            'mirror_numbers' => null,
            'use_mirror' => false,
            'notify_by_email' => false,
            'alert_email' => null,
            'is_active' => false,
        ]);

        $otherUserGame = LotteryGame::query()->create([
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
            ->postJson('/api/v1/checks/my-games');

        $response->assertOk()
            ->assertJsonPath('message', 'Jogos conferidos com sucesso.')
            ->assertJsonCount(3, 'checks')
            ->assertJsonStructure([
                'message',
                'checks' => [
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
            ]);

        $checks = collect($response->json('checks'));

        $megaCheck = $checks->first(
            fn (array $check): bool => $check['game']['id'] === $megaGame->id
                && $check['is_mirror'] === false
        );

        $lotomaniaMainCheck = $checks->first(
            fn (array $check): bool => $check['game']['id'] === $lotomaniaGame->id
                && $check['is_mirror'] === false
        );

        $lotomaniaMirrorCheck = $checks->first(
            fn (array $check): bool => $check['game']['id'] === $lotomaniaGame->id
                && $check['is_mirror'] === true
        );

        $this->assertNotNull($megaCheck);
        $this->assertSame(3003, $megaCheck['contest_number']);
        $this->assertSame(6, $megaCheck['hits_count']);
        $this->assertTrue($megaCheck['has_prize']);
        $this->assertSame('6 acertos', $megaCheck['prize_label']);

        $this->assertNotNull($lotomaniaMainCheck);
        $this->assertSame(2918, $lotomaniaMainCheck['contest_number']);
        $this->assertSame(11, $lotomaniaMainCheck['hits_count']);
        $this->assertFalse($lotomaniaMainCheck['has_prize']);

        $this->assertNotNull($lotomaniaMirrorCheck);
        $this->assertSame(2918, $lotomaniaMirrorCheck['contest_number']);
        $this->assertSame(9, $lotomaniaMirrorCheck['hits_count']);
        $this->assertFalse($lotomaniaMirrorCheck['has_prize']);

        $this->assertDatabaseHas('game_checks', [
            'lottery_game_id' => $megaGame->id,
            'contest_number' => 3003,
            'hits_count' => 6,
            'has_prize' => true,
            'is_mirror' => false,
        ]);

        $this->assertDatabaseHas('game_checks', [
            'lottery_game_id' => $lotomaniaGame->id,
            'contest_number' => 2918,
            'hits_count' => 11,
            'has_prize' => false,
            'is_mirror' => false,
        ]);

        $this->assertDatabaseHas('game_checks', [
            'lottery_game_id' => $lotomaniaGame->id,
            'contest_number' => 2918,
            'hits_count' => 9,
            'has_prize' => false,
            'is_mirror' => true,
        ]);

        $this->assertDatabaseMissing('game_checks', [
            'lottery_game_id' => $inactiveGame->id,
        ]);

        $this->assertDatabaseMissing('game_checks', [
            'lottery_game_id' => $otherUserGame->id,
        ]);

        $this->assertDatabaseHas('lottery_games', [
            'id' => $megaGame->id,
            'last_checked_contest' => 3003,
        ]);

        $this->assertDatabaseHas('lottery_games', [
            'id' => $lotomaniaGame->id,
            'last_checked_contest' => 2918,
        ]);
    }

    public function test_user_with_no_active_games_receives_empty_checks_list(): void
    {
        $user = User::query()->create([
            'name' => 'Vinicius Fasolin',
            'email' => 'vinicius.fasolin.teste@gmail.com',
            'password' => bcrypt('Senha123'),
            'provider' => AuthProviderEnum::Email,
        ]);

        LotteryGame::query()->create([
            'user_id' => $user->id,
            'lottery_type' => LotteryTypeEnum::MegaSena,
            'name' => 'Minha Mega inativa',
            'numbers' => ['01', '02', '03', '04', '05', '06'],
            'mirror_numbers' => null,
            'use_mirror' => false,
            'notify_by_email' => false,
            'alert_email' => null,
            'is_active' => false,
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this
            ->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/v1/checks/my-games');

        $response->assertOk()
            ->assertJsonPath('message', 'Jogos conferidos com sucesso.')
            ->assertJsonCount(0, 'checks');

        $this->assertDatabaseCount('game_checks', 0);
    }

    public function test_unauthenticated_user_cannot_check_my_games(): void
    {
        $response = $this->postJson('/api/v1/checks/my-games');

        $response->assertUnauthorized();
    }
}