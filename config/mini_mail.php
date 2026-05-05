<?php

return [
    'base_url' => env('MINI_MAIL_BASE_URL'),
    'api_key' => env('MINI_MAIL_API_KEY'),
    'timeout' => (int) env('MINI_MAIL_TIMEOUT', 20),
    'from_name' => env('MINI_MAIL_FROM_NAME', 'LotoCheck'),
];
