<?php

return [

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'google_drive' => [
        'enabled'          => env('GOOGLE_DRIVE_ENABLED', false),
        'credentials_path' => env('GOOGLE_DRIVE_CREDENTIALS_PATH', 'storage/app/google-credentials.json'),
        'oauth_token_path' => env('GOOGLE_DRIVE_OAUTH_TOKEN_PATH', 'storage/app/google-oauth-token.json'),
        'client_id'        => env('GOOGLE_DRIVE_CLIENT_ID'),
        'client_secret'    => env('GOOGLE_DRIVE_CLIENT_SECRET'),
        'redirect_uri'     => env('GOOGLE_DRIVE_REDIRECT_URI', env('APP_URL', 'http://127.0.0.1:8000') . '/google-drive/callback'),
        'root_folder_id'   => env('GOOGLE_DRIVE_ROOT_FOLDER_ID'),
    ],

];
