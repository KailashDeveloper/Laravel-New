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

    /*
    |--------------------------------------------------------------------------
    | Algolia Search Service
    |--------------------------------------------------------------------------
    |
    | Configuration for Algolia search functionality used in the header
    | search component. Add your Algolia credentials to your .env file.
    |
    */

    'algolia' => [
        'app_id' => env('ALGOLIA_APP_ID', 'FXSXNRVX5F'),
        'search_key' => env('ALGOLIA_SEARCH_KEY', 'c18c80e7fb9364918a5920b408c78a30'),
        'admin_key' => env('ALGOLIA_ADMIN_KEY'),
        'index_name' => env('ALGOLIA_INDEX_NAME', 'www_conferencealert_com_fxsxnrvx5f_pages'),
    ],

    /*
    |--------------------------------------------------------------------------
    | reCAPTCHA Service
    |--------------------------------------------------------------------------
    |
    | Configuration for Google reCAPTCHA v3 service used for form protection
    |
    */

    'recaptcha' => [
        'site_key' => env('RECAPTCHA_SITE_KEY', '6LfvWroqAAAAAPFIS6_g8LhD_BU7pNBLyu9G-B3m'),
        'secret_key' => env('RECAPTCHA_SECRET_KEY', '6LfvWroqAAAAAPVVVnaJLxvqSmLKHHNiL0zLRrbB'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Google OAuth Configuration
    |--------------------------------------------------------------------------
    */

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect_uri' => env('GOOGLE_REDIRECT_URI'),
    ],

];
