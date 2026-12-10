{{-- Bei kwa USD. app.js inaibadilisha kuwa EUR/GBP mgeni akichagua. --}}
@props(['usd'])
<span class="money" data-usd="{{ $usd }}">{{ usd($usd) }}</span>
