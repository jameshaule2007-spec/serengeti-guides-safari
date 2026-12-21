@php
    $tones = ['sand', 'grass', 'dusk', 'night', 'sand'];
    // maeneo ya Tanzania: kila kundi lina kichwa chake (resources/data/content.php → region)
    $groups = [
        ['key' => ['north'], 'id' => 'north', 'sub' => 'Northern circuit', 'h' => 'The classic', 'em' => 'northern parks.', 'text' => 'Serengeti, Ngorongoro, Tarangire and their neighbours are a few hours apart by road from Arusha. This is where most first safaris happen.', 'tag' => 'Northern circuit'],
        ['key' => ['south', 'west'], 'id' => 'south-west', 'sub' => 'South & west', 'h' => 'Wild and', 'em' => 'far from the crowds.', 'text' => 'Big rivers, huge parks and chimpanzees on Lake Tanganyika. Most are reached by light aircraft, and you will see very few other vehicles.', 'tag' => 'South & west'],
        ['key' => ['coast'], 'id' => 'coast', 'sub' => 'Beach & islands', 'h' => 'The Indian', 'em' => 'Ocean coast.', 'text' => 'White sand, coral reefs and Swahili history. The perfect end to a safari, a short flight away.', 'tag' => 'Beach & islands'],
    ];
@endphp
<x-layout title="Destinations" description="Every corner of Tanzania: Serengeti, Ngorongoro, Kilimanjaro, Ruaha, Nyerere, Mahale, Zanzibar and more, with local guides." page="destinations">
  <x-page-head kicker="Destinations" title="All of Tanzania, <em>one team.</em>" lede="From the northern parks to the wild south, the chimpanzee forests of the west and the islands of the Indian Ocean. Pick a place, or let us combine them for you." />

  {{-- Paneli iliyokuwa kwenye menu ya juu, sasa iko hapa --}}
  <section class="dpanel">
    <div class="wrap dpanel__in">
      <div class="dpanel__media">
        <x-photo :alt="t('Lone acacia on the Serengeti plains at golden hour')" tone="sand" ratio="4/5" />
        <p class="dpanel__cap">{{ t('Every corner of Tanzania: the northern circuit, the wild south and west, and the islands.') }}</p>
      </div>
      <div class="dpanel__cols">
        @foreach ($groups as $g)
          <div>
            <p class="dpanel__h"><a href="#{{ $g['id'] }}">{{ t($g['sub']) }}</a></p>
            <ul>@foreach ($destinations->whereIn('region', $g['key']) as $d)<li><a href="/destinations/{{ $d['slug'] }}">{{ t($d['name']) }}<small>{{ t("Best: {$d['best']}") }}</small></a></li>@endforeach</ul>
          </div>
        @endforeach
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

  {{-- Vivutio kwa mfumo wa kadi, kwa makundi ya maeneo --}}
  @foreach ($groups as $gi => $g)
    <section @class(['section', 'section--sand' => $gi === 1]) id="{{ $g['id'] }}">
      <div class="wrap">
        <div class="sechead reveal">
          <p class="sechead__sub">{{ t($g['sub']) }}</p>
          <h2>{{ t($g['h']) }} <em>{{ t($g['em']) }}</em></h2>
          <p class="sechead__text">{{ t($g['text']) }}</p>
        </div>
        <div class="dgrid">
        @foreach ($destinations->whereIn('region', $g['key'])->values() as $i => $d)
          @php($count = $stats[$d['slug']]['count'])
          <article class="dc reveal" id="{{ $d['slug'] }}">
            <a href="/destinations/{{ $d['slug'] }}" class="dc__link">
              <x-photo :alt="t($d['image'])" :tone="$tones[$i % count($tones)]" ratio="4/5" class="dc__bg" />
              <span class="dc__tag">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 20l6-11 4 6 3-4 5 9z" /></svg>
                {{ t($g['tag']) }}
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
                    {{ $count > 0 ? fill(t($count === 1 ? '{n} safari' : '{n} safaris'), ['n' => $count]) : t('Custom trip') }}
                  </span>
                </p>
                @if ($count > 0)
                  <p class="dc__price">{{ t('From') }} <strong><x-price :usd="$stats[$d['slug']]['from']" /></strong> {{ t('per adult') }}</p>
                @else
                  <p class="dc__price">{{ t('Tailor-made trip on request') }}</p>
                @endif
                <p class="dc__sub">{{ t($d['size']) }} · {{ t('Private safari with your own guide') }}</p>
                <span class="dc__cta">{{ t('View more') }}</span>
              </div>
            </a>
          </article>
        @endforeach
        </div>
      </div>
    </section>
  @endforeach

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
