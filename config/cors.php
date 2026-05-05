<?php

$frontendOrigins = array_filter(array_map('trim', explode(',', env(
    'FRONTEND_ALLOWED_ORIGINS',
    implode(',', [
        env('FRONTEND_URL', 'http://localhost:5173'),
        env('FRONTEND_PREVIEW_URL', 'http://localhost:4173'),
    ])
))));

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => $frontendOrigins,

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => true,
];