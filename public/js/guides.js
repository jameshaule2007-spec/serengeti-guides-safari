// Chuja waongozaji kwa speciality na lugha
(function () {
  const wrap = document.querySelector('[data-gfilter]');
  if (!wrap) return;
  const chips = [...wrap.querySelectorAll('[data-spec]')];
  const lang = wrap.querySelector('[data-lang]');
  const cards = [...document.querySelectorAll('.gc')];
  const count = document.querySelector('[data-gcount]');
  const empty = document.querySelector('[data-gempty]');
  let spec = '';
  const apply = () => {
    let n = 0;
    cards.forEach((c) => {
      const ok = (!spec || c.dataset.specs.split('|').includes(spec)) && (!lang.value || c.dataset.langs.split('|').includes(lang.value));
      c.hidden = !ok;
      if (ok) { n++; c.classList.add('is-in'); }
    });
    count.textContent = String(n);
    empty.hidden = n > 0;
  };
  chips.forEach((b) => b.addEventListener('click', () => {
    spec = b.dataset.spec || '';
    chips.forEach((x) => x.classList.toggle('is-on', x === b));
    apply();
  }));
  lang.addEventListener('change', apply);
})();
