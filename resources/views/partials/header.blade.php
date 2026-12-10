{{--
  Header yenye mega menu (items zinatoka App\Support\Menu).
  - Desktop: kipengele chenye "mega" kinafungua paneli pana. Inafunguka kwa hover, click na keyboard (Enter / Esc).
  - Simu (chini ya 1260px): menu ya skrini nzima yenye accordion.
--}}
@php($isActive = fn ($href) => \App\Support\Menu::isActive($href))
<header @class(['hdr', 'hdr--overlay' => $overlay ?? false]) data-header>
  <div class="wrap hdr__in">
    <a href="/" class="brand" aria-label="{{ $site['name'] }}, home">
      <span class="brand__mark" aria-hidden="true">
        <svg viewBox="0 0 40 24"><path d="M2 20h36M20 20V9M10 10c4-5 16-5 20 0M6 13c6-7 22-7 28 0" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
      </span>
      <span class="brand__name">Serengeti Guides<small>Safari · Tanzania</small></span>
    </a>

    <nav class="nav" aria-label="Main">
      <ul class="nav__list">
        @foreach ($items as $i => $it)
          <li @class(['nav__item', 'has-mega' => isset($it['mega'])]) data-item>
            @isset($it['mega'])
              <button type="button" @class(['pill', 'is-current' => $isActive($it['href'])]) aria-expanded="false" aria-controls="mega-{{ $i }}" data-trigger>
                {{ $it['label'] }}
                <svg class="pill__chev" viewBox="0 0 12 12" aria-hidden="true"><path d="M3 4.5 6 7.5 9 4.5" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" /></svg>
              </button>

              <div class="mega" id="mega-{{ $i }}" data-panel hidden>
                <div class="wrap mega__in">
                  <div class="mega__media">
                    <x-photo :alt="$it['mega']['image']" :tone="$it['mega']['tone']" ratio="4/5" />
                    <div class="mega__cap">
                      <p>{{ $it['mega']['caption'] }}</p>
                      <a href="{{ $it['mega']['cta']['href'] }}" class="mega__cta">{{ $it['mega']['cta']['label'] }}</a>
                    </div>
                  </div>
                  <div class="mega__cols" style="--cols:{{ count($it['mega']['columns']) }}">
                    @foreach ($it['mega']['columns'] as $col)
                      <div class="mega__col">
                        <p class="mega__h">{{ $col['title'] }}</p>
                        <ul>
                          @foreach ($col['links'] as $l)
                            <li>
                              <a href="{{ $l['href'] }}" class="mega__link">
                                <span>{{ $l['label'] }}</span>
                                @if (! empty($l['note']))<small>{{ $l['note'] }}</small>@endif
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
              <a href="{{ $it['href'] }}" @class(['pill', 'is-current' => $isActive($it['href'])]) @if ($isActive($it['href'])) aria-current="page" @endif>{{ $it['label'] }}</a>
            @endisset
          </li>
        @endforeach
      </ul>
    </nav>

    <a href="/contact" class="btn hdr__cta">Plan my safari</a>

    <button class="burger" aria-expanded="false" aria-controls="mobile-nav" data-burger>
      <span class="visually-hidden">Menu</span><i></i><i></i>
    </button>
  </div>

  <div class="scrim" data-scrim hidden></div>

  {{-- ============ Menu ya simu ============ --}}
  <div class="mnav" id="mobile-nav" hidden data-mnav>
    <ul>
      @foreach ($items as $it)
        <li>
          @isset($it['mega'])
            <details>
              <summary>{{ $it['label'] }}</summary>
              @foreach ($it['mega']['columns'] as $col)
                <div class="mnav__group">
                  <p class="mega__h">{{ $col['title'] }}</p>
                  <ul>
                    @foreach ($col['links'] as $l)
                      <li><a href="{{ $l['href'] }}">{{ $l['label'] }}</a></li>
                    @endforeach
                  </ul>
                </div>
              @endforeach
              <a href="{{ $it['mega']['cta']['href'] }}" class="mnav__all">{{ $it['mega']['cta']['label'] }}</a>
            </details>
          @else
            <a href="{{ $it['href'] }}" class="mnav__top">{{ $it['label'] }}</a>
          @endisset
        </li>
      @endforeach
    </ul>
    <a href="/contact" class="btn mnav__btn">Plan my safari</a>
  </div>
</header>
