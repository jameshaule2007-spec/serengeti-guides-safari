{{-- Kadi ya safari (ncha kali, kisanduku cheusi cha siku). Usiibadilishe bila mteja kuomba. --}}
@props(['tour', 'index' => 0])
@php
    $tones = ['sand', 'dusk', 'grass'];
    $rating = $tour['rating'] ?? null;
    $stars = $rating ? (int) round($rating) : 0;
@endphp
<article
  class="tc reveal"
  data-style="{{ $tour['style'] }}"
  data-level="{{ $tour['level'] }}"
  data-days="{{ $tour['days'] }}"
  data-price="{{ $tour['priceFrom'] }}"
  data-type="{{ $tour['tourType'] }}"
  data-parks="{{ implode('|', $tour['parks']) }}"
>
  <a href="/safaris/{{ $tour['slug'] }}" class="tc__link">
    <div class="tc__img">
      <x-photo :alt="$tour['image']" :tone="$tones[$index % 3]" ratio="4/3" />
      <div class="tc__days"><strong>{{ $tour['days'] }}</strong><span>{{ $tour['days'] === 1 ? 'day' : 'days' }}</span></div>
      <span class="tc__level">{{ $tour['level'] }}</span>
    </div>

    <div class="tc__body">
      <h3>{{ $tour['title'] }}</h3>
      <p class="tc__tags">
        <span>{{ $tour['tourType'] }} tour</span>
        <span>{{ $tour['accommodation'] }}</span>
        <span>{{ $tour['style'] }}</span>
      </p>
      <p class="tc__route">
        <span class="tc__label">You visit</span>
        @foreach ($tour['route'] as $r)@if (! $loop->first)<i aria-hidden="true">·</i>@endif<span>{{ $r }}</span>@endforeach
      </p>

      <div class="tc__foot">
        <p class="tc__price">
          <strong><x-price :usd="$tour['priceFrom']" />@if (! empty($tour['priceTo'])) – <x-price :usd="$tour['priceTo']" />@endif</strong>
          <small>per person (USD)</small>
        </p>
        @if ($rating)
          <p class="tc__rating" aria-label="Rated {{ $rating }} out of 5 from {{ $tour['reviewCount'] }} reviews">
            <span class="stars" aria-hidden="true">{{ str_repeat('★', $stars) }}{{ str_repeat('☆', 5 - $stars) }}</span>
            <span>{{ number_format($rating, 1) }} · {{ $tour['reviewCount'] }} reviews</span>
          </p>
        @endif
      </div>
      <span class="tc__cta">View safari</span>
    </div>
  </a>
</article>
