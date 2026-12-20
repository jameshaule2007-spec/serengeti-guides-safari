@props(['dark' => false])
<label @class(['cur', 'cur--dark' => $dark])>
  <span>{{ t('Currency') }}</span>
  <select data-currency aria-label="{{ t('Show prices in') }}">
    @foreach (array_keys(\App\Support\Content::currencies()) as $c)
      <option value="{{ $c }}">{{ t($c) }}</option>
    @endforeach
  </select>
</label>
