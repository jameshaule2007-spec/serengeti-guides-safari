<x-layout :overlay-header="true" page="home">
  {{-- ============ HERO ============ --}}
  {{-- Hero kwa mtindo wa beachsafari.com: picha zinazopishana nyuma, maandishi kushoto, kadi ya "Plan your safari" kulia.
       Kadi inapeleka /contact?adults=&children=&group= (fomu ya hatua 3 inajazwa tayari). --}}
  <section class="hero">
    <div class="hero__slides" data-hero-slides>
      {{-- TODO: weka picha halisi za kampuni (public/images/hero-*.jpg) --}}
      @foreach ([
        ['src' => '/images/test/zebra.jpg', 'alt' => 'Zebra herd on the Serengeti plains'],
        ['src' => '/images/test/leopard.jpg', 'alt' => 'Leopard resting in the grass'],
        ['src' => '/images/test/rhino.jpg', 'alt' => 'Black rhino in Ngorongoro Crater'],
        ['src' => '/images/test/zebra-2.jpg', 'alt' => 'Zebras crossing during the migration'],
      ] as $i => $sl)
        <div class="hero__slide{{ $i === 0 ? ' is-on' : '' }}"><img src="{{ $sl['src'] }}" alt="{{ $i === 0 ? t($sl['alt']) : '' }}" loading="{{ $i === 0 ? 'eager' : 'lazy' }}" decoding="async" /></div>
      @endforeach
    </div>
    <div class="wrap hero__grid">
      <div class="hero__text">
        <span class="hero__bar" aria-hidden="true"></span>
        <h1>{{ t('Private safaris') }} <em>{{ t('and beach escapes') }}</em> {{ t('in Tanzania & Zanzibar') }}</h1>
        <p class="lede">{{ t('From the Serengeti and Ngorongoro to the white sand of Zanzibar. Tanzanian-owned, guide-led and built around you, not a brochure.') }}</p>
        <a href="/safaris" class="link-arrow hero__all">{{ t('See all safaris') }}</a>
      </div>

      <form class="hero__card" action="/contact" method="get" aria-labelledby="hero-card-t">
        <h2 id="hero-card-t">{{ t("Let's plan your safari together") }}</h2>
        <div class="hero__row">
          <div class="hero__f"><label for="h-adults">{{ t('Adults') }}</label><input id="h-adults" name="adults" type="number" min="1" max="50" value="2" /></div>
          <div class="hero__f"><label for="h-kids">{{ t('Children') }}</label><input id="h-kids" name="children" type="number" min="0" max="50" value="0" /></div>
        </div>
        <fieldset class="hero__who">
          <legend>{{ t('Who are you travelling with?') }}</legend>
          @foreach (['Couple', 'Solo', 'Family', 'Friends'] as $w)
            <label><input type="radio" name="group" value="{{ $w }}" @checked($w === 'Couple') /><span>{{ t($w) }}</span></label>
          @endforeach
        </fieldset>
        <button type="submit" class="btn hero__go"><span class="bl">{{ t('Start planning') }}</span></button>
        <p class="hero__note">{{ t('Free and with no commitment. A guide replies within 24 hours.') }}</p>
      </form>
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
    {{-- About us kwa mpangilio wa fondnessvacations.com: picha kushoto, kisanduku juu yake,
         kulia picha zinazopanda polepole bila kusimama (badala ya video) + orodha ya sababu --}}
    <div class="wrap about3">
      <x-photo :alt="t('Our guide at the Serengeti National Park gate')" tone="sand" ratio="2/3" class="about3__ph" />

      <div class="about3__box reveal">
        <h2>{{ t('About us') }}</h2>
        <p class="about3__sub">{{ t('Tanzania, shown to you by the people who live here') }}</p>
        <p class="about3__lead">{!! str_replace('{name}', '<strong>'.e($site['name']).'</strong>', e(t('At {name}, we plan private safaris across northern Tanzania, built around the way you like to travel. Our guides grew up near the parks, and the person who plans your trip is often the one who drives it. Whether it is the Serengeti, the Ngorongoro Crater, a climb on Kilimanjaro or a few days on Zanzibar, we make every day count.'))) !!}</p>
        <p>{{ t('We work with you until the itinerary feels right: the parks, the pace, the lodges or camps and the budget. A private vehicle, honest advice and one phone number that answers day and night.') }}</p>
        <a href="/about" class="about3__btn">{{ t('Who we are') }}</a>
      </div>

      <div class="about3__side">
        {{-- Picha zinapanda kutoka chini kwenda juu bila kusimama. Orodha inarudiwa mara mbili ili mzunguko usionekane.
             TODO: weka picha halisi za kampuni --}}
        @php($reel = ['zebra', 'giraffe', 'leopard', 'impala', 'rhino', 'meerkat', 'zebra-2', 'giraffe-2'])
        <div class="reel" aria-hidden="true">
          <div class="reel__track">
            @foreach ([...$reel, ...$reel] as $img)
              <img src="/images/test/{{ $img }}.jpg" alt="" loading="lazy" decoding="async" />
            @endforeach
          </div>
        </div>
        <ul class="about3__list">
          @foreach (['100% based in Tanzania', 'Fast replies from a real guide', 'Fair prices and a free quote', 'Top-rated on TripAdvisor'] as $li)
            <li><span class="about3__tick" aria-hidden="true"><svg viewBox="0 0 16 16"><path d="M4 8.5 7 11.5 12.5 5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>{{ t($li) }}</li>
          @endforeach
        </ul>
      </div>
    </div>
  </section>

  {{-- ============ EXPERIENCES ============ --}}
  <section class="section section--tight">
    <div class="wrap">
      {{-- Kichwa katikati (mtindo wa fondnessvacations.com "Tanzania Experiences") --}}
      <div class="sechead reveal">
        <p class="sechead__sub">{{ t('Made around you') }}</p>
        <h2>{{ t('Tanzania') }} <em>{{ t('experiences') }}</em></h2>
        <p class="sechead__text">{{ t('From the plains of the Serengeti to the beaches of Zanzibar and the snows of Kilimanjaro, Tanzania has a trip for every kind of traveller: couples, families, friends and those who come alone. Tell us what you love and we will build a private itinerary around it.') }}</p>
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
      <p class="exp__mix reveal">{{ t('Want two or three of them in one trip?') }} <a href="/contact" class="link-arrow">{{ t('Mix them together') }}</a></p>
    </div>
  </section>

  {{-- ============ FEATURED SAFARIS ============ --}}
  <section class="section section--sand">
    <div class="wrap">
      <div class="sechead reveal">
        <p class="sechead__sub">{{ t('Starting points, not packages') }}</p>
        <h2>{{ t('Our most') }} <em>{{ t('popular safaris') }}</em></h2>
        <p class="sechead__text">{{ t('A few of the trips our guests book most, from short lodge safaris to the long loop through the northern parks. Every one is private and can be changed: more days, other parks, a different level of comfort.') }}</p>
      </div>
      <div class="grid-3">
        @foreach ($featured as $i => $t)<x-tour-card :tour="$t" :index="$i" />@endforeach
      </div>
      <p class="exp__mix reveal"><a href="/safaris" class="link-arrow">{{ t('All safaris') }}</a></p>
    </div>
  </section>

  {{-- ============ DESTINATIONS ============ --}}
  <section class="section">
    <div class="wrap">
      <div class="sechead reveal">
        <p class="sechead__sub">{{ t('Where we go') }}</p>
        <h2>{{ t('Northern Tanzania,') }} <em>{{ t('and the coast.') }}</em></h2>
        <p class="sechead__text">{{ t('The famous northern parks are a few hours apart by road, and Zanzibar is a short flight away. Each place below has its own season, animals and best way to see it.') }}</p>
      </div>
      <div class="dgrid">
        @foreach ($destinations as $i => $d)
          <a href="/destinations/{{ $d['slug'] }}" class="dcard reveal">
            <x-photo :alt="t($d['image'])" ratio="4/3" />
            <span class="dcard__body">
              <span class="dcard__best">{{ t('Best:') }} {{ t($d['best']) }}</span>
              <span class="dcard__n">{{ t($d['name']) }}</span>
              <span class="dcard__b">{{ t($d['blurb']) }}</span>
              <span class="dcard__meta">
                @if (($stats[$d['slug']]['count'] ?? 0) > 0)
                  @php($c = $stats[$d['slug']]['count'])
                  {{ fill(t($c === 1 ? '{n} safari' : '{n} safaris'), ['n' => $c]) }} · {{ t('From') }} <x-price :usd="$stats[$d['slug']]['from']" />
                @else
                  {{ t($d['drive']) }}
                @endif
              </span>
            </span>
          </a>
        @endforeach
      </div>
      <p class="exp__mix reveal"><a href="/destinations" class="link-arrow">{{ t('All destinations') }}</a></p>
    </div>
  </section>

  {{-- ============ DAY TRIPS (wazo kutoka Suricata) ============ --}}
  <section class="section section--sand">
    <div class="wrap">
      <div class="sechead reveal">
        <p class="sechead__sub">{{ t('Short on time?') }}</p>
        <h2>{{ t('Day trips') }} <em>{{ t('from Arusha.') }}</em></h2>
        <p class="sechead__text">{{ t('One free day before your flight or after the climb is enough for a waterfall, a coffee farm or a walk with the Maasai. We pick you up at your hotel in the morning and bring you back before dinner.') }}</p>
      </div>
      <div class="grid-3">
        @foreach ($dayTrips as $i => $t)<x-tour-card :tour="$t" :index="$i + 1" />@endforeach
      </div>
      <p class="exp__mix reveal"><a href="/day-trips" class="link-arrow">{{ t('All day trips') }}</a></p>
    </div>
  </section>

  {{-- ============ WHY US ============ --}}
  <section class="section section--dark">
    <div class="wrap">
      <div class="sechead reveal">
        <p class="sechead__sub">{{ t('Why travel with us') }}</p>
        <h2>{{ t('Small company.') }} <em>{{ t('Big difference.') }}</em></h2>
        <p class="sechead__text">{{ t('Most safaris in Tanzania are sold by one company and run by another. Ours are planned, driven and answered by the same people.') }}</p>
      </div>
      {{-- Picha upande mmoja, sababu 4 kama kadi upande mwingine --}}
      <div class="why2">
        <div class="why2__media reveal">
          <x-photo :alt="t('Guide watching a leopard from the Land Cruiser')" ratio="4/5" />
          <p class="why2__badge"><strong>100%</strong>{{ t('private safaris, run by our own team') }}</p>
        </div>
        <ul class="why2__list">
          @foreach ($reasons as $i => $r)
            <li class="why2__card reveal">
              <span class="why2__i">{{ pad2($i + 1) }}</span>
              <h3>{{ t($r['t']) }}</h3>
              <p>{{ t($r['d']) }}</p>
            </li>
          @endforeach
        </ul>
      </div>
      <p class="exp__mix reveal"><a href="/about" class="about3__btn">{{ t('Who we are') }}</a></p>
    </div>
  </section>

  {{-- ============ GUIDES ============ --}}
  <section class="section section--sand">
    <div class="wrap">
      <div class="sechead reveal">
        <p class="sechead__sub">{{ t('Your guide') }}</p>
        <h2>{{ t('The person next to you') }} <em>{{ t('matters most.') }}</em></h2>
        <p class="sechead__text">{{ t('You spend every day of the safari with one guide. Ours grew up here, trained for years and know the parks by heart: where the cats rest, when the herds cross and which road to skip after rain.') }}</p>
      </div>
      {{-- Kadi za guides (ukubwa sawa): picha + miaka, jina juu ya picha; chini nukuu, lugha na ujuzi --}}
      <div class="gcards">
        @foreach ($guides as $g)
          <a href="/guides/{{ $g['slug'] }}" class="gcard reveal">
            <span class="gcard__img">
              <x-photo :alt="t($g['image'])" :tone="$g['tone']" ratio="4/5" />
              <span class="gcard__yrs">{{ fill(t('{n} years guiding'), ['n' => date('Y') - $g['since']]) }}</span>
              <span class="gcard__who">
                <span class="gcard__n">{{ t($g['name']) }}</span>
                <span class="gcard__r">{{ t($g['role']) }}</span>
              </span>
            </span>
            <span class="gcard__body">
              <span class="gcard__q">“{{ t($g['quote']) }}”</span>
              <span class="gcard__tags">
                @foreach ($g['specialities'] as $sp)<span>{{ t($sp) }}</span>@endforeach
              </span>
              <span class="gcard__lang">{{ t('Speaks') }} {{ collect($g['languages'])->map(fn ($l) => t($l))->join(', ') }}</span>
            </span>
          </a>
        @endforeach
      </div>
      <p class="exp__mix reveal"><a href="/guides" class="link-arrow">{{ t('Meet all guides') }}</a></p>
    </div>
  </section>

  {{-- ============ REVIEWS ============ --}}
  <section class="section">
    <div class="wrap">
      <div class="sechead reveal">
        <p class="sechead__sub">{{ t('From our guests') }}</p>
        <h2>{{ t("Don't take") }} <em>{{ t('our word for it.') }}</em></h2>
        <p class="sechead__text">{{ t('Guests rate us on SafariBookings, TripAdvisor and Google after they travel. Here is what a few of them wrote.') }}</p>
      </div>
      {{-- Ratings kwenye platforms (wazo kutoka Serengeti Smile / SafariBookings). TODO: alama halisi --}}
      <ul class="plat reveal">
        @foreach ($platforms as $p)
          <li>
            <a href="{{ $p['url'] }}" target="_blank" rel="noopener">
              <strong>{{ number_format($p['score'], 1) }}</strong>
              <span class="plat__txt">
                <span class="plat__s" aria-hidden="true">★★★★★</span>
                <span class="plat__n">{{ t($p['name']) }} · {{ $p['count'] }} {{ t('reviews') }}</span>
              </span>
            </a>
          </li>
        @endforeach
      </ul>
    </div>

    {{-- Maoni yanayopita taratibu (mistari 2, pande tofauti); yanasimama mtu akipeleka mshale juu --}}
    <div class="rvx reveal" aria-label="{{ t('Guest reviews') }}">
      @foreach ([$reviews, $reviews->reverse()->values()] as $row => $list)
        <div @class(['rvx__row', 'rvx__row--rev' => $row === 1])>
          <div class="rvx__track">
            @foreach ([0, 1] as $copy)
              @foreach ($list as $r)
                <figure class="rv" @if ($copy) aria-hidden="true" @endif>
                  <span class="rv__s" aria-hidden="true">★★★★★</span>
                  <blockquote>“{{ t($r['text']) }}”</blockquote>
                  <figcaption>
                    <span><strong>{{ t($r['name']) }}</strong>, {{ t($r['from']) }}<small>{{ t($r['trip']) }} {{ t('· via') }} {{ t($r['source']) }}</small></span>
                  </figcaption>
                </figure>
              @endforeach
            @endforeach
          </div>
        </div>
      @endforeach
    </div>

    <div class="wrap">
      <p class="exp__mix reveal"><a href="/reviews" class="link-arrow">{{ t('Read all reviews') }}</a></p>
    </div>
  </section>

  {{-- ============ HOW IT WORKS ============ --}}
  <section class="section section--sand">
    <div class="wrap">
      <div class="sechead reveal">
        <p class="sechead__sub">{{ t('How it works') }}</p>
        <h2>{{ t('From first message') }} <em>{{ t('to first game drive.') }}</em></h2>
        <p class="sechead__text">{{ t('Planning a safari should not feel like work. Four simple steps, and a real person on the other side of every one of them.') }}</p>
      </div>
      <ol class="steps">
        <li class="reveal"><span>01</span><h3>{{ t('Tell us your dream') }}</h3><p>{{ t("Dates, who's travelling, what you hope to see. Two minutes.") }}</p></li>
        <li class="reveal"><span>02</span><h3>{{ t('A guide writes back') }}</h3><p>{{ t('Within 24 hours, a real itinerary with real prices — not an auto-reply.') }}</p></li>
        <li class="reveal"><span>03</span><h3>{{ t('Shape it together') }}</h3><p>{{ t("Change anything until it's right. A 30% deposit secures it.") }}</p></li>
        <li class="reveal"><span>04</span><h3>{{ t('We meet you at the airport') }}</h3><p>{{ t('Same guide from the first hello to the last goodbye.') }}</p></li>
      </ol>
      <div class="howcta reveal">
        <a href="/contact" class="about3__btn">{{ t('Plan my safari') }}</a>
        <a href="{{ whatsapp_link() }}" class="link-arrow" target="_blank" rel="noopener">{{ t('Or chat with a guide on WhatsApp') }}</a>
      </div>
    </div>
  </section>

  {{-- ============ BLOG ============ --}}
  <section class="section">
    <div class="wrap">
      <div class="sechead reveal">
        <p class="sechead__sub">{{ t('Blog') }}</p>
        <h2>{{ t('Notes from the field.') }}</h2>
        <p class="sechead__text">{{ t('Our guides write about what they see out there: the best months to travel, what to pack, and stories from the parks.') }}</p>
      </div>
      {{-- Kadi za blog za home (ukubwa sawa); ukurasa wa /blog unatumia x-post-card --}}
      <div class="bgrid">
        @foreach ($posts as $p)
          @php($author = \App\Support\Content::guide($p['author']))
          <a href="/blog/{{ $p['slug'] }}" class="bcard reveal">
            <span class="bcard__img">
              <x-photo :alt="t($p['image'])" :tone="$p['tone']" ratio="4/3" />
              <span class="bcard__cat">{{ t($p['category']) }}</span>
            </span>
            <span class="bcard__body">
              <span class="bcard__meta"><time datetime="{{ $p['date'] }}">{{ \App\Support\Lang::date($p['date'], 'd MMM y') }}</time> · {{ fill(t('{n} min read'), ['n' => $p['minutes']]) }}</span>
              <span class="bcard__t">{{ t($p['title']) }}</span>
              <span class="bcard__ex">{{ t($p['excerpt']) }}</span>
              <span class="bcard__foot">
                @if ($author)<span class="bcard__by">{{ fill(t('By {name}'), ['name' => $author['name']]) }}</span>@endif
                <span class="bcard__more">{{ t('Read more') }}</span>
              </span>
            </span>
          </a>
        @endforeach
      </div>
      <p class="exp__mix reveal"><a href="/blog" class="link-arrow">{{ t('All stories') }}</a></p>
    </div>
  </section>
</x-layout>
