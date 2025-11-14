<?php
return [
    'oauth2' => [
        'client_id' => env('TRACKTIK_CLIENT_ID'),
        'client_secret' => env('TRACKTIK_CLIENT_SECRET'),
        'token_url' => env('TRACKTIK_TOKEN_URL'),
        'scope' => env('TRACKTIK_SCOPE', 'employees:read employees:write'),
    ],
    'api' => [
        'base_url' => env('TRACKTIK_BASE_URL', 'https://cnvc2vp9q8.execute-api.us-east-2.amazonaws.com/prod/v1'),
    ],
    'token_cache_seconds' => env('TRACKTIK_TOKEN_TTL', 3600),
];
