<x-layout page="safaris" title="Safaris" description="Private and group Tanzania safaris, Kilimanjaro climbs and day trips from Arusha: adventure camping, mid-range lodges and luxury fly-in safaris in the Serengeti, Ngorongoro and Tarangire.">
  <x-page-head kicker="Safaris" title="Find your safari, <em>then make it yours.</em>" lede="Filter by days, comfort and park. Every itinerary can be changed around your dates and budget." />

  {{-- ============ Viwango 3 (Camping / Mid-range / Luxury) ============ --}}
  <section class="levels-wrap">
    <div class="wrap levels" role="group" aria-label="Choose comfort level">
      @foreach ($levels as $i => $l)
        <button type="button" class="lv" data-level-pick="{{ $l['key'] }}" aria-pressed="false">
          <span class="lv__n">0{{ $i + 1 }}</span>
          <span class="lv__t">{{ $l['title'] }}</span>
          <span class="lv__tag">{{ $l['tag'] }} · from <x-price :usd="$l['from']" /> pp</span>
          <span class="lv__d">{{ $l['text'] }}</span>
          <span class="lv__c">{{ $l['count'] }} safaris</span>
        </button>
      @endforeach
    </div>
  </section>

  <section class="section results">
    <div class="wrap">
      {{-- ============ Filter bar (public/js/safaris.js) ============ --}}
      <form class="fbar" data-filters onsubmit="return false">
        <div class="fbar__f">
          <label for="f-level">Comfort</label>
          <select id="f-level" name="level">
            <option value="">All levels</option>
            @foreach ($levels as $l)<option value="{{ $l['key'] }}">{{ $l['title'] }}</option>@endforeach
          </select>
        </div>
        <div class="fbar__f">
          <label for="f-days">Days</label>
          <select id="f-days" name="days">
            <option value="">Any length</option>
            <option value="1-3">1 – 3 days</option>
            <option value="4-6">4 – 6 days</option>
            <option value="7-99">7+ days</option>
          </select>
        </div>
        <div class="fbar__f">
          <label for="f-park">Destination</label>
          <select id="f-park" name="park">
            <option value="">Anywhere</option>
            @foreach ($destinations as $d)<option value="{{ park_key($d['name']) }}">{{ $d['name'] }}</option>@endforeach
          </select>
        </div>
        <div class="fbar__f">
          <label for="f-style">Style</label>
          <select id="f-style" name="style">
            <option value="">Any style</option>
            @foreach ($styles as $s)<option>{{ $s }}</option>@endforeach
          </select>
        </div>
        <div class="fbar__f">
          <label for="f-sort">Sort by</label>
          <select id="f-sort" name="sort">
            <option value="days">Shortest first</option>
            <option value="price-asc">Price: low to high</option>
            <option value="price-desc">Price: high to low</option>
          </select>
        </div>
        <button type="reset" class="fbar__reset">Clear</button>
      </form>

      <div class="count-row"><p class="count" aria-live="polite"><strong data-count>{{ $tours->count() }}</strong> safaris found</p><x-currency-select /></div>

      <div class="grid-3" data-list>
        @foreach ($tours as $i => $t)
          <x-tour-card :tour="$t" :index="$i" />
        @endforeach
      </div>
      <p class="empty" data-empty hidden>No safari matches all of these — but we can build one. <a href="/contact" class="link-arrow">Ask a guide</a></p>

      <aside class="custom">
        <h2>Can't find the right one?</h2>
        <p class="lede">Most of our guests end up with a custom safari. Tell us your dates and budget and a guide will design it with you.</p>
        <a href="/contact" class="btn">Design my own safari</a>
      </aside>
    </div>
  </section>

  @push('scripts')
    <script src="{{ asset('js/safaris.js') }}?v={{ @filemtime(public_path('js/safaris.js')) }}" defer></script>
  @endpush
</x-layout>
