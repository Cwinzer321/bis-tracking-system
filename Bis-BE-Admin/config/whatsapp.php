<?php

return [
    /*
    |--------------------------------------------------------------------------
    | WhatsApp Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for WhatsApp Business API integration
    |
    */

    'api_url' => env('WHATSAPP_API_URL', 'https://graph.facebook.com/v17.0'),
    'api_token' => env('WHATSAPP_API_TOKEN'),
    'phone_number_id' => env('WHATSAPP_PHONE_NUMBER_ID'),
    'webhook_verify_token' => env('WHATSAPP_WEBHOOK_VERIFY_TOKEN'),

    /*
    |--------------------------------------------------------------------------
    | Message Templates
    |--------------------------------------------------------------------------
    |
    | Predefined message templates for different types of notifications
    |
    */

    'templates' => [
        'violation_warning' => [
            'name' => 'violation_warning',
            'language' => 'id',
            'components' => [
                [
                    'type' => 'body',
                    'parameters' => [
                        ['type' => 'text', 'text' => '{{driver_name}}'],
                        ['type' => 'text', 'text' => '{{duration}}'],
                        ['type' => 'text', 'text' => '{{plate_number}}'],
                    ]
                ]
            ]
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Violation Settings
    |--------------------------------------------------------------------------
    |
    | Settings for violation detection and notification
    |
    */

    'violation' => [
        'stopping_threshold_minutes' => env('VIOLATION_STOPPING_THRESHOLD', 5),
        'stationary_distance_meters' => env('VIOLATION_STATIONARY_DISTANCE', 50),
        'check_interval_minutes' => env('VIOLATION_CHECK_INTERVAL', 1),
    ],

    /*
    |--------------------------------------------------------------------------
    | Notification Settings
    |--------------------------------------------------------------------------
    |
    | Settings for notification delivery
    |
    */

    'notifications' => [
        'max_retry_attempts' => 3,
        'retry_delay_seconds' => 30,
        'enable_delivery_reports' => true,
    ],
];