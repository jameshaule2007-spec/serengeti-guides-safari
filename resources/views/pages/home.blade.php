<x-layout page="home" :overlay-header="true">
  {{-- ============ HERO ============ --}}
  <section class="hero">
    <div class="hero__media">
      {{-- TODO: weka video halisi: <video autoplay muted loop playsinline poster="/images/hero.jpg"><source src="/video/hero.mp4" type="video/mp4"></video> --}}
      <x-photo alt="Hero video — guide's vehicle on the plains at dawn" tone="night" ratio="auto" class="hero__ph" :eager="true" />
    </div>
    <div class="wrap hero__content">
      <p class="kicker">Private safaris · Northern Tanzania</p>
      <h1>The Serengeti,<br /><em>read by someone</em><br />who grew up in it.</h1>
      <div class="hero__foot">
        <p class="lede">Tanzanian-owned. Guide-led. Every safari is private and built around you, not a brochure.</p>
        <div class="hero__ctas">
          <a href="/contact" class="btn btn--light">Plan my safari</a>
          <a href="/safaris" class="link-arrow">See all safaris</a>
        </div>
      </div>

      {{-- Search ya haraka: inapeleka /safaris na filters --}}
      <form class="search" action="/safaris" method="get" role="search" aria-label="Find a safari">
        <div class="search__f">
          <label for="s-park">Where to</label>
          <select id="s-park" name="park">
            <option value="">Anywhere in Tanzania</option>
            @foreach ($destinations as $d)
              <option value="{{ park_key($d['name']) }}">{{ $d['name'] }}</option>
            @endforeach
          </select>
        </div>
        <div class="search__f">
          <label for="s-days">How long</label>
          <select id="s-days" name="days">
            <option value="">Any length</option>
            <option value="1-3">1 – 3 days</option>
            <option value="4-6">4 – 6 days</option>
            <option value="7-99">7+ days</option>
          </select>
        </div>
        <div class="search__f">
          <label for="s-level">Comfort</label>
          <select id="s-level" name="level">
            <option value="">All levels</option>
            @foreach ($levels as $l)
              <option value="{{ $l['key'] }}">{{ $l['title'] }}</option>
            @endforeach
          </select>
        </div>
        <button type="submit" class="search__go">Show {{ $tours->count() }} safaris</button>
      </form>
    </div>
    <div class="hero__now" aria-live="polite">
      <span>Right now, the herds are in</span>
      <strong>{{ $now['area'] }}</strong>
    </div>
  </section>

  <div class="trust">
    <div class="wrap trust__in">
      <span><strong>★ 4.9</strong> on TripAdvisor</span>
      <span><strong>100%</strong> private vehicles</span>
      <span><strong>24h</strong> reply from a real guide</span>
      <span><strong>TALA</strong> licensed, Arusha</span>
    </div>
  </div>

  {{-- ============ INTRO / TRUST ============ --}}
  <section class="section">
    <div class="wrap split">
      <div class="reveal">
        <p class="kicker">Who we are</p>
        <h2>We are guides first. A company second.</h2>
      </div>
      <div class="reveal">
        <p class="lede">
          Serengeti Guides Safari was started by guides who spent years driving for other companies. We wanted to run safaris
          the way we would want them: unhurried, honest about what you will see, and with the person who plans your trip also
          the person who drives it.
        </p>
        <a href="/about" class="link-arrow">Our story</a>
      </div>
    </div>
    <div class="wrap stats reveal">
      <div><strong>18</strong><span>years guiding in the Serengeti</span></div>
      <div><strong>100%</strong><span>private, never shared vehicles</span></div>
      <div><strong>4.9</strong><span>average rating on TripAdvisor</span></div>
      <div><strong>TALA</strong><span>licensed operator, Arusha</span></div>
    </div>
  </section>

  {{-- ============ EXPERIENCES ============ --}}
  <section class="section section--tight">
    <div class="wrap">
      <div class="head-row reveal">
        <div><p class="kicker">Ways to travel</p><h2>One country, <em>four kinds of trip.</em></h2></div>
        <a href="/contact" class="link-arrow">Mix them together</a>
      </div>
      <div class="exp">
        @foreach ($experiences as $e)
          <a href="{{ $e['href'] }}" class="exp__i reveal">
            <x-photo :alt="$e['img']" :tone="$e['tone']" ratio="3/4" />
            <span class="exp__c">{{ $e['count'] }}</span>
            <div class="exp__t">
              <h3>{{ $e['title'] }}</h3>
              <p>{{ $e['text'] }}</p>
            </div>
          </a>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ============ FEATURED SAFARIS ============ --}}
  <section class="section section--sand">
    <div class="wrap">
      <div class="head-row reveal">
        <div>
          <p class="kicker">Safaris</p>
          <h2>Starting points, <em>not packages.</em></h2>
        </div>
        <a href="/safaris" class="link-arrow">All safaris</a>
      </div>
      <div class="grid-3">
        @foreach ($featured as $i => $t)
          <x-tour-card :tour="$t" :index="$i" />
        @endforeach
      </div>
    </div>
  </section>

  {{-- ============ MIGRATION TEASER ============ --}}
  <section class="section section--dark">
    <div class="wrap">
      <div class="split">
        <div class="reveal">
          <p class="kicker">The Great Migration</p>
          <h2>Two million animals. <em>One loop.</em> Every year.</h2>
        </div>
        <p class="lede reveal">
          The herds never stop moving. Pick a month and we'll tell you exactly where they should be, and where we'd park the car.
        </p>
      </div>
      <ol class="months reveal">
        @foreach ($migration as $i => $m)
          <li @class(['is-now' => $i === $monthNow])>
            <span class="months__m">{{ $m['m'] }}</span>
            <span class="months__a">{{ $m['area'] }}</span>
          </li>
        @endforeach
      </ol>
      <a href="/great-migration" class="btn btn--light">Month-by-month map</a>
    </div>
  </section>

  {{-- ============ DAY TRIPS (wazo kutoka Suricata) ============ --}}
  <section class="section">
    <div class="wrap">
      <div class="head-row reveal">
        <div><p class="kicker">Short on time?</p><h2>Day trips <em>from Arusha.</em></h2></div>
        <a href="/safaris?style=Day+trip" class="link-arrow">All day trips</a>
      </div>
      <div class="grid-3">
        @foreach ($dayTrips as $i => $t)
          <x-tour-card :tour="$t" :index="$i + 1" />
        @endforeach
      </div>
    </div>
  </section>

  {{-- ============ GUIDES ============ --}}
  <section class="section">
    <div class="wrap">
      <div class="head-row reveal">
        <div>
          <p class="kicker">Your guide</p>
          <h2>The person next to you <em>matters most.</em></h2>
        </div>
        <a href="/guides" class="link-arrow">Meet all guides</a>
      </div>
      <div class="grid-3">
        @foreach ($guides as $g)
          <a href="/guides/{{ $g['slug'] }}" class="guide reveal">
            <x-photo :alt="$g['image']" :tone="$g['tone']" ratio="3/4" />
            <div class="guide__cap">
              <p class="guide__q">“{{ $g['quote'] }}”</p>
              <p class="guide__n">{{ $g['name'] }}<span>{{ $g['role'] }} · {{ date('Y') - $g['since'] }} yrs</span></p>
            </div>
          </a>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ============ WHY US ============ --}}
  <section class="section section--dark">
    <div class="wrap">
      <div class="split reveal">
        <div><p class="kicker">Why travel with us</p><h2>Small company. <em>Big difference.</em></h2></div>
        <p class="lede">Most safaris in Tanzania are sold by one company and run by another. Ours are planned, driven and answered by the same people.</p>
      </div>
      <ul class="why">
        @foreach ($reasons as $i => $r)
          <li class="reveal"><span>{{ pad2($i + 1) }}</span><h3>{{ $r['t'] }}</h3><p>{{ $r['d'] }}</p></li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- ============ HOW IT WORKS ============ --}}
  <section class="section section--sand">
    <div class="wrap">
      <p class="kicker reveal">How it works</p>
      <ol class="steps">
        <li class="reveal"><span>01</span><h3>Tell us your dream</h3><p>Dates, who's travelling, what you hope to see. Two minutes.</p></li>
        <li class="reveal"><span>02</span><h3>A guide writes back</h3><p>Within 24 hours, a real itinerary with real prices — not an auto-reply.</p></li>
        <li class="reveal"><span>03</span><h3>Shape it together</h3><p>Change anything until it's right. A 30% deposit secures it.</p></li>
        <li class="reveal"><span>04</span><h3>We meet you at the airport</h3><p>Same guide from the first hello to the last goodbye.</p></li>
      </ol>
    </div>
  </section>

  {{-- ============ REVIEWS ============ --}}
  <section class="section">
    <div class="wrap">
      <div class="head-row reveal">
        <div><p class="kicker">From our guests</p><h2>Don't take <em>our word for it.</em></h2></div>
      </div>
      {{-- Ratings kwenye platforms (wazo kutoka Serengeti Smile / SafariBookings). TODO: alama halisi --}}
      <ul class="plat reveal">
        @foreach ($platforms as $p)
          <li>
            <a href="{{ $p['url'] }}" target="_blank" rel="noopener">
              <span class="plat__n">{{ $p['name'] }}</span>
              <strong>{{ number_format($p['score'], 1) }}</strong>
              <span class="plat__s" aria-hidden="true">★★★★★</span>
              <span class="plat__c">{{ $p['count'] }} reviews</span>
            </a>
          </li>
        @endforeach
      </ul>
      <div class="reviews">
        @foreach ($reviews as $r)
          <blockquote class="reveal">
            <p>“{{ $r['text'] }}”</p>
            <footer>{{ $r['name'] }}, {{ $r['from'] }}<span>{{ $r['trip'] }} · via {{ $r['source'] }}</span></footer>
          </blockquote>
        @endforeach
      </div>
      <a href="/reviews" class="link-arrow">Read all reviews</a>
    </div>
  </section>

  {{-- ============ DESTINATIONS ============ --}}
  <section class="section section--sand">
    <div class="wrap">
      <div class="head-row reveal">
        <div><p class="kicker">Where we go</p><h2>Northern Tanzania, <em>and the coast.</em></h2></div>
        <a href="/destinations" class="link-arrow">All destinations</a>
      </div>
      <ul class="dest">
        @foreach ($destinations as $i => $d)
          <li class="reveal">
            <a href="/destinations/{{ $d['slug'] }}">
              <span class="dest__i">{{ pad2($i + 1) }}</span>
              <span class="dest__n">{{ $d['name'] }}</span>
              <span class="dest__b">{{ $d['blurb'] }}</span>
            </a>
          </li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- ============ JOURNAL ============ --}}
  <section class="section">
    <div class="wrap">
      <div class="head-row reveal">
        <div><p class="kicker">Journal</p><h2>Notes from the field.</h2></div>
        <a href="/journal" class="link-arrow">All stories</a>
      </div>
      <div class="grid-3">
        @foreach ($posts as $p)
          <a href="/journal/{{ $p['slug'] }}" class="post reveal">
            <time datetime="{{ $p['date'] }}">{{ \Carbon\Carbon::parse($p['date'])->format('F Y') }}</time>
            <h3>{{ $p['title'] }}</h3>
            <p>{{ $p['excerpt'] }}</p>
          </a>
        @endforeach
      </div>
    </div>
  </section>
</x-layout>
