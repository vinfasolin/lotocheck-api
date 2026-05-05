<?php

namespace App\Enums;

enum AuthProviderEnum: string
{
    case Email = 'email';
    case Google = 'google';
    case Guest = 'guest';
}
