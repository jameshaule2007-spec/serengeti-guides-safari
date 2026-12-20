<?php

// Taarifa za kampuni — badilisha hapa, zinabadilika kila ukurasa.
// TODO: email, simu, WhatsApp (bila "+"), anwani, leseni ya TALA, ratings halisi za platforms, rates za EUR/GBP.

return [
    'currencies' => [
        'USD' => [
            'rate' => 1,
            'locale' => 'en-US',
        ],
        'EUR' => [
            'rate' => 0.86,
            'locale' => 'en-IE',
        ],
        'GBP' => [
            'rate' => 0.75,
            'locale' => 'en-GB',
        ],
    ],
    'hours' => [
        [
            'days' => 'Mon – Fri',
            'time' => '08:00 – 18:00',
        ],
        [
            'days' => 'Sat',
            'time' => '09:00 – 14:00',
        ],
        [
            'days' => 'Sun',
            'time' => 'WhatsApp only',
        ],
    ],
    'nav' => [
        [
            'label' => 'Home',
            'href' => '/',
        ],
        [
            'label' => 'Safaris',
            'href' => '/safaris',
        ],
        [
            'label' => 'Great Migration',
            'href' => '/great-migration',
        ],
        [
            'label' => 'Destinations',
            'href' => '/destinations',
        ],
        [
            'label' => 'Blog',
            'href' => '/blog',
        ],
        [
            'label' => 'About',
            'href' => '/about',
        ],
    ],
    'platforms' => [
        [
            'name' => 'SafariBookings',
            'score' => 4.9,
            'count' => 112,
            'url' => 'https://www.safaribookings.com/',
        ],
        [
            'name' => 'TripAdvisor',
            'score' => 5,
            'count' => 240,
            'url' => 'https://tripadvisor.com/',
        ],
        [
            'name' => 'Google',
            'score' => 4.9,
            'count' => 86,
            'url' => 'https://google.com/maps',
        ],
    ],
    'site' => [
        'name' => 'Serengeti Guides Safari',
        'shortName' => 'SGS',
        'domain' => 'serengetiguidessafari.com',
        'tagline' => 'Safari with the people who grew up here.',
        'email' => 'info@serengetiguidessafari.com',
        'phone' => '+255 700 000 000',
        'whatsapp' => '255700000000',
        'address' => 'Arusha, Tanzania',
        'license' => 'TALA Licence No. ______',
        'social' => [
            'instagram' => 'https://instagram.com/',
            'facebook' => 'https://facebook.com/',
            'tripadvisor' => 'https://tripadvisor.com/',
        ],
    ],
];
