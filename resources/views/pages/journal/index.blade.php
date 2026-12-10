<x-layout page="journal" title="Journal" description="Safari advice, Great Migration updates and stories from our guides in the Serengeti.">
  <x-page-head kicker="Journal" title="Notes <em>from the field.</em>" />
  <section class="section">
    <div class="wrap">
      <ul class="pl">
        @foreach ($posts as $p)
          <li><a href="/journal/{{ $p['slug'] }}">
            <time datetime="{{ $p['date'] }}">{{ \Carbon\Carbon::parse($p['date'])->format('j M Y') }}</time>
            <h2>{{ $p['title'] }}</h2>
            <p>{{ $p['excerpt'] }}</p>
          </a></li>
        @endforeach
      </ul>
    </div>
  </section>
</x-layout>
