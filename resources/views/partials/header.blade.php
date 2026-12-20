{{--
  Header yenye mega menu (items zinatoka App\Support\Menu).
  - Desktop: "Safaris"/"Destinations" ni links; paneli pana inafunguka kwa hover, kwa kishale cha chini (keyboard)
    na, kwenye skrini za kugusa, kwa mguso wa kwanza.
  - Simu (chini ya 1370px; FR/IT chini ya 1480px): menu ya skrini nzima yenye accordion.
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
  <div class="wrap hdr__in">
    <a href="/" class="brand" aria-label="{{ $site['name'] }}, home">
      <span class="brand__mark" aria-hidden="true">
        <svg viewBox="0 0 40 24"><path d="M2 20h36M20 20V9M10 10c4-5 16-5 20 0M6 13c6-7 22-7 28 0" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
      </span>
      <span class="brand__name">{{ t('Serengeti Guides') }}<small>{{ t('Safari · Tanzania') }}</small></span>
    </a>

    <nav class="nav" aria-label="{{ t('Main') }}">
      <ul class="nav__list">
        @foreach ($items as $i => $it)
          <li @class(['nav__item', 'has-mega' => isset($it['mega'])]) data-item>
            @isset($it['mega'])
              <a href="{{ $it['href'] }}" @class(['pill', 'is-current' => $isActive($it['href'])]) aria-haspopup="true" aria-expanded="false" aria-controls="mega-{{ $i }}" data-trigger>
                {{ t($it['label']) }}
                <svg class="pill__chev" viewBox="0 0 12 12" aria-hidden="true"><path d="M3 4.5 6 7.5 9 4.5" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" /></svg>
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
                                @if (! empty($l['note']))<small>{{ t($l['note']) }}</small>@endif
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
              <a href="{{ $it['href'] }}" @class(['pill', 'is-current' => $isActive($it['href'])]) @if ($isActive($it['href'])) aria-current="page" @endif>{{ t($it['label']) }}</a>
            @endisset
          </li>
        @endforeach
      </ul>
    </nav>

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

    <a href="/contact" class="btn hdr__cta"><span class="bl">{{ t('Plan my safari') }}</span></a>

    <button class="burger" aria-expanded="false" aria-controls="mobile-nav" data-burger>
      <span class="visually-hidden">{{ t('Menu') }}</span><i></i><i></i>
    </button>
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
