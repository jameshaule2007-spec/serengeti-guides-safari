<?php

use App\Support\Content;

// Helpers ndogo zinazotumika kwenye views (Blade).

if (! function_exists('usd')) {
    /** Bei kwa USD, mfano 3450 -> "$3,450" */
    function usd(int|float $n): string
    {
        return '$'.number_format($n);
    }
}

if (! function_exists('price_range')) {
    /** "$3,450 – $4,100" au "$3,450" kama hakuna bei ya juu */
    function price_range(array $tour): string
    {
        return ! empty($tour['priceTo'])
            ? usd($tour['priceFrom']).' – '.usd($tour['priceTo'])
            : usd($tour['priceFrom']);
    }
}

if (! function_exists('whatsapp_link')) {
    function whatsapp_link(string $text = 'Hello! I would like to plan a safari.'): string
    {
        return 'https://wa.me/'.Content::site('whatsapp').'?text='.rawurlencode($text);
    }
}

if (! function_exists('pad2')) {
    /** 1 -> "01" */
    function pad2(int $n): string
    {
        return str_pad((string) $n, 2, '0', STR_PAD_LEFT);
    }
}

if (! function_exists('park_key')) {
    /** "Ngorongoro Crater" -> "Ngorongoro" (inatumika kwenye filters) */
    function park_key(string|array $d): string
    {
        // kivutio kinaweza kuwa na 'key' (mf. 'Lake Manyara') ili 'Lake' isilingane na maziwa mengine
        if (is_array($d)) {
            return $d['key'] ?? explode(' ', $d['name'])[0];
        }

        return explode(' ', $d)[0];
    }
}

// ---------- Lugha (en / fr / it): tazama App\Support\Lang ----------

if (! function_exists('t')) {
    /** Tafsiri maandishi ya Kiingereza kwa lugha ya ukurasa: t('Plan my safari') */
    function t(?string $s): ?string
    {
        return \App\Support\Lang::t($s);
    }
}

if (! function_exists('fill')) {
    /** Maandishi yenye namba: fill(t('{n} days'), ['n' => 5]) -> '5 jours' */
    function fill(string $s, array $vars): string
    {
        return preg_replace_callback('/\{(\w+)\}/', fn ($m) => (string) ($vars[$m[1]] ?? ''), $s);
    }
}

if (! function_exists('lang')) {
    /** Lugha ya ukurasa huu: 'en', 'fr' au 'it' */
    function lang(): string
    {
        return \App\Support\Lang::current();
    }
}

if (! function_exists('lang_url')) {
    /** Path kwa lugha ya sasa: lang_url('/blog') -> '/fr/blog' kwenye kurasa za Kifaransa */
    function lang_url(string $path): string
    {
        return \App\Support\Lang::pathFor(lang(), $path);
    }
}

if (! function_exists('test_photo')) {
    /** Picha ya majaribio kwa maelezo ya picha (tazama App\Support\TestPhotos) */
    function test_photo(string $alt): ?string
    {
        return \App\Support\TestPhotos::for($alt);
    }
}
