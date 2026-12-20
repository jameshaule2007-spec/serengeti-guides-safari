{{-- Kichwa cha kurasa za ndani. `title` inaweza kuwa na <em>. Vichwa vyote viko katikati (ombi la mteja);
     :center="false" kurudisha kushoto. Maandishi yanatafsiriwa hapa (t()). --}}
@props(['kicker', 'title', 'lede' => null, 'center' => true])
<header @class(['page-head', 'page-head--center' => $center])>
  <div class="wrap">
    <p class="kicker">{{ t($kicker) }}</p>
    <h1>{!! t($title) !!}</h1>
    @if ($lede)
      <p class="lede">{{ t($lede) }}</p>
    @endif
    {{ $slot }}
  </div>
</header>
