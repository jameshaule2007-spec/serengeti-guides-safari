{{-- Kadi ya safari: mtindo wa brunoafricansafari.com (mteja aliomba, Des 2026).
     Picha juu, kichwa kikubwa, mistari yenye aikoni (muda, njia, bei), kitufe cha khaki katikati. --}}
@props(['tour', 'index' => 0])
@php
    $tones = ['sand', 'dusk', 'grass'];
    $days = (int) $tour['days'];
    $nights = $days - 1;
    $duration = $days === 1
        ? t('1 Day')
        : fill(t($nights === 1 ? '{n} Night / {d} Days' : '{n} Nights / {d} Days'), ['n' => $nights, 'd' => $days]);
@endphp
<article
  class="tc reveal"
  data-style="{{ $tour['style'] }}"
  data-level="{{ $tour['level'] }}"
  data-days="{{ $tour['days'] }}"
  data-price="{{ $tour['priceFrom'] }}"
  data-type="{{ $tour['tourType'] }}"
  data-parks="{{ implode('|', array_map('t', $tour['parks'])) }}"
>
  <a href="/safaris/{{ $tour['slug'] }}" class="tc__link">
    <div class="tc__img">
      <x-photo :alt="t($tour['image'])" :tone="$tones[$index % 3]" ratio="7/4" />
    </div>

    <div class="tc__body">
      <h3>{{ t($tour['title']) }}</h3>
      <ul class="tc__facts">
        <li>
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 12a9 9 0 1 0 2.6-6.4"/><path d="M3 4v4h4"/><path d="M12 7v5l3 2"/></svg>
          <span>{{ $duration }}</span>
        </li>
        <li>
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-6-5.3-6-10.5a6 6 0 0 1 12 0C18 15.7 12 21 12 21z"/><circle cx="12" cy="10.5" r="2.2"/><path d="M7.5 18.5c-2.2.4-3.5 1.1-3.5 1.8C4 21.3 7.6 22 12 22s8-.7 8-1.7c0-.7-1.3-1.4-3.5-1.8"/></svg>
          <span>{{ implode(' | ', array_map('t', $tour['route'])) }}</span>
        </li>
        <li>
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.6 13.4l-7.2 7.2a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z"/><circle cx="7.5" cy="7.5" r="1.3"/></svg>
          <span>{{ t('From') }} <strong><x-price :usd="$tour['priceFrom']" /></strong> {{ t('per person (USD)') }}</span>
        </li>
      </ul>
      <span class="tc__cta">{{ t('View more') }}</span>
    </div>
  </a>
</article>
