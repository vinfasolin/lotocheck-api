<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class GameCheck extends Model
{
    use HasFactory;

    protected $fillable = [
        'lottery_game_id',
        'lottery_result_id',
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
    ];

    protected function casts(): array
    {
        return [
            'checked_numbers' => 'array',
            'drawn_numbers' => 'array',
            'hit_numbers' => 'array',
            'hits_count' => 'integer',
            'prize_amount' => 'decimal:2',
            'has_prize' => 'boolean',
            'is_mirror' => 'boolean',
            'notified_at' => 'datetime',
            'checked_at' => 'datetime',
        ];
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(LotteryGame::class, 'lottery_game_id');
    }

    public function result(): BelongsTo
    {
        return $this->belongsTo(LotteryResult::class, 'lottery_result_id');
    }

    public function emailNotification(): HasOne
    {
        return $this->hasOne(EmailNotification::class);
    }
}
