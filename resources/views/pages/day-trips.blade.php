@php
    // Safari zote za siku moja (style 'Day trip') zinatoka resources/data/tours.php (PageController@dayTrips)
    $steps = [
        ['t' => 'Early pick-up', 'p' => 'Your guide collects you from your hotel in Arusha or Moshi, usually between 5:30 and 7:30.'],
        ['t' => 'A full day out', 'p' => 'Game drive or village walk at your own pace. Your own vehicle, so you stop whenever you want.'],
        ['t' => 'Picnic lunch', 'p' => 'Lunch in the park at a good spot, with drinking water on board all day.'],
        ['t' => 'Home for dinner', 'p' => 'Back at your hotel in the evening. No packing, no moving between lodges.'],
    ];
    $qa = [
        ['q' => 'Which day trip should I choose?', 'a' => 'For the most animals in one day, Ngorongoro Crater. For elephants, Tarangire. For a short, easy day close to Arusha, Arusha National Park. For culture and coffee, Materuni. For something gentle, the Chemka hot springs, Lake Duluti or a village walk at Mto wa Mbu.'],
        ['q' => 'Is a day trip long?', 'a' => 'Ngorongoro and Tarangire are long days with early starts and two to three hours of driving each way. Arusha National Park and Materuni are shorter and more relaxed.'],
        ['q' => 'Can children come?', 'a' => 'Yes. All day trips are private, so we go at your family’s pace. Children under 16 pay lower park fees.'],
        ['q' => 'Can I add a day trip to a longer safari?', 'a' => 'Yes. Many guests add one at the start or end of their safari, or the day before a Kilimanjaro climb.'],
        ['q' => 'What should I bring?', 'a' => 'Sunscreen, a hat, a warm layer for early mornings, a camera and your passport for the park gate.'],
    ];
@endphp
<x-layout title="Day trips from Arusha" description="One-day safaris and tours from Arusha and Moshi: Ngorongoro Crater, Tarangire, Lake Manyara, Arusha National Park, Materuni waterfalls, Chemka hot springs, Mto wa Mbu, Lake Duluti and Arusha town. Private vehicle and guide." :schema="$schema" page="day-trips">
  <x-page-head kicker="Day trips" title="Day trips <em>from Arusha.</em>" lede="Short on time? See the crater, the elephants, a waterfall or a hot spring in one day, and be back at your hotel for dinner.">
    <dl class="dfacts">
      <div><dt>{{ t('Duration') }}</dt><dd>{{ t('1 day') }}</dd></div>
      <div><dt>{{ t('Tour type') }}</dt><dd>{{ t('Private') }}</dd></div>
      <div><dt>{{ t('Pick-up') }}</dt><dd>{{ t('Arusha or Moshi') }}</dd></div>
      <div><dt>{{ t('From') }}</dt><dd><x-price :usd="$cheapest" /> {{ t('pp') }}</dd></div>
    </dl>
  </x-page-head>

  <section class="section">
    <div class="wrap">
      <div class="sechead reveal">
        <p class="sechead__sub">{{ t('Choose your day') }}</p>
        <h2>{{ t('One day,') }} <em>{{ t('a lot to see.') }}</em></h2>
      </div>
      <div class="grid-3">@foreach ($trips as $i => $t)<x-tour-card :tour="$t" :index="$i" />@endforeach</div>
    </div>
  </section>

  <section class="section section--sand" id="how">
    <div class="wrap">
      <div class="sechead reveal">
        <p class="sechead__sub">{{ t('How a day trip works') }}</p>
        <h2>{{ t('Simple, from pickup') }} <em>{{ t('to drop-off.') }}</em></h2>
      </div>
      <ol class="steps">
        @foreach ($steps as $i => $s)<li class="reveal"><span>{{ pad2($i + 1) }}</span><h3>{{ t($s['t']) }}</h3><p>{{ t($s['p']) }}</p></li>@endforeach
      </ol>
    </div>
  </section>

  <section class="section" id="faq">
    <div class="wrap qa">
      <div>
        <p class="kicker">{{ t('Good to know') }}</p>
        <h2>{{ t('Day trip') }} <em>{{ t('questions.') }}</em></h2>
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
      <h2>{{ t('Want a different day?') }}</h2>
      <p class="lede">{{ t('Tell us where you are staying and what you would like to see. We will plan a day just for you.') }}</p>
      <a href="/contact" class="btn btn--light has-ar"><span class="bl">{{ t('Plan my day trip') }}</span><x-arrow /></a>
    </div>
  </section>
</x-layout>
