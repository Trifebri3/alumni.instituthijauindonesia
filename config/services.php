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

    'master' => [
        'api_url' => rtrim(env('MASTER_API_URL', 'https://program.instituthijauindonesia.or.id/api'), '/'),
        'web_url' => rtrim(env('MASTER_WEB_URL', preg_replace('#/api/?$#', '', env('MASTER_API_URL', 'https://program.instituthijauindonesia.or.id'))), '/'),
        'api_key' => env('LMS_API_KEY'),
        'alumni_client_key' => env('ALUMNI_CLIENT_KEY'),
    ],

    'lms' => [
        'url' => rtrim(env('LMS_URL', 'https://e-learning.instituthijauindonesia.or.id'), '/'),
    ],

    'forum' => [
        'url' => rtrim(env('FORUM_URL', 'https://forum.instituthijauindonesia.or.id'), '/'),
    ],

    'care' => [
        'url' => rtrim(env('CARE_URL', 'https://care.instituthijauindonesia.or.id'), '/'),
        'client_key' => env('CARE_CLIENT_KEY', 'ihi-care-integration-key'),
    ],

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

];
