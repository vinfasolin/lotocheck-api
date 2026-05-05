<?php

namespace Tests\Feature\Notifications;

use App\Enums\AuthProviderEnum;
use App\Enums\LotteryTypeEnum;
use App\Models\EmailNotification;
use App\Models\LotteryGame;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PrizeNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_prize_notification_email_is_sent_when_game_has_prize(): void
    {
        config([
            'mini_mail.base_url' => 'https://mail.test',
            'mini_mail.api_key' => 'test-api-key',
            'mini_mail.from_name' => 'LotoCheck',
            'mini_mail.timeout' => 20,
        ]);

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

            'https://mail.test/send' => Http::response([
                'ok' => true,
                'message' => 'E-mail enviado com sucesso.',
            ], 200),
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
            'name' => 'Minha Mega premiada',
            'numbers' => ['08', '24', '27', '37', '47', '55'],
            'mirror_numbers' => null,
            'use_mirror' => false,
            'notify_by_email' => true,
            'alert_email' => 'vinicius.fasolin.teste@gmail.com',
            'is_active' => true,
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this
            ->withHeader('Authorization', "Bearer {$token}")
            ->postJson("/api/v1/games/{$game->id}/check");

        $response->assertOk()
            ->assertJsonPath('message', 'Jogo conferido com sucesso.')
            ->assertJsonCount(1, 'checks')
            ->assertJsonPath('checks.0.has_prize', true)
            ->assertJsonPath('checks.0.prize_label', '6 acertos')
            ->assertJsonPath('checks.0.notified_at', fn ($value): bool => ! empty($value));

        Http::assertSent(function ($request): bool {
            $payload = $request->data();

            return str_contains($request->url(), 'https://mail.test/send')
                && $request->method() === 'POST'
                && ($payload['to'] ?? null) === 'vinicius.fasolin.teste@gmail.com'
                && ! empty($payload['subject'] ?? null)
                && ! empty($payload['html'] ?? null);
        });

        $this->assertDatabaseHas('game_checks', [
            'lottery_game_id' => $game->id,
            'contest_number' => 3003,
            'hits_count' => 6,
            'has_prize' => true,
            'is_mirror' => false,
        ]);

        $this->assertDatabaseHas('email_notifications', [
            'user_id' => $user->id,
            'to_email' => 'vinicius.fasolin.teste@gmail.com',
            'status' => 'sent',
        ]);

        $notification = EmailNotification::query()->first();

        $this->assertNotNull($notification);
        $this->assertNotNull($notification->game_check_id);
        $this->assertNotNull($notification->sent_at);
    }

    public function test_prize_notification_is_not_sent_when_email_notification_is_disabled(): void
    {
        config([
            'mini_mail.base_url' => 'https://mail.test',
            'mini_mail.api_key' => 'test-api-key',
            'mini_mail.from_name' => 'LotoCheck',
            'mini_mail.timeout' => 20,
        ]);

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
                ],
            ]),

            'https://mail.test/send' => Http::response([
                'ok' => true,
            ], 200),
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
            'name' => 'Minha Mega premiada sem aviso',
            'numbers' => ['08', '24', '27', '37', '47', '55'],
            'mirror_numbers' => null,
            'use_mirror' => false,
            'notify_by_email' => false,
            'alert_email' => 'vinicius.fasolin.teste@gmail.com',
            'is_active' => true,
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this
            ->withHeader('Authorization', "Bearer {$token}")
            ->postJson("/api/v1/games/{$game->id}/check");

        $response->assertOk()
            ->assertJsonPath('checks.0.has_prize', true)
            ->assertJsonPath('checks.0.notified_at', null);

        Http::assertNotSent(function ($request): bool {
            return str_contains($request->url(), 'https://mail.test/send');
        });

        $this->assertDatabaseCount('email_notifications', 0);
    }

    public function test_prize_notification_is_not_sent_when_game_has_no_prize(): void
    {
        config([
            'mini_mail.base_url' => 'https://mail.test',
            'mini_mail.api_key' => 'test-api-key',
            'mini_mail.from_name' => 'LotoCheck',
            'mini_mail.timeout' => 20,
        ]);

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

            'https://mail.test/send' => Http::response([
                'ok' => true,
            ], 200),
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
            'name' => 'Minha Mega sem prêmio',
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
            ->postJson("/api/v1/games/{$game->id}/check");

        $response->assertOk()
            ->assertJsonPath('checks.0.has_prize', false)
            ->assertJsonPath('checks.0.notified_at', null);

        Http::assertNotSent(function ($request): bool {
            return str_contains($request->url(), 'https://mail.test/send');
        });

        $this->assertDatabaseCount('email_notifications', 0);
    }

    public function test_failed_prize_notification_is_registered_as_failed(): void
    {
        config([
            'mini_mail.base_url' => 'https://mail.test',
            'mini_mail.api_key' => 'test-api-key',
            'mini_mail.from_name' => 'LotoCheck',
            'mini_mail.timeout' => 20,
        ]);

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
                ],
            ]),

            'https://mail.test/send' => Http::response([
                'ok' => false,
                'message' => 'Falha simulada no envio.',
            ], 500),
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
            'name' => 'Minha Mega premiada com falha de e-mail',
            'numbers' => ['08', '24', '27', '37', '47', '55'],
            'mirror_numbers' => null,
            'use_mirror' => false,
            'notify_by_email' => true,
            'alert_email' => 'vinicius.fasolin.teste@gmail.com',
            'is_active' => true,
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this
            ->withHeader('Authorization', "Bearer {$token}")
            ->postJson("/api/v1/games/{$game->id}/check");

        $response->assertOk()
            ->assertJsonPath('checks.0.has_prize', true);

        Http::assertSent(function ($request): bool {
            return str_contains($request->url(), 'https://mail.test/send');
        });

        $this->assertDatabaseHas('email_notifications', [
            'user_id' => $user->id,
            'to_email' => 'vinicius.fasolin.teste@gmail.com',
            'status' => 'failed',
        ]);
    }
}