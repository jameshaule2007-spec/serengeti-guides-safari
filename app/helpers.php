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
    function park_key(string $name): string
    {
        return explode(' ', $name)[0];
    }
}
