{{--
  Layout kuu: SEO meta (pamoja na hreflang za EN/FR/IT), JSON-LD, font ya Plus Jakarta Sans, header, footer na scripts.
  Matumizi: <x-layout title="..." description="..." page="home" :overlay-header="true">...</x-layout>
  `page` = jina la faili la CSS la ukurasa huu (public/css/pages/{page}.css).
--}}
@props([
    'title' => null,
    'description' => 'Private safaris in the Serengeti, Ngorongoro and Tarangire with local Tanzanian guides. Great Migration specialists based in Arusha.',
    'overlayHeader' => false,
    'schema' => null,
    'page' => null,
])
@php
    $lang = lang();
    $fullTitle = $title ? t($title).' | '.$site['name'] : $site['name'].' — '.t('Private Tanzania Safaris with Local Guides');
    $description = t($description);
    $canonical = url()->current();
    $here = '/'.ltrim(request()->path(), '/');
    $schema ??= [
        '@context' => 'https://schema.org',
        '@type' => 'TravelAgency',
        'name' => $site['name'],
        'url' => url('/'),
        'email' => $site['email'],
        'telephone' => $site['phone'],
        'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Arusha', 'addressCountry' => 'TZ'],
    ];
    $v = fn ($file) => asset($file).'?v='.@filemtime(public_path($file));
@endphp
<!doctype html>
<html lang="{{ $lang }}" translate="no">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    {{-- Tuna tafsiri zetu (EN/FR/IT): Chrome isitoe kidirisha cha Google Translate --}}
    <meta name="google" content="notranslate" />
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $description }}" />
    <link rel="canonical" href="{{ $canonical }}" />
    @foreach (\App\Support\Lang::LANGS as $l)
      <link rel="alternate" hreflang="{{ $l }}" href="{{ url(\App\Support\Lang::pathFor($l, $here)) }}" />
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ url(\App\Support\Lang::pathFor('en', $here)) }}" />
    <link rel="icon" href="/favicon.svg" type="image/svg+xml" />
    <meta name="theme-color" content="#282626" />

    <meta property="og:type" content="website" />
    <meta property="og:title" content="{{ $fullTitle }}" />
    <meta property="og:description" content="{{ $description }}" />
    <meta property="og:url" content="{{ $canonical }}" />
    <meta property="og:site_name" content="{{ $site['name'] }}" />
    <meta property="og:locale" content="{{ \App\Support\Lang::META[$lang]['og'] }}" />
    {{-- TODO: og:image ikifika picha halisi --}}

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,400&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="{{ $v('css/app.css') }}" />
    @if ($page)
      <link rel="stylesheet" href="{{ $v("css/pages/{$page}.css") }}" />
    @endif

    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
  </head>
  <body>
    <a class="visually-hidden" href="#main">{{ t('Skip to content') }}</a>
    @include('partials.header', ['overlay' => $overlayHeader])
    <main id="main">{{ $slot }}</main>
    @include('partials.footer')
    @include('partials.whatsapp-fab')

    <script>window.SGS_CURRENCIES = @json(\App\Support\Content::currencies());</script>
    <script src="{{ $v('js/app.js') }}" defer></script>
    @stack('scripts')
  </body>
</html>
