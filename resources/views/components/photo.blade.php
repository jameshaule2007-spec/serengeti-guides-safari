{{--
  Photo — inaonyesha picha halisi ikiwepo (src), la sivyo picha ya majaribio (App\Support\TestPhotos)
  au placeholder yenye maelezo ya picha inayohitajika. Picha zikifika, weka kwenye public/images/ na upitishe src.
  Mfano: <x-photo src="/images/simba.jpg" alt="Lion in the grass" ratio="4/3" />
--}}
@props(['src' => null, 'alt', 'ratio' => '4/5', 'tone' => 'sand', 'eager' => false])
@php($src ??= test_photo($alt))
<figure {{ $attributes->class(['photo', "photo--{$tone}"]) }} style="aspect-ratio:{{ $ratio }}">
  @if ($src)
    <img src="{{ $src }}" alt="{{ $alt }}" loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async" />
  @else
    <div class="photo__ph" role="img" aria-label="{{ $alt }}">
      <svg class="photo__horizon" viewBox="0 0 400 100" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 80 Q60 70 120 76 T240 72 T400 78 V100 H0Z" />
        <g class="acacia"><path d="M300 76 v-22" /><path d="M276 54 q24 -14 48 0 z" /></g>
      </svg>
      <span class="photo__label">{{ t('Photo ·') }} {{ $alt }}</span>
    </div>
  @endif
</figure>
