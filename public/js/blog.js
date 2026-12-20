// Blog: chuja makala kwa kundi (chips) na utafutaji; inasawazishwa na URL (?cat=&q=)
(function () {
  const wrap = document.querySelector('[data-jfilter]');
  if (!wrap) return;
  const chips = [...wrap.querySelectorAll('[data-cat]')];
  const q = wrap.querySelector('[data-q]');
  const list = document.querySelector('[data-jlist]');
  const cards = [...list.querySelectorAll('.jc')];
  const count = document.querySelector('.jcount');
  const tpl = count.textContent || '';
  const empty = document.querySelector('[data-jempty]');
  const params = new URLSearchParams(location.search);
  let cat = params.get('cat') || '';
  q.value = params.get('q') || '';
  const apply = () => {
    const term = q.value.trim().toLowerCase();
    let n = 0;
    cards.forEach((c) => {
      const ok = (!cat || c.dataset.cat === cat) && (!term || (c.dataset.text || '').includes(term));
      c.hidden = !ok;
      if (ok) { n++; if (cat || term) c.classList.add('is-in'); }
    });
    list.classList.toggle('is-filtered', Boolean(cat || term));
    chips.forEach((x) => x.classList.toggle('is-on', x.dataset.cat === cat));
    count.innerHTML = '<strong>' + n + '</strong>' + tpl.replace(/[&<>]/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;' })[c]);
    empty.hidden = n > 0;
    const s = new URLSearchParams();
    if (cat) s.set('cat', cat);
    if (term) s.set('q', term);
    history.replaceState(null, '', s.toString() ? '?' + s : location.pathname);
  };
  chips.forEach((b) => b.addEventListener('click', () => { cat = b.dataset.cat || ''; apply(); }));
  q.addEventListener('input', apply);
  apply();
})();
