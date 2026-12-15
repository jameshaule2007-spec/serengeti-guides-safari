@php
    $date = \Carbon\Carbon::parse($p['date']);
    $first = $author ? explode(' ', $author['name'])[0] : 'our guide';
    $url = url()->current();
    $sid = fn ($h) => \Illuminate\Support\Str::slug($h);
@endphp
<x-layout page="post" :title="$p['title']" :description="$p['excerpt']" :schema="$schema">
  <article>
    {{-- ============ KICHWA ============ --}}
    <header class="ah">
      <div class="wrap">
        <a href="/journal" class="back">← Journal</a>
        <p class="ah__meta">
          <a href="/journal?cat={{ urlencode($p['category']) }}">{{ $p['category'] }}</a>
          <time datetime="{{ $p['date'] }}">{{ $date->format('j F Y') }}</time>
          <span>{{ $p['minutes'] }} min read</span>
        </p>
        <h1>{{ $p['title'] }}</h1>
        <p class="lede">{{ $p['excerpt'] }}</p>
        @if ($author)
          <a href="/guides/{{ $p['author'] }}" class="byline">
            <x-photo :alt="$author['image']" :tone="$author['tone']" ratio="1/1" />
            <span><strong>By {{ $author['name'] }}</strong>{{ $author['role'] }} · guiding since {{ $author['since'] }}</span>
          </a>
        @endif
      </div>
      <div class="wrap ah__img">
        <x-photo :alt="$p['image']" :tone="$p['tone']" ratio="21/9" eager />
      </div>
    </header>

    {{-- ============ MAKALA + PEMBENI ============ --}}
    <div class="wrap abody">
      <aside class="aside">
        <nav class="toc" aria-labelledby="toc-h">
          <h2 id="toc-h">In this article</h2>
          <ol>
            @foreach ($p['body'] as $s)<li><a href="#{{ $sid($s['h']) }}">{{ $s['h'] }}</a></li>@endforeach
          </ol>
        </nav>
        <div class="share">
          <h2>Share</h2>
          <a href="https://wa.me/?text={{ urlencode($p['title'].' '.$url) }}" target="_blank" rel="noopener">WhatsApp</a>
          <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($url) }}" target="_blank" rel="noopener">Facebook</a>
          <a href="mailto:?subject={{ rawurlencode($p['title']) }}&body={{ rawurlencode($url) }}">Email</a>
          <button type="button" data-copy="{{ $url }}">Copy link</button>
        </div>
      </aside>

      <div class="prose">
        @foreach ($p['body'] as $s)
          <section id="{{ $sid($s['h']) }}">
            <h2>{{ $s['h'] }}</h2>
            @foreach ($s['p'] ?? [] as $para)<p>{{ $para }}</p>@endforeach
            @if (! empty($s['list']))
              <ul>@foreach ($s['list'] as $li)<li>{{ $li }}</li>@endforeach</ul>
            @endif
          </section>
        @endforeach

        @if (! empty($p['tip']))
          <blockquote class="tip">
            <p class="kicker">{{ $first }}’s tip</p>
            <p>“{{ $p['tip'] }}”</p>
          </blockquote>
        @endif

        @if ($more && $more['count'])
          <a href="/safaris?{{ $more['q'] }}" class="more">
            <strong>{{ $more['count'] }}</strong>
            <span>{{ $more['label'] }} you can book with us<em>See them all</em></span>
          </a>
        @endif

        {{-- Mwandishi (kama SafariBookings) --}}
        @if ($author)
          <div class="author">
            <x-photo :alt="$author['image']" :tone="$author['tone']" ratio="1/1" />
            <div>
              <p class="kicker">About the author</p>
              <h2>{{ $author['name'] }}</h2>
              <p>{{ $author['bio'][0] }}</p>
              <p class="author__lang">Speaks {{ implode(' · ', $author['languages']) }}</p>
              <div class="author__btns">
                <a href="/contact?guide={{ $p['author'] }}" class="btn">Travel with {{ $first }}</a>
                <a href="/guides/{{ $p['author'] }}" class="btn btn--ghost">Meet {{ $first }}</a>
              </div>
            </div>
          </div>
        @endif
      </div>
    </div>
  </article>

  {{-- ============ SAFARI ZINAZOHUSIANA ============ --}}
  @if ($tours->isNotEmpty())
    <section class="section section--sand">
      <div class="wrap">
        <div class="head-row reveal">
          <div><p class="kicker">Make it real</p><h2>Safaris that go <em>there.</em></h2></div>
          <a href="/safaris" class="link-arrow">All safaris</a>
        </div>
        <div class="grid-3">
          @foreach ($tours as $i => $t)
            <x-tour-card :tour="$t" :index="$i" />
          @endforeach
        </div>
      </div>
    </section>
  @endif

  {{-- ============ MAKALA NYINGINE ============ --}}
  <section class="section">
    <div class="wrap">
      <div class="head-row reveal">
        <div><p class="kicker">Keep reading</p><h2>More from <em>the field.</em></h2></div>
        <a href="/journal" class="link-arrow">All stories</a>
      </div>
      <div class="jgrid">
        @foreach ($related as $r)
          <x-post-card :p="$r" :author="\App\Support\Content::guide($r['author'])" />
        @endforeach
      </div>
    </div>
  </section>


  @push('scripts')
    <script src="{{ asset('js/journal.js') }}?v={{ @filemtime(public_path('js/journal.js')) }}" defer></script>
  @endpush
</x-layout>
