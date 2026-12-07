<?php

return [
    'default' => env('PAYMENT_DEFAULT_PROVIDER', 'manual'),

    'currency' => env('PAYMENT_CURRENCY', 'TZS'),

    'providers' => [
        'manual' => [
            'enabled' => true,
        ],

        'azampay' => [
            'enabled' => env('AZAMPAY_ENABLED', false),
            'base_url' => env('AZAMPAY_BASE_URL', 'https://authenticator.azampay.co.tz'),
            'client_id' => env('AZAMPAY_CLIENT_ID'),
            'client_secret' => env('AZAMPAY_CLIENT_SECRET'),
            'app_name' => env('AZAMPAY_APP_NAME', 'GREEN BREATH'),
            'provider' => env('AZAMPAY_PROVIDER', 'Mpesa'),
            'webhook_secret' => env('AZAMPAY_WEBHOOK_SECRET'),
        ],

        'clickpesa' => [
            'enabled' => env('CLICKPESA_ENABLED', false),
            'base_url' => env('CLICKPESA_BASE_URL', 'https://api.clickpesa.com'),
            'client_id' => env('CLICKPESA_CLIENT_ID'),
            'client_secret' => env('CLICKPESA_CLIENT_SECRET'),
            'webhook_secret' => env('CLICKPESA_WEBHOOK_SECRET'),
        ],
    ],
];
