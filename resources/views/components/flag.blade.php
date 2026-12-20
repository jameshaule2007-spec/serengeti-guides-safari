{{-- Bendera ndogo ya duara kwa menu ya lugha (en = Uingereza, fr = Ufaransa, it = Italia). --}}
@props(['lang'])
<span class="flag" aria-hidden="true">
  @if ($lang === 'en')
    <svg viewBox="0 0 60 30" preserveAspectRatio="xMidYMid slice">
      <rect width="60" height="30" fill="#012169" />
      <path d="M0 0 60 30M60 0 0 30" stroke="#fff" stroke-width="6" />
      <path d="M0 0 60 30M60 0 0 30" stroke="#C8102E" stroke-width="2" />
      <path d="M30 0v30M0 15h60" stroke="#fff" stroke-width="10" />
      <path d="M30 0v30M0 15h60" stroke="#C8102E" stroke-width="6" />
    </svg>
  @elseif ($lang === 'fr')
    <svg viewBox="0 0 3 2" preserveAspectRatio="xMidYMid slice"><rect width="1" height="2" fill="#002654" /><rect x="1" width="1" height="2" fill="#fff" /><rect x="2" width="1" height="2" fill="#CE1126" /></svg>
  @elseif ($lang === 'it')
    <svg viewBox="0 0 3 2" preserveAspectRatio="xMidYMid slice"><rect width="1" height="2" fill="#009246" /><rect x="1" width="1" height="2" fill="#fff" /><rect x="2" width="1" height="2" fill="#CE2B37" /></svg>
  @endif
</span>
