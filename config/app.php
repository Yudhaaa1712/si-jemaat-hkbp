<?php

declare(strict_types=1);

return [
    'name'     => 'SI Jemaat HKBP',
    'version'  => '1.0.0',
    'env'      => getenv('APP_ENV') ?: 'development',
    'debug'    => getenv('APP_DEBUG') ?: true,
    'url'      => getenv('APP_URL') ?: 'http://localhost:8000',
    'timezone' => 'Asia/Jakarta',
    
    'pagination' => [
        'per_page' => 10,
    ],
    
    'upload' => [
        'max_size'    => 5 * 1024 * 1024, // 5MB
        'allowed_ext' => ['jpg', 'jpeg', 'png', 'gif', 'pdf'],
    ],
    
    'session' => [
        'name'     => 'si_jemaat_session',
        'lifetime' => 7200, // 2 hours
    ],
];
