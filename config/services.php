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

        // PBI 11: layanan AI (API kompatibel OpenAI; bisa diganti penyedia lewat .env).
    'ai' => [
        'base_url' => env('AI_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta/openai'),
        'key' => env('AI_API_KEY'),
        'model' => env('AI_MODEL', 'gemini-flash-lite-latest'),
        'timeout' => (int) env('AI_TIMEOUT', 30),
    ],

    // PBI 11: geocoding nama lokasi menjadi koordinat (Nominatim OpenStreetMap).
    'geocoder' => [
        'url' => env('GEOCODER_URL', 'https://nominatim.openstreetmap.org/search'),
        'email' => env('GEOCODER_EMAIL'),
    ],

];
