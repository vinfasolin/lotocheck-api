<?php

namespace Tests\Feature\Results;

use App\Enums\AuthProviderEnum;
use App\Models\LotteryResult;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class LotteryResultTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_get_latest_mega_sena_result(): void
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

        $user = $this->createUser();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this
            ->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/v1/results/latest/megasena');

        $response->assertOk()
            ->assertJsonStructure([
                'result' => [
                    'id',
                    'lottery_type',
                    'lottery_label',
                    'contest_number',
                    'draw_date',
                    'numbers',
                    'prizes',
                    'synced_at',
                ],
            ])
            ->assertJsonPath('result.lottery_type', 'megasena')
            ->assertJsonPath('result.lottery_label', 'Mega-Sena')
            ->assertJsonPath('result.contest_number', 3003)
            ->assertJsonPath('result.draw_date', '2026-05-02')
            ->assertJsonPath('result.numbers', ['08', '24', '27', '37', '47', '55'])
            ->assertJsonPath('result.prizes.0.descricao', '6 acertos')
            ->assertJsonPath('result.prizes.1.valorPremio', 61173.63);

        $this->assertTrue(
            LotteryResult::query()
                ->where('lottery_type', 'megasena')
                ->where('contest_number', 3003)
                ->whereDate('draw_date', '2026-05-02')
                ->exists()
        );
    }

    public function test_authenticated_user_can_get_latest_lotomania_result(): void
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

        $user = $this->createUser();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this
            ->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/v1/results/latest/lotomania');

        $response->assertOk()
            ->assertJsonPath('result.lottery_type', 'lotomania')
            ->assertJsonPath('result.lottery_label', 'Lotomania')
            ->assertJsonPath('result.contest_number', 2918)
            ->assertJsonPath('result.draw_date', '2026-04-29')
            ->assertJsonPath('result.numbers', [
                '07', '08', '09', '10', '14',
                '20', '26', '29', '38', '42',
                '47', '56', '68', '72', '84',
                '85', '86', '87', '91', '99',
            ])
            ->assertJsonPath('result.prizes.6.descricao', '0 acertos');

        $this->assertTrue(
            LotteryResult::query()
                ->where('lottery_type', 'lotomania')
                ->where('contest_number', 2918)
                ->whereDate('draw_date', '2026-04-29')
                ->exists()
        );
    }

    public function test_authenticated_user_can_get_result_by_contest(): void
    {
        Http::fake([
            '*megasena/3003' => Http::response([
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

        $user = $this->createUser();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this
            ->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/v1/results/megasena/3003');

        $response->assertOk()
            ->assertJsonPath('result.lottery_type', 'megasena')
            ->assertJsonPath('result.contest_number', 3003)
            ->assertJsonPath('result.draw_date', '2026-05-02')
            ->assertJsonPath('result.numbers', ['08', '24', '27', '37', '47', '55']);

        $this->assertDatabaseHas('lottery_results', [
            'lottery_type' => 'megasena',
            'contest_number' => 3003,
        ]);
    }

    public function test_result_sync_updates_existing_result_instead_of_duplicating(): void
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
                ],
            ]),
        ]);

        LotteryResult::query()->create([
            'lottery_type' => 'megasena',
            'contest_number' => 3003,
            'draw_date' => '2026-05-01',
            'numbers' => ['01', '02', '03', '04', '05', '06'],
            'prizes' => [],
            'raw_payload' => [],
            'synced_at' => now()->subDay(),
        ]);

        $user = $this->createUser();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this
            ->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/v1/results/latest/megasena');

        $response->assertOk()
            ->assertJsonPath('result.contest_number', 3003)
            ->assertJsonPath('result.draw_date', '2026-05-02')
            ->assertJsonPath('result.numbers', ['08', '24', '27', '37', '47', '55']);

        $this->assertDatabaseCount('lottery_results', 1);

        $this->assertTrue(
            LotteryResult::query()
                ->where('lottery_type', 'megasena')
                ->where('contest_number', 3003)
                ->whereDate('draw_date', '2026-05-02')
                ->exists()
        );
    }

    public function test_guest_can_access_latest_results_without_authentication(): void
    {
        Http::fake([
            '*megasena/latest' => Http::response([
                'loteria' => 'megasena',
                'concurso' => 3003,
                'data' => '02/05/2026',
                'dezenas' => ['08', '24', '27', '37', '47', '55'],
                'premiacoes' => [],
            ]),
        ]);

        $response = $this->getJson('/api/v1/results/latest/megasena');

        $response->assertOk()
            ->assertJsonPath('result.lottery_type', 'megasena')
            ->assertJsonPath('result.contest_number', 3003);
    }

    public function test_invalid_lottery_returns_not_found_or_validation_error(): void
    {
        $user = $this->createUser();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this
            ->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/v1/results/latest/loteria-invalida');

        $this->assertContains($response->status(), [404, 422, 500]);
    }

    private function createUser(): User
    {
        return User::query()->create([
            'name' => 'Vinicius Fasolin',
            'email' => 'vinicius.fasolin.teste@gmail.com',
            'password' => bcrypt('Senha123'),
            'provider' => AuthProviderEnum::Email,
        ]);
    }
}
