<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LotteryGameResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'lottery_type' => $this->lottery_type?->value ?? $this->lottery_type,
            'lottery_label' => $this->lottery_type?->label(),
            'name' => $this->name,
            'numbers' => $this->numbers,
            'mirror_numbers' => $this->mirror_numbers,
            'use_mirror' => $this->use_mirror,
            'notify_by_email' => $this->notify_by_email,
            'alert_email' => $this->alert_email,
            'is_active' => $this->is_active,
            'last_checked_contest' => $this->last_checked_contest,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
