<?php

return [
    /*
    |--------------------------------------------------------------------------
    | WhatsApp Cloud API Access Token
    |--------------------------------------------------------------------------
    |
    | Your access token from the Meta Developer Portal. This is required
    | to authenticate with the WhatsApp Cloud API.
    |
    */
    'access_token' => env('WHATSAPP_ACCESS_TOKEN'),

    /*
    |--------------------------------------------------------------------------
    | Phone Number ID
    |--------------------------------------------------------------------------
    |
    | The ID of the phone number you want to send messages from. You can find
    | this in the Meta Developer Portal under WhatsApp > API Setup.
    |
    */
    'phone_number_id' => env('WHATSAPP_PHONE_NUMBER_ID'),

    /*
    |--------------------------------------------------------------------------
    | Business Account ID
    |--------------------------------------------------------------------------
    |
    | The WhatsApp Business Account ID. Required for template management.
    |
    */
    'business_account_id' => env('WHATSAPP_BUSINESS_ACCOUNT_ID'),

    /*
    |--------------------------------------------------------------------------
    | API Version
    |--------------------------------------------------------------------------
    |
    | The version of the WhatsApp Cloud API to use. Default is v18.0.
    |
    */
    'api_version' => env('WHATSAPP_API_VERSION', 'v18.0'),

    /*
    |--------------------------------------------------------------------------
    | Request Timeout
    |--------------------------------------------------------------------------
    |
    | The timeout in seconds for API requests.
    |
    */
    'timeout' => env('WHATSAPP_TIMEOUT', 30),

    /*
    |--------------------------------------------------------------------------
    | Retry Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for request retries on failure.
    |
    */
    'retry_attempts' => env('WHATSAPP_RETRY_ATTEMPTS', 3),
    'retry_delay' => env('WHATSAPP_RETRY_DELAY', 1000), // milliseconds

    /*
    |--------------------------------------------------------------------------
    | Webhook Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for webhook handling.
    |
    */
    'verify_token' => env('WHATSAPP_VERIFY_TOKEN'),
    'app_secret' => env('WHATSAPP_APP_SECRET'),

    'webhook' => [
        /*
        |----------------------------------------------------------------------
        | Register Webhook Routes
        |----------------------------------------------------------------------
        |
        | Whether to automatically register the webhook routes. If false,
        | you'll need to register them manually.
        |
        */
        'register_routes' => true,

        /*
        |----------------------------------------------------------------------
        | Webhook Route Path
        |----------------------------------------------------------------------
        |
        | The path where the webhook will be registered.
        |
        */
        'path' => env('WHATSAPP_WEBHOOK_PATH', 'webhook/whatsapp'),

        /*
        |----------------------------------------------------------------------
        | Webhook Middleware
        |----------------------------------------------------------------------
        |
        | Middleware to apply to the webhook routes.
        |
        */
        'middleware' => ['api'],

        /*
        |----------------------------------------------------------------------
        | Webhook Handler Class
        |----------------------------------------------------------------------
        |
        | The class that will handle incoming webhook events. This should
        | implement your business logic for handling messages.
        |
        */
        'handler' => null,
    ],
];
