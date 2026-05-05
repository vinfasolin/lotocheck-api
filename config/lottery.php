<?php

return [
    'api_base_url' => env('LOTTERY_API_BASE_URL', 'https://loteriascaixa-api.herokuapp.com/api'),
    'http_timeout' => (int) env('LOTTERY_HTTP_TIMEOUT', 20),

    'types' => [
        'megasena' => [
            'label' => 'Mega-Sena',
            'api_slug' => 'megasena',
            'min_numbers' => 6,
            'max_numbers' => 15,
            'min_value' => 1,
            'max_value' => 60,
            'prize_hits' => [4, 5, 6],
            'supports_mirror' => false,
        ],

        'quina' => [
            'label' => 'Quina',
            'api_slug' => 'quina',
            'min_numbers' => 5,
            'max_numbers' => 15,
            'min_value' => 1,
            'max_value' => 80,
            'prize_hits' => [2, 3, 4, 5],
            'supports_mirror' => false,
        ],

        'lotofacil' => [
            'label' => 'Lotofácil',
            'api_slug' => 'lotofacil',
            'min_numbers' => 15,
            'max_numbers' => 20,
            'min_value' => 1,
            'max_value' => 25,
            'prize_hits' => [11, 12, 13, 14, 15],
            'supports_mirror' => false,
        ],

        'lotomania' => [
            'label' => 'Lotomania',
            'api_slug' => 'lotomania',
            'min_numbers' => 50,
            'max_numbers' => 50,
            'min_value' => 0,
            'max_value' => 99,
            'prize_hits' => [0, 15, 16, 17, 18, 19, 20],
            'supports_mirror' => true,
        ],
    ],
];
