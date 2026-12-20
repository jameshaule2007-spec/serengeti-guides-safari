@php
    // Ulinganisho wa njia (slug = link ya safari husika kwenye resources/data/tours.php)
    $routes = [
        ['name' => 'Lemosho', 'slug' => 'kilimanjaro-lemosho-8-days', 'days' => '8', 'sleep' => 'Tents', 'crowd' => 'Quiet', 'success' => 'Very high', 'for' => 'Best views and the best chance of reaching the top'],
        ['name' => 'Machame', 'slug' => 'kilimanjaro-machame-7-days', 'days' => '7', 'sleep' => 'Tents', 'crowd' => 'Busy', 'success' => 'High', 'for' => 'Beautiful and varied, our most popular route'],
        ['name' => 'Marangu', 'slug' => 'kilimanjaro-marangu-6-days', 'days' => '6', 'sleep' => 'Huts', 'crowd' => 'Busy', 'success' => 'Good', 'for' => 'Beds in huts instead of tents'],
        ['name' => 'Mount Meru', 'slug' => 'mount-meru-4-days', 'days' => '4', 'sleep' => 'Huts', 'crowd' => 'Quiet', 'success' => 'High', 'for' => 'A shorter climb, or practice before Kilimanjaro'],
    ];
    $crew = [
        ['t' => 'Licensed mountain guides', 'p' => 'Every guide is licensed by Kilimanjaro National Park and trained in first aid at altitude.'],
        ['t' => 'Health checks twice a day', 'p' => 'We check your oxygen and pulse every morning and evening. Oxygen is carried on every climb.'],
        ['t' => 'Porters treated fairly', 'p' => 'Fair pay, good food, warm gear and loads that are weighed at the gate.'],
        ['t' => 'Slow is safe', 'p' => 'Pole pole: we walk slowly and choose routes with time to get used to the altitude.'],
    ];
    $qa = [
        ['q' => 'Do I need climbing experience?', 'a' => 'No. Kilimanjaro and Mount Meru are long walks, not technical climbs. You need good fitness, warm clothes and patience.'],
        ['q' => 'When is the best time to climb?', 'a' => 'The dry months: January to March and June to October. April and May are the long rains, and November brings short rains.'],
        ['q' => 'Which route should I choose?', 'a' => 'For the best chance of reaching the top, Lemosho. For a classic, varied climb, Machame. If you prefer a bed to a tent, Marangu.'],
        ['q' => 'Can I rent gear?', 'a' => 'Yes. Sleeping bags, jackets, poles and more can be rented in Moshi. We send you a full packing list after booking.'],
        ['q' => 'Can I add a safari after the climb?', 'a' => 'Yes, and most of our climbers do. A few days in the Serengeti or Ngorongoro is a perfect way to rest your legs.'],
    ];
@endphp
<x-layout title="Trekking & Kilimanjaro climbs" description="Climb Kilimanjaro by the Lemosho, Machame or Marangu route, or Mount Meru, with licensed Tanzanian mountain guides, a fair-paid crew and daily health checks." page="trekking">
  <x-page-head kicker="Trekking" title="Climb <em>Kilimanjaro.</em>" lede="The roof of Africa, 5,895 m, and its quieter neighbour Mount Meru. Licensed guides, a strong crew and a slow pace that gets you to the top.">
    <dl class="dfacts">
      <div><dt>{{ t('Duration') }}</dt><dd>{{ t('4 – 8 days') }}</dd></div>
      <div><dt>{{ t('Highest point') }}</dt><dd>5,895 m</dd></div>
      <div><dt>{{ t('Best time') }}</dt><dd>{{ t('Jan – Mar, Jun – Oct') }}</dd></div>
      <div><dt>{{ t('From') }}</dt><dd><x-price :usd="$cheapest" /> {{ t('pp') }}</dd></div>
    </dl>
  </x-page-head>

  <section class="section">
    <div class="wrap">
      <div class="sechead reveal">
        <p class="sechead__sub">{{ t('Choose your route') }}</p>
        <h2>{{ t('Four ways') }} <em>{{ t('to the top.') }}</em></h2>
      </div>
      <div class="tbl" role="region" aria-label="{{ t('Route comparison') }}" tabindex="0">
        <table>
          <thead>
            <tr><th scope="col">{{ t('Route') }}</th><th scope="col">{{ t('Days') }}</th><th scope="col">{{ t('Sleep in') }}</th><th scope="col">{{ t('Crowds') }}</th><th scope="col">{{ t('Summit success') }}</th><th scope="col">{{ t('Best for') }}</th></tr>
          </thead>
          <tbody>
            @foreach ($routes as $r)
              <tr>
                <th scope="row"><a href="/safaris/{{ $r['slug'] }}">{{ t($r['name']) }}</a></th>
                <td>{{ $r['days'] }}</td><td>{{ t($r['sleep']) }}</td><td>{{ t($r['crowd']) }}</td><td>{{ t($r['success']) }}</td><td>{{ t($r['for']) }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <p class="exp__mix reveal"><a href="/blog/kilimanjaro-best-time-and-routes" class="link-arrow">{{ t('Read our Kilimanjaro guide') }}</a></p>
    </div>
  </section>

  <section class="section section--sand">
    <div class="wrap">
      <div class="sechead reveal">
        <p class="sechead__sub">{{ t('Climbs') }}</p>
        <h2>{{ t('Our treks') }} <em>{{ t('and prices.') }}</em></h2>
      </div>
      <div class="grid-3">@foreach ($treks as $i => $t)<x-tour-card :tour="$t" :index="$i" />@endforeach</div>
    </div>
  </section>

  <section class="section">
    <div class="wrap">
      <div class="sechead reveal">
        <p class="sechead__sub">{{ t('Your mountain crew') }}</p>
        <h2>{{ t('The people') }} <em>{{ t('who get you up.') }}</em></h2>
      </div>
      <ol class="steps">
        @foreach ($crew as $i => $s)<li class="reveal"><span>{{ pad2($i + 1) }}</span><h3>{{ t($s['t']) }}</h3><p>{{ t($s['p']) }}</p></li>@endforeach
      </ol>
    </div>
  </section>

  <section class="section section--sand">
    <div class="wrap qa">
      <div>
        <p class="kicker">{{ t('Good to know') }}</p>
        <h2>{{ t('Trekking') }} <em>{{ t('questions.') }}</em></h2>
      </div>
      <div class="faq">
        @foreach ($qa as $f)
          <details>
            <summary>{{ t($f['q']) }}</summary>
            <p>{{ t($f['a']) }}</p>
          </details>
        @endforeach
      </div>
    </div>
  </section>

  <section class="section section--dark">
    <div class="wrap cta">
      <h2>{{ t('Ready for the roof of Africa?') }}</h2>
      <p class="lede">{{ t('Tell us your dates and fitness level. A mountain guide will suggest the right route and send you a price.') }}</p>
      <a href="/contact" class="btn btn--light has-ar"><span class="bl">{{ t('Plan my climb') }}</span><x-arrow /></a>
    </div>
  </section>
</x-layout>
