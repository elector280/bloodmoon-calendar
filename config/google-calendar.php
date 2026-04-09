<?php

return [
    'default_auth_profile' => 'service_account',

    'auth_profiles' => [
        'service_account' => [
            'credentials_json' => storage_path('app/google-calendar/service-account-credentials.json'),
        ],
    ],

    'calendar_id' => env('GOOGLE_CALENDAR_ID'),
    
    'user_to_impersonate' => env('GOOGLE_CALENDAR_IMPERSONATE', ''),
];