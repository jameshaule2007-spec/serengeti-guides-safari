{{--
  Layout kuu: SEO meta, JSON-LD, font ya Montserrat, header, footer na scripts.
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
    $fullTitle = $title ? "{$title} | {$site['name']}" : "{$site['name']} — Private Tanzania Safaris with Local Guides";
    $canonical = url()->current();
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
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $description }}" />
    <link rel="canonical" href="{{ $canonical }}" />
    <link rel="icon" href="/favicon.svg" type="image/svg+xml" />
    <meta name="theme-color" content="#1f1b16" />

    <meta property="og:type" content="website" />
    <meta property="og:title" content="{{ $fullTitle }}" />
    <meta property="og:description" content="{{ $description }}" />
    <meta property="og:url" content="{{ $canonical }}" />
    <meta property="og:site_name" content="{{ $site['name'] }}" />
    {{-- TODO: og:image ikifika picha halisi --}}

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300..800;1,400&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="{{ $v('css/app.css') }}" />
    @if ($page)
      <link rel="stylesheet" href="{{ $v("css/pages/{$page}.css") }}" />
    @endif

    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
  </head>
  <body>
    <a class="visually-hidden" href="#main">Skip to content</a>
    @include('partials.header', ['overlay' => $overlayHeader])
    <main id="main">{{ $slot }}</main>
    @include('partials.footer')
    @include('partials.whatsapp-fab')

    <script>window.SGS_CURRENCIES = @json(\App\Support\Content::currencies());</script>
    <script src="{{ $v('js/app.js') }}" defer></script>
    @stack('scripts')
  </body>
</html>
