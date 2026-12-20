<x-layout :title="$g['name'].', '.$g['role']" :description="$g['name'].' has guided in Tanzania since '.$g['since'].'. Speaks '.implode(', ', array_map('t', $g['languages'])).'. '.$g['quote']" :schema="$schema" page="guide">
  {{-- ============ HERO ============ --}}
  <header class="gh">
    <div class="wrap gh__grid">
      <div class="gh__media">
        <x-photo :alt="t($g['image'])" :tone="$g['tone']" ratio="4/5" :eager="true" />
        <span class="gh__since"><strong>{{ $year - $g['since'] }}</strong>{{ t('years guiding') }}</span>
      </div>
      <div class="gh__text">
        <a href="/guides" class="back">{{ t('All guides') }}</a>
        <p class="kicker">{{ t($g['role']) }}</p>
        <h1>{{ $first }} <em>{{ $rest }}</em></h1>
        <p class="gh__q">“{{ t($g['quote']) }}”</p>
        <dl class="gh__facts">
          <div><dt>{{ t('Guiding since') }}</dt><dd>{{ $g['since'] }}</dd></div>
          <div><dt>{{ t('Home town') }}</dt><dd>{{ t($g['home']) }}</dd></div>
          <div><dt>{{ t('Languages') }}</dt><dd>{{ implode(', ', array_map('t', $g['languages'])) }}</dd></div>
          <div><dt>{{ t('Favourite sighting') }}</dt><dd>{{ t($g['favourite']) }}</dd></div>
        </dl>
        <ul class="gh__tags">@foreach ($g['specialities'] as $s)<li>{{ t($s) }}</li>@endforeach</ul>
        <div class="gh__btns">
          <a href="/contact?guide={{ $g['slug'] }}" class="btn has-ar"><span class="bl">{{ t('Travel with') }} {{ $first }}</span><x-arrow /></a>
          <a href="{{ whatsapp_link("Hello! I would like to travel with {$g['name']}. Is {$first} free on my dates?") }}" class="btn btn--ghost"><span class="bl">{{ fill(t("Check {name}'s dates"), ['name' => $first]) }}</span></a>
        </div>
      </div>
    </div>
  </header>

  {{-- ============ STORY ============ --}}
  <section class="section">
    <div class="wrap story">
      <div class="reveal">
        <p class="kicker">{{ fill(t('About {name}'), ['name' => $first]) }}</p>
        <h2>{{ t('In the field') }} <em>{{ t('since') }} {{ $g['since'] }}.</em></h2>
        @foreach ($g['bio'] as $p)<p class="story__p">{{ t($p) }}</p>@endforeach
      </div>
      <aside class="reveal story__side">
        <h3>{{ t('Training & licences') }}</h3>
        <ul class="certs">@foreach ($g['certs'] as $c)<li>{{ t($c) }}</li>@endforeach</ul>
        <h3>{{ t('Knows best') }}</h3>
        <ul class="parks">@foreach ($g['parks'] as $p)<li>{{ t($p) }}</li>@endforeach</ul>
      </aside>
    </div>
  </section>

  {{-- ============ BEST SIGHTING ============ --}}
  <section class="section section--dark">
    <div class="wrap sight reveal">
      <p class="kicker">{{ fill(t("{name}'s best day in the bush"), ['name' => $first]) }}</p>
      <h2>{{ t($g['sighting']['title']) }}</h2>
      <p class="lede">{{ t($g['sighting']['text']) }}</p>
    </div>
  </section>

  {{-- ============ TOURS ============ --}}
  @if ($led->isNotEmpty())
    <section class="section">
      <div class="wrap">
        <div class="sechead reveal">
          <p class="sechead__sub">{{ t('Ride with') }} {{ $first }}</p>
          <h2>{!! fill(t('Safaris {name} <em>often leads.</em>'), ['name' => e($first)]) !!}</h2>
        </div>
        <div class="grid-3">@foreach ($led as $i => $t)<x-tour-card :tour="$t" :index="$i" />@endforeach</div>
        <p class="exp__mix reveal"><a href="/safaris" class="link-arrow">{{ t('All safaris') }}</a></p>
      </div>
    </section>
  @endif

  {{-- ============ REVIEWS ============ --}}
  @if ($said->isNotEmpty())
    <section class="section section--sand">
      <div class="wrap">
        <p class="kicker reveal">{{ t('Guests on') }} {{ $first }}</p>
        <div class="said">
          @foreach ($said as $r)
            <blockquote class="reveal">
              <p>“{{ t($r['text']) }}”</p>
              <footer>{{ t($r['name']) }}, {{ t($r['from']) }}<span>{{ t($r['trip']) }} {{ t('· via') }} {{ t($r['source']) }}</span></footer>
            </blockquote>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  {{-- ============ OTHER GUIDES ============ --}}
  <section class="section">
    <div class="wrap">
      <div class="sechead reveal">
        <p class="sechead__sub">{{ t('The rest of the team') }}</p>
        <h2>{{ t('Meet') }} <em>{{ t('the others.') }}</em></h2>
      </div>
      <div class="others">
        @foreach ($others as $o)
          <a href="/guides/{{ $o['slug'] }}" class="oc reveal">
            <x-photo :alt="t($o['image'])" :tone="$o['tone']" ratio="1/1" />
            <div><p>{{ t($o['role']) }}</p><h3>{{ t($o['name']) }}</h3><span>{{ implode(' · ', array_map('t', $o['languages'])) }}</span></div>
          </a>
        @endforeach
      </div>
      <p class="exp__mix reveal"><a href="/guides" class="link-arrow">{{ t('All guides') }}</a></p>
    </div>
  </section>
</x-layout>
