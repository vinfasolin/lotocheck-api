<?php

namespace App\Actions\Auth;

use App\Enums\AuthProviderEnum;
use App\Models\User;
use Illuminate\Http\Request;

class LoginAsGuestAction
{
    public function execute(string $name, Request $request): User
    {
        $ipHash = hash('sha256', ($request->ip() ?: 'unknown').config('app.key'));

        $user = User::query()->firstOrCreate(
            [
                'provider' => AuthProviderEnum::Guest->value,
                'guest_ip_hash' => $ipHash,
                'name' => $name,
            ],
            [
                'guest_user_agent' => substr((string) $request->userAgent(), 0, 2000),
            ]
        );

        $user->forceFill([
            'guest_user_agent' => substr((string) $request->userAgent(), 0, 2000),
            'last_login_at' => now(),
        ])->save();

        return $user;
    }
}
