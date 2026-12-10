<x-layout page="safari" :title="$tour['title']" :description="$tour['summary']" :schema="$schema">
  <header class="th">
    <div class="wrap th__grid">
      <div class="th__text">
        <a href="/safaris" class="back">← All safaris</a>
        <p class="kicker">{{ $tour['kicker'] }}</p>
        <h1>{{ $tour['title'] }}</h1>
        <p class="lede">{{ $tour['summary'] }}</p>
      </div>
      <x-photo :alt="$tour['image']" tone="dusk" ratio="4/5" :eager="true" />
    </div>
  </header>

  <div class="facts">
    <div class="wrap facts__in">
      <div><span>Duration</span>{{ $tour['days'] }} {{ $tour['days'] === 1 ? 'day' : 'days' }}</div>
      <div><span>Comfort</span>{{ $tour['level'] }}</div>
      <div><span>Tour type</span>{{ $tour['tourType'] }}</div>
      <div><span>Stay</span>{{ $tour['accommodation'] }}</div>
      <div><span>Best time</span>{{ $tour['bestMonths'] }}</div>
      <div><span>Price pp</span><x-price :usd="$tour['priceFrom']" />@if (! empty($tour['priceTo'])) – <x-price :usd="$tour['priceTo']" />@endif</div>
    </div>
  </div>

  <section class="section">
    <div class="wrap layout">
      <div class="main">
        <h2>Route</h2>
        <ol class="route">
          @foreach ($tour['route'] as $i => $r)
            <li><span>{{ $loop->first ? 'Start' : ($loop->last ? 'End' : "Stop {$i}") }}</span>{{ $r }}</li>
          @endforeach
        </ol>

        <h2>Highlights</h2>
        <ul class="hl">@foreach ($tour['highlights'] as $h)<li>{{ $h }}</li>@endforeach</ul>

        <h2>Day by day</h2>
        <ol class="days">
          @foreach ($tour['itinerary'] as $i => $d)
            <li>
              <details @if ($i === 0) open @endif>
                <summary><span class="days__n">Day {{ $i + 1 }}</span><span class="days__t">{{ $d['title'] }}</span></summary>
                <div class="days__body">
                  <p>{{ $d['body'] }}</p>
                  @if (! empty($d['stay']) || ! empty($d['meals']))
                    <p class="days__meta">
                      @if (! empty($d['stay']))<span>Stay: {{ $d['stay'] }}</span>@endif
                      @if (! empty($d['meals']))<span>Meals: {{ $d['meals'] }}</span>@endif
                    </p>
                  @endif
                </div>
              </details>
            </li>
          @endforeach
        </ol>

        <div class="incl">
          <div><h3>Included</h3><ul>@foreach ($tour['included'] as $x)<li>{{ $x }}</li>@endforeach</ul></div>
          <div><h3>Not included</h3><ul class="no">@foreach ($tour['excluded'] as $x)<li>{{ $x }}</li>@endforeach</ul></div>
        </div>
      </div>

      <aside class="book">
        <div class="book__card">
          <p class="kicker">Enquire</p>
          <p class="book__price">From <strong><x-price :usd="$tour['priceFrom']" /></strong><br /><small>@if (! empty($tour['priceTo']))up to <x-price :usd="$tour['priceTo']" /> · @endif per person, sharing, 2+ guests</small></p>
          @if (! empty($tour['rating']))
            <p class="book__rating"><span>{{ str_repeat('★', (int) round($tour['rating'])) }}</span> {{ number_format($tour['rating'], 1) }} · {{ $tour['reviewCount'] }} reviews</p>
          @endif
          <a href="/contact?tour={{ $tour['slug'] }}" class="btn">Request this safari</a>
          <a href="{{ whatsapp_link("Hello! I'm interested in \"{$tour['title']}\".") }}" class="btn btn--ghost" target="_blank" rel="noopener">Ask on WhatsApp</a>
          <x-currency-select />
          <p class="book__note">Reply from a guide within 24 hours. No payment needed to enquire.</p>
        </div>
      </aside>
    </div>
  </section>

  <section class="section section--sand">
    <div class="wrap">
      <p class="kicker">You might also like</p>
      <div class="grid-3">
        @foreach ($related as $i => $t)
          <x-tour-card :tour="$t" :index="$i" />
        @endforeach
      </div>
    </div>
  </section>
</x-layout>
