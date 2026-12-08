<?php

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie', '*'], // Allow all paths

    'allowed_methods' => ['*'], // Allow all HTTP methods

    // Comma-separated, e.g. CORS_ALLOWED_ORIGINS=https://example.org,http://localhost:5173
    'allowed_origins' => explode(',', (string) env('CORS_ALLOWED_ORIGINS', implode(',', [
        'https://samdigitalphotography.com',
        'http://samdigitalphotography.com',
        'https://admin.samdigitalphotography.com',
        'http://admin.samdigitalphotography.com',
    ]))),

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => true, // Important for authenticated requests
];
