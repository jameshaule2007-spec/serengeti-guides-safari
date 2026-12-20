<x-layout :title="'Safaris'" description="Private and group Tanzania safaris, Kilimanjaro climbs and day trips from Arusha: adventure camping, mid-range lodges and luxury fly-in safaris in the Serengeti, Ngorongoro and Tarangire." page="safaris">
  <x-page-head kicker="Safaris" title="Find your safari, <em>then make it yours.</em>" lede="Filter by days, comfort and park. Every itinerary can be changed around your dates and budget." />

  {{-- Paneli iliyokuwa kwenye menu ya juu, sasa iko hapa --}}
  <section class="spanel">
    <div class="wrap spanel__in">
      <div class="spanel__media">
        <x-photo :alt="t('Guide pointing out a lion to guests from the vehicle')" tone="dusk" ratio="4/5" />
        <p class="spanel__cap">{{ t('Every safari is private and can be changed around you.') }}</p>
      </div>
      <div class="spanel__cols">
        <div>
          <p class="spanel__h">{{ t('By comfort') }}</p>
          <ul>@foreach ($levels as $l)<li><a href="/safaris?level={{ rawurlencode($l['key']) }}#results">{{ t($l['title']) }}<small>{{ t($l['tag']) }}</small></a></li>@endforeach</ul>
        </div>
        <div>
          <p class="spanel__h">{{ t('By length') }}</p>
          <ul>
            <li><a href="/safaris?days=1-3#results">{{ t('Short safaris') }}<small>{{ t('1 – 3 days') }}</small></a></li>
            <li><a href="/safaris?days=4-6#results">{{ t('Classic safaris') }}<small>{{ t('4 – 6 days') }}</small></a></li>
            <li><a href="/safaris?days=7-99#results">{{ t('Long journeys') }}<small>{{ t('7+ days') }}</small></a></li>
          </ul>
        </div>
        <div>
          <p class="spanel__h">{{ t('By style') }}</p>
          <ul>@foreach ($byStyle as $l)<li><a href="{{ str_starts_with($l['href'], '/safaris') ? $l['href'].'#results' : $l['href'] }}">{{ t($l['label']) }}</a></li>@endforeach</ul>
        </div>
        <div>
          <p class="spanel__h">{{ t('Most popular') }}</p>
          <ul>@foreach ($popular as $t)<li><a href="/safaris/{{ $t['slug'] }}">{{ t($t['title']) }}<small>{{ $t['days'] }} {{ t($t['days'] === 1 ? 'day' : 'days') }} · {{ price_range($t) }}</small></a></li>@endforeach</ul>
        </div>
      </div>
    </div>
  </section>

  {{-- ============ Viwango 3 (Camping / Mid-range / Luxury) ============ --}}
  <section class="levels-wrap">
    <div class="wrap levels" role="group" aria-label="{{ t('Choose comfort level') }}">
      @foreach ($levels as $i => $l)
        <button type="button" class="lv" data-level-pick="{{ $l['key'] }}" aria-pressed="false">
          <span class="lv__n">0{{ $i + 1 }}</span>
          <span class="lv__t">{{ t($l['title']) }}</span>
          <span class="lv__tag">{{ t($l['tag']) }} {{ t('· from') }} <x-price :usd="$l['from']" /> {{ t('pp') }}</span>
          <span class="lv__d">{{ t($l['text']) }}</span>
          <span class="lv__c">{{ fill(t('{n} safaris'), ['n' => $l['count']]) }}</span>
        </button>
      @endforeach
    </div>
  </section>

  <section class="section results" id="results">
    <div class="wrap">
      {{-- ============ Filter bar ============ --}}
      <form class="fbar" data-filters onsubmit="return false">
        <div class="fbar__f">
          <label for="f-level">{{ t('Comfort') }}</label>
          <select id="f-level" name="level">
            <option value="">{{ t('All levels') }}</option>
            @foreach ($levels as $l)<option value="{{ $l['key'] }}">{{ t($l['title']) }}</option>@endforeach
          </select>
        </div>
        <div class="fbar__f">
          <label for="f-days">{{ t('Days') }}</label>
          <select id="f-days" name="days">
            <option value="">{{ t('Any length') }}</option>
            <option value="1-3">{{ t('1 – 3 days') }}</option>
            <option value="4-6">{{ t('4 – 6 days') }}</option>
            <option value="7-99">{{ t('7+ days') }}</option>
          </select>
        </div>
        <div class="fbar__f">
          <label for="f-park">{{ t('Destination') }}</label>
          <select id="f-park" name="park">
            <option value="">{{ t('Anywhere') }}</option>
            @foreach ($destinations as $d)<option value="{{ park_key(t($d['name'])) }}">{{ t($d['name']) }}</option>@endforeach
          </select>
        </div>
        <div class="fbar__f">
          <label for="f-style">{{ t('Style') }}</label>
          <select id="f-style" name="style">
            <option value="">{{ t('Any style') }}</option>
            @foreach ($styles as $s)<option value="{{ $s }}">{{ t($s) }}</option>@endforeach
          </select>
        </div>
        <div class="fbar__f">
          <label for="f-sort">{{ t('Sort by') }}</label>
          <select id="f-sort" name="sort">
            <option value="days">{{ t('Shortest first') }}</option>
            <option value="price-asc">{{ t('Price: low to high') }}</option>
            <option value="price-desc">{{ t('Price: high to low') }}</option>
          </select>
        </div>
        <button type="reset" class="fbar__reset">{{ t('Clear') }}</button>
      </form>

      <div class="count-row"><p class="count" aria-live="polite"><strong data-count>{{ $tours->count() }}</strong> {{ t('safaris found') }}</p><x-currency-select /></div>

      <div class="grid-3" data-list>
        @foreach ($tours as $i => $t)<x-tour-card :tour="$t" :index="$i" />@endforeach
      </div>
      <p class="empty" data-empty hidden>{{ t('No safari matches all of these — but we can build one.') }} <a href="/contact" class="link-arrow">{{ t('Ask a guide') }}</a></p>

      <aside class="custom">
        <h2>{{ t("Can't find the right one?") }}</h2>
        <p class="lede">{{ t('Most of our guests end up with a custom safari. Tell us your dates and budget and a guide will design it with you.') }}</p>
        <a href="/contact" class="btn has-ar"><span class="bl">{{ t('Design my own safari') }}</span><x-arrow /></a>
      </aside>
    </div>
  </section>

  @push('scripts')
    <script src="{{ asset('js/safaris.js') }}?v={{ @filemtime(public_path('js/safaris.js')) }}" defer></script>
  @endpush
</x-layout>
