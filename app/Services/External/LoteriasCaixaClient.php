<?php

namespace App\Services\External;

use App\DTOs\LotteryResultData;
use App\Enums\LotteryTypeEnum;
use App\Support\NumberNormalizer;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class LoteriasCaixaClient
{
    public function latest(LotteryTypeEnum $lottery): LotteryResultData
    {
        return $this->fetch($lottery, 'latest');
    }

    public function byContest(LotteryTypeEnum $lottery, int $contest): LotteryResultData
    {
        return $this->fetch($lottery, (string) $contest);
    }

    private function fetch(LotteryTypeEnum $lottery, string $path): LotteryResultData
    {
        $response = Http::baseUrl((string) config('lottery.api_base_url'))
            ->acceptJson()
            ->timeout((int) config('lottery.http_timeout', 20))
            ->get('/'.$lottery->apiSlug().'/'.$path);

        if (! $response->successful()) {
            throw new RuntimeException("Falha ao consultar resultado da loteria {$lottery->value}.");
        }

        $payload = $response->json();

        if (! is_array($payload)) {
            throw new RuntimeException('A API de loterias retornou um payload inválido.');
        }

        return $this->mapPayload($lottery, $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function mapPayload(LotteryTypeEnum $lottery, array $payload): LotteryResultData
    {
        $contest = (int) ($payload['concurso'] ?? 0);

        if ($contest <= 0) {
            throw new RuntimeException('Resultado sem número de concurso.');
        }

        $numbers = $payload['dezenas'] ?? $payload['dezenasOrdemSorteio'] ?? [];

        if (! is_array($numbers)) {
            $numbers = [];
        }

        $drawDate = null;
        if (! empty($payload['data'])) {
            try {
                $drawDate = Carbon::createFromFormat('d/m/Y', (string) $payload['data']);
            } catch (\Throwable) {
                $drawDate = null;
            }
        }

        return new LotteryResultData(
            lotteryType: $lottery->value,
            contestNumber: $contest,
            drawDate: $drawDate,
            numbers: NumberNormalizer::normalizeList($numbers),
            prizes: is_array($payload['premiacoes'] ?? null) ? $payload['premiacoes'] : [],
            rawPayload: $payload,
        );
    }
}
