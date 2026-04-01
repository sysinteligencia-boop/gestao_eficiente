<?php
declare(strict_types=1);

return [
    'session' => [
        'name' => 'HMD_SESSION',
        'cookie_secure' => false,
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'regenerate_on_login' => true,
        'idle_timeout_seconds' => 60 * 60 * 6,
    ],
    'csrf' => [
        'token_key' => '_csrf',
    ],
    'uploads' => [
        'public_base_path' => BASE_PATH . '/public/uploads',
        'max_bytes' => 8 * 1024 * 1024,
        'allowed_mime' => [
            'image/jpeg',
            'image/png',
            'image/webp',
            'application/pdf',
            'text/plain',
        ],
    ],
];

