{{-- Blog (/blog): kadi kubwa ya makala mpya zaidi, chips za makundi + utafutaji (?cat= ?q=, public/js/blog.js),
     "Tanzania travel guide" (viungo vya mada) na "Most read". Mawazo: Suricata, SafariBookings, Serengeti Smile. --}}
<x-layout title="Blog" description="Safari advice from our Tanzanian guides: best time to visit, costs, packing lists, the Great Migration, Kilimanjaro and Swahili words for the road." page="blog">
  <x-page-head kicker="Blog" title="Notes <em>from the field.</em>" lede="Written by the guides who drive the Serengeti every week. When to go, what it costs, what to pack, and what really happens at a river crossing." />

  <section class="section section--tight">
    <div class="wrap">
      <div class="jfilter" data-jfilter>
        <div class="jfilter__chips" role="group" aria-label="{{ t('Filter stories by topic') }}">
          <button type="button" class="jchip is-on" data-cat="">{{ t('All stories') }}</button>
          @foreach ($categories as $c)<button type="button" class="jchip" data-cat="{{ $c }}">{{ t($c) }}</button>@endforeach
        </div>
        <label class="jfilter__search">
          <span class="visually-hidden">{{ t('Search the blog') }}</span>
          <input type="search" data-q placeholder="{{ t('Search: leopard, visa, packing…') }}" autocomplete="off" />
        </label>
      </div>
      <p class="jcount" aria-live="polite">{{ fill(t('{n} stories'), ['n' => '']) }}</p>

      <div class="jgrid" data-jlist>
        @foreach ($posts as $i => $p)<x-post-card :p="$p" :feat="$i === 0" />@endforeach
      </div>
      <p class="jempty" data-jempty hidden>
        {{ t('Nothing on that yet.') }} <a href="{{ whatsapp_link(t('Hello! I have a question about planning my safari.')) }}">{{ t('Ask a guide on WhatsApp') }}</a>{{ t(', we answer the same day.') }}
      </p>
    </div>
  </section>

  <section class="section section--sand">
    <div class="wrap jhub">
      <div>
        <div class="reveal">
          <p class="kicker">{{ t('Tanzania travel guide') }}</p>
          <h2>{!! t('Everything to know <em>before you land.</em>') !!}</h2>
        </div>
        <ol class="topics">
          @foreach ($topics as $i => $tp)<li class="reveal"><a href="{{ $tp['href'] }}"><span>{{ pad2($i + 1) }}</span>{{ t($tp['t']) }}</a></li>@endforeach
        </ol>
      </div>
      <aside class="mostread reveal" aria-labelledby="mr-h">
        <h3 id="mr-h">{{ t('Most read') }}</h3>
        <ol>
          @foreach ($popular as $p)<li><a href="/blog/{{ $p['slug'] }}">{{ t($p['title']) }}<span>{{ t($p['category']) }} · {{ fill(t('{n} min'), ['n' => $p['minutes']]) }}</span></a></li>@endforeach
        </ol>
      </aside>
    </div>
  </section>

  @push('scripts')
    <script src="{{ asset('js/blog.js') }}?v={{ @filemtime(public_path('js/blog.js')) }}" defer></script>
  @endpush
</x-layout>
