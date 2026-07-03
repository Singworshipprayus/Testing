<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Global Email Safety Limits
    |--------------------------------------------------------------------------
    | These values are READ ON EVERY SEND.
    | Change env values = behavior changes instantly.
    |
    | Designed for SHARED HOSTING first.
    | VPS upgrade requires NO CODE CHANGE.
    |
    */

    // Absolute daily cap for NON-CRITICAL emails
    'daily_limit' => env('MAIL_DAILY_LIMIT', 200),

    // Max emails allowed per single HTTP request
    'per_request_limit' => env('MAIL_PER_REQUEST_LIMIT', 5),

    // Soft cooldown between batches (seconds)
    'cooldown_seconds' => env('MAIL_COOLDOWN_SECONDS', 30),

    /*
    |--------------------------------------------------------------------------
    | Email Categories
    |--------------------------------------------------------------------------
    |
    | critical → AUTH ONLY (login, register, verify, reset)
    | system   → donation verified, subscription updates
    | admin    → newsletters, announcements, bulk mail
    |
    */

    'categories' => [

        'critical' => [
            'bypass_limits' => true,
            'log_only'      => false,
        ],

        'system' => [
            'bypass_limits' => false,
            'log_only'      => false,
        ],

        'admin' => [
            'bypass_limits' => false,
            'log_only'      => false,
        ],
    ],

];
