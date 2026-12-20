<x-layout title="Our Guides" description="Meet the Tanzanian guides behind Serengeti Guides Safari. Find a guide by speciality and language, and request them by name." page="guides">
  <x-page-head kicker="Our guides" title="Born here. <em>Still amazed by it.</em>" lede="Every one of our guides is Tanzanian, licensed and first-aid certified. Pick the one who fits you, and request them by name.">
    <ul class="gstats">
      <li><strong>{{ $guides->count() }}</strong><span>{{ t('full-time guides') }}</span></li>
      <li><strong>{{ $totalYears }}+</strong><span>{{ t('years in the parks, combined') }}</span></li>
      <li><strong>{{ $languages->count() }}</strong><span>{{ t('languages spoken') }}</span></li>
      <li><strong>100%</strong><span>{{ t('Tanzanian, on salary, never freelance') }}</span></li>
    </ul>
  </x-page-head>

  {{-- ============ FIND YOUR GUIDE (public/js/guides.js; filter inatumia majina ya Kiingereza) ============ --}}
  <section class="section section--tight" id="find">
    <div class="wrap">
      <div class="gfilter" data-gfilter>
        <div class="gfilter__chips" role="group" aria-label="{{ t('Filter guides by speciality') }}">
          <button type="button" class="gchip is-on" data-spec="">{{ t('All guides') }}</button>
          @foreach ($specialities as $s)<button type="button" class="gchip" data-spec="{{ $s }}">{{ t($s) }}</button>@endforeach
        </div>
        <label class="gfilter__lang">
          <span>{{ t('Speaks') }}</span>
          <select data-lang>
            <option value="">{{ t('Any language') }}</option>
            @foreach ($languages as $l)<option value="{{ $l }}">{{ t($l) }}</option>@endforeach
          </select>
        </label>
      </div>
      <p class="gcount" aria-live="polite"><strong data-gcount>{{ $guides->count() }}</strong> {{ t('guides match') }}</p>

      <div class="gcards">
        @foreach ($guides as $g)
          <a href="/guides/{{ $g['slug'] }}" class="gc reveal" data-specs="{{ implode('|', $g['specialities']) }}" data-langs="{{ implode('|', $g['languages']) }}">
            <div class="gc__media">
              <x-photo :alt="t($g['image'])" :tone="$g['tone']" ratio="4/5" />
              <span class="gc__since"><strong>{{ $year - $g['since'] }}</strong>{{ t('years') }}</span>
            </div>
            <div class="gc__body">
              <p class="gc__role">{{ t($g['role']) }}</p>
              <h3>{{ t($g['name']) }}</h3>
              <p class="gc__q">“{{ t($g['quote']) }}”</p>
              <ul class="gc__tags">@foreach ($g['specialities'] as $s)<li>{{ t($s) }}</li>@endforeach</ul>
              <p class="gc__lang"><span>{{ t('Speaks') }}</span>{{ implode(' · ', array_map('t', $g['languages'])) }}</p>
              <span class="btn has-ar gc__cta"><span class="bl">{{ fill(t('Meet {name}'), ['name' => explode(' ', $g['name'])[0]]) }}</span><x-arrow /></span>
            </div>
          </a>
        @endforeach
      </div>
      <p class="gempty" data-gempty hidden>
        {{ t('No guide matches that combination yet.') }} <a href="{{ whatsapp_link('Hello! I am looking for a guide who speaks my language.') }}">{{ t('Ask us on WhatsApp') }}</a>{{ t(', we often have freelance specialists.') }}
      </p>
    </div>
  </section>

  {{-- ============ HOW A GUIDE IS MADE ============ --}}
  <section class="section section--dark">
    <div class="wrap">
      <div class="sechead reveal">
        <p class="sechead__sub">{{ t('How a guide is made') }}</p>
        <h2>{{ t('Years before') }} <em>{{ t("the driver's seat.") }}</em></h2>
        <p class="sechead__text">{{ t('Anyone can drive a Land Cruiser. Reading a valley, finding the leopard and keeping you safe takes years. This is the path every one of our guides has walked.') }}</p>
      </div>
      <ol class="path">
        @foreach ($guidePath as $i => $p)
          <li class="reveal"><span>{{ pad2($i + 1) }}</span><h3>{{ t($p['t']) }}</h3><p>{{ t($p['d']) }}</p></li>
        @endforeach
      </ol>
    </div>
  </section>

  {{-- ============ VEHICLE ============ --}}
  <section class="section">
    <div class="wrap veh">
      <div class="reveal">
        <x-photo :alt="t('Our Land Cruiser with the pop-up roof open on the plains')" tone="sand" ratio="5/4" />
      </div>
      <div class="reveal">
        <p class="kicker">{{ t("Your guide's office") }}</p>
        <h2>{{ t('The car is') }} <em>{{ t('half the safari.') }}</em></h2>
        <p>{{ t('Every guide drives their own Toyota Land Cruiser 4x4, serviced in our Arusha workshop before and after each trip. You spend six to eight hours a day in it, so we built it for that.') }}</p>
        <ul class="veh__list">
          @foreach ($vehicle as $v)<li><strong>{{ t($v['t']) }}</strong><span>{{ t($v['d']) }}</span></li>@endforeach
        </ul>
      </div>
    </div>
  </section>

  {{-- ============ OFFICE TEAM ============ --}}
  <section class="section section--sand">
    <div class="wrap">
      <div class="sechead reveal">
        <p class="sechead__sub">{{ t('Behind the scenes') }}</p>
        <h2>{{ t('The team') }} <em>{{ t('in Arusha.') }}</em></h2>
        <p class="sechead__text">{{ t('The people who answer your emails, book your lodges and keep the cars running.') }}</p>
      </div>
      <div class="team">
        @foreach ($officeTeam as $m)
          <figure class="reveal">
            <x-photo :alt="t($m['image'])" :tone="$m['tone']" ratio="1/1" />
            <figcaption><strong>{{ t($m['name']) }}</strong><span>{{ t($m['role']) }}</span><p>{{ t($m['note']) }}</p></figcaption>
          </figure>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ============ REVIEWS ABOUT GUIDES ============ --}}
  <section class="section">
    <div class="wrap">
      <div class="sechead reveal">
        <p class="sechead__sub">{{ t("In guests' words") }}</p>
        <h2>{{ t('What they say') }} <em>{{ t('about the guide.') }}</em></h2>
      </div>
      <div class="grev">
        @foreach ($guideReviews as $r)
          @php($g = $guides->firstWhere('slug', $r['guide']))
          <blockquote class="reveal">
            <p>“{{ t($r['text']) }}”</p>
            <footer>
              {{ t($r['name']) }}, {{ t($r['from']) }}
              <span>{{ t($r['trip']) }} {{ t('· via') }} {{ t($r['source']) }}</span>
              @if ($g)<a href="/guides/{{ $g['slug'] }}">{{ t('Guide:') }} {{ t($g['name']) }}</a>@endif
            </footer>
          </blockquote>
        @endforeach
      </div>
      <p class="exp__mix reveal"><a href="/reviews" class="link-arrow">{{ t('All reviews') }}</a></p>
    </div>
  </section>

  {{-- ============ CTA ============ --}}
  <section class="gcta">
    <div class="wrap gcta__in reveal">
      <div>
        <h2>{{ t('Have a favourite already?') }} <em>{{ t('Ask for them by name.') }}</em></h2>
        <p>{{ t('We will do our best to match your dates with your guide. Returning guests always get their guide first.') }}</p>
      </div>
      <div class="gcta__btns">
        <a href="/contact" class="btn btn--light has-ar"><span class="bl">{{ t('Request a guide') }}</span><x-arrow /></a>
        <a href="{{ whatsapp_link('Hello! I would like to know which guide is available for my dates.') }}" class="btn btn--ghost"><span class="bl">{{ t('WhatsApp us') }}</span></a>
      </div>
    </div>
  </section>

  @push('scripts')
    <script src="{{ asset('js/guides.js') }}?v={{ @filemtime(public_path('js/guides.js')) }}" defer></script>
  @endpush
</x-layout>
