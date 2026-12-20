{{-- Kadi ya makala ya Blog. `feat` = kadi kubwa ya juu (makala mpya zaidi).
     data-cat = kundi kwa Kiingereza (kwa filter), data-text = maandishi yaliyotafsiriwa (kwa utafutaji). --}}
@props(['p', 'feat' => false])
@php
    $author = \App\Support\Content::guide($p['author']);
    [$title, $excerpt, $cat] = [t($p['title']), t($p['excerpt']), t($p['category'])];
@endphp
<article @class(['jc', 'reveal', 'jc--feat' => $feat]) data-cat="{{ $p['category'] }}" data-text="{{ mb_strtolower("$title $excerpt $cat") }}">
  <a href="/blog/{{ $p['slug'] }}" class="jc__link">
    <div class="jc__img">
      <x-photo :alt="t($p['image'])" :tone="$p['tone']" :ratio="$feat ? '16/10' : '3/2'" />
      <span class="jc__cat">{{ $cat }}</span>
    </div>
    <div class="jc__body">
      <p class="jc__meta"><time datetime="{{ $p['date'] }}">{{ \App\Support\Lang::date($p['date'], 'd MMM y') }}</time><span>{{ fill(t('{n} min read'), ['n' => $p['minutes']]) }}</span></p>
      @if ($feat)<h2>{{ $title }}</h2>@else<h3>{{ $title }}</h3>@endif
      <p class="jc__ex">{{ $excerpt }}</p>
      @if ($author)<p class="jc__by">{{ fill(t('By {name}'), ['name' => $author['name']]) }}<span>{{ t($author['role']) }}</span></p>@endif
      @if ($feat)<span class="btn has-ar"><span class="bl">{{ t('Read the story') }}</span><x-arrow /></span>@endif
    </div>
  </a>
</article>
