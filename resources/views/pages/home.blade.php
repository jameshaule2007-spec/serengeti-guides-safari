<x-layout :overlay-header="true" page="home">
  {{-- ============ HERO ============ --}}
  <section class="hero">
    <div class="hero__media">
      {{-- TODO: weka video halisi: <video autoplay muted loop playsinline poster="/images/hero.jpg"><source src="/video/hero.mp4" type="video/mp4"></video> --}}
      <x-photo :alt="t('Hero video — guide\'s vehicle on the plains at dawn')" tone="night" ratio="auto" class="hero__ph" :eager="true" />
    </div>
    <div class="wrap hero__content">
      <p class="kicker">{{ t('Private safaris · Northern Tanzania') }}</p>
      <h1>{{ t('The Serengeti,') }}<br /><em>{{ t('read by someone') }}</em><br />{{ t('who grew up in it.') }}</h1>
      <div class="hero__foot">
        <p class="lede">{{ t('Tanzanian-owned. Guide-led. Every safari is private and built around you, not a brochure.') }}</p>
        <div class="hero__ctas">
          <a href="/contact" class="btn btn--light has-ar"><span class="bl">{{ t('Plan my safari') }}</span><x-arrow /></a>
          <a href="/safaris" class="link-arrow">{{ t('See all safaris') }}</a>
        </div>
      </div>

      {{-- Search ya haraka: inapeleka /safaris na filters --}}
      <form class="search" action="/safaris" method="get" role="search" aria-label="{{ t('Find a safari') }}">
        <div class="search__f">
          <label for="s-park">{{ t('Where to') }}</label>
          <select id="s-park" name="park">
            <option value="">{{ t('Anywhere in Tanzania') }}</option>
            @foreach ($destinations as $d)<option value="{{ park_key($d['name']) }}">{{ t($d['name']) }}</option>@endforeach
          </select>
        </div>
        <div class="search__f">
          <label for="s-days">{{ t('How long') }}</label>
          <select id="s-days" name="days">
            <option value="">{{ t('Any length') }}</option>
            <option value="1-3">{{ t('1 – 3 days') }}</option>
            <option value="4-6">{{ t('4 – 6 days') }}</option>
            <option value="7-99">{{ t('7+ days') }}</option>
          </select>
        </div>
        <div class="search__f">
          <label for="s-level">{{ t('Comfort') }}</label>
          <select id="s-level" name="level">
            <option value="">{{ t('All levels') }}</option>
            @foreach ($levels as $l)<option value="{{ $l['key'] }}">{{ t($l['title']) }}</option>@endforeach
          </select>
        </div>
        <button type="submit" class="btn has-ar search__go"><span class="bl">{{ t('Show') }} {{ $tours->count() }} {{ t('safaris') }}</span><x-arrow /></button>
      </form>
    </div>
    <div class="hero__now" aria-live="polite">
      <span>{{ t('Right now, the herds are in') }}</span>
      <strong>{{ t($now['area']) }}</strong>
    </div>
  </section>

  <div class="trust">
    <div class="wrap trust__in">
      <span><strong>★ 4.9</strong> {{ t('on TripAdvisor') }}</span>
      <span><strong>100%</strong> {{ t('private vehicles') }}</span>
      <span><strong>{{ t('24h') }}</strong> {{ t('reply from a real guide') }}</span>
      <span><strong>TALA</strong> {{ t('licensed, Arusha') }}</span>
    </div>
  </div>

  {{-- ============ INTRO / TRUST ============ --}}
  <section class="section">
    <div class="wrap split">
      <div class="reveal">
        <p class="kicker">{{ t('Who we are') }}</p>
        <h2>{{ t('We are guides first. A company second.') }}</h2>
      </div>
      <div class="reveal">
        <p class="lede">
          {{ t('Serengeti Guides Safari was started by guides who spent years driving for other companies. We wanted to run safaris the way we would want them: unhurried, honest about what you will see, and with the person who plans your trip also the person who drives it.') }}
        </p>
        <a href="/about" class="link-arrow">{{ t('Our story') }}</a>
      </div>
    </div>
    <div class="wrap stats reveal">
      <div><strong>18</strong><span>{{ t('years guiding in the Serengeti') }}</span></div>
      <div><strong>100%</strong><span>{{ t('private, never shared vehicles') }}</span></div>
      <div><strong>4.9</strong><span>{{ t('average rating on TripAdvisor') }}</span></div>
      <div><strong>TALA</strong><span>{{ t('licensed operator, Arusha') }}</span></div>
    </div>
  </section>

  {{-- ============ EXPERIENCES ============ --}}
  <section class="section section--tight">
    <div class="wrap">
      <div class="head-row reveal">
        <div><p class="kicker">{{ t('Ways to travel') }}</p><h2>{{ t('One country,') }} <em>{{ t('four kinds of trip.') }}</em></h2></div>
        <a href="/contact" class="link-arrow">{{ t('Mix them together') }}</a>
      </div>
      <div class="exp">
        @foreach ($experiences as $e)
          <a href="{{ $e['href'] }}" class="exp__i reveal">
            <x-photo :alt="t($e['img'])" :tone="$e['tone']" ratio="3/4" />
            <span class="exp__c">{{ t($e['count']) }}</span>
            <div class="exp__t">
              <h3>{{ t($e['title']) }}</h3>
              <p>{{ t($e['text']) }}</p>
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
          <p class="kicker">{{ t('Safaris') }}</p>
          <h2>{{ t('Starting points,') }} <em>{{ t('not packages.') }}</em></h2>
        </div>
        <a href="/safaris" class="link-arrow">{{ t('All safaris') }}</a>
      </div>
      <div class="grid-3">
        @foreach ($featured as $i => $t)<x-tour-card :tour="$t" :index="$i" />@endforeach
      </div>
    </div>
  </section>

  {{-- ============ MIGRATION TEASER ============ --}}
  <section class="section section--dark">
    <div class="wrap">
      <div class="split">
        <div class="reveal">
          <p class="kicker">{{ t('The Great Migration') }}</p>
          <h2>{{ t('Two million animals.') }} <em>{{ t('One loop.') }}</em> {{ t('Every year.') }}</h2>
        </div>
        <p class="lede reveal">
          {{ t("The herds never stop moving. Pick a month and we'll tell you exactly where they should be, and where we'd park the car.") }}
        </p>
      </div>
      <ol class="months reveal">
        @foreach ($migration as $i => $m)
          <li @class(['is-now' => $i === $monthNow])>
            <span class="months__m">{{ t($m['m']) }}</span>
            <span class="months__a">{{ t($m['area']) }}</span>
          </li>
        @endforeach
      </ol>
      <a href="/great-migration" class="btn btn--light has-ar"><span class="bl">{{ t('Month-by-month map') }}</span><x-arrow /></a>
    </div>
  </section>

  {{-- ============ DAY TRIPS (wazo kutoka Suricata) ============ --}}
  <section class="section">
    <div class="wrap">
      <div class="head-row reveal">
        <div><p class="kicker">{{ t('Short on time?') }}</p><h2>{{ t('Day trips') }} <em>{{ t('from Arusha.') }}</em></h2></div>
        <a href="/day-trips" class="link-arrow">{{ t('All day trips') }}</a>
      </div>
      <div class="grid-3">
        @foreach ($dayTrips as $i => $t)<x-tour-card :tour="$t" :index="$i + 1" />@endforeach
      </div>
    </div>
  </section>

  {{-- ============ GUIDES ============ --}}
  <section class="section">
    <div class="wrap">
      <div class="head-row reveal">
        <div>
          <p class="kicker">{{ t('Your guide') }}</p>
          <h2>{{ t('The person next to you') }} <em>{{ t('matters most.') }}</em></h2>
        </div>
        <a href="/guides" class="link-arrow">{{ t('Meet all guides') }}</a>
      </div>
      <div class="grid-3">
        @foreach ($guides as $g)
          <a href="/guides/{{ $g['slug'] }}" class="guide reveal">
            <x-photo :alt="t($g['image'])" :tone="$g['tone']" ratio="3/4" />
            <div class="guide__cap">
              <p class="guide__q">“{{ t($g['quote']) }}”</p>
              <p class="guide__n">{{ t($g['name']) }}<span>{{ t($g['role']) }} · {{ fill(t('{n} yrs'), ['n' => date('Y') - $g['since']]) }}</span></p>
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
        <div><p class="kicker">{{ t('Why travel with us') }}</p><h2>{{ t('Small company.') }} <em>{{ t('Big difference.') }}</em></h2></div>
        <p class="lede">{{ t('Most safaris in Tanzania are sold by one company and run by another. Ours are planned, driven and answered by the same people.') }}</p>
      </div>
      <ul class="why">
        @foreach ($reasons as $i => $r)
          <li class="reveal"><span>{{ pad2($i + 1) }}</span><h3>{{ t($r['t']) }}</h3><p>{{ t($r['d']) }}</p></li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- ============ HOW IT WORKS ============ --}}
  <section class="section section--sand">
    <div class="wrap">
      <p class="kicker reveal">{{ t('How it works') }}</p>
      <ol class="steps">
        <li class="reveal"><span>01</span><h3>{{ t('Tell us your dream') }}</h3><p>{{ t("Dates, who's travelling, what you hope to see. Two minutes.") }}</p></li>
        <li class="reveal"><span>02</span><h3>{{ t('A guide writes back') }}</h3><p>{{ t('Within 24 hours, a real itinerary with real prices — not an auto-reply.') }}</p></li>
        <li class="reveal"><span>03</span><h3>{{ t('Shape it together') }}</h3><p>{{ t("Change anything until it's right. A 30% deposit secures it.") }}</p></li>
        <li class="reveal"><span>04</span><h3>{{ t('We meet you at the airport') }}</h3><p>{{ t('Same guide from the first hello to the last goodbye.') }}</p></li>
      </ol>
    </div>
  </section>

  {{-- ============ REVIEWS ============ --}}
  <section class="section">
    <div class="wrap">
      <div class="head-row reveal">
        <div><p class="kicker">{{ t('From our guests') }}</p><h2>{{ t("Don't take") }} <em>{{ t('our word for it.') }}</em></h2></div>
      </div>
      {{-- Ratings kwenye platforms (wazo kutoka Serengeti Smile / SafariBookings). TODO: alama halisi --}}
      <ul class="plat reveal">
        @foreach ($platforms as $p)
          <li>
            <a href="{{ $p['url'] }}" target="_blank" rel="noopener">
              <span class="plat__n">{{ t($p['name']) }}</span>
              <strong>{{ number_format($p['score'], 1) }}</strong>
              <span class="plat__s" aria-hidden="true">★★★★★</span>
              <span class="plat__c">{{ $p['count'] }} {{ t('reviews') }}</span>
            </a>
          </li>
        @endforeach
      </ul>
      <div class="reviews">
        @foreach ($reviews as $r)
          <blockquote class="reveal">
            <p>“{{ t($r['text']) }}”</p>
            <footer>{{ t($r['name']) }}, {{ t($r['from']) }}<span>{{ t($r['trip']) }} {{ t('· via') }} {{ t($r['source']) }}</span></footer>
          </blockquote>
        @endforeach
      </div>
      <a href="/reviews" class="link-arrow">{{ t('Read all reviews') }}</a>
    </div>
  </section>

  {{-- ============ DESTINATIONS ============ --}}
  <section class="section section--sand">
    <div class="wrap">
      <div class="head-row reveal">
        <div><p class="kicker">{{ t('Where we go') }}</p><h2>{{ t('Northern Tanzania,') }} <em>{{ t('and the coast.') }}</em></h2></div>
        <a href="/destinations" class="link-arrow">{{ t('All destinations') }}</a>
      </div>
      <ul class="dest">
        @foreach ($destinations as $i => $d)
          <li class="reveal">
            <a href="/destinations/{{ $d['slug'] }}">
              <span class="dest__i">{{ pad2($i + 1) }}</span>
              <span class="dest__n">{{ t($d['name']) }}</span>
              <span class="dest__b">{{ t($d['blurb']) }}</span>
            </a>
          </li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- ============ BLOG ============ --}}
  <section class="section">
    <div class="wrap">
      <div class="head-row reveal">
        <div><p class="kicker">{{ t('Blog') }}</p><h2>{{ t('Notes from the field.') }}</h2></div>
        <a href="/blog" class="link-arrow">{{ t('All stories') }}</a>
      </div>
      <div class="jgrid">
        @foreach ($posts as $p)<x-post-card :p="$p" />@endforeach
      </div>
    </div>
  </section>
</x-layout>
