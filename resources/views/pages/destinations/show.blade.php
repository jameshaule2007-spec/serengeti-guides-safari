<x-layout page="destination" :title="$d['name']" :description="$d['blurb']">
  <x-page-head kicker="Destination" :title="e($d['name'])" :lede="$d['blurb']">
    <p class="facts"><span>Size: {{ $d['size'] }}</span><span>Best time: {{ $d['best'] }}</span></p>
  </x-page-head>
  <section class="section">
    <div class="wrap split">
      <x-photo :alt="$d['image']" tone="sand" ratio="4/5" />
      <div>
        {{-- TODO: andika maelezo marefu (maneno 600–1000) kwa SEO: wanyama, malazi, jinsi ya kufika --}}
        <p class="lede">Full guide to {{ $d['name'] }} coming soon — wildlife, where to stay, and how we plan time here.</p>
        <a href="/contact" class="btn">Plan a trip here</a>
      </div>
    </div>
  </section>
  @if ($related->isNotEmpty())
    <section class="section section--sand">
      <div class="wrap">
        <p class="kicker">Safaris visiting {{ $d['name'] }}</p>
        <div class="grid-3">
          @foreach ($related as $i => $t)
            <x-tour-card :tour="$t" :index="$i" />
          @endforeach
        </div>
      </div>
    </section>
  @endif
</x-layout>
