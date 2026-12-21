@php
    // thamani ya filter ya /safaris?park= (neno la kwanza la jina)
    $key = t(park_key($d));
    $levels = ['Camping', 'Mid-range', 'Luxury'];
    $tones = ['sand', 'grass', 'dusk', 'night'];
@endphp
<x-layout :title="$d['name']" :description="$d['blurb']" :schema="$schema" page="destination">
  <x-page-head kicker="Destination" :title="e($d['name'])" :lede="$d['blurb']">
    <dl class="dfacts">
      <div><dt>{{ t('Size') }}</dt><dd>{{ t($d['size']) }}</dd></div>
      <div><dt>{{ t('Best time') }}</dt><dd>{{ t($d['best']) }}</dd></div>
      <div><dt>{{ t('Getting there') }}</dt><dd>{{ t($d['drive']) }}</dd></div>
      @if ($matching->isNotEmpty())<div><dt>{{ t('Safaris') }}</dt><dd>{{ $matching->count() }}</dd></div>@endif
    </dl>
    <ul class="dknown">@foreach ($d['known'] as $k)<li>{{ t($k) }}</li>@endforeach</ul>
  </x-page-head>

  {{-- ============ UTANGULIZI ============ --}}
  <section class="section">
    <div class="wrap split dintro">
      <x-photo :alt="t($d['image'])" tone="sand" ratio="4/5" />
      <div class="reveal">
        <p class="kicker">{{ t('Why go') }}</p>
        @foreach ($d['intro'] as $i => $p)<p @class(['lede' => $i === 0])>{{ t($p) }}</p>@endforeach
        <div class="dbtns">
          <a href="/contact" class="btn has-ar"><span class="bl">{{ t('Plan a trip here') }}</span><x-arrow /></a>
          @if ($matching->isNotEmpty())
            <a href="/safaris?park={{ rawurlencode($key) }}" class="btn btn--ghost"><span class="bl">{{ fill(t('See {n} safaris'), ['n' => $matching->count()]) }}</span></a>
          @endif
        </div>
      </div>
    </div>
  </section>

  {{-- ============ WANYAMA ============ --}}
  <section class="section section--dark">
    <div class="wrap">
      <div class="sechead reveal">
        <p class="sechead__sub">{{ t('Wildlife') }}</p>
        <h2>{!! t('What you <em>will see.</em>') !!}</h2>
      </div>
      <ol class="dwild">
        @foreach ($d['wildlife'] as $i => $w)
          <li class="reveal"><span>{{ pad2($i + 1) }}</span><h3>{{ t($w['t']) }}</h3><p>{{ t($w['d']) }}</p></li>
        @endforeach
      </ol>
    </div>
  </section>

  {{-- ============ MISIMU ============ --}}
  <section class="section">
    <div class="wrap split">
      <div class="reveal">
        <p class="kicker">{{ t('When to go') }}</p>
        <h2>{!! t('Every season <em>has a story.</em>') !!}</h2>
        <p>{{ t("We'll tell you if a month isn't right for what you want to see.") }}</p>
        @if ($d['slug'] === 'serengeti')<a href="/great-migration" class="link-arrow">{{ t('Migration month by month') }}</a>@endif
      </div>
      <ul class="dseasons">
        @foreach ($d['seasons'] as $s)<li class="reveal"><strong>{{ t($s['t']) }}</strong><span>{{ t($s['d']) }}</span></li>@endforeach
      </ul>
    </div>
  </section>

  {{-- ============ MALAZI ============ --}}
  <section class="section section--sand">
    <div class="wrap">
      <div class="sechead reveal">
        <p class="sechead__sub">{{ t('Where to stay') }}</p>
        <h2>{!! t('Choose your <em>comfort.</em>') !!}</h2>
      </div>
      <div class="dstays">
        @foreach ($d['stays'] as $i => $s)
          @if (in_array($s['t'], $levels, true))
            <a class="dstay reveal" href="/safaris?level={{ rawurlencode($s['t']) }}&park={{ rawurlencode($key) }}">
          @else
            <div class="dstay reveal">
          @endif
              <x-photo :alt="t($s['t'])" :tone="$tones[$i % 4]" ratio="3/2" /><h3>{{ t($s['t']) }}</h3><p>{{ t($s['d']) }}</p>
          @if (in_array($s['t'], $levels, true))</a>@else</div>@endif
        @endforeach
      </div>
    </div>
  </section>

  {{-- ============ KUFIKA + USHAURI WA GUIDE ============ --}}
  <section class="section">
    <div class="wrap split">
      <div class="reveal">
        <p class="kicker">{{ t('Getting there') }}</p>
        <h2>{!! t('How we <em>get you there.</em>') !!}</h2>
        <p class="lede">{{ t($d['getting']) }}</p>
      </div>
      @if ($guide)
        <blockquote class="dtip reveal">
          <p class="kicker">{{ fill(t("{name}'s tip"), ['name' => explode(' ', $guide['name'])[0]]) }}</p>
          <p class="dtip__q">“{{ t($d['tip']['text']) }}”</p>
          <a href="/guides/{{ $guide['slug'] }}" class="dtip__by">
            <x-photo :alt="t($guide['image'])" :tone="$guide['tone']" ratio="1/1" />
            <span><strong>{{ $guide['name'] }}</strong>{{ t($guide['role']) }}</span>
          </a>
        </blockquote>
      @endif
    </div>
  </section>

  {{-- ============ SAFARI ============ --}}
  @if ($matching->isNotEmpty())
    <section class="section section--sand">
      <div class="wrap">
        <div class="sechead reveal">
          <p class="sechead__sub">{{ t('Safaris visiting') }} {{ t($d['name']) }}</p>
          <h2>{!! t('Ready-made, <em>easy to change.</em>') !!}</h2>
        </div>
        <div class="grid-3">@foreach ($matching->take(3) as $i => $t)<x-tour-card :tour="$t" :index="$i" />@endforeach</div>
        <p class="exp__mix reveal"><a href="/safaris?park={{ rawurlencode($key) }}" class="link-arrow">{{ fill(t('See {n} safaris'), ['n' => $matching->count()]) }}</a></p>
      </div>
    </section>
  @endif

  {{-- ============ DESTINATIONS NYINGINE ============ --}}
  <section class="section">
    <div class="wrap">
      <div class="sechead reveal">
        <p class="sechead__sub">{{ t('Combine it with') }}</p>
        <h2>{!! t('Other places <em>we love.</em>') !!}</h2>
      </div>
      <div class="dothers">
        @foreach ($others as $i => $o)
          <a href="/destinations/{{ $o['slug'] }}" class="dother reveal">
            <x-photo :alt="t($o['image'])" :tone="$tones[$i % 4]" ratio="4/5" />
            <h3>{{ t($o['name']) }}</h3>
            <p>{{ t($o['drive']) }}</p>
          </a>
        @endforeach
      </div>
      <p class="exp__mix reveal"><a href="/destinations" class="link-arrow">{{ t('All destinations') }}</a></p>
    </div>
  </section>
</x-layout>
