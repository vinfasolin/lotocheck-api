<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GameCheckResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'game' => new LotteryGameResource($this->whenLoaded('game')),
            'result' => new LotteryResultResource($this->whenLoaded('result')),
            'contest_number' => $this->contest_number,
            'checked_numbers' => $this->checked_numbers,
            'drawn_numbers' => $this->drawn_numbers,
            'hit_numbers' => $this->hit_numbers,
            'hits_count' => $this->hits_count,
            'prize_label' => $this->prize_label,
            'prize_amount' => $this->prize_amount !== null ? (float) $this->prize_amount : null,
            'has_prize' => $this->has_prize,
            'is_mirror' => $this->is_mirror,
            'notified_at' => $this->notified_at?->toISOString(),
            'checked_at' => $this->checked_at?->toISOString(),
        ];
    }
}
