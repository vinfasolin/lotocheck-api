<?php

namespace App\Actions\Results;

use App\Enums\LotteryTypeEnum;
use App\Models\LotteryResult;
use App\Services\External\LoteriasCaixaClient;

class SyncLatestResultAction
{
    public function __construct(private readonly LoteriasCaixaClient $client)
    {
    }

    public function execute(LotteryTypeEnum|string $lotteryType): LotteryResult
    {
        $lotteryType = $lotteryType instanceof LotteryTypeEnum ? $lotteryType : LotteryTypeEnum::from($lotteryType);
        $data = $this->client->latest($lotteryType);

        return LotteryResult::updateOrCreate(
            [
                'lottery_type' => $data->lotteryType,
                'contest_number' => $data->contestNumber,
            ],
            [
                'draw_date' => $data->drawDate,
                'numbers' => $data->numbers,
                'prizes' => $data->prizes,
                'raw_payload' => $data->rawPayload,
                'synced_at' => now(),
            ]
        );
    }
}
