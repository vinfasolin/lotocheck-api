<?php

namespace Tests\Feature\Commands;

use App\Models\LotteryResult;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SyncLotteryResultsCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_syncs_latest_results_for_all_configured_lotteries(): void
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

            '*quina/latest' => Http::response([
                'loteria' => 'quina',
                'concurso' => 7015,
                'data' => '03/05/2026',
                'dezenas' => ['01', '20', '37', '48', '79'],
                'premiacoes' => [
                    [
                        'descricao' => '5 acertos',
                        'faixa' => 1,
                        'ganhadores' => 0,
                        'valorPremio' => 0,
                    ],
                ],
            ]),

            '*lotofacil/latest' => Http::response([
                'loteria' => 'lotofacil',
                'concurso' => 3675,
                'data' => '03/05/2026',
                'dezenas' => [
                    '01', '02', '03', '04', '05',
                    '06', '07', '08', '09', '10',
                    '11', '12', '13', '14', '15',
                ],
                'premiacoes' => [
                    [
                        'descricao' => '15 acertos',
                        'faixa' => 1,
                        'ganhadores' => 1,
                        'valorPremio' => 1500000,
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
                        'descricao' => '0 acertos',
                        'faixa' => 7,
                        'ganhadores' => 0,
                        'valorPremio' => 0,
                    ],
                ],
            ]),
        ]);

        $this->artisan('lottery:sync-latest')
            ->expectsOutput('Syncing Mega-Sena...')
            ->expectsOutput('Mega-Sena concurso 3003 sincronizado.')
            ->expectsOutput('Syncing Quina...')
            ->expectsOutput('Quina concurso 7015 sincronizado.')
            ->expectsOutput('Syncing Lotofácil...')
            ->expectsOutput('Lotofácil concurso 3675 sincronizado.')
            ->expectsOutput('Syncing Lotomania...')
            ->expectsOutput('Lotomania concurso 2918 sincronizado.')
            ->assertExitCode(0);

        $this->assertDatabaseCount('lottery_results', 4);

        $this->assertLotteryResultExists('megasena', 3003, '2026-05-02');
        $this->assertLotteryResultExists('quina', 7015, '2026-05-03');
        $this->assertLotteryResultExists('lotofacil', 3675, '2026-05-03');
        $this->assertLotteryResultExists('lotomania', 2918, '2026-04-29');

        Http::assertSentCount(4);
    }

    public function test_command_updates_existing_results_without_duplicating(): void
    {
        LotteryResult::query()->create([
            'lottery_type' => 'megasena',
            'contest_number' => 3003,
            'draw_date' => '2026-05-01',
            'numbers' => ['01', '02', '03', '04', '05', '06'],
            'prizes' => [],
            'raw_payload' => [],
            'synced_at' => now()->subDay(),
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

            '*quina/latest' => Http::response([
                'loteria' => 'quina',
                'concurso' => 7015,
                'data' => '03/05/2026',
                'dezenas' => ['01', '20', '37', '48', '79'],
                'premiacoes' => [],
            ]),

            '*lotofacil/latest' => Http::response([
                'loteria' => 'lotofacil',
                'concurso' => 3675,
                'data' => '03/05/2026',
                'dezenas' => [
                    '01', '02', '03', '04', '05',
                    '06', '07', '08', '09', '10',
                    '11', '12', '13', '14', '15',
                ],
                'premiacoes' => [],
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
                'premiacoes' => [],
            ]),
        ]);

        $this->artisan('lottery:sync-latest')
            ->assertExitCode(0);

        $this->assertDatabaseCount('lottery_results', 4);

        $this->assertTrue(
            LotteryResult::query()
                ->where('lottery_type', 'megasena')
                ->where('contest_number', 3003)
                ->whereDate('draw_date', '2026-05-02')
                ->whereJsonContains('numbers', '08')
                ->exists()
        );
    }

    private function assertLotteryResultExists(string $lotteryType, int $contestNumber, string $drawDate): void
    {
        $this->assertTrue(
            LotteryResult::query()
                ->where('lottery_type', $lotteryType)
                ->where('contest_number', $contestNumber)
                ->whereDate('draw_date', $drawDate)
                ->exists(),
            "Resultado {$lotteryType} concurso {$contestNumber} não encontrado no banco."
        );
    }
}