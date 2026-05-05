<?php

namespace App\Models;

use App\Enums\LotteryTypeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LotteryResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'lottery_type',
        'contest_number',
        'draw_date',
        'numbers',
        'prizes',
        'raw_payload',
        'synced_at',
    ];

    protected function casts(): array
    {
        return [
            'lottery_type' => LotteryTypeEnum::class,
            'contest_number' => 'integer',
            'draw_date' => 'date',
            'numbers' => 'array',
            'prizes' => 'array',
            'raw_payload' => 'array',
            'synced_at' => 'datetime',
        ];
    }

    public function checks(): HasMany
    {
        return $this->hasMany(GameCheck::class);
    }
}
