<x-layout page="journal" title="Journal" description="Safari advice from our Tanzanian guides: best time to visit, costs, packing lists, the Great Migration, Kilimanjaro and Swahili words for the road.">
  <x-page-head kicker="Journal" title="Notes <em>from the field.</em>" lede="Written by the guides who drive the Serengeti every week. When to go, what it costs, what to pack, and what really happens at a river crossing." />

  {{-- ============ MAKALA + FILTER (public/js/journal.js) ============ --}}
  <section class="section section--tight">
    <div class="wrap">
      <div class="jfilter" data-jfilter>
        <div class="jfilter__chips" role="group" aria-label="Filter stories by topic">
          <button type="button" class="jchip is-on" data-cat="">All stories</button>
          @foreach ($categories as $c)<button type="button" class="jchip" data-cat="{{ $c }}">{{ $c }}</button>@endforeach
        </div>
        <label class="jfilter__search">
          <span class="visually-hidden">Search the journal</span>
          <input type="search" data-q placeholder="Search: leopard, visa, packing…" autocomplete="off" />
        </label>
      </div>
      <p class="jcount" aria-live="polite"><strong data-jcount>{{ $posts->count() }}</strong> stories</p>

      <div class="jgrid" data-jlist>
        @foreach ($posts as $i => $p)
          <x-post-card :p="$p" :author="$authors[$p['author']] ?? null" :feat="$i === 0" />
        @endforeach
      </div>
      <p class="jempty" data-jempty hidden>
        Nothing on that yet. <a href="{{ whatsapp_link('Hello! I have a question about planning my safari.') }}">Ask a guide on WhatsApp</a>, we answer the same day.
      </p>
    </div>
  </section>

  {{-- ============ TRAVEL GUIDE + MOST READ ============ --}}
  <section class="section section--sand">
    <div class="wrap jhub">
      <div>
        <div class="reveal">
          <p class="kicker">Tanzania travel guide</p>
          <h2>Everything to know <em>before you land.</em></h2>
        </div>
        <ol class="topics">
          @foreach ($topics as $i => $t)
            <li class="reveal"><a href="{{ $t['href'] }}"><span>{{ pad2($i + 1) }}</span>{{ $t['t'] }}</a></li>
          @endforeach
        </ol>
      </div>
      <aside class="mostread reveal" aria-labelledby="mr-h">
        <h3 id="mr-h">Most read</h3>
        <ol>
          @foreach ($popular as $p)
            <li><a href="/journal/{{ $p['slug'] }}">{{ $p['title'] }}<span>{{ $p['category'] }} · {{ $p['minutes'] }} min</span></a></li>
          @endforeach
        </ol>
      </aside>
    </div>
  </section>


  @push('scripts')
    <script src="{{ asset('js/journal.js') }}?v={{ @filemtime(public_path('js/journal.js')) }}" defer></script>
  @endpush
</x-layout>
