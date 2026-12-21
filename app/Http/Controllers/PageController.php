<?php

namespace App\Http\Controllers;

use App\Support\Content;
use App\Support\Lang;
use Illuminate\Support\Str;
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

        // Aina za safari (wazo kutoka Serengeti Smile)
        $experiences = [
            ['title' => 'Wildlife safaris', 'text' => 'Serengeti, Ngorongoro, Tarangire. Camping to fly-in luxury.', 'href' => '/safaris', 'count' => fill(t('{n} safaris'), ['n' => $n(fn ($x) => $x['days'] > 1 && $x['style'] !== 'Kilimanjaro')]), 'tone' => 'sand', 'img' => 'Land Cruiser parked beside a herd of elephants'],
            ['title' => 'Beach & Zanzibar', 'text' => 'Finish in the Indian Ocean: spice farms, Stone Town, white sand.', 'href' => '/destinations/zanzibar', 'count' => 'Add to any safari', 'tone' => 'dusk', 'img' => 'Dhow sailing off a white Zanzibar beach'],
            ['title' => 'Kilimanjaro climbs', 'text' => 'Machame and Lemosho routes with a crew that gets you to the top.', 'href' => '/trekking', 'count' => fill(t('{n} routes'), ['n' => $n(fn ($x) => in_array($x['style'], ['Kilimanjaro', 'Trekking'], true))]), 'tone' => 'night', 'img' => 'Climbers above the clouds on Kilimanjaro'],
            ['title' => 'Culture & day trips', 'text' => 'Coffee farms, waterfalls, the crater in a day. Easy from Arusha.', 'href' => '/day-trips', 'count' => fill(t('{n} day trips'), ['n' => $n(fn ($x) => $x['days'] === 1)]), 'tone' => 'grass', 'img' => 'Chagga family roasting coffee over a fire'],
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
            'guides' => Content::guides()->take(4),
            'reviews' => Content::reviews(),
            'destinations' => Content::destinations()->where('featured', true)->values(),
            'stats' => $this->destStats(),
            'posts' => Content::posts()->take(3),
        ]);
    }

    public function safaris(): View
    {
        $tours = Content::tours();
        // bei ya chini kwa kila kiwango, safari za siku 2+ tu (si day trips wala Kilimanjaro)
        $safarisAt = fn ($lvl) => $tours->filter(fn ($x) => $x['level'] === $lvl && $x['days'] > 1 && $x['style'] !== 'Kilimanjaro');

        return view('pages.safaris.index', [
            'tours' => $tours->sortBy('days')->values(),
            'levels' => collect(Content::levels())->map(fn ($l) => $l + [
                'from' => $safarisAt($l['key'])->min('priceFrom'),
                'count' => $safarisAt($l['key'])->count(),
            ]),
            'styles' => Content::styles(),
            // kichujio cha hifadhi: vivutio vyenye safari tu
            'destinations' => Content::destinations()->filter(fn ($d) => $tours->contains(fn ($x) => collect($x['parks'])->contains(fn ($p) => str_contains($p, park_key($d)))))->values(),
            'popular' => $tours->where('featured', true)->take(3)->values(),
            'byStyle' => [
                ['label' => 'Great Migration', 'href' => '/safaris?style=Migration'],
                ['label' => 'Honeymoon', 'href' => '/safaris?style=Honeymoon'],
                ['label' => 'Family', 'href' => '/safaris?style=Family'],
                ['label' => 'Photography', 'href' => '/safaris?style=Photography'],
                ['label' => 'Kilimanjaro climbs', 'href' => '/trekking'],
                ['label' => 'Day trips from Arusha', 'href' => '/day-trips'],
                ['label' => 'Custom safari', 'href' => '/contact'],
            ],
        ]);
    }

    /** Safari za siku moja kutoka Arusha (style 'Day trip') */
    public function dayTrips(): View
    {
        $trips = Content::tours()->where('style', 'Day trip')->values();

        return view('pages.day-trips', [
            'trips' => $trips,
            'cheapest' => $trips->min('priceFrom'),
            'schema' => [
                '@context' => 'https://schema.org',
                '@type' => 'ItemList',
                'name' => 'Day trips from Arusha',
                'itemListElement' => $trips->map(fn ($x, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $x['title'], 'url' => url("/safaris/{$x['slug']}")])->all(),
            ],
        ]);
    }

    /** Kupanda milima: Kilimanjaro + Mount Meru, ndefu kwanza */
    public function trekking(): View
    {
        $treks = Content::tours()->filter(fn ($x) => in_array($x['style'], ['Kilimanjaro', 'Trekking'], true))
            ->sortByDesc('days')->values();

        return view('pages.trekking', ['treks' => $treks, 'cheapest' => $treks->min('priceFrom')]);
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
            'guide' => Content::get('content', 'migrationGuide'),
        ]);
    }

    public function destinations(): View
    {
        return view('pages.destinations.index', ['destinations' => Content::destinations(), 'stats' => $this->destStats()]);
    }

    /** Idadi ya safari na bei ya chini kwa kila eneo (ukurasa wa destinations na home) */
    private function destStats()
    {
        $tours = Content::tours();

        return Content::destinations()->mapWithKeys(function ($d) use ($tours) {
            $key = park_key($d);
            $m = $tours->filter(fn ($x) => collect($x['parks'])->contains(fn ($p) => str_contains($p, $key)));

            return [$d['slug'] => ['count' => $m->count(), 'from' => $m->min('priceFrom')]];
        });
    }

    public function destination(string $slug): View
    {
        $d = Content::destination($slug) ?? abort(404);
        $key = park_key($d);

        return view('pages.destinations.show', [
            'd' => $d,
            'matching' => Content::tours()->filter(fn ($x) => collect($x['parks'])->contains(fn ($p) => str_contains($p, $key)))->values(),
            'guide' => Content::guide($d['tip']['guide'] ?? ''),
            // vivutio vingine: vya eneo lilelile kwanza, hadi 4
            'others' => Content::destinations()->where('slug', '!=', $slug)->sortBy(fn ($o) => $o['region'] === $d['region'] ? 0 : 1)->take(4)->values(),
            'schema' => [
                '@context' => 'https://schema.org',
                '@type' => 'TouristDestination',
                'name' => $d['name'],
                'description' => $d['blurb'],
                'touristType' => $d['known'],
            ],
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

    public function gallery(): View
    {
        return view('pages.gallery', ['photos' => Content::gallery(), 'categories' => Content::galleryCategories()]);
    }

    public function reviews(): View
    {
        return view('pages.reviews', [
            'reviews' => Content::reviews(),
            'platforms' => Content::platforms(),
            'guides' => Content::guides()->keyBy('slug'),
        ]);
    }

    public function blog(): View
    {
        $posts = Content::posts();

        return view('pages.blog.index', [
            'posts' => $posts,
            'categories' => Content::postCategories(),
            'topics' => Content::guideTopics(),
            'popular' => $posts->where('popular', true)->take(5)->values(),
        ]);
    }

    public function post(string $slug): View
    {
        $p = Content::post($slug) ?? abort(404);
        $tours = Content::tours();
        $author = Content::guide($p['author']);

        // "N Serengeti safaris": idadi ya safari zinazolingana na kiungo (park= au style=)
        $moreCount = 0;
        if (! empty($p['more'])) {
            [$k, $v] = array_pad(explode('=', $p['more']['q'], 2), 2, '');
            $moreCount = $tours->filter(fn ($x) => $k === 'park'
                ? collect($x['parks'])->contains(fn ($pk) => str_contains($pk, $v))
                : $x['style'] === $v)->count();
        }

        $others = Content::posts()->where('slug', '!=', $slug);
        $more = $others->where('category', $p['category'])->concat($others->where('category', '!=', $p['category']))->take(3)->values();

        // id za vichwa kwa "yaliyomo" (kama Astro: herufi ndogo, bila alama)
        $sid = fn (string $h) => trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(Str::ascii($h))), '-');

        return view('pages.blog.show', [
            'p' => $p,
            'author' => $author,
            'sections' => array_map(fn ($sec) => $sec + ['id' => $sid($sec['h'])], $p['body']),
            'moreCount' => $moreCount,
            'related' => collect($p['tours'])->map(fn ($x) => Content::tour($x))->filter()->values(),
            'more' => $more,
            'schema' => array_filter([
                '@context' => 'https://schema.org',
                '@type' => 'BlogPosting',
                'headline' => t($p['title']),
                'description' => t($p['excerpt']),
                'datePublished' => $p['date'],
                'inLanguage' => lang(),
                'author' => $author ? ['@type' => 'Person', 'name' => $author['name']] : null,
                'mainEntityOfPage' => url()->current(),
            ]),
        ]);
    }

    /** Kutafuta (kitufe cha search kwenye header): safari, destinations na makala */
    public function search(\Illuminate\Http\Request $request): View
    {
        $q = trim(mb_substr((string) $request->query('q', ''), 0, 80));
        $has = function (array $fields) use ($q) {
            $hay = mb_strtolower(implode(' ', array_map(fn ($f) => is_array($f) ? implode(' ', $f) : (string) $f, $fields)));
            $words = array_filter(preg_split('/\s+/', mb_strtolower($q)));

            return $words && collect($words)->every(fn ($w) => str_contains($hay, $w));
        };

        return view('pages.search', [
            'q' => $q,
            'tours' => $q === '' ? collect() : Content::tours()->filter(fn ($x) => $has([$x['title'], t($x['title']), $x['summary'], $x['parks'], $x['style'], $x['level']]))->values(),
            'destinations' => $q === '' ? collect() : Content::destinations()->filter(fn ($d) => $has([$d['name'], $d['blurb'], t($d['blurb'])]))->values(),
            'posts' => $q === '' ? collect() : Content::posts()->filter(fn ($p) => $has([$p['title'], t($p['title']), $p['excerpt'], $p['category']]))->values(),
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
                'mainEntity' => array_map(fn ($f) => ['@type' => 'Question', 'name' => t($f['q']), 'acceptedAnswer' => ['@type' => 'Answer', 'text' => t($f['a'])]], $faqs),
            ],
        ]);
    }

    public function legal(string $page): View
    {
        return view('pages.legal', [
            'title' => $page === 'terms' ? 'Booking terms' : 'Privacy policy',
        ]);
    }

    /** sitemap.xml kwa Google: kurasa zote kwa lugha tatu (en, fr, it) */
    public function sitemap(): Response
    {
        $paths = ['/', '/safaris', '/day-trips', '/trekking', '/great-migration', '/destinations', '/guides', '/gallery', '/about', '/reviews', '/blog', '/contact', '/contact-us', '/faq', '/terms', '/privacy'];
        foreach (Content::tours() as $x) $paths[] = "/safaris/{$x['slug']}";
        foreach (Content::destinations() as $d) $paths[] = "/destinations/{$d['slug']}";
        foreach (Content::guides() as $g) $paths[] = "/guides/{$g['slug']}";
        foreach (Content::posts() as $p) $paths[] = "/blog/{$p['slug']}";

        $urls = [];
        foreach (Lang::LANGS as $l) {
            foreach ($paths as $p) $urls[] = url(Lang::pathFor($l, $p));
        }

        return response()->view('sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }
}
