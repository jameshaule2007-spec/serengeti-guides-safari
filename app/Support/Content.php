<?php

namespace App\Support;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

/**
 * Content yote ya website inatoka kwenye faili za resources/data/*.php
 * (site.php, tours.php, content.php). Hakuna database kwa sasa: badilisha
 * maandishi kwenye faili hizo na website inabadilika kila ukurasa.
 */
class Content
{
    /** @var array<string, array> */
    private static array $files = [];

    private static function file(string $name): array
    {
        return self::$files[$name] ??= require resource_path("data/{$name}.php");
    }

    public static function get(string $file, string $key): mixed
    {
        return Arr::get(self::file($file), $key);
    }

    // ---------- site.php ----------
    public static function site(?string $key = null): mixed
    {
        return $key ? Arr::get(self::file('site')['site'], $key) : self::file('site')['site'];
    }

    public static function platforms(): array { return self::get('site', 'platforms'); }
    public static function hours(): array { return self::get('site', 'hours'); }
    public static function currencies(): array { return self::get('site', 'currencies'); }

    // ---------- tours.php ----------
    public static function tours(): Collection { return collect(self::get('tours', 'tours')); }
    public static function levels(): array { return self::get('tours', 'levels'); }
    public static function styles(): array { return self::get('tours', 'styles'); }

    public static function tour(string $slug): ?array
    {
        return self::tours()->firstWhere('slug', $slug);
    }

    // ---------- content.php ----------
    public static function guides(): Collection { return collect(self::get('content', 'guides')); }
    public static function guide(string $slug): ?array { return self::guides()->firstWhere('slug', $slug); }
    public static function specialities(): array { return self::get('content', 'specialities'); }
    public static function officeTeam(): array { return self::get('content', 'officeTeam'); }
    public static function vehicle(): array { return self::get('content', 'vehicle'); }
    public static function guidePath(): array { return self::get('content', 'guidePath'); }
    public static function destinations(): Collection { return collect(self::get('content', 'destinations')); }
    public static function destination(string $slug): ?array { return self::destinations()->firstWhere('slug', $slug); }
    public static function reviews(): Collection { return collect(self::get('content', 'reviews')); }
    public static function migration(): array { return self::get('content', 'migration'); }
    // Journal: makala mpya kwanza; 'minutes' = muda wa kusoma (maneno 200 kwa dakika)
    public static function posts(): Collection
    {
        return collect(self::get('journal', 'posts'))
            ->map(function (array $p) {
                $words = str_word_count($p['excerpt']);
                foreach ($p['body'] as $s) {
                    $words += str_word_count($s['h'].' '.implode(' ', $s['p'] ?? []).' '.implode(' ', $s['list'] ?? []));
                }

                return $p + ['minutes' => max(2, (int) ceil($words / 200))];
            })
            ->sortByDesc('date')
            ->values();
    }

    public static function post(string $slug): ?array { return self::posts()->firstWhere('slug', $slug); }
    public static function postCategories(): array { return self::get('journal', 'categories'); }
    public static function guideTopics(): array { return self::get('journal', 'guideTopics'); }
    public static function faqs(): array { return self::get('content', 'faqs'); }
}
