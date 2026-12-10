// Filters za ukurasa wa safaris: level, siku, hifadhi, style na sort. Zinasawazishwa na URL.
(function () {
  const form = document.querySelector('[data-filters]');
  const list = document.querySelector('[data-list]');
  const cards = [...list.querySelectorAll('[data-level]')];
  const count = document.querySelector('[data-count]');
  const empty = document.querySelector('[data-empty]');
  const picks = document.querySelectorAll('[data-level-pick]');
  const get = (n) => form.elements.namedItem(n);

  function apply() {
    const level = get('level').value, days = get('days').value, park = get('park').value, style = get('style').value, sort = get('sort').value;
    const [dMin, dMax] = days ? days.split('-').map(Number) : [0, 999];
    let shown = 0;
    cards.forEach((c) => {
      const d = Number(c.dataset.days);
      const ok = (!level || c.dataset.level === level)
        && d >= dMin && d <= dMax
        && (!park || (c.dataset.parks || '').includes(park))
        && (!style || c.dataset.style === style);
      c.hidden = !ok;
      if (ok) shown++;
    });
    const key = (c) => (sort === 'days' ? Number(c.dataset.days) : Number(c.dataset.price));
    cards.sort((a, b) => (sort === 'price-desc' ? key(b) - key(a) : key(a) - key(b))).forEach((c) => list.appendChild(c));
    count.textContent = String(shown);
    empty.hidden = shown > 0;
    picks.forEach((p) => p.setAttribute('aria-pressed', String(p.dataset.levelPick === level)));
    // weka filters kwenye URL ili link iweze kushirikiwa
    const q = new URLSearchParams();
    for (const n of ['level', 'days', 'park', 'style']) if (get(n).value) q.set(n, get(n).value);
    history.replaceState(null, '', q.toString() ? `?${q}` : location.pathname);
  }

  // soma filters kutoka URL (mfano kutoka search ya home page)
  const params = new URLSearchParams(location.search);
  for (const n of ['level', 'days', 'park', 'style']) { const v = params.get(n); if (v) get(n).value = v; }

  form.addEventListener('change', apply);
  form.addEventListener('reset', () => setTimeout(apply));
  picks.forEach((p) => p.addEventListener('click', () => {
    get('level').value = get('level').value === p.dataset.levelPick ? '' : p.dataset.levelPick;
    apply();
    form.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }));
  apply();
})();
