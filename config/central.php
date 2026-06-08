<?php

return [
    'url' => env('CENTRAL_URL', 'http://127.0.0.1:8000'),
    'client_id' => env('CLIENT_ID'),
    'client_secret' => env('CLIENT_SECRET'),
    'redirect_uri' => env('REDIRECT_URI', env('APP_URL').'/auth/callback'),
    'scopes' => 'openid profile email workspace',
];
