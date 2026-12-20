<x-layout page="contact-us" title="Contact us" description="Contact Serengeti Guides Safari in Arusha, Tanzania by phone, WhatsApp or email. We reply within 24 hours." :schema="$schema">
  <x-page-head kicker="Contact us" title="Talk to <em>a real person.</em>" lede="Questions about a safari, a climb or a day trip? Call, send a WhatsApp or write to us. A guide replies within 24 hours." />

  <section class="section">
    <div class="wrap">
      <ul class="ways">
        <li>
          <span class="ways__k">{{ t('Call us') }}</span>
          <a href="tel:{{ preg_replace('/\s/', '', $site['phone']) }}" class="ways__v">{{ $site['phone'] }}</a>
          <span class="ways__n">{{ t('Mon – Sat, Arusha time') }}</span>
        </li>
        <li>
          <span class="ways__k">{{ t('WhatsApp') }}</span>
          <a href="{{ whatsapp_link() }}" target="_blank" rel="noopener" class="ways__v">{{ t('Chat with a guide') }}</a>
          <span class="ways__n">{{ t('Usually replies within the hour') }}</span>
        </li>
        <li>
          <span class="ways__k">{{ t('Email') }}</span>
          <a href="mailto:{{ $site['email'] }}" class="ways__v ways__v--sm">{{ $site['email'] }}</a>
          <span class="ways__n">{{ t('Itinerary & price within 24 hours') }}</span>
        </li>
        <li>
          <span class="ways__k">{{ t('Office') }}</span>
          <span class="ways__v">{{ t($site['address']) }}</span>
          <span class="ways__n">{{ t('Visits by appointment') }}</span>
        </li>
      </ul>
    </div>
  </section>

  <section class="section section--sand">
    <div class="wrap cu">
      <div>
        <p class="kicker">{{ t('Send a message') }}</p>
        <h2>{!! t('Write to <em>us.</em>') !!}</h2>
        <p class="lede">{{ t('For a full safari plan with dates and budget, use our') }} <a href="/contact">{{ t('safari planner') }}</a>.</p>
        <dl class="hours">
          <dt>{{ t('Office hours') }}</dt>
          @foreach ($hours as $h)<dd><span>{{ t($h['days']) }}</span>{{ t($h['time']) }}</dd>@endforeach
        </dl>
        <p class="social">
          <a href="{{ $site['social']['instagram'] }}" target="_blank" rel="noopener">Instagram</a>
          <a href="{{ $site['social']['facebook'] }}" target="_blank" rel="noopener">Facebook</a>
          <a href="{{ $site['social']['tripadvisor'] }}" target="_blank" rel="noopener">TripAdvisor</a>
        </p>
      </div>
      @if (session('sent'))
        <div class="form form--sent" role="status">
          <p class="kicker">{{ t('Message sent') }}</p>
          <h2>Asante! <em>{{ t('We have your message.') }}</em></h2>
          <p class="lede">{{ t('A guide will reply within 24 hours. Need us sooner? Message us on WhatsApp.') }}</p>
          <a href="{{ whatsapp_link() }}" class="btn" target="_blank" rel="noopener">{{ t('Chat on WhatsApp') }}</a>
        </div>
      @else
        {{-- Inatumwa kwa ContactController@message --}}
        <form class="form" action="/contact-us" method="POST">
          @csrf
          @if (session('mail_error'))
            <p class="notice notice--err">{{ t('Sorry, your message could not be sent. Please try again or message us on WhatsApp.') }}</p>
          @endif
          <div class="row">
            <div class="field"><label for="cu-name">{{ t('Full name') }}</label><input id="cu-name" name="name" autocomplete="name" value="{{ old('name') }}" required />@error('name')<p class="field__err">{{ $message }}</p>@enderror</div>
            <div class="field"><label for="cu-email">{{ t('Email') }}</label><input id="cu-email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required />@error('email')<p class="field__err">{{ $message }}</p>@enderror</div>
          </div>
          <div class="row">
            <div class="field"><label for="cu-phone">{{ t('WhatsApp / phone') }}</label><input id="cu-phone" name="phone" type="tel" autocomplete="tel" value="{{ old('phone') }}" /></div>
            <div class="field"><label for="cu-topic">{{ t('Subject') }}</label>
              <select id="cu-topic" name="subject">
                @foreach ($subjects as $o)<option value="{{ $o }}" @selected(old('subject') === $o)>{{ t($o) }}</option>@endforeach
              </select>
            </div>
          </div>
          <div class="field"><label for="cu-msg">{{ t('Message') }}</label><textarea id="cu-msg" name="message" rows="6" required>{{ old('message') }}</textarea>@error('message')<p class="field__err">{{ $message }}</p>@enderror</div>
          {{-- mtego wa spam --}}
          <input type="text" name="_gotcha" class="visually-hidden" tabindex="-1" autocomplete="off" />
          <button type="submit" class="btn has-ar"><span class="bl">{{ t('Send message') }}</span><x-arrow /></button>
        </form>
      @endif
    </div>
  </section>

  <section class="map" aria-label="{{ t('Map') }}">
    <iframe src="https://www.google.com/maps?q={{ rawurlencode($site['address']) }}&output=embed" title="{{ t('Map of our office in Arusha') }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
  </section>
</x-layout>
