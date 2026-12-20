<?php

namespace App\Support;

/**
 * Picha za MAJARIBIO (test) — mteja aliomba picha za wanyama kila sehemu hadi picha halisi zifike.
 * <x-photo> isiyo na `src` inatafuta neno kwenye maelezo (alt, kwa Kiingereza) na kuchagua picha
 * kutoka public/images/test/<jina>.jpg. Faili lisipokuwepo, placeholder ya zamani inabaki.
 * Picha halisi zikifika: pitisha `src` (inashinda hii) au futa folda ya test.
 */
class TestPhotos
{
    // mpangilio ni muhimu: kanuni ya kwanza inayolingana inashinda; ikiwa na picha kadhaa, moja huchaguliwa kwa maelezo
    private const RULES = [
        '/leopard|cheetah|lion|big cat/i' => ['leopard'],
        '/rhino|crater|ngorongoro/i' => ['rhino'],
        '/giraffe|meru/i' => ['giraffe', 'giraffe-2'],
        '/zebra|wildebeest|migration|crossing|calving|calf|herd/i' => ['zebra', 'zebra-2'],
        '/impala|antelope|gazelle/i' => ['impala'],
        '/acacia|plains|serengeti|savanna/i' => ['giraffe', 'zebra'],
    ];

    // picha zote za majaribio (mteja alizituma kwenye chat, Des 2026)
    private const POOL = ['leopard', 'giraffe', 'zebra-2', 'rhino', 'impala', 'giraffe-2', 'zebra', 'meerkat'];

    private static ?array $toEn = null;

    public static function for(string $alt): ?string
    {
        // maelezo yanaweza kufika yakiwa yametafsiriwa (FR/IT): rudisha Kiingereza kwanza
        if (self::$toEn === null) {
            self::$toEn = [];
            foreach (['fr', 'it'] as $l) {
                foreach (Lang::dict($l) as $en => $tr) {
                    self::$toEn[$tr] ??= $en;
                }
            }
        }
        $en = self::$toEn[$alt] ?? $alt;

        // hash ileile ya toleo la Astro (h * 31 + code), ili kila maelezo yapate picha ileile
        $h = 0;
        foreach (mb_str_split($en) as $c) {
            $code = mb_ord($c);
            // JS inatumia UTF-16: herufi nje ya BMP ni code units mbili
            $units = $code > 0xFFFF ? [0xD800 + (($code - 0x10000) >> 10), 0xDC00 + (($code - 0x10000) & 0x3FF)] : [$code];
            foreach ($units as $u) {
                $h = ($h * 31 + $u) % 4294967296;
            }
        }

        $pick = function (array $names) use ($h) {
            $avail = array_values(array_filter($names, fn ($n) => is_file(public_path("images/test/{$n}.jpg"))));

            return $avail ? $avail[$h % count($avail)] : null;
        };

        $name = null;
        foreach (self::RULES as $re => $names) {
            if (preg_match($re, $en)) {
                $name = $pick($names);
                break;
            }
        }
        $name ??= $pick(self::POOL);

        return $name ? "/images/test/{$name}.jpg" : null;
    }
}
