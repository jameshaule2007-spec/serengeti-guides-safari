<x-layout :title="$tour['title']" :description="$tour['summary']" :schema="$schema" page="safari">
  <header class="th">
    <div class="wrap th__grid">
      <div class="th__text">
        <a href="/safaris" class="back">{{ t('← All safaris') }}</a>
        <p class="kicker">{{ t($tour['kicker']) }}</p>
        <h1>{{ t($tour['title']) }}</h1>
        <p class="lede">{{ t($tour['summary']) }}</p>
      </div>
      <x-photo :alt="t($tour['image'])" tone="dusk" ratio="4/5" :eager="true" />
    </div>
  </header>

  <div class="facts">
    <div class="wrap facts__in">
      <div><span>{{ t('Duration') }}</span>{{ $tour['days'] }} {{ t($tour['days'] === 1 ? 'day' : 'days') }}</div>
      <div><span>{{ t('Comfort') }}</span>{{ t($tour['level']) }}</div>
      <div><span>{{ t('Tour type') }}</span>{{ t($tour['tourType']) }}</div>
      <div><span>{{ t('Stay') }}</span>{{ t($tour['accommodation']) }}</div>
      <div><span>{{ t('Best time') }}</span>{{ t($tour['bestMonths']) }}</div>
      <div><span>{{ t('Price pp') }}</span><x-price :usd="$tour['priceFrom']" />@if (! empty($tour['priceTo'])) – <x-price :usd="$tour['priceTo']" />@endif</div>
    </div>
  </div>

  <section class="section">
    <div class="wrap layout">
      <div class="main">
        <h2>{{ t('Route') }}</h2>
        <ol class="route">
          @foreach ($tour['route'] as $i => $r)
            <li><span>{{ $i === 0 ? t('Start') : ($i === count($tour['route']) - 1 ? t('End') : fill(t('Stop {n}'), ['n' => $i])) }}</span>{{ t($r) }}</li>
          @endforeach
        </ol>

        <h2>{{ t('Highlights') }}</h2>
        <ul class="hl">@foreach ($tour['highlights'] as $h)<li>{{ t($h) }}</li>@endforeach</ul>

        <h2>{{ t('Day by day') }}</h2>
        <ol class="days">
          @foreach ($tour['itinerary'] as $i => $d)
            <li>
              <details @if ($i === 0) open @endif>
                <summary><span class="days__n">{{ t('Day') }} {{ $i + 1 }}</span><span class="days__t">{{ t($d['title']) }}</span></summary>
                <div class="days__body">
                  <p>{{ t($d['body']) }}</p>
                  @if (! empty($d['stay']) || ! empty($d['meals']))
                    <p class="days__meta">
                      @if (! empty($d['stay']))<span>{{ t('Stay:') }} {{ t($d['stay']) }}</span>@endif
                      @if (! empty($d['meals']))<span>{{ t('Meals:') }} {{ t($d['meals']) }}</span>@endif
                    </p>
                  @endif
                </div>
              </details>
            </li>
          @endforeach
        </ol>

        <div class="incl">
          <div><h3>{{ t('Included') }}</h3><ul>@foreach ($tour['included'] as $x)<li>{{ t($x) }}</li>@endforeach</ul></div>
          <div><h3>{{ t('Not included') }}</h3><ul class="no">@foreach ($tour['excluded'] as $x)<li>{{ t($x) }}</li>@endforeach</ul></div>
        </div>
      </div>

      <aside class="book">
        <div class="book__card">
          <p class="kicker">{{ t('Enquire') }}</p>
          <p class="book__price">{{ t('From') }} <strong><x-price :usd="$tour['priceFrom']" /></strong><br /><small>@if (! empty($tour['priceTo'])){{ t('up to') }} <x-price :usd="$tour['priceTo']" /> · @endif{{ t('per person, sharing, 2+ guests') }}</small></p>
          @if (! empty($tour['rating']))
            <p class="book__rating"><span>{{ str_repeat('★', (int) round($tour['rating'])) }}</span> {{ number_format($tour['rating'], 1) }} · {{ fill(t('{n} reviews'), ['n' => $tour['reviewCount'] ?? 0]) }}</p>
          @endif
          <a href="/contact?tour={{ $tour['slug'] }}" class="btn has-ar"><span class="bl">{{ t('Request this safari') }}</span><x-arrow /></a>
          <a href="{{ whatsapp_link("Hello! I'm interested in \"{$tour['title']}\".") }}" class="btn btn--ghost" target="_blank" rel="noopener"><span class="bl">{{ t('Ask on WhatsApp') }}</span></a>
          <x-currency-select />
          <p class="book__note">{{ t('Reply from a guide within 24 hours. No payment needed to enquire.') }}</p>
        </div>
      </aside>
    </div>
  </section>

  <section class="section section--sand">
    <div class="wrap">
      <div class="sechead reveal">
        <p class="sechead__sub">{{ t('You might also like') }}</p>
        <h2>{{ t('Other safaris') }} <em>{{ t('to consider.') }}</em></h2>
      </div>
      <div class="grid-3">@foreach ($related as $i => $t)<x-tour-card :tour="$t" :index="$i" />@endforeach</div>
    </div>
  </section>
</x-layout>
