<?php

use Illuminate\Support\Str;

return [

    'driver' => env('SESSION_DRIVER', 'file'),

    'lifetime' => env('SESSION_LIFETIME', 120),

    'expire_on_close' => false,

    // Mã hóa session data trên server
    'encrypt' => true,

    'files' => storage_path('framework/sessions'),

    'connection' => env('SESSION_CONNECTION'),

    'table' => 'sessions',

    'store' => env('SESSION_STORE'),

    'lottery' => [2, 100],

    'cookie' => env(
        'SESSION_COOKIE',
        Str::slug(env('APP_NAME', 'cms_cdyhn'), '_').'_session'
    ),

    'path' => '/',

    // Domain cookie chỉ gửi cho subdomain này
    'domain' => env('SESSION_DOMAIN'),

    // Chỉ gửi cookie qua HTTPS
    'secure' => env('SESSION_SECURE_COOKIE', true),

    // Không cho JavaScript truy cập cookie
    'http_only' => true,

    // Chống CSRF cross-site
    'same_site' => 'lax',

];
