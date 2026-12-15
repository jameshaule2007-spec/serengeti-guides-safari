<?php

namespace App\Http\Controllers;

use App\Support\Content;
use Illuminate\Http\Response;
use Illuminate\View\View;

/**
 * Kurasa zote za website. Data inatoka App\Support\Content (resources/data/*.php).
 */
class PageController extends Controller
{
    public function home(): View
    {
        $tours = Content::tours();
        $n = fn (callable $f) => $tours->filter($f)->count();
        $month = (int) now()->format('n') - 1;

        // Aina za safari (wazo kutoka Serengeti Smile)
        $experiences = [
            ['title' => 'Wildlife safaris', 'text' => 'Serengeti, Ngorongoro, Tarangire. Camping to fly-in luxury.', 'href' => '/safaris', 'count' => $n(fn ($t) => $t['days'] > 1 && $t['style'] !== 'Kilimanjaro').' safaris', 'tone' => 'sand', 'img' => 'Land Cruiser parked beside a herd of elephants'],
            ['title' => 'Beach & Zanzibar', 'text' => 'Finish in the Indian Ocean: spice farms, Stone Town, white sand.', 'href' => '/destinations/zanzibar', 'count' => 'Add to any safari', 'tone' => 'dusk', 'img' => 'Dhow sailing off a white Zanzibar beach'],
            ['title' => 'Kilimanjaro climbs', 'text' => 'Machame and Lemosho routes with a crew that gets you to the top.', 'href' => '/safaris?style=Kilimanjaro', 'count' => $n(fn ($t) => $t['style'] === 'Kilimanjaro').' route', 'tone' => 'night', 'img' => 'Climbers above the clouds on Kilimanjaro'],
            ['title' => 'Culture & day trips', 'text' => 'Coffee farms, waterfalls, the crater in a day. Easy from Arusha.', 'href' => '/safaris?style=Day+trip', 'count' => $n(fn ($t) => $t['days'] === 1).' day trips', 'tone' => 'grass', 'img' => 'Chagga family roasting coffee over a fire'],
        ];

        $reasons = [
            ['t' => 'Guides, not resellers', 'd' => 'We own our cars and employ our guides. Nobody in the middle taking a cut.'],
            ['t' => '24/7 on the ground', 'd' => 'One phone number, answered day and night by someone in Arusha, not a call centre.'],
            ['t' => 'Your trip, your pace', 'd' => 'Private vehicle, flexible days. Stay with the lions longer if you want to.'],
            ['t' => 'Licensed & fair', 'd' => 'TALA licensed, fully insured, and our porters and crew are paid properly.'],
        ];

        return view('pages.home', [
            'tours' => $tours,
            'featured' => $tours->where('featured', true)->values(),
            'dayTrips' => $tours->where('days', 1)->values(),
            'experiences' => $experiences,
            'reasons' => $reasons,
            'levels' => Content::levels(),
            'platforms' => Content::platforms(),
            'guides' => Content::guides()->take(3),
            'reviews' => Content::reviews()->take(3),
            'destinations' => Content::destinations(),
            'migration' => Content::migration(),
            'monthNow' => $month,
            'now' => Content::migration()[$month],
            'posts' => Content::posts()->take(3),
        ]);
    }

    public function safaris(): View
    {
        $tours = Content::tours();
        // bei ya chini kwa kila kiwango, safari za siku 2+ tu (si day trips wala Kilimanjaro)
        $safarisAt = fn ($lvl) => $tours->filter(fn ($t) => $t['level'] === $lvl && $t['days'] > 1 && $t['style'] !== 'Kilimanjaro');

        return view('pages.safaris.index', [
            'tours' => $tours->sortBy('days')->values(),
            'levels' => collect(Content::levels())->map(fn ($l) => $l + [
                'from' => $safarisAt($l['key'])->min('priceFrom'),
                'count' => $safarisAt($l['key'])->count(),
            ]),
            'styles' => Content::styles(),
            'destinations' => Content::destinations(),
        ]);
    }

    public function safari(string $slug): View
    {
        $tour = Content::tour($slug) ?? abort(404);

        return view('pages.safaris.show', [
            'tour' => $tour,
            'related' => Content::tours()->where('slug', '!=', $slug)->take(3)->values(),
            'schema' => [
                '@context' => 'https://schema.org',
                '@type' => 'TouristTrip',
                'name' => $tour['title'],
                'description' => $tour['summary'],
                'itinerary' => array_map(fn ($p) => ['@type' => 'TouristDestination', 'name' => $p], $tour['parks']),
                'offers' => ['@type' => 'Offer', 'price' => $tour['priceFrom'], 'priceCurrency' => 'USD'],
            ],
        ]);
    }

    public function migration(): View
    {
        return view('pages.migration', [
            'migration' => Content::migration(),
            'nowIdx' => (int) now()->format('n') - 1,
            'tours' => Content::tours()->where('style', 'Migration')->values(),
        ]);
    }

    public function destinations(): View
    {
        return view('pages.destinations.index', ['destinations' => Content::destinations()]);
    }

    public function destination(string $slug): View
    {
        $d = Content::destination($slug) ?? abort(404);
        $key = park_key($d['name']);

        return view('pages.destinations.show', [
            'd' => $d,
            'related' => Content::tours()
                ->filter(fn ($t) => collect($t['parks'])->contains(fn ($p) => str_contains($p, $key)))
                ->take(3)->values(),
        ]);
    }

