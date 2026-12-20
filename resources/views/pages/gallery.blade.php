{{-- Gallery: chips za makundi (?cat=) na lightbox (public/js/gallery.js). Picha ziko resources/data/gallery.php --}}
<x-layout title="Photos & gallery" description="Photos from our safaris in Tanzania: wildlife, the Great Migration, the Serengeti, Ngorongoro, Kilimanjaro, camps and the people we meet." page="gallery">
  <x-page-head kicker="Gallery" title="Photos <em>& gallery.</em>" lede="Moments from the road: animals, plains, camps and the people we meet. Every photo was taken on one of our safaris." />

  <section class="section gal" data-gal>
    <div class="wrap">
      <div class="chips" role="group" aria-label="{{ t('Filter photos') }}">
        <button type="button" class="chip is-on" data-cat="" aria-pressed="true">{{ t('All') }} <small>{{ count($photos) }}</small></button>
        @foreach ($categories as $c)
          <button type="button" class="chip" data-cat="{{ $c }}" aria-pressed="false">{{ t($c) }} <small>{{ collect($photos)->where('cat', $c)->count() }}</small></button>
        @endforeach
      </div>

      <ul class="grid">
        @foreach ($photos as $i => $g)
          <li data-c="{{ $g['cat'] }}">
            <button type="button" class="tile" data-i="{{ $i }}" aria-label="{{ fill(t('Open photo: {name}'), ['name' => t($g['alt'])]) }}">
              <x-photo :src="$g['src'] ?? null" :alt="t($g['alt'])" :tone="$g['tone']" :ratio="$g['ratio']" />
              <span class="tile__cap"><strong>{{ t($g['place']) }}</strong>{{ t($g['cat']) }}</span>
            </button>
          </li>
        @endforeach
      </ul>
    </div>

    <dialog class="lb" data-lb aria-label="{{ t('Photo viewer') }}">
      <div class="lb__stage" data-stage></div>
      <p class="lb__cap" data-cap></p>
      <button type="button" class="lb__btn lb__close" data-close aria-label="{{ t('Close') }}">×</button>
      <button type="button" class="lb__btn lb__prev" data-prev aria-label="{{ t('Previous photo') }}">‹</button>
      <button type="button" class="lb__btn lb__next" data-next aria-label="{{ t('Next photo') }}">›</button>
    </dialog>
  </section>

  <section class="section section--sand">
    <div class="wrap cta">
      <p class="kicker">{{ t('Your turn') }}</p>
      <h2>{{ t('Want photos') }} <em>{{ t('like these?') }}</em></h2>
      <p class="lede">{{ t('Our guides know where to park, where the light falls and when to wait. Tell us what you would love to see.') }}</p>
      <a href="/contact" class="btn has-ar"><span class="bl">{{ t('Plan my safari') }}</span><x-arrow /></a>
    </div>
  </section>

  @push('scripts')
    <script src="{{ asset('js/gallery.js') }}?v={{ @filemtime(public_path('js/gallery.js')) }}" defer></script>
  @endpush
</x-layout>
