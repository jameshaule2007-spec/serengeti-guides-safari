{{-- Makala ya Blog: kundi, tarehe, muda wa kusoma, mwandishi (guide), yaliyomo (sticky), share,
     sehemu za makala, ushauri wa guide, kiungo cha "N … safaris", kuhusu mwandishi, safari husika, makala nyingine. --}}
@php
    $title = t($p['title']);
    $first = $author ? explode(' ', $author['name'])[0] : t('our guide');
    $url = url()->current();
@endphp
<x-layout :title="$p['title']" :description="$p['excerpt']" :schema="$schema" page="post">
  <article>
    <header class="ah">
      <div class="wrap">
        <a href="/blog" class="back">← {{ t('Blog') }}</a>
        <p class="ah__meta">
          <a href="/blog?cat={{ rawurlencode($p['category']) }}">{{ t($p['category']) }}</a>
          <time datetime="{{ $p['date'] }}">{{ \App\Support\Lang::date($p['date'], 'd MMMM y') }}</time>
          <span>{{ fill(t('{n} min read'), ['n' => $p['minutes']]) }}</span>
        </p>
        <h1>{{ $title }}</h1>
        <p class="lede">{{ t($p['excerpt']) }}</p>
        @if ($author)
          <a href="/guides/{{ $author['slug'] }}" class="byline">
            <x-photo :alt="t($author['image'])" :tone="$author['tone']" ratio="1/1" />
            <span><strong>{{ fill(t('By {name}'), ['name' => $author['name']]) }}</strong>{{ t($author['role']) }} · {{ fill(t('guiding since {year}'), ['year' => $author['since']]) }}</span>
          </a>
        @endif
      </div>
      <div class="wrap ah__img">
        <x-photo :alt="t($p['image'])" :tone="$p['tone']" ratio="21/9" :eager="true" />
      </div>
    </header>

    <div class="wrap abody">
      <aside class="aside">
        <nav class="toc" aria-labelledby="toc-h">
          <h2 id="toc-h">{{ t('In this article') }}</h2>
          <ol>@foreach ($sections as $s)<li><a href="#{{ $s['id'] }}">{{ t($s['h']) }}</a></li>@endforeach</ol>
        </nav>
        <div class="share">
          <h2>{{ t('Share') }}</h2>
          <a href="https://wa.me/?text={{ rawurlencode($title.' '.$url) }}" target="_blank" rel="noopener">WhatsApp</a>
          <a href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode($url) }}" target="_blank" rel="noopener">Facebook</a>
          <a href="mailto:?subject={{ rawurlencode($title) }}&body={{ rawurlencode($url) }}">{{ t('Email') }}</a>
          <button type="button" data-copy="{{ $url }}" data-done="{{ t('Link copied') }}">{{ t('Copy link') }}</button>
        </div>
      </aside>

      <div class="prose">
        @foreach ($sections as $s)
          <section id="{{ $s['id'] }}">
            <h2>{{ t($s['h']) }}</h2>
            @foreach ($s['p'] ?? [] as $para)<p>{{ t($para) }}</p>@endforeach
            @if (! empty($s['list']))<ul>@foreach ($s['list'] as $li)<li>{{ t($li) }}</li>@endforeach</ul>@endif
          </section>
        @endforeach

        @if ($p['tip'])
          <blockquote class="tip">
            <p class="kicker">{{ fill(t("{name}'s tip"), ['name' => $first]) }}</p>
            <p>“{{ t($p['tip']) }}”</p>
          </blockquote>
        @endif

        @if ($p['more'] && $moreCount > 0)
          <a href="/safaris?{{ $p['more']['q'] }}" class="more">
            <strong>{{ $moreCount }}</strong>
            <span>{{ fill(t('{label} you can book with us'), ['label' => t($p['more']['label'])]) }}<em>{{ t('See them all') }}</em></span>
          </a>
        @endif

        @if ($author)
          <div class="author">
            <x-photo :alt="t($author['image'])" :tone="$author['tone']" ratio="1/1" />
            <div>
              <p class="kicker">{{ t('About the author') }}</p>
              <h2>{{ $author['name'] }}</h2>
              <p>{{ t($author['bio'][0]) }}</p>
              <p class="author__lang">{{ t('Speaks') }} {{ implode(' · ', array_map('t', $author['languages'])) }}</p>
              <div class="author__btns">
                <a href="/contact?guide={{ $author['slug'] }}" class="btn has-ar"><span class="bl">{{ fill(t('Travel with {name}'), ['name' => $first]) }}</span><x-arrow /></a>
                <a href="/guides/{{ $author['slug'] }}" class="btn btn--ghost"><span class="bl">{{ fill(t('Meet {name}'), ['name' => $first]) }}</span></a>
              </div>
            </div>
          </div>
        @endif
      </div>
    </div>
  </article>

  @if ($related->isNotEmpty())
    <section class="section section--sand">
      <div class="wrap">
        <div class="sechead reveal">
          <p class="sechead__sub">{{ t('Make it real') }}</p>
          <h2>{!! t('Safaris that go <em>there.</em>') !!}</h2>
        </div>
        <div class="grid-3">@foreach ($related as $i => $t)<x-tour-card :tour="$t" :index="$i" />@endforeach</div>
        <p class="exp__mix reveal"><a href="/safaris" class="link-arrow">{{ t('All safaris') }}</a></p>
      </div>
    </section>
  @endif

  <section class="section">
    <div class="wrap">
      <div class="sechead reveal">
        <p class="sechead__sub">{{ t('Keep reading') }}</p>
        <h2>{!! t('More from <em>the field.</em>') !!}</h2>
      </div>
      <div class="jgrid">@foreach ($more as $r)<x-post-card :p="$r" />@endforeach</div>
      <p class="exp__mix reveal"><a href="/blog" class="link-arrow">{{ t('All stories') }}</a></p>
    </div>
  </section>

  @push('scripts')
    <script>
      // Kitufe cha "Copy link"
      document.querySelectorAll('[data-copy]').forEach((b) => b.addEventListener('click', async () => {
        try { await navigator.clipboard.writeText(b.dataset.copy || ''); b.textContent = b.dataset.done || 'Link copied'; }
        catch (e) { prompt('', b.dataset.copy); }
      }));
    </script>
  @endpush
</x-layout>
