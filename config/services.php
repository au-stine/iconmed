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

    'nvidia' => [
        'key' => env('NVIDIA_API_KEY'),
    ],

    /*
    |----------------------------------------------------------------------
    | Safaricom Daraja (M-Pesa STK Push)
    |----------------------------------------------------------------------
    |
    | Defaults target the SANDBOX. 174379 is Safaricom's public test
    | shortcode and the passkey below is their published sandbox passkey —
    | neither is a secret, and neither moves real money.
    |
    | For production set MPESA_ENV=production and supply your own shortcode,
    | passkey, consumer key and secret via .env. Never commit those.
    |
    | Without a consumer key/secret configured the integration is inert:
    | MpesaService::isConfigured() returns false and checkout falls back to
    | treating M-Pesa as a manual payment method.
    |
    */
    'mpesa' => [
        'env'             => env('MPESA_ENV', 'sandbox'),
        'consumer_key'    => env('MPESA_CONSUMER_KEY'),
        'consumer_secret' => env('MPESA_CONSUMER_SECRET'),
        'shortcode'       => env('MPESA_SHORTCODE', '174379'),
        'passkey'         => env('MPESA_PASSKEY', 'bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919'),

        // Safaricom must reach this over public HTTPS. Left unset while
        // developing locally; the status poll covers that case.
        'callback_url'    => env('MPESA_CALLBACK_URL'),

        'timeout'         => (int) env('MPESA_TIMEOUT', 30),
    ],
];
