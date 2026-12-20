<?php

namespace App\Support;

/**
 * Lugha za website: Kiingereza (msingi, bila prefix), Kifaransa (/fr) na Kiitaliano (/it).
 * Tafsiri ziko kwenye lang/fr.json na lang/it.json: ufunguo = maandishi ya Kiingereza, thamani = tafsiri.
 * Neno lisilo na tafsiri linabaki Kiingereza (hakuna kinachovunjika).
 * Links za ndani (href="/...") zinapewa /fr au /it moja kwa moja na middleware LocalizeLinks.
 */
class Lang
{
    public const LANGS = ['en', 'fr', 'it'];

    public const META = [
        'en' => ['label' => 'EN', 'name' => 'English (UK)', 'locale' => 'en-GB', 'og' => 'en_GB'],
        'fr' => ['label' => 'FR', 'name' => 'Français', 'locale' => 'fr-FR', 'og' => 'fr_FR'],
        'it' => ['label' => 'IT', 'name' => 'Italiano', 'locale' => 'it-IT', 'og' => 'it_IT'],
    ];

    /** @var array<string, array<string, string>> */
    private static array $dicts = [];

    /** Lugha ya ombi hili (inawekwa na middleware SetLang) */
    public static function current(): string
    {
        $l = app()->getLocale();

        return in_array($l, self::LANGS, true) ? $l : 'en';
    }

    public static function dict(string $lang): array
    {
        if ($lang === 'en') {
            return [];
        }

        return self::$dicts[$lang] ??= json_decode(file_get_contents(lang_path("{$lang}.json")), true) ?? [];
    }

    /** Tafsiri: t('Plan my safari') -> 'Planifier mon safari' */
    public static function t(?string $s): ?string
    {
        if ($s === null || $s === '') {
            return $s;
        }

        return self::dict(self::current())[$s] ?? $s;
    }

    /** Ondoa prefix ya lugha kwenye path: /fr/safaris -> /safaris */
    public static function strip(string $path): string
    {
        $p = preg_replace('#^/(fr|it)(?=/|$)#', '', '/'.ltrim($path, '/'));

        return $p === '' ? '/' : $p;
    }

    /** Path ileile kwa lugha nyingine: pathFor('fr', '/safaris') -> '/fr/safaris' */
    public static function pathFor(string $lang, string $path): string
    {
        $base = self::strip($path);

        return $lang === 'en' ? $base : '/'.$lang.($base === '/' ? '' : $base);
    }

    /** Tarehe kwa lugha husika, mf. '14 March 2026' / '14 mars 2026' */
    public static function date(string $date, string $pattern = 'd MMMM y'): string
    {
        $f = new \IntlDateFormatter(self::META[self::current()]['locale'], \IntlDateFormatter::NONE, \IntlDateFormatter::NONE, 'UTC', null, $pattern);

        return $f->format(new \DateTime($date, new \DateTimeZone('UTC')));
    }
}
