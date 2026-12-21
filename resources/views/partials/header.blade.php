{{--
  Header yenye mega menu (items zinatoka App\Support\Menu).
  - Desktop: "Safaris"/"Destinations" ni links; paneli pana inafunguka kwa hover, kwa kishale cha chini (keyboard)
    na, kwenye skrini za kugusa, kwa mguso wa kwanza.
  - Simu (chini ya 1200px; FR/IT chini ya 1360px): menu ya skrini nzima yenye accordion.
  - Menu ya lugha: link ya ukurasa uleule kwa lugha nyingine (hreflang = haziguswi na middleware SetLang).
--}}
@php
    use App\Support\Lang;
    use App\Support\Menu;
    $isActive = fn ($href) => Menu::isActive($href);
    $lang = lang();
    $here = '/'.ltrim(request()->path(), '/');
@endphp
<header @class(['hdr', 'hdr--overlay' => $overlay ?? false]) data-header>
  {{-- Mpangilio wa beachsafari.com: logo kushoto (safu mbili), juu links ndogo + lugha, chini menu kuu + search + kitufe --}}
  <div class="wrap hdr__in">
    <a href="/" class="brand" aria-label="{{ $site['name'] }}, home">
      <span class="brand__mark" aria-hidden="true">
        <svg viewBox="0 0 40 24"><path d="M2 20h36M20 20V9M10 10c4-5 16-5 20 0M6 13c6-7 22-7 28 0" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
      </span>
      <span class="brand__name">{{ t('Serengeti Guides') }}<small>{{ t('Safari · Tanzania') }}</small></span>
    </a>

    <div class="hdr__top">
      <ul class="hdr__util">
        @foreach ([['About', '/about'], ['Reviews', '/reviews'], ['FAQ', '/faq'], ['Contact', '/contact-us']] as [$label, $href])
          <li><a href="{{ $href }}" @if ($isActive($href)) aria-current="page" @endif>{{ t($label) }}</a></li>
        @endforeach
      </ul>

      <div class="lang" data-lang>
        <button type="button" class="lang__btn" aria-expanded="false" aria-controls="lang-menu" aria-label="{{ t('Language') }}: {{ Lang::META[$lang]['name'] }}" data-lang-btn>
          <x-flag :lang="$lang" />
          <span class="lang__code">{{ Lang::META[$lang]['label'] }}</span>
          <svg class="lang__chev" viewBox="0 0 12 12" aria-hidden="true"><path d="M3 4.5 6 7.5 9 4.5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" /></svg>
        </button>
        <ul class="lang__menu" id="lang-menu" hidden data-lang-menu>
          @foreach (Lang::LANGS as $l)
            <li>
              <a href="{{ Lang::pathFor($l, $here) }}{{ request()->getQueryString() ? '?'.request()->getQueryString() : '' }}" hreflang="{{ $l }}" lang="{{ $l }}" @if ($l === $lang) aria-current="true" @endif>
                <x-flag :lang="$l" /><span>{{ Lang::META[$l]['name'] }}</span>
              </a>
            </li>
          @endforeach
        </ul>
      </div>
    </div>

    <nav class="nav" aria-label="{{ t('Main') }}">
      <ul class="nav__list">
        @foreach ($items as $i => $it)
          {{-- Home, About na Contact ziko kwenye logo na safu ya juu --}}
          @continue(in_array($it['href'], ['/', '/about', '/contact-us'], true))
          <li @class(['nav__item', 'has-mega' => isset($it['mega'])]) data-item>
            @isset($it['mega'])
              <a href="{{ $it['href'] }}" @class(['nav__link', 'is-current' => $isActive($it['href'])]) aria-haspopup="true" aria-expanded="false" aria-controls="mega-{{ $i }}" data-trigger>
                {{ t($it['label']) }}
                <svg class="nav__chev" viewBox="0 0 12 12" aria-hidden="true"><path d="M3 4.5 6 7.5 9 4.5" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" /></svg>
              </a>

              <div class="mega" id="mega-{{ $i }}" data-panel hidden>
                <div class="wrap mega__in">
                  <div class="mega__media">
                    <x-photo :alt="t($it['mega']['image'])" :tone="$it['mega']['tone']" ratio="4/5" />
                    <div class="mega__cap">
                      <p>{{ t($it['mega']['caption']) }}</p>
                      <a href="{{ $it['mega']['cta']['href'] }}" class="mega__cta">{{ t($it['mega']['cta']['label']) }}</a>
                    </div>
                  </div>
                  <div class="mega__cols" style="--cols:{{ count($it['mega']['columns']) }}">
                    @foreach ($it['mega']['columns'] as $col)
                      <div class="mega__col">
                        <p class="mega__h">{{ t($col['title']) }}</p>
                        <ul>
                          @foreach ($col['links'] as $l)
                            <li>
                              <a href="{{ $l['href'] }}" class="mega__link">
                                <span>{{ t($l['label']) }}</span>
                                @if (! empty($l['price']))<small>{{ t('From') }} <x-price :usd="$l['price']" /> {{ t('pp') }}</small>
                                @elseif (! empty($l['note']))<small>{{ t($l['note']) }}</small>@endif
                              </a>
                            </li>
                          @endforeach
                        </ul>
                      </div>
                    @endforeach
                  </div>
                </div>
              </div>
            @else
              <a href="{{ $it['href'] }}" @class(['nav__link', 'is-current' => $isActive($it['href'])]) @if ($isActive($it['href'])) aria-current="page" @endif>{{ t($it['label']) }}</a>
            @endisset
          </li>
          @if ($it['href'] === '/destinations')
            <li class="nav__item"><a href="/great-migration" @class(['nav__link', 'is-current' => $isActive('/great-migration')])>{{ t('Great Migration') }}</a></li>
          @endif
        @endforeach
      </ul>
    </nav>

    <button type="button" class="hdr__search" aria-expanded="false" aria-controls="site-search" data-search-btn>
      <span class="visually-hidden">{{ t('Search') }}</span>
      <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5" fill="none" stroke="currentColor" stroke-width="1.7" /><path d="m16 16 4.5 4.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" /></svg>
    </button>

    <a href="/contact" class="hdr__cta">{{ t('Plan my safari') }}</a>

    <button class="burger" aria-expanded="false" aria-controls="mobile-nav" data-burger>
      <span class="visually-hidden">{{ t('Menu') }}</span><i></i><i></i>
    </button>
  </div>

  {{-- Kisanduku cha kutafuta (kinafunguka kwa kitufe cha search) -> /search?q= --}}
  <div class="srch" id="site-search" hidden data-search>
    <form class="wrap srch__in" action="/search" method="get" role="search">
      <label for="srch-q" class="visually-hidden">{{ t('Search') }}</label>
      <input id="srch-q" name="q" type="search" placeholder="{{ t('Search safaris, parks and articles') }}" autocomplete="off" />
      <button type="submit" class="hdr__cta">{{ t('Search') }}</button>
    </form>
  </div>

  <div class="scrim" data-scrim hidden></div>

  {{-- ============ Menu ya simu ============ --}}
  <div class="mnav" id="mobile-nav" hidden data-mnav>
    <ul>
      @foreach (Menu::mobileItems() as $it)
        <li>
          @isset($it['mega'])
            <details>
              <summary>{{ t($it['label']) }}</summary>
              @foreach ($it['mega']['columns'] as $col)
                <div class="mnav__group">
                  <p class="mega__h">{{ t($col['title']) }}</p>
                  <ul>
                    @foreach ($col['links'] as $l)<li><a href="{{ $l['href'] }}">{{ t($l['label']) }}</a></li>@endforeach
                  </ul>
                </div>
              @endforeach
              <a href="{{ $it['mega']['cta']['href'] }}" class="mnav__all">{{ t($it['mega']['cta']['label']) }}</a>
            </details>
          @else
            <a href="{{ $it['href'] }}" class="mnav__top">{{ t($it['label']) }}</a>
          @endisset
        </li>
      @endforeach
    </ul>
    <a href="/contact" class="btn mnav__btn has-ar"><span class="bl">{{ t('Plan my safari') }}</span><x-arrow /></a>
  </div>
</header>
