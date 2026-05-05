<?php

namespace App\Models;

use App\Enums\AuthProviderEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'provider',
        'provider_id',
        'avatar_url',
        'guest_ip_hash',
        'guest_user_agent',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'guest_ip_hash',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'provider' => AuthProviderEnum::class,
            'last_login_at' => 'datetime',
        ];
    }

    public function lotteryGames(): HasMany
    {
        return $this->hasMany(LotteryGame::class);
    }

    public function emailNotifications(): HasMany
    {
        return $this->hasMany(EmailNotification::class);
    }
}
