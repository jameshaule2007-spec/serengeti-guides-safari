{{-- Kadi ya makala (Journal). `feat` = kadi kubwa ya juu (makala mpya zaidi). --}}
@props(['p', 'author' => null, 'feat' => false])
@php
    $date = \Carbon\Carbon::parse($p['date']);
@endphp
<article {{ $attributes->class(['jc', 'reveal', 'jc--feat' => $feat]) }}
  data-cat="{{ $p['category'] }}"
  data-text="{{ strtolower($p['title'].' '.$p['excerpt'].' '.$p['category']) }}">
  <a href="/journal/{{ $p['slug'] }}" class="jc__link">
    <div class="jc__img">
      <x-photo :alt="$p['image']" :tone="$p['tone']" :ratio="$feat ? '16/10' : '3/2'" />
      <span class="jc__cat">{{ $p['category'] }}</span>
    </div>
    <div class="jc__body">
      <p class="jc__meta"><time datetime="{{ $p['date'] }}">{{ $date->format('j M Y') }}</time><span>{{ $p['minutes'] }} min read</span></p>
      @if ($feat)<h2>{{ $p['title'] }}</h2>@else<h3>{{ $p['title'] }}</h3>@endif
      <p class="jc__ex">{{ $p['excerpt'] }}</p>
      @if ($author)
        <p class="jc__by">By {{ $author['name'] }}<span>{{ $author['role'] }}</span></p>
      @endif
      @if ($feat)<span class="btn">Read the story</span>@endif
    </div>
  </a>
</article>
