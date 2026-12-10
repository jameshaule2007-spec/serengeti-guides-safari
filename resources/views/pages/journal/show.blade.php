<x-layout page="post" :title="$p['title']" :description="$p['excerpt']">
  <article class="art">
    <div class="wrap narrow">
      <a href="/journal" class="back">← Journal</a>
      <time datetime="{{ $p['date'] }}">{{ \Carbon\Carbon::parse($p['date'])->format('j F Y') }}</time>
      <h1>{{ $p['title'] }}</h1>
      <p class="lede">{{ $p['excerpt'] }}</p>
      {{-- TODO: makala kamili. Baadaye tuhamishie kwenye CMS / Markdown --}}
      <p>Article body goes here.</p>
    </div>
  </article>
</x-layout>
