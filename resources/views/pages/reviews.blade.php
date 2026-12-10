@php($guides = \App\Support\Content::guides())
<x-layout page="reviews" title="Guest reviews" description="What guests say about their safari with Serengeti Guides Safari.">
  <x-page-head kicker="Reviews" title="In our guests' <em>own words.</em>">
    <a href="{{ $site['social']['tripadvisor'] }}" class="link-arrow" rel="noopener">See us on TripAdvisor</a>
  </x-page-head>
  <section class="section">
    <div class="wrap">
      <ul class="plat">
        @foreach ($platforms as $p)
          <li><a href="{{ $p['url'] }}" target="_blank" rel="noopener"><span>{{ $p['name'] }}</span><strong>{{ number_format($p['score'], 1) }}</strong><small>★★★★★ · {{ $p['count'] }} reviews</small></a></li>
        @endforeach
      </ul>
    </div>
    <div class="wrap list">
      {{-- TODO: weka TripAdvisor widget au reviews halisi --}}
      @foreach ($reviews as $r)
        <blockquote class="reveal">
          <p>“{{ $r['text'] }}”</p>
          <footer>{{ $r['name'] }}, {{ $r['from'] }} <span>· {{ $r['trip'] }} · {{ $r['source'] }}</span>
            @if (! empty($r['guide']))
              <a class="rguide" href="/guides/{{ $r['guide'] }}">Guide: {{ $guides->firstWhere('slug', $r['guide'])['name'] ?? '' }}</a>
            @endif
          </footer>
        </blockquote>
      @endforeach
    </div>
  </section>
</x-layout>
