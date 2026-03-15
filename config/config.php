<?php

return [
    // Database settings
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'dbname' => 'form_builder',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],

    // JWT settings
    'jwt' => [
        'secret' => 'change-this-to-a-secure-random-string',
        'algo' => 'HS256',
        'expires_in' => 3600, // 1 hour
    ],

    // General settings
    'base_url' => 'http://localhost:8000',
];
