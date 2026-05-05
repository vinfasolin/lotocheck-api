<?php

namespace App\Models;

use App\Enums\LotteryTypeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LotteryGame extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'lottery_type',
        'name',
        'numbers',
        'mirror_numbers',
        'use_mirror',
        'notify_by_email',
        'alert_email',
        'is_active',
        'last_checked_contest',
    ];

    protected function casts(): array
    {
        return [
            'lottery_type' => LotteryTypeEnum::class,
            'numbers' => 'array',
            'mirror_numbers' => 'array',
            'use_mirror' => 'boolean',
            'notify_by_email' => 'boolean',
            'is_active' => 'boolean',
            'last_checked_contest' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function checks(): HasMany
    {
        return $this->hasMany(GameCheck::class);
    }
}
