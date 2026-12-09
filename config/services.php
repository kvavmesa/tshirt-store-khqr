<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI', env('APP_URL', 'http://127.0.0.1:8000') . '/auth/google/callback'),
    ],

    'bakong' => [
        'api_url' => env('BAKONG_API_URL', 'https://api-bakong.nbc.gov.kh'),
        'token' => env('BAKONG_TOKEN'),
        'account_id' => env('BAKONG_ACCOUNT_ID'),
        'account_type' => env('BAKONG_ACCOUNT_TYPE', 'individual'),
        'merchant_name' => env('BAKONG_MERCHANT_NAME', 'T-SHIRT ONLINE'),
        'merchant_city' => env('BAKONG_MERCHANT_CITY', 'PHNOM PENH'),
        'merchant_id' => env('BAKONG_MERCHANT_ID'),
        'acquiring_bank' => env('BAKONG_ACQUIRING_BANK'),
        'currency' => env('BAKONG_CURRENCY', 'USD'),
        'exchange_rate' => env('BAKONG_EXCHANGE_RATE', 4100),
        'environment' => env('BAKONG_ENVIRONMENT', 'production'),
    ],

];
