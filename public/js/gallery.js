// Gallery: chuja picha kwa kundi (?cat=) na lightbox yenye vitufe vya mbele/nyuma
(function () {
  const root = document.querySelector('[data-gal]');
  if (!root) return;
  const chips = root.querySelectorAll('[data-cat]');
  const items = [...root.querySelectorAll('li[data-c]')];
  const setCat = (cat) => {
    chips.forEach((c) => { const on = c.dataset.cat === cat; c.classList.toggle('is-on', on); c.setAttribute('aria-pressed', String(on)); });
    items.forEach((li) => (li.hidden = !!cat && li.dataset.c !== cat));
    const u = new URL(location.href);
    if (cat) u.searchParams.set('cat', cat); else u.searchParams.delete('cat');
    history.replaceState(null, '', u);
  };
  chips.forEach((c) => c.addEventListener('click', () => setCat(c.dataset.cat || '')));
  const start = new URLSearchParams(location.search).get('cat');
  if (start && [...chips].some((c) => c.dataset.cat === start)) setCat(start);

  // Lightbox: inaonyesha picha zinazoonekana tu (kulingana na kichujio)
  const lb = root.querySelector('[data-lb]');
  const stage = lb.querySelector('[data-stage]');
  const cap = lb.querySelector('[data-cap]');
  let cur = 0;
  const visible = () => items.filter((li) => !li.hidden);
  const show = (li) => {
    const tile = li.querySelector('.tile');
    const ph = tile.querySelector('.photo').cloneNode(true);
    // upana unaotosha urefu wa skrini bila kuvunja uwiano wa picha
    const [w, h] = (ph.style.aspectRatio || '4/3').split('/').map(Number);
    ph.style.width = 'min(100%, ' + Math.round(innerHeight * 0.78 * (w / h)) + 'px)';
    stage.replaceChildren(ph);
    cap.innerHTML = tile.querySelector('.tile__cap').innerHTML;
    cur = visible().indexOf(li);
  };
  const step = (d) => { const v = visible(); show(v[(cur + d + v.length) % v.length]); };
  items.forEach((li) => li.querySelector('.tile').addEventListener('click', () => { show(li); lb.showModal(); }));
  lb.querySelector('[data-close]').addEventListener('click', () => lb.close());
  lb.querySelector('[data-prev]').addEventListener('click', () => step(-1));
  lb.querySelector('[data-next]').addEventListener('click', () => step(1));
  lb.addEventListener('click', (e) => { if (e.target === lb) lb.close(); });
  lb.addEventListener('keydown', (e) => { if (e.key === 'ArrowLeft') step(-1); if (e.key === 'ArrowRight') step(1); });
})();
