<?php

namespace App\Models;

use App\Enums\NotificationStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmailNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'game_check_id',
        'user_id',
        'to_email',
        'subject',
        'status',
        'provider_response',
        'error_message',
        'sent_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => NotificationStatusEnum::class,
            'provider_response' => 'array',
            'sent_at' => 'datetime',
        ];
    }

    public function gameCheck(): BelongsTo
    {
        return $this->belongsTo(GameCheck::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
