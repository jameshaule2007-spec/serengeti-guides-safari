{{-- Kichwa cha kurasa za ndani. `title` inaweza kuwa na <em> (neno la rangi ya laterite). --}}
@props(['kicker', 'title', 'lede' => null])
<header class="page-head">
  <div class="wrap">
    <p class="kicker">{{ $kicker }}</p>
    <h1>{!! $title !!}</h1>
    @if ($lede)
      <p class="lede">{{ $lede }}</p>
    @endif
    {{ $slot }}
  </div>
</header>
