<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI', '/auth/google/callback'),
    ],

    'mayar' => [
        'api_key' => env('MAYAR_API_KEY'),
        'key' => env('MAYAR_API_KEY'),
        'token' => env('MAYAR_API_TOKEN', env('MAYAR_API_KEY')),
        'secret_key' => env('MAYAR_SECRET_KEY', env('MAYAR_API_KEY')),
        'webhook_token' => env('MAYAR_WEBHOOK_TOKEN', env('MAYAR_SECRET_KEY', env('MAYAR_API_KEY'))),
        'is_production' => (bool) env('MAYAR_IS_PRODUCTION', false),
        'base_url' => env('MAYAR_BASE_URL', 'https://api.mayar.id/hl/v2'),
        'redirect_url' => env('MAYAR_REDIRECT_URL'),
        'snap_url' => env('MAYAR_BASE_URL', 'https://api.mayar.id/hl/v2'),
    ],

    'midtrans' => [
        'merchant_id' => env('MIDTRANS_MERCHANT_ID'),
        'client_key' => env('MIDTRANS_CLIENT_KEY'),
        'server_key' => env('MIDTRANS_SERVER_KEY'),
        'is_production' => (bool) env('MIDTRANS_IS_PRODUCTION', false),
        'snap_url' => env('MIDTRANS_SNAP_URL', 'https://app.sandbox.midtrans.com/snap/snap.js'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
