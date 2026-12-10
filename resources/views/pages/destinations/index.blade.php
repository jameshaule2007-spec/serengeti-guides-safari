<x-layout page="destinations" title="Destinations" description="Serengeti, Ngorongoro Crater, Tarangire, Lake Manyara and Zanzibar — where we take our guests in Tanzania.">
  <x-page-head kicker="Destinations" title="Northern Tanzania, <em>and the coast.</em>" />
  <section class="section">
    <div class="wrap grid-3">
      @foreach ($destinations as $i => $d)
        <a href="/destinations/{{ $d['slug'] }}" class="d reveal">
          <x-photo :alt="$d['image']" :tone="['sand', 'grass', 'dusk'][$i % 3]" ratio="1/1" />
          <h2>{{ $d['name'] }}</h2>
          <p>{{ $d['blurb'] }}</p>
        </a>
      @endforeach
    </div>
  </section>
</x-layout>
