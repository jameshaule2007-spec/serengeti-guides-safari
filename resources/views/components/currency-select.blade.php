@props(['dark' => false])
<label @class(['cur', 'cur--dark' => $dark])>
  <span>Currency</span>
  <select data-currency aria-label="Show prices in">
    @foreach (array_keys(\App\Support\Content::currencies()) as $c)
      <option value="{{ $c }}">{{ $c }}</option>
    @endforeach
  </select>
</label>
