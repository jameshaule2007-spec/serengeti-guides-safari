<?php

namespace App\Support;

/**
 * Menu kuu (mega menu). Vipengele vyenye 'mega' vinafungua paneli pana:
 * picha kushoto + safu za links.
 */
class Menu
{
    public static function items(): array
    {
        $popular = Content::tours()->where('featured', true)->take(3);
        $destinations = Content::destinations();
        // safari za siku moja: wanyamapori (hifadhi) na utamaduni/mazingira
        $dayTrips = Content::tours()->where('style', 'Day trip');
        $dayLink = fn ($t) => ['label' => $t['title'], 'href' => "/safaris/{$t['slug']}", 'price' => $t['priceFrom']];

        return [
            // Home imerudishwa juu kwa ombi la mteja. Great Migration iko ndani ya Safaris na Destinations.
            ['label' => 'Home', 'href' => '/'],
            [
                'label' => 'Safaris',
                'href' => '/safaris',
                'mega' => [
                    'image' => 'Guide pointing out a lion to guests from the vehicle',
                    'tone' => 'dusk',
                    'caption' => 'Every safari is private and can be changed around you.',
                    'cta' => ['label' => 'See all safaris', 'href' => '/safaris'],
                    'columns' => [
                        [
                            'title' => 'By comfort',
                            'links' => array_map(fn ($l) => ['label' => $l['title'], 'href' => '/safaris?level='.rawurlencode($l['key']), 'note' => $l['tag']], Content::levels()),
                        ],
                        [
                            'title' => 'By length',
                            'links' => [
                                ['label' => 'Short safaris', 'href' => '/safaris?days=1-3', 'note' => '1 – 3 days'],
                                ['label' => 'Classic safaris', 'href' => '/safaris?days=4-6', 'note' => '4 – 6 days'],
                                ['label' => 'Long journeys', 'href' => '/safaris?days=7-99', 'note' => '7+ days'],
                            ],
                        ],
                        [
                            'title' => 'By style',
                            'links' => [
                                ['label' => 'Great Migration', 'href' => '/safaris?style=Migration'],
                                ['label' => 'Honeymoon', 'href' => '/safaris?style=Honeymoon'],
                                ['label' => 'Family', 'href' => '/safaris?style=Family'],
                                ['label' => 'Photography', 'href' => '/safaris?style=Photography'],
                                ['label' => 'Kilimanjaro & trekking', 'href' => '/trekking'],
                                ['label' => 'Day trips from Arusha', 'href' => '/day-trips'],
                                ['label' => 'Custom safari', 'href' => '/contact'],
                            ],
                        ],
                        [
                            'title' => 'Most popular',
                            'links' => $popular->map(fn ($t) => ['label' => $t['title'], 'href' => "/safaris/{$t['slug']}", 'note' => "{$t['days']} days · ".price_range($t)])->values()->all(),
                        ],
                    ],
                ],
            ],
            ['label' => 'Trekking', 'href' => '/trekking'],
            [
                'label' => 'Day trips',
                'href' => '/day-trips',
                'mega' => [
                    'image' => 'Chagga family roasting coffee over a fire',
                    'tone' => 'grass',
                    'caption' => 'One day out from Arusha or Moshi, back at your hotel for dinner.',
                    'cta' => ['label' => 'All day trips', 'href' => '/day-trips'],
                    'columns' => [
                        [
                            'title' => 'Wildlife in a day',
                            'links' => $dayTrips->filter(fn ($t) => str_ends_with($t['kicker'], 'Day trip'))->map($dayLink)->values()->all(),
                        ],
                        [
                            'title' => 'Culture & nature',
                            'links' => $dayTrips->reject(fn ($t) => str_ends_with($t['kicker'], 'Day trip'))->map($dayLink)->values()->all(),
                        ],
                        [
                            'title' => 'Plan your day',
                            'links' => [
                                ['label' => 'How a day trip works', 'href' => '/day-trips#how'],
                                ['label' => 'Day trip questions', 'href' => '/day-trips#faq'],
                                ['label' => 'The best day trips from Arusha', 'href' => '/blog/day-trips-from-arusha'],
                                ['label' => 'Add a day to your safari', 'href' => '/contact'],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'label' => 'Destinations',
                'href' => '/destinations',
                'mega' => [
                    'image' => 'Lone acacia on the Serengeti plains at golden hour',
                    'tone' => 'sand',
                    'caption' => 'Every corner of Tanzania: the northern circuit, the wild south and west, and the islands.',
                    'cta' => ['label' => 'All destinations', 'href' => '/destinations'],
                    'columns' => [
                        [
                            'title' => 'Northern circuit',
                            'links' => $destinations->where('region', 'north')->map(fn ($d) => ['label' => $d['name'], 'href' => "/destinations/{$d['slug']}", 'note' => "Best: {$d['best']}"])->values()->all(),
                        ],
                        [
                            'title' => 'South & west',
                            'links' => $destinations->whereIn('region', ['south', 'west'])->map(fn ($d) => ['label' => $d['name'], 'href' => "/destinations/{$d['slug']}", 'note' => "Best: {$d['best']}"])->values()->all(),
                        ],
                        [
                            'title' => 'Beach & islands',
                            'links' => $destinations->where('region', 'coast')->map(fn ($d) => ['label' => $d['name'], 'href' => "/destinations/{$d['slug']}", 'note' => "Best: {$d['best']}"])->values()->all(),
                        ],
                        [
                            'title' => 'Plan around nature',
                            'links' => [
                                ['label' => 'Migration month by month', 'href' => '/great-migration'],
                                ['label' => 'Best time to visit', 'href' => '/blog/best-time-to-visit-serengeti'],
                                ['label' => 'What to pack', 'href' => '/blog/what-to-pack-for-safari'],
                            ],
                        ],
                    ],
                ],
            ],
            // 'Our Guides' imetolewa kwenye menu kwa ombi la mteja; kurasa /guides bado zipo (footer, makala)
            ['label' => 'Gallery', 'href' => '/gallery'],
            ['label' => 'Blog', 'href' => '/blog'],
            ['label' => 'About', 'href' => '/about'],
            ['label' => 'Contact', 'href' => '/contact-us'],
        ];
    }

    /** Menu ya simu ina nafasi: Home na Great Migration zinabaki humo */
    public static function mobileItems(): array
    {
        $items = self::items();

        return [$items[0], $items[1], ['label' => 'Great Migration', 'href' => '/great-migration'], ...array_slice($items, 2)];
    }

    /** Je, ukurasa wa sasa uko chini ya link hii? */
    public static function isActive(string $href): bool
    {
        $path = Lang::strip(request()->path()); // path bila /fr au /it

        if ($href === '/') {
            return $path === '/';
        }

        return $path === $href || str_starts_with($path, rtrim($href, '/').'/');
    }
}
