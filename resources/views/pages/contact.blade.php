<x-layout page="contact" title="Plan your safari" description="Tell us about your dream Tanzania safari. A local guide will reply within 24 hours with a tailored itinerary and price.">
  <section class="plan">
    <div class="wrap plan__grid">
      <div class="plan__intro">
        <p class="kicker">{{ t('Plan my safari') }}</p>
        <h1>{{ t('Tell us a little.') }} <em>{{ t("We'll do the rest.") }}</em></h1>
        <p class="lede">{{ t('A guide (not a call centre) will reply within 24 hours with an itinerary and an honest price.') }}</p>
        <ul class="direct">
          <li><span>{{ t('WhatsApp') }}</span><a href="{{ whatsapp_link() }}" target="_blank" rel="noopener">{{ $site['phone'] }}</a></li>
          <li><span>{{ t('Email') }}</span><a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></li>
          <li><span>{{ t('Office') }}</span>{{ t($site['address']) }}</li>
        </ul>
      </div>

      @if (session('sent'))
        {{-- Ombi limetumwa --}}
        <div class="form form--sent" role="status">
          <p class="kicker">{{ t('Request sent') }}</p>
          <h2>Asante! <em>{{ t('We have your request.') }}</em></h2>
          <p class="lede">{{ t('A guide will reply within 24 hours with an itinerary and price. Need us sooner? Message us on WhatsApp.') }}</p>
          <a href="{{ whatsapp_link() }}" class="btn" target="_blank" rel="noopener">{{ t('Chat on WhatsApp') }}</a>
        </div>
      @else
        {{-- Fomu ya hatua 3 (public/js/contact.js). Inatumwa kwa ContactController@store. --}}
        <form class="form" action="/contact" method="POST" data-form>
          @csrf
          @if (session('mail_error'))
            <p class="notice notice--err">{{ t('Sorry, your request could not be sent. Please try again or message us on WhatsApp.') }}</p>
          @endif
          <input type="hidden" name="group" value="{{ $group }}" />
          <div class="progress" aria-hidden="true"><i data-bar></i></div>

          <fieldset data-step="0">
            <legend>{{ t('1 / 3 — When & who') }}</legend>
            <div class="row">
              <div class="field"><label for="arrival">{{ t('Arrival (approx.)') }}</label><input id="arrival" name="arrival" type="month" value="{{ old('arrival') }}" required />@error('arrival')<p class="field__err">{{ $message }}</p>@enderror</div>
              <div class="field"><label for="nights">{{ t('Days on safari') }}</label>
                <select id="nights" name="days">
                  @foreach (['3–4', '5–7', '8–10', '11+', 'Not sure'] as $o)<option value="{{ $o }}" @selected(old('days', '5–7') === $o)>{{ t($o) }}</option>@endforeach
                </select>
              </div>
            </div>
            <div class="row">
              <div class="field"><label for="adults">{{ t('Adults') }}</label><input id="adults" name="adults" type="number" min="1" value="{{ $adults }}" />@error('adults')<p class="field__err">{{ $message }}</p>@enderror</div>
              <div class="field"><label for="kids">{{ t('Children') }}</label><input id="kids" name="children" type="number" min="0" value="{{ $children }}" />@error('children')<p class="field__err">{{ $message }}</p>@enderror</div>
            </div>
          </fieldset>

          <fieldset data-step="1" hidden>
            <legend>{{ t('2 / 3 — What you dream of') }}</legend>
            <p class="hint">{{ t('Choose as many as you like') }}</p>
            <div class="chips">
              @foreach ($interests as $c)
                <label class="chip"><input type="checkbox" name="interests[]" value="{{ $c }}" @checked(in_array($c, old('interests', []))) /><span>{{ t($c) }}</span></label>
              @endforeach
            </div>
            <div class="row">
              <div class="field"><label for="budget">{{ t('Budget per person (USD)') }}</label>
                <select id="budget" name="budget">
                  @foreach (['Under $2,500', '$2,500 – $4,000', '$4,000 – $6,500', '$6,500+'] as $o)<option value="{{ $o }}" @selected(old('budget', '$2,500 – $4,000') === $o)>{{ t($o) }}</option>@endforeach
                </select>
              </div>
              <div class="field"><label for="tour">{{ t('Safari you liked (optional)') }}</label>
                <select id="tour" name="tour"><option value="">—</option>@foreach ($tours as $tr)<option value="{{ $tr['slug'] }}" @selected($selectedTour === $tr['slug'])>{{ t($tr['title']) }}</option>@endforeach</select>
              </div>
              <div class="field"><label for="guide">{{ t('Preferred guide (optional)') }}</label>
                <select id="guide" name="guide"><option value="">{{ t('No preference') }}</option>@foreach ($guides as $g)<option value="{{ $g['slug'] }}" @selected($selectedGuide === $g['slug'])>{{ t($g['name']) }}</option>@endforeach</select>
              </div>
            </div>
          </fieldset>

          <fieldset data-step="2" hidden>
            <legend>{{ t('3 / 3 — How to reach you') }}</legend>
            <div class="row">
              <div class="field"><label for="name">{{ t('Full name') }}</label><input id="name" name="name" autocomplete="name" value="{{ old('name') }}" required />@error('name')<p class="field__err">{{ $message }}</p>@enderror</div>
              <div class="field"><label for="country">{{ t('Country') }}</label><input id="country" name="country" autocomplete="country-name" value="{{ old('country') }}" /></div>
            </div>
            <div class="row">
              <div class="field"><label for="email">{{ t('Email') }}</label><input id="email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required />@error('email')<p class="field__err">{{ $message }}</p>@enderror</div>
              <div class="field"><label for="phone">{{ t('WhatsApp / phone') }}</label><input id="phone" name="phone" type="tel" autocomplete="tel" value="{{ old('phone') }}" /></div>
            </div>
            <div class="field"><label for="msg">{{ t('Anything else?') }}</label><textarea id="msg" name="message" placeholder="{{ t('Celebrations, dietary needs, mobility…') }}">{{ old('message') }}</textarea></div>
            {{-- mtego wa spam (binadamu haioni) --}}
            <input type="text" name="_gotcha" class="visually-hidden" tabindex="-1" autocomplete="off" />
          </fieldset>

          <div class="nav">
            <button type="button" class="btn btn--ghost" data-prev hidden><span class="bl">{{ t('← Back') }}</span></button>
            <button type="button" class="btn has-ar" data-next><span class="bl">{{ t('Next') }}</span><x-arrow /></button>
            <button type="submit" class="btn has-ar" data-submit hidden><span class="bl">{{ t('Send my request') }}</span><x-arrow /></button>
          </div>
        </form>
      @endif
    </div>
  </section>

  @push('scripts')
    <script src="{{ asset('js/contact.js') }}?v={{ @filemtime(public_path('js/contact.js')) }}" defer></script>
  @endpush
</x-layout>
