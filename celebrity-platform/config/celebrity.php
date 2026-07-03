<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Core Identity
    |--------------------------------------------------------------------------
    */
    'name' => env('CELEBRITY_NAME', 'Keanu Reeves'),

    'display_name' => env(
        'CELEBRITY_DISPLAY_NAME',
        'Keanu Reeves Foundation'
    ),

    'tagline' => env(
        'CELEBRITY_TAGLINE',
        'A Global Commitment to Humanity, Dignity, and Quiet Impact'
    ),

    /*
    |--------------------------------------------------------------------------
    | Public Biography
    |--------------------------------------------------------------------------
    */
    'bio_short' => env(
        'CELEBRITY_BIO_SHORT',
        'A global humanitarian initiative dedicated to supporting lives,
         restoring dignity, and creating lasting impact through compassion,
         generosity, and shared responsibility.'
    ),

    'bio_long' => env(
        'CELEBRITY_BIO_LONG',
        'This foundation exists to channel collective goodwill into meaningful
         action. Built on humility, empathy, and accountability, it serves as a
         transparent platform where global supporters come together to uplift
         communities, respond to human need, and invest in long-term humanitarian
         solutions. Every contribution — whether through donations, gifts,
         subscriptions, or merchandise — is directed entirely toward causes
         that protect dignity, alleviate suffering, and create hope across
         borders.'
    ),

    /*
    |--------------------------------------------------------------------------
    | Contact & Public Information
    |--------------------------------------------------------------------------
    */
    'contact' => [
        'email'    => env('CELEBRITY_CONTACT_EMAIL', 'foundation@keanureeves.org'),
        'phone'    => env('CELEBRITY_CONTACT_PHONE', null),
        'whatsapp' => env('CELEBRITY_WHATSAPP', null),
        'telegram' => env('CELEBRITY_TELEGRAM', null),
        'location' => env('CELEBRITY_LOCATION', 'Global'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Social Links
    |--------------------------------------------------------------------------
    */
    'socials' => [
        'instagram' => env('CELEBRITY_INSTAGRAM', null),
        'twitter'   => env('CELEBRITY_TWITTER', null),
        'facebook'  => env('CELEBRITY_FACEBOOK', null),
        'youtube'   => env('CELEBRITY_YOUTUBE', null),
        'tiktok'    => env('CELEBRITY_TIKTOK', null),
        'website'   => env('CELEBRITY_WEBSITE', 'https://keanureeves.org'),
    ],

];
