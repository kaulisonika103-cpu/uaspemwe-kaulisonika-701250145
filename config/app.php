<?php

return [
    'name' => env('APP_NAME', 'Maison Lavé'),
    'env' => env('APP_ENV', 'production'),
    'debug' => (bool) env('APP_DEBUG', false),
    'url' => env('APP_URL', 'http://localhost'),
    'timezone' => env('APP_TIMEZONE', 'Asia/Jakarta'),
    'locale' => env('APP_LOCALE', 'id'),
    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),
    'faker_locale' => 'id_ID',
    'cipher' => 'AES-256-CBC',
    'key' => env('APP_KEY'),
    'previous_keys' => [...array_filter(explode(',', env('APP_PREVIOUS_KEYS', '')))],
    'maintenance' => ['driver' => 'file'],

    // Info bisnis kustom
    'business' => [
        'phone' => env('BUSINESS_PHONE', '6281234567890'),
        'address' => env('BUSINESS_ADDRESS', 'Jl. Sudirman No. 12, Kota Jambi'),
        'hours' => env('BUSINESS_HOURS', 'Setiap hari, 08.00 - 20.00 WIB'),
    ],
];
