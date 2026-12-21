<x-layout title="The Great Migration, month by month" description="Where is the Great Migration each month? A guide's month-by-month map of the wildebeest migration in the Serengeti, from calving in Ndutu to the Mara River crossings." page="migration">
  <x-page-head kicker="The Great Migration" title="Where are the herds <em>in your month?</em>" lede="Two million wildebeest, zebra and gazelle move clockwise through the Serengeti every year. Choose a month." />

  {{-- Kubofya mwezi kunasogeza kundi kwenye ramani (public/js/migration.js; nafasi = data-x/data-y za vitufe) --}}
  <section class="section mig" data-mig data-now="{{ $nowIdx }}">
    <div class="wrap mig__grid">
      <div class="map">
        <svg viewBox="0 0 100 100" role="img" aria-label="{{ t('Map of the Serengeti showing the migration route') }}">
          {{-- mipaka ya hifadhi (simplified) --}}
          <path class="park" d="M18 40 L35 8 L70 6 L80 30 L82 60 L72 92 L40 92 L30 70 L10 58 Z" />
          <path class="river" d="M30 14 Q50 18 74 12" />
          <path class="river" d="M10 50 Q22 46 40 50" />
          <text x="46" y="10" class="lbl">{{ t('Mara River') }}</text>
          <text x="11" y="46" class="lbl">{{ t('Grumeti') }}</text>
          <text x="44" y="96" class="lbl">{{ t('Ndutu') }}</text>
          <text x="52" y="54" class="lbl">{{ t('Seronera') }}</text>
          <path class="route" d="M{{ implode(' L ', array_map(fn ($m) => "{$m['x']} {$m['y']}", $migration)) }} Z" />
          @foreach ($migration as $i => $m)<circle class="pt" cx="{{ $m['x'] }}" cy="{{ $m['y'] }}" r="1.2" data-i="{{ $i }}" />@endforeach
          <circle class="herd" r="4" cx="{{ $migration[$nowIdx]['x'] }}" cy="{{ $migration[$nowIdx]['y'] }}" data-herd />
        </svg>
      </div>
      <div class="info">
        <div class="tabs" role="tablist" aria-label="{{ t('Month') }}">
          @foreach ($migration as $i => $m)
            <button role="tab" aria-selected="{{ $i === $nowIdx ? 'true' : 'false' }}" data-m="{{ $i }}" data-x="{{ $m['x'] }}" data-y="{{ $m['y'] }}">{{ t($m['m']) }}</button>
          @endforeach
        </div>
        @foreach ($migration as $i => $m)
          <div class="panel" data-p="{{ $i }}" @if ($i !== $nowIdx) hidden @endif>
            <p class="kicker">{{ t($m['m']) }}{{ $i === $nowIdx ? ' · '.t('this month') : '' }}</p>
            <h2>{{ t($m['area']) }}</h2>
            <p class="lede">{{ t($m['note']) }}</p>
          </div>
        @endforeach
        <a href="/contact" class="btn has-ar"><span class="bl">{{ t('Plan around the migration') }}</span><x-arrow /></a>
      </div>
    </div>
  </section>

  {{-- Takwimu za migration (resources/data/content.php → migrationGuide) --}}
  <section class="mg-num">
    <div class="wrap mg-num__row">
      @foreach ($guide['numbers'] as $n)
        <div class="mg-num__item reveal"><strong>{{ t($n['n']) }}</strong><span>{{ t($n['label']) }}</span></div>
      @endforeach
    </div>
  </section>

  {{-- Maeneo kwa miezi: kila eneo lina safari inayolingana --}}
  <section class="section">
    <div class="wrap">
      <div class="sechead reveal">
        <p class="sechead__sub">{{ t('Month by month') }}</p>
        <h2>{{ t('Where to find') }} <em>{{ t('the herds.') }}</em></h2>
        <p class="sechead__text">{{ t('The migration is a loop, not a line. The herds circle the Serengeti all year, following the rain from the southern plains to the Mara River and back again.') }}</p>
      </div>
      <ol class="mg-places">
        @foreach ($guide['places'] as $i => $p)
          @php $pt = \App\Support\Content::tour($p['tour']); @endphp
          <li class="mg-place reveal">
            <span class="mg-place__n">{{ pad2($i + 1) }}</span>
            <p class="mg-place__m">{{ t($p['months']) }}</p>
            <h3>{{ t($p['name']) }}</h3>
            <p class="mg-place__t">{{ t($p['text']) }}</p>
            @if ($pt)<a href="/safaris/{{ $pt['slug'] }}" class="mg-place__link">{{ t($pt['title']) }}</a>@endif
          </li>
        @endforeach
      </ol>
    </div>
  </section>

  <section class="section section--sand">
    <div class="wrap">
      <div class="sechead reveal">
        <p class="sechead__sub">{{ t('Migration safaris') }}</p>
        <h2>{{ t('Follow') }} <em>{{ t('the herds.') }}</em></h2>
        <p class="sechead__text">{{ t('Six private safaris, each one built around a different stage of the migration. Pick your month and we will match the route.') }}</p>
      </div>
      <div class="grid-3">@foreach ($tours as $i => $t)<x-tour-card :tour="$t" :index="$i" />@endforeach</div>
    </div>
  </section>


  {{-- Wanyama wanaoambatana na makundi --}}
  <section class="section">
    <div class="wrap">
      <div class="sechead reveal">
        <p class="sechead__sub">{{ t('Who you will see') }}</p>
        <h2>{{ t('Travelling') }} <em>{{ t('with the herds.') }}</em></h2>
      </div>
      <ul class="mg-wild">
        @foreach ($guide['wildlife'] as $w)
          <li class="reveal"><h3>{{ t($w['name']) }}</h3><p>{{ t($w['text']) }}</p></li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- Ushauri wa guide --}}
  <section class="section section--dark">
    <div class="wrap">
      <div class="sechead reveal">
        <p class="sechead__sub">{{ t('From our guides') }}</p>
        <h2>{{ t('Good to know') }} <em>{{ t('before you go.') }}</em></h2>
      </div>
      <div class="mg-tips">
        @foreach ($guide['tips'] as $i => $tip)
          <div class="mg-tip reveal"><span>{{ pad2($i + 1) }}</span><h3>{{ t($tip['title']) }}</h3><p>{{ t($tip['text']) }}</p></div>
        @endforeach
      </div>
      <div class="exp__mix reveal"><a href="/contact" class="btn"><span class="bl">{{ t('Plan around the migration') }}</span></a></div>
    </div>
  </section>

  @push('scripts')
    <script src="{{ asset('js/migration.js') }}?v={{ @filemtime(public_path('js/migration.js')) }}" defer></script>
  @endpush
</x-layout>
