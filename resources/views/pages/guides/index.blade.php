<x-layout page="guides" title="Our Guides" description="Meet the Tanzanian guides behind Serengeti Guides Safari. Find a guide by speciality and language, and request them by name.">
  <x-page-head kicker="Our guides" title="Born here. <em>Still amazed by it.</em>" lede="Every one of our guides is Tanzanian, licensed and first-aid certified. Pick the one who fits you, and request them by name.">
    <ul class="gstats">
      <li><strong>{{ $guides->count() }}</strong><span>full-time guides</span></li>
      <li><strong>{{ $totalYears }}+</strong><span>years in the parks, combined</span></li>
      <li><strong>{{ $languages->count() }}</strong><span>languages spoken</span></li>
      <li><strong>100%</strong><span>Tanzanian, on salary, never freelance</span></li>
    </ul>
  </x-page-head>

  {{-- ============ FIND YOUR GUIDE (public/js/guides.js) ============ --}}
  <section class="section section--tight" id="find">
    <div class="wrap">
      <div class="gfilter" data-gfilter>
        <div class="gfilter__chips" role="group" aria-label="Filter guides by speciality">
          <button type="button" class="gchip is-on" data-spec="">All guides</button>
          @foreach ($specialities as $s)<button type="button" class="gchip" data-spec="{{ $s }}">{{ $s }}</button>@endforeach
        </div>
        <label class="gfilter__lang">
          <span>Speaks</span>
          <select data-lang>
            <option value="">Any language</option>
            @foreach ($languages as $l)<option value="{{ $l }}">{{ $l }}</option>@endforeach
          </select>
        </label>
      </div>
      <p class="gcount" aria-live="polite"><strong data-gcount>{{ $guides->count() }}</strong> guides match</p>

      <div class="gcards">
        @foreach ($guides as $g)
          <a href="/guides/{{ $g['slug'] }}" class="gc reveal" data-specs="{{ implode('|', $g['specialities']) }}" data-langs="{{ implode('|', $g['languages']) }}">
            <div class="gc__media">
              <x-photo :alt="$g['image']" :tone="$g['tone']" ratio="4/5" />
              <span class="gc__since"><strong>{{ $year - $g['since'] }}</strong>years</span>
            </div>
            <div class="gc__body">
              <p class="gc__role">{{ $g['role'] }}</p>
              <h3>{{ $g['name'] }}</h3>
              <p class="gc__q">“{{ $g['quote'] }}”</p>
              <ul class="gc__tags">@foreach ($g['specialities'] as $s)<li>{{ $s }}</li>@endforeach</ul>
              <p class="gc__lang"><span>Speaks</span>{{ implode(' · ', $g['languages']) }}</p>
              <span class="gc__cta">Meet {{ explode(' ', $g['name'])[0] }}</span>
            </div>
          </a>
        @endforeach
      </div>
      <p class="gempty" data-gempty hidden>
        No guide matches that combination yet. <a href="{{ whatsapp_link('Hello! I am looking for a guide who speaks my language.') }}">Ask us on WhatsApp</a>, we often have freelance specialists.
      </p>
    </div>
  </section>

  {{-- ============ HOW A GUIDE IS MADE ============ --}}
  <section class="section section--dark">
    <div class="wrap">
      <div class="split reveal">
        <div><p class="kicker">How a guide is made</p><h2>Years before <em>the driver's seat.</em></h2></div>
        <p class="lede">Anyone can drive a Land Cruiser. Reading a valley, finding the leopard and keeping you safe takes years. This is the path every one of our guides has walked.</p>
      </div>
      <ol class="path">
        @foreach ($guidePath as $i => $p)
          <li class="reveal"><span>{{ pad2($i + 1) }}</span><h3>{{ $p['t'] }}</h3><p>{{ $p['d'] }}</p></li>
        @endforeach
      </ol>
    </div>
  </section>

  {{-- ============ VEHICLE ============ --}}
  <section class="section">
    <div class="wrap veh">
      <div class="reveal">
        <x-photo alt="Our Land Cruiser with the pop-up roof open on the plains" tone="sand" ratio="5/4" />
      </div>
      <div class="reveal">
        <p class="kicker">Your guide's office</p>
        <h2>The car is <em>half the safari.</em></h2>
        <p>Every guide drives their own Toyota Land Cruiser 4x4, serviced in our Arusha workshop before and after each trip. You spend six to eight hours a day in it, so we built it for that.</p>
        <ul class="veh__list">
          @foreach ($vehicle as $v)<li><strong>{{ $v['t'] }}</strong><span>{{ $v['d'] }}</span></li>@endforeach
        </ul>
      </div>
    </div>
  </section>

  {{-- ============ OFFICE TEAM ============ --}}
  <section class="section section--sand">
    <div class="wrap">
      <div class="head-row reveal">
        <div><p class="kicker">Behind the scenes</p><h2>The team <em>in Arusha.</em></h2></div>
        <p class="lede team__lede">The people who answer your emails, book your lodges and keep the cars running.</p>
      </div>
      <div class="team">
        @foreach ($officeTeam as $m)
          <figure class="reveal">
            <x-photo :alt="$m['image']" :tone="$m['tone']" ratio="1/1" />
            <figcaption><strong>{{ $m['name'] }}</strong><span>{{ $m['role'] }}</span><p>{{ $m['note'] }}</p></figcaption>
          </figure>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ============ REVIEWS ABOUT GUIDES ============ --}}
  <section class="section">
    <div class="wrap">
      <div class="head-row reveal">
        <div><p class="kicker">In guests' words</p><h2>What they say <em>about the guide.</em></h2></div>
        <a href="/reviews" class="link-arrow">All reviews</a>
      </div>
      <div class="grev">
        @foreach ($guideReviews as $r)
          @php($g = $guides->firstWhere('slug', $r['guide']))
          <blockquote class="reveal">
            <p>“{{ $r['text'] }}”</p>
            <footer>
              {{ $r['name'] }}, {{ $r['from'] }}
              <span>{{ $r['trip'] }} · via {{ $r['source'] }}</span>
              @if ($g)<a href="/guides/{{ $g['slug'] }}">Guide: {{ $g['name'] }}</a>@endif
            </footer>
          </blockquote>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ============ CTA ============ --}}
  <section class="gcta">
    <div class="wrap gcta__in reveal">
      <div>
        <h2>Have a favourite already? <em>Ask for them by name.</em></h2>
        <p>We will do our best to match your dates with your guide. Returning guests always get their guide first.</p>
      </div>
      <div class="gcta__btns">
        <a href="/contact" class="btn btn--light">Request a guide</a>
        <a href="{{ whatsapp_link('Hello! I would like to know which guide is available for my dates.') }}" class="btn btn--ghost">WhatsApp us</a>
      </div>
    </div>
  </section>

  @push('scripts')
    <script src="{{ asset('js/guides.js') }}?v={{ @filemtime(public_path('js/guides.js')) }}" defer></script>
  @endpush
</x-layout>
