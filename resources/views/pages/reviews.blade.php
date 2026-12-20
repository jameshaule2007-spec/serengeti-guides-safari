<x-layout title="Guest reviews" description="What guests say about their safari with Serengeti Guides Safari." page="reviews">
  <x-page-head kicker="Reviews" title="In our guests' <em>own words.</em>">
    <a href="{{ $site['social']['tripadvisor'] }}" class="link-arrow" rel="noopener">{{ t('See us on TripAdvisor') }}</a>
  </x-page-head>
  <section class="section">
    <div class="wrap">
      <ul class="plat reveal">
        @foreach ($platforms as $p)
          <li>
            <a href="{{ $p['url'] }}" target="_blank" rel="noopener">
              <strong>{{ number_format($p['score'], 1) }}</strong>
              <span class="plat__txt">
                <span class="plat__s" aria-hidden="true">★★★★★</span>
                <span class="plat__n">{{ t($p['name']) }} · {{ $p['count'] }} {{ t('reviews') }}</span>
              </span>
            </a>
          </li>
        @endforeach
      </ul>
      {{-- TODO: weka TripAdvisor widget au reviews halisi --}}
      <div class="rvgrid">
        @foreach ($reviews as $r)
          <figure class="rv reveal">
            <span class="rv__s" aria-hidden="true">★★★★★</span>
            <blockquote>“{{ t($r['text']) }}”</blockquote>
            <figcaption>
              <strong>{{ t($r['name']) }}</strong>, {{ t($r['from']) }}<small>{{ t($r['trip']) }} {{ t('· via') }} {{ t($r['source']) }}</small>
              @if (! empty($r['guide']))<a class="rguide" href="/guides/{{ $r['guide'] }}">{{ t('Guide') }}: {{ $guides[$r['guide']]['name'] ?? '' }}</a>@endif
            </figcaption>
          </figure>
        @endforeach
      </div>
    </div>
  </section>
</x-layout>
