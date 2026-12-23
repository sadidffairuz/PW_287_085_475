<?php

return [
    /*
    |--------------------------------------------------------------------------
    | JWT Secret Key
    |--------------------------------------------------------------------------
    | Kunci rahasia untuk menandatangani token JWT (HS256).
    | Anda dapat mengaturnya melalui JWT_SECRET di file .env.
    */
    'secret' => env('JWT_SECRET', env('APP_KEY')),

    /*
    |--------------------------------------------------------------------------
    | JWT Time To Live (Detik)
    |--------------------------------------------------------------------------
    | Masa berlaku access token (default: 3600 detik / 1 jam).
    */
    'ttl' => (int) env('JWT_TTL', 3600),
];
