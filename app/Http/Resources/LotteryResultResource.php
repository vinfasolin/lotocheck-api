<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LotteryResultResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'lottery_type' => $this->lottery_type?->value ?? $this->lottery_type,
            'lottery_label' => $this->lottery_type?->label(),
            'contest_number' => $this->contest_number,
            'draw_date' => $this->draw_date?->format('Y-m-d'),
            'numbers' => $this->numbers,
            'prizes' => $this->prizes,
            'synced_at' => $this->synced_at?->toISOString(),
        ];
    }
}
