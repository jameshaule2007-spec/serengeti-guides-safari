<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Lugha ya ukurasa kutoka sehemu ya kwanza ya URL: /fr/... = Kifaransa, /it/... = Kiitaliano, vingine = Kiingereza.
 * Kwenye /fr na /it, links zote za ndani (href="/..." na action="/...") zinapewa prefix ya lugha
 * ili mgeni abaki kwenye lugha yake. Links zenye hreflang (menu ya lugha) haziguswi.
 */
class SetLang
{
    private const SKIP = '#^/(fr|it)(/|$)|^/(css|js|images|favicon|robots|sitemap)#';

    public function handle(Request $request, Closure $next): Response
    {
        $lang = in_array($request->segment(1), ['fr', 'it'], true) ? $request->segment(1) : 'en';
        app()->setLocale($lang);

        $response = $next($request);

        if ($lang === 'en' || ! str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
            return $response;
        }

        $html = preg_replace_callback('#<(a|form)\b[^>]*>#', function ($m) use ($lang) {
            if (str_contains($m[0], 'hreflang=')) {
                return $m[0];
            }

            return preg_replace_callback('#\b(href|action)="(/[^"]*)"#', fn ($a) => preg_match(self::SKIP, $a[2]) || str_starts_with($a[2], '//')
                ? $a[0]
                : $a[1].'="/'.$lang.($a[2] === '/' ? '' : $a[2]).'"', $m[0], 1);
        }, $response->getContent());

        $response->setContent($html);

        return $response;
    }
}
