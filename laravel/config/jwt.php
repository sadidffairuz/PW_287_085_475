<?php
return [
    'secret' => env('JWT_SECRET', 'change-this-secret'),
    'ttl' => (int) env('JWT_TTL', 120),
];
