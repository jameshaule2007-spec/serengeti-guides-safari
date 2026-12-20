@php
    $tones = ['sand', 'grass', 'dusk', 'night', 'sand'];
    $parks = $destinations->where('slug', '!=', 'zanzibar');
    $coast = $destinations->where('slug', 'zanzibar');
@endphp
<x-layout title="Destinations" description="Serengeti, Ngorongoro Crater, Tarangire, Lake Manyara and Zanzibar — where we take our guests in Tanzania." page="destinations">
  <x-page-head kicker="Destinations" title="Northern Tanzania, <em>and the coast.</em>" lede="Five places, one loop. Most safaris combine two or three parks, and many end on the beach in Zanzibar." />

  {{-- Paneli iliyokuwa kwenye menu ya juu, sasa iko hapa --}}
  <section class="dpanel">
    <div class="wrap dpanel__in">
      <div class="dpanel__media">
        <x-photo :alt="t('Lone acacia on the Serengeti plains at golden hour')" tone="sand" ratio="4/5" />
        <p class="dpanel__cap">{{ t('Northern Tanzania’s great parks, and the Indian Ocean coast.') }}</p>
      </div>
      <div class="dpanel__cols">
        <div>
          <p class="dpanel__h">{{ t('National parks') }}</p>
          <ul>@foreach ($parks as $d)<li><a href="/destinations/{{ $d['slug'] }}">{{ t($d['name']) }}<small>{{ t("Best: {$d['best']}") }}</small></a></li>@endforeach</ul>
        </div>
        <div>
          <p class="dpanel__h">{{ t('Beach & islands') }}</p>
          <ul>@foreach ($coast as $d)<li><a href="/destinations/{{ $d['slug'] }}">{{ t($d['name']) }}<small>{{ t('Safari & beach combos') }}</small></a></li>@endforeach</ul>
        </div>
        <div>
          <p class="dpanel__h">{{ t('Plan around nature') }}</p>
          <ul>
            <li><a href="/great-migration">{{ t('Migration month by month') }}</a></li>
            <li><a href="/blog/best-time-to-visit-serengeti">{{ t('Best time to visit') }}</a></li>
            <li><a href="/blog/what-to-pack-for-safari">{{ t('What to pack') }}</a></li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  {{-- Vivutio kwa mfumo wa kadi (ombi la mteja) --}}
  <section class="section">
    <div class="wrap">
      <div class="dgrid">
        @foreach ($destinations as $i => $d)
          @php($count = $stats[$d['slug']]['count'])
          <article class="dc reveal" id="{{ $d['slug'] }}">
            <a href="/destinations/{{ $d['slug'] }}" class="dc__link">
              <x-photo :alt="t($d['image'])" :tone="$tones[$i]" ratio="4/5" class="dc__bg" />
              <span class="dc__tag">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 20l6-11 4 6 3-4 5 9z" /></svg>
                {{ t($d['slug'] === 'zanzibar' ? 'Beach & islands' : 'National park') }}
              </span>
              <div class="dc__body">
                <p class="dc__kicker">{{ t('Best time') }}{{ lang() === 'fr' ? "\u{00a0}: " : ': ' }}{{ t($d['best']) }}</p>
                <h2>{{ t($d['name']) }}</h2>
                <p class="dc__meta">
                  <span>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z" /><circle cx="12" cy="9.5" r="2.5" /></svg>
                    {{ t($d['drive']) }}
                  </span>
                  <span>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>
                    {{ fill(t($count === 1 ? '{n} safari' : '{n} safaris'), ['n' => $count]) }}
                  </span>
                </p>
                <p class="dc__price">{{ t('From') }} <strong><x-price :usd="$stats[$d['slug']]['from']" /></strong> {{ t('per adult') }}</p>
                <p class="dc__sub">{{ t($d['size']) }} · {{ t('Private safari with your own guide') }}</p>
                <span class="dc__cta">{{ t('View more') }}<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg></span>
              </div>
            </a>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  <section class="section section--dark">
    <div class="wrap dcta reveal">
      <div>
        <p class="kicker">{{ t('Combine them') }}</p>
        <h2>{!! t('Not sure where <em>to start?</em>') !!}</h2>
        <p class="lede">{{ t('Tell us how many days you have and what you want to see. A guide will put the parks in the right order for you.') }}</p>
      </div>
      <div class="dcta__btns">
        <a href="/contact" class="btn btn--light has-ar"><span class="bl">{{ t('Plan my safari') }}</span><x-arrow /></a>
        <a href="/great-migration" class="link-arrow">{{ t('Migration month by month') }}</a>
      </div>
    </div>
  </section>
</x-layout>
