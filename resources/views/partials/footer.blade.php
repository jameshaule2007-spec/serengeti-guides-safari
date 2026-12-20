{{-- Footer: CTA kubwa, njia 3 za kuwasiliana, safu za links, saa za ofisi, newsletter (inatumwa na ContactController) --}}
@php
    $byType = [
        ['label' => 'Great Migration', 'href' => '/safaris?style=Migration'],
        ['label' => 'Adventure camping', 'href' => '/safaris?level=Camping'],
        ['label' => 'Mid-range lodges', 'href' => '/safaris?level=Mid-range'],
        ['label' => 'Luxury & fly-in', 'href' => '/safaris?level=Luxury'],
        ['label' => 'Honeymoon', 'href' => '/safaris?style=Honeymoon'],
        ['label' => 'Family', 'href' => '/safaris?style=Family'],
        ['label' => 'Kilimanjaro & trekking', 'href' => '/trekking'],
        ['label' => 'Day trips', 'href' => '/day-trips'],
    ];
    $company = [
        ['label' => 'About us', 'href' => '/about'],
        ['label' => 'Our guides', 'href' => '/guides'],
        ['label' => 'Guest reviews', 'href' => '/reviews'],
        ['label' => 'Photos & gallery', 'href' => '/gallery'],
        ['label' => 'Blog', 'href' => '/blog'],
        ['label' => 'FAQ', 'href' => '/faq'],
        ['label' => 'Contact us', 'href' => '/contact-us'],
        ['label' => 'Plan my safari', 'href' => '/contact'],
    ];
@endphp
<footer class="ftr">
  <div class="wrap">
    {{-- CTA kubwa + njia 3 za kuwasiliana (wazo kutoka Serengeti Smile) --}}
    <div class="ftr__big">
      <div>
        <p class="kicker">{{ t('Karibu Tanzania') }}</p>
        <h2>{{ t('Ready when the herds are.') }}</h2>
      </div>
      <a class="btn btn--light has-ar" href="/contact"><span class="bl">{{ t('Plan my safari') }}</span><x-arrow /></a>
    </div>

    <ul class="reach">
      <li>
        <a href="tel:{{ preg_replace('/\s/', '', $site['phone']) }}">
          <span>{{ t('Call us') }}</span><strong>{{ $site['phone'] }}</strong><small>{{ t('Mon – Sat, Arusha time') }}</small>
        </a>
      </li>
      <li>
        <a href="{{ whatsapp_link() }}" target="_blank" rel="noopener">
          <span>{{ t('WhatsApp') }}</span><strong>{{ t('Chat with a guide') }}</strong><small>{{ t('Usually replies within the hour') }}</small>
        </a>
      </li>
      <li>
        <a href="mailto:{{ $site['email'] }}">
          <span>{{ t('Email') }}</span><strong>{{ $site['email'] }}</strong><small>{{ t('Itinerary & price within 24 hours') }}</small>
        </a>
      </li>
    </ul>

    <div class="ftr__cols">
      <div class="ftr__about">
        <p class="ftr__name">{{ $site['name'] }}</p>
        <p>{{ $site['address'] }}<br />{{ t($site['license']) }}</p>
        <p class="ftr__h">{{ t('Office hours') }}</p>
        <dl class="hours">
          @foreach ($hours as $h)<dt>{{ t($h['days']) }}</dt><dd>{{ t($h['time']) }}</dd>@endforeach
        </dl>
      </div>
      <div>
        <p class="ftr__h">{{ t('Safaris') }}</p>
        <ul>@foreach ($byType as $l)<li><a href="{{ $l['href'] }}">{{ t($l['label']) }}</a></li>@endforeach</ul>
      </div>
      <div>
        <p class="ftr__h">{{ t('Destinations') }}</p>
        <ul>
          @foreach ($destinations as $d)<li><a href="/destinations/{{ $d['slug'] }}">{{ t($d['name']) }}</a></li>@endforeach
          <li><a href="/great-migration">{{ t('Migration calendar') }}</a></li>
        </ul>
      </div>
      <div>
        <p class="ftr__h">{{ t('Company') }}</p>
        <ul>@foreach ($company as $l)<li><a href="{{ $l['href'] }}">{{ t($l['label']) }}</a></li>@endforeach</ul>
      </div>
      <div class="ftr__news" id="newsletter">
        <p class="ftr__h">{{ t('Newsletter') }}</p>
        @if (session('newsletter'))
          <p class="news__ok">{{ t('Thank you! You are on the list.') }}</p>
        @else
          <p>{{ t('Where the herds are, once a month. No spam, ever.') }}</p>
          <form action="/newsletter#newsletter" method="POST" class="news">
            @csrf
            <label class="visually-hidden" for="news-email">{{ t('Email address') }}</label>
            <input id="news-email" type="email" name="email" placeholder="{{ t('Your email') }}" required autocomplete="email" />
            <button type="submit" class="btn btn--news"><span class="bl">{{ t('Sign up') }}</span></button>
          </form>
        @endif
        <p class="ftr__h ftr__h--gap">{{ t('Follow') }}</p>
        <p class="social">
          <a href="{{ $site['social']['instagram'] }}" rel="noopener">{{ t('Instagram') }}</a>
          <a href="{{ $site['social']['facebook'] }}" rel="noopener">{{ t('Facebook') }}</a>
          <a href="{{ $site['social']['tripadvisor'] }}" rel="noopener">{{ t('TripAdvisor') }}</a>
        </p>
      </div>
    </div>

    <div class="ftr__base">
      <span>© {{ date('Y') }} {{ $site['name'] }}{{ t('. Arusha, Tanzania.') }}</span>
      <x-currency-select dark />
      <span><a href="/terms">{{ t('Terms') }}</a> · <a href="/privacy">{{ t('Privacy') }}</a></span>
    </div>
  </div>
</footer>
