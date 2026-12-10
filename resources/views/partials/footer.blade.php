@php
    $byType = [
        ['label' => 'Great Migration', 'href' => '/safaris?style=Migration'],
        ['label' => 'Adventure camping', 'href' => '/safaris?level=Camping'],
        ['label' => 'Mid-range lodges', 'href' => '/safaris?level=Mid-range'],
        ['label' => 'Luxury & fly-in', 'href' => '/safaris?level=Luxury'],
        ['label' => 'Honeymoon', 'href' => '/safaris?style=Honeymoon'],
        ['label' => 'Family', 'href' => '/safaris?style=Family'],
        ['label' => 'Kilimanjaro climbs', 'href' => '/safaris?style=Kilimanjaro'],
        ['label' => 'Day trips', 'href' => '/safaris?style=Day+trip'],
    ];
    $company = [
        ['label' => 'About us', 'href' => '/about'],
        ['label' => 'Our guides', 'href' => '/guides'],
        ['label' => 'Guest reviews', 'href' => '/reviews'],
        ['label' => 'Journal', 'href' => '/journal'],
        ['label' => 'FAQ', 'href' => '/faq'],
        ['label' => 'Plan my safari', 'href' => '/contact'],
    ];
@endphp
<footer class="ftr">
  <div class="wrap">
    {{-- CTA kubwa + njia 3 za kuwasiliana (wazo kutoka Serengeti Smile) --}}
    <div class="ftr__big">
      <div>
        <p class="kicker">Karibu Tanzania</p>
        <h2>Ready when the herds are.</h2>
      </div>
      <a class="btn btn--light" href="/contact">Plan my safari</a>
    </div>

    <ul class="reach">
      <li>
        <a href="tel:{{ preg_replace('/\s/', '', $site['phone']) }}">
          <span>Call us</span><strong>{{ $site['phone'] }}</strong><small>Mon – Sat, Arusha time</small>
        </a>
      </li>
      <li>
        <a href="{{ whatsapp_link() }}" target="_blank" rel="noopener">
          <span>WhatsApp</span><strong>Chat with a guide</strong><small>Usually replies within the hour</small>
        </a>
      </li>
      <li>
        <a href="mailto:{{ $site['email'] }}">
          <span>Email</span><strong>{{ $site['email'] }}</strong><small>Itinerary & price within 24 hours</small>
        </a>
      </li>
    </ul>

    <div class="ftr__cols">
      <div class="ftr__about">
        <p class="ftr__name">{{ $site['name'] }}</p>
        <p>{{ $site['address'] }}<br />{{ $site['license'] }}</p>
        <p class="ftr__h">Office hours</p>
        <dl class="hours">
          @foreach ($hours as $h)
            <dt>{{ $h['days'] }}</dt><dd>{{ $h['time'] }}</dd>
          @endforeach
        </dl>
      </div>
      <div>
        <p class="ftr__h">Safaris</p>
        <ul>@foreach ($byType as $l)<li><a href="{{ $l['href'] }}">{{ $l['label'] }}</a></li>@endforeach</ul>
      </div>
      <div>
        <p class="ftr__h">Destinations</p>
        <ul>
          @foreach ($destinations as $d)<li><a href="/destinations/{{ $d['slug'] }}">{{ $d['name'] }}</a></li>@endforeach
          <li><a href="/great-migration">Migration calendar</a></li>
        </ul>
      </div>
      <div>
        <p class="ftr__h">Company</p>
        <ul>@foreach ($company as $l)<li><a href="{{ $l['href'] }}">{{ $l['label'] }}</a></li>@endforeach</ul>
      </div>
      <div class="ftr__news" id="newsletter">
        <p class="ftr__h">Newsletter</p>
        @if (session('newsletter'))
          <p class="news__ok">Thank you! You are on the list.</p>
        @else
          <p>Where the herds are, once a month. No spam, ever.</p>
          <form action="{{ route('newsletter') }}#newsletter" method="POST" class="news">
            @csrf
            <label class="visually-hidden" for="news-email">Email address</label>
            <input id="news-email" type="email" name="email" placeholder="Your email" required autocomplete="email" />
            <button type="submit">Sign up</button>
          </form>
        @endif
        <p class="ftr__h ftr__h--gap">Follow</p>
        <p class="social">
          <a href="{{ $site['social']['instagram'] }}" rel="noopener">Instagram</a>
          <a href="{{ $site['social']['facebook'] }}" rel="noopener">Facebook</a>
          <a href="{{ $site['social']['tripadvisor'] }}" rel="noopener">TripAdvisor</a>
        </p>
      </div>
    </div>

    <div class="ftr__base">
      <span>© {{ date('Y') }} {{ $site['name'] }}. Arusha, Tanzania.</span>
      <x-currency-select dark />
      <span><a href="/terms">Terms</a> · <a href="/privacy">Privacy</a></span>
    </div>
  </div>
</footer>
