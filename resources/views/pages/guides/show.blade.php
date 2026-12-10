<x-layout page="guide" :title="$g['name'].', '.$g['role']" :description="$g['name'].' has guided in Tanzania since '.$g['since'].'. Speaks '.implode(', ', $g['languages']).'. '.$g['quote']" :schema="$schema">
  {{-- ============ HERO ============ --}}
  <header class="gh">
    <div class="wrap gh__grid">
      <div class="gh__media">
        <x-photo :alt="$g['image']" :tone="$g['tone']" ratio="4/5" :eager="true" />
        <span class="gh__since"><strong>{{ $year - $g['since'] }}</strong>years guiding</span>
      </div>
      <div class="gh__text">
        <a href="/guides" class="back">All guides</a>
        <p class="kicker">{{ $g['role'] }}</p>
        <h1>{{ $first }} <em>{{ $rest }}</em></h1>
        <p class="gh__q">“{{ $g['quote'] }}”</p>
        <dl class="gh__facts">
          <div><dt>Guiding since</dt><dd>{{ $g['since'] }}</dd></div>
          <div><dt>From</dt><dd>{{ $g['home'] }}</dd></div>
          <div><dt>Languages</dt><dd>{{ implode(', ', $g['languages']) }}</dd></div>
          <div><dt>Favourite sighting</dt><dd>{{ $g['favourite'] }}</dd></div>
        </dl>
        <ul class="gh__tags">@foreach ($g['specialities'] as $s)<li>{{ $s }}</li>@endforeach</ul>
        <div class="gh__btns">
          <a href="/contact?guide={{ $g['slug'] }}" class="btn">Travel with {{ $first }}</a>
          <a href="{{ whatsapp_link("Hello! I would like to travel with {$g['name']}. Is {$first} free on my dates?") }}" class="btn btn--ghost">Check {{ $first }}'s dates</a>
        </div>
      </div>
    </div>
  </header>

  {{-- ============ STORY ============ --}}
  <section class="section">
    <div class="wrap story">
      <div class="reveal">
        <p class="kicker">About {{ $first }}</p>
        <h2>In the field <em>since {{ $g['since'] }}.</em></h2>
        @foreach ($g['bio'] as $p)<p class="story__p">{{ $p }}</p>@endforeach
      </div>
      <aside class="reveal story__side">
        <h3>Training & licences</h3>
        <ul class="certs">@foreach ($g['certs'] as $c)<li>{{ $c }}</li>@endforeach</ul>
        <h3>Knows best</h3>
        <ul class="parks">@foreach ($g['parks'] as $p)<li>{{ $p }}</li>@endforeach</ul>
      </aside>
    </div>
  </section>

  {{-- ============ BEST SIGHTING ============ --}}
  <section class="section section--dark">
    <div class="wrap sight reveal">
      <p class="kicker">{{ $first }}'s best day in the bush</p>
      <h2>{{ $g['sighting']['title'] }}</h2>
      <p class="lede">{{ $g['sighting']['text'] }}</p>
    </div>
  </section>

  {{-- ============ TOURS ============ --}}
  @if ($led->isNotEmpty())
    <section class="section">
      <div class="wrap">
        <div class="head-row reveal">
          <div><p class="kicker">Ride with {{ $first }}</p><h2>Safaris {{ $first }} <em>often leads.</em></h2></div>
          <a href="/safaris" class="link-arrow">All safaris</a>
        </div>
        <div class="grid-3">
          @foreach ($led as $i => $t)
            <x-tour-card :tour="$t" :index="$i" />
          @endforeach
        </div>
      </div>
    </section>
  @endif

  {{-- ============ REVIEWS ============ --}}
  @if ($said->isNotEmpty())
    <section class="section section--sand">
      <div class="wrap">
        <p class="kicker reveal">Guests on {{ $first }}</p>
        <div class="said">
          @foreach ($said as $r)
            <blockquote class="reveal">
              <p>“{{ $r['text'] }}”</p>
              <footer>{{ $r['name'] }}, {{ $r['from'] }}<span>{{ $r['trip'] }} · via {{ $r['source'] }}</span></footer>
            </blockquote>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  {{-- ============ OTHER GUIDES ============ --}}
  <section class="section">
    <div class="wrap">
      <div class="head-row reveal">
        <div><p class="kicker">The rest of the team</p><h2>Meet <em>the others.</em></h2></div>
        <a href="/guides" class="link-arrow">All guides</a>
      </div>
      <div class="others">
        @foreach ($others as $o)
          <a href="/guides/{{ $o['slug'] }}" class="oc reveal">
            <x-photo :alt="$o['image']" :tone="$o['tone']" ratio="1/1" />
            <div><p>{{ $o['role'] }}</p><h3>{{ $o['name'] }}</h3><span>{{ implode(' · ', $o['languages']) }}</span></div>
          </a>
        @endforeach
      </div>
    </div>
  </section>
</x-layout>
