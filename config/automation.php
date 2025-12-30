<?php

return [
    /*
    |--------------------------------------------------------------------------
    | AI Settings
    |--------------------------------------------------------------------------
    */

    'ai' => [
        // Master switch 
        'enabled' => env('AUTOMATION_AI_ENABLED', false),
        // Default provider
        'provider' => env('AUTOMATION_AI_PROVIDER', 'mock'),
        // fallback text if AI fails
        'fallback_text' => "Welcome to my WORLD !!",
    ],

    /*
    |--------------------------------------------------------------------------
    | Logging
    |--------------------------------------------------------------------------
    */

    'logging' => [
        'enabled' => true,
    ],
];