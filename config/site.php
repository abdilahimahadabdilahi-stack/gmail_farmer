<?php

return [
    'logo' => env('SITE_LOGO', 'images/shaqo-yar-logo.svg'),

    'admin_email' => env('ADMIN_CONTACT_EMAIL', 'admin@shaqoyar.com'),
    'admin_phone' => env('ADMIN_CONTACT_PHONE', '+252 61 234 5678'),

    'social' => [
        'tiktok' => env('SOCIAL_TIKTOK_URL', 'https://www.tiktok.com/@shaqoyar'),
        'youtube' => env('SOCIAL_YOUTUBE_URL', 'https://www.youtube.com/@shaqoyar'),
        'instagram' => env('SOCIAL_INSTAGRAM_URL', 'https://www.instagram.com/shaqoyar'),
        'facebook' => env('SOCIAL_FACEBOOK_URL', 'https://www.facebook.com/shaqoyar'),
        'telegram' => env('SOCIAL_TELEGRAM_URL', 'https://t.me/shaqoyar'),
    ],

    'fake_activity' => [
        'enabled' => env('FAKE_ACTIVITY_ENABLED', true),
        'label' => 'Dhaqdhaqaaqyo fake ah (demo)',
        'note' => 'These are simulated placeholder activity entries for display and testing only. They are never included in real balances or reports.',
        'entries' => [
            ['name' => 'Demo User Ayaan', 'action' => 'Completed an Instagram follow task', 'amount' => 0.25, 'time' => '2 minutes ago'],
            ['name' => 'Demo User Cabdi', 'action' => 'Completed a Facebook like task', 'amount' => 0.25, 'time' => '11 minutes ago'],
            ['name' => 'Demo User Hodan', 'action' => 'Joined the Telegram channel task', 'amount' => 0.25, 'time' => '34 minutes ago'],
            ['name' => 'Demo User Fartun', 'action' => 'Requested a $1.00 withdrawal', 'amount' => 1.00, 'time' => '1 hour ago'],
        ],
    ],
];
