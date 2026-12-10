<x-layout page="migration" title="The Great Migration, month by month" description="Where is the Great Migration each month? A guide's month-by-month map of the wildebeest migration in the Serengeti, from calving in Ndutu to the Mara River crossings.">
  <x-page-head kicker="The Great Migration" title="Where are the herds <em>in your month?</em>" lede="Two million wildebeest, zebra and gazelle move clockwise through the Serengeti every year. Choose a month." />

  <section class="section mig" data-mig data-now="{{ $nowIdx }}">
    <div class="wrap mig__grid">
      <div class="map">
        <svg viewBox="0 0 100 100" role="img" aria-label="Map of the Serengeti showing the migration route">
          {{-- mipaka ya hifadhi (simplified) --}}
          <path class="park" d="M18 40 L35 8 L70 6 L80 30 L82 60 L72 92 L40 92 L30 70 L10 58 Z" />
          <path class="river" d="M30 14 Q50 18 74 12" />
          <path class="river" d="M10 50 Q22 46 40 50" />
          <text x="46" y="10" class="lbl">Mara River</text>
          <text x="11" y="46" class="lbl">Grumeti</text>
          <text x="44" y="96" class="lbl">Ndutu</text>
          <text x="52" y="54" class="lbl">Seronera</text>
          <path class="route" d="M{{ collect($migration)->map(fn ($m) => "{$m['x']} {$m['y']}")->implode(' L ') }} Z" />
          @foreach ($migration as $i => $m)
            <circle class="pt" cx="{{ $m['x'] }}" cy="{{ $m['y'] }}" r="1.2" data-i="{{ $i }}" />
          @endforeach
          <circle class="herd" r="4" cx="{{ $migration[$nowIdx]['x'] }}" cy="{{ $migration[$nowIdx]['y'] }}" data-herd />
        </svg>
      </div>
      <div class="info">
        <div class="tabs" role="tablist" aria-label="Month">
          @foreach ($migration as $i => $m)
            <button role="tab" aria-selected="{{ $i === $nowIdx ? 'true' : 'false' }}" data-m="{{ $i }}" data-x="{{ $m['x'] }}" data-y="{{ $m['y'] }}">{{ $m['m'] }}</button>
          @endforeach
        </div>
        @foreach ($migration as $i => $m)
          <div class="panel" data-p="{{ $i }}" @if ($i !== $nowIdx) hidden @endif>
            <p class="kicker">{{ $m['m'] }}{{ $i === $nowIdx ? ' · this month' : '' }}</p>
            <h2>{{ $m['area'] }}</h2>
            <p class="lede">{{ $m['note'] }}</p>
          </div>
        @endforeach
        <a href="/contact" class="btn">Plan around the migration</a>
      </div>
    </div>
  </section>

  <section class="section section--sand">
    <div class="wrap">
      <p class="kicker">Migration safaris</p>
      <div class="grid-3">
        @foreach ($tours as $i => $t)
          <x-tour-card :tour="$t" :index="$i" />
        @endforeach
      </div>
    </div>
  </section>

  @push('scripts')
    <script src="{{ asset('js/migration.js') }}?v={{ @filemtime(public_path('js/migration.js')) }}" defer></script>
  @endpush
</x-layout>