    public function guides(): View
    {
        $guides = Content::guides();
        $year = (int) now()->format('Y');

        return view('pages.guides.index', [
            'guides' => $guides,
            'year' => $year,
            'totalYears' => $guides->sum(fn ($g) => $year - $g['since']),
            'languages' => $guides->flatMap(fn ($g) => $g['languages'])->unique()->sort()->values(),
            'specialities' => Content::specialities(),
            'guidePath' => Content::guidePath(),
            'vehicle' => Content::vehicle(),
            'officeTeam' => Content::officeTeam(),
            'guideReviews' => Content::reviews()->filter(fn ($r) => ! empty($r['guide']))->take(3),
        ]);
    }

    public function guide(string $slug): View
    {
        $g = Content::guide($slug) ?? abort(404);
        $parts = explode(' ', $g['name']);

        return view('pages.guides.show', [
            'g' => $g,
            'first' => $parts[0],
            'rest' => implode(' ', array_slice($parts, 1)),
            'year' => (int) now()->format('Y'),
            'led' => collect($g['tours'])->map(fn ($s) => Content::tour($s))->filter()->take(3)->values(),
            'said' => Content::reviews()->where('guide', $slug)->values(),
            'others' => Content::guides()->where('slug', '!=', $slug)->take(3),
            'schema' => [
                '@context' => 'https://schema.org',
                '@type' => 'Person',
                'name' => $g['name'],
                'jobTitle' => $g['role'],
                'knowsLanguage' => $g['languages'],
                'worksFor' => ['@type' => 'TravelAgency', 'name' => Content::site('name')],
            ],
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function reviews(): View
    {
        return view('pages.reviews', [
            'reviews' => Content::reviews(),
            'platforms' => Content::platforms(),
        ]);
    }

    public function journal(): View
    {
        $posts = Content::posts();

        return view('pages.journal.index', [
            'posts' => $posts,
            'categories' => Content::postCategories(),
            'topics' => Content::guideTopics(),
            'authors' => Content::guides()->keyBy('slug'),
            'popular' => $posts->where('popular', true)->take(5),
        ]);
    }

    public function post(string $slug): View
    {
        $p = Content::post($slug) ?? abort(404);
        $posts = Content::posts();
        $author = Content::guide($p['author']);

        // idadi ya safari zinazolingana na kiungo cha 'more' (mf. park=Serengeti)
        $more = null;
        if ($p['more']) {
            parse_str($p['more']['q'], $q);
            $count = Content::tours()->filter(fn ($t) => isset($q['park'])
                ? str_contains(implode('|', $t['parks']), $q['park'])
                : $t['style'] === ($q['style'] ?? null))->count();
            $more = $p['more'] + ['count' => $count];
        }

        return view('pages.journal.show', [
            'p' => $p,
            'author' => $author,
            'more' => $more,
            'tours' => collect($p['tours'])->map(fn ($s) => Content::tour($s))->filter()->take(3)->values(),
            // makala za kundi moja kwanza, kisha nyingine mpya
            'related' => $posts->where('slug', '!=', $slug)->partition(fn ($x) => $x['category'] === $p['category'])
                ->flatten(1)->take(3)->values(),
            'popular' => $posts->where('popular', true)->where('slug', '!=', $slug)->take(4),
            'schema' => [
                '@context' => 'https://schema.org',
                '@type' => 'BlogPosting',
                'headline' => $p['title'],
                'description' => $p['excerpt'],
                'datePublished' => $p['date'],
                'articleSection' => $p['category'],
                'author' => ['@type' => 'Person', 'name' => $author['name'] ?? 'Serengeti Guides Safari', 'url' => url("/guides/{$p['author']}")],
                'publisher' => ['@type' => 'TravelAgency', 'name' => Content::site('name'), 'url' => url('/')],
                'mainEntityOfPage' => url()->current(),
            ],
        ]);
    }

    public function faq(): View
    {
        $faqs = Content::faqs();

        return view('pages.faq', [
            'faqs' => $faqs,
            'schema' => [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => array_map(fn ($f) => ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]], $faqs),
            ],
        ]);
    }

    public function legal(string $page): View
    {
        return view('pages.legal', [
            'title' => $page === 'terms' ? 'Booking terms' : 'Privacy policy',
        ]);
    }

    /** sitemap.xml kwa Google: kurasa zote pamoja na tours, destinations, guides na makala */
    public function sitemap(): Response
    {
        $paths = ['/', '/safaris', '/great-migration', '/destinations', '/guides', '/about', '/reviews', '/journal', '/contact', '/faq', '/terms', '/privacy'];
        foreach (Content::tours() as $t) $paths[] = "/safaris/{$t['slug']}";
        foreach (Content::destinations() as $d) $paths[] = "/destinations/{$d['slug']}";
        foreach (Content::guides() as $g) $paths[] = "/guides/{$g['slug']}";
        foreach (Content::posts() as $p) $paths[] = "/journal/{$p['slug']}";

        return response()->view('sitemap', ['urls' => array_map(fn ($p) => url($p), $paths)])
            ->header('Content-Type', 'application/xml');
    }
}
