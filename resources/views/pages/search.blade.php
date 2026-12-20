{{-- Matokeo ya kutafuta (/search?q=): safari, destinations na makala --}}
<x-layout title="Search" description="Search our safaris, parks and travel articles.">
  <x-page-head kicker="Search" title="Find your <em>safari.</em>">
    <form class="sform" action="/search" method="get" role="search">
      <label for="sq" class="visually-hidden">{{ t('Search') }}</label>
      <input id="sq" name="q" type="search" value="{{ $q }}" placeholder="{{ t('Search safaris, parks and articles') }}" />
      <button type="submit" class="btn"><span class="bl">{{ t('Search') }}</span></button>
    </form>
    @if ($q !== '')
      <p class="sform__count">{{ fill(t('{n} results for “{q}”'), ['n' => $tours->count() + $destinations->count() + $posts->count(), 'q' => $q]) }}</p>
    @endif
  </x-page-head>

  @if ($q !== '' && $tours->isEmpty() && $destinations->isEmpty() && $posts->isEmpty())
    <section class="section"><div class="wrap">
      <p class="lede">{{ t('Nothing found. Try another word, or tell us what you are looking for and a guide will help.') }}</p>
      <p><a href="/safaris" class="link-arrow">{{ t('See all safaris') }}</a> &nbsp; <a href="/contact" class="link-arrow">{{ t('Plan my safari') }}</a></p>
    </div></section>
  @endif

  @if ($tours->isNotEmpty())
    <section class="section"><div class="wrap">
      <h2 class="sres__h">{{ t('Safaris') }} <small>{{ $tours->count() }}</small></h2>
      <div class="grid-3">@foreach ($tours as $tour)<x-tour-card :tour="$tour" />@endforeach</div>
    </div></section>
  @endif

  @if ($destinations->isNotEmpty())
    <section class="section section--sand"><div class="wrap">
      <h2 class="sres__h">{{ t('Destinations') }} <small>{{ $destinations->count() }}</small></h2>
      <ul class="sres__list">
        @foreach ($destinations as $d)
          <li><a href="/destinations/{{ $d['slug'] }}"><strong>{{ t($d['name']) }}</strong><span>{{ t($d['blurb']) }}</span></a></li>
        @endforeach
      </ul>
    </div></section>
  @endif

  @if ($posts->isNotEmpty())
    <section class="section"><div class="wrap">
      <h2 class="sres__h">{{ t('Blog') }} <small>{{ $posts->count() }}</small></h2>
      <div class="jgrid">@foreach ($posts as $p)<x-post-card :p="$p" />@endforeach</div>
    </div></section>
  @endif
</x-layout>
