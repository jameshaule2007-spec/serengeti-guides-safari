// Script za kila ukurasa: menu ya lugha, header (mega menu + menu ya simu), reveal on scroll, na sarafu.
(function () {
  // ---------- Menu ya lugha: fungua kwa click, funga kwa click nje au Esc ----------
  const langWrap = document.querySelector('[data-lang]');
  const langBtn = langWrap && langWrap.querySelector('[data-lang-btn]');
  const langMenu = langWrap && langWrap.querySelector('[data-lang-menu]');
  const setLang = (open) => { if (!langBtn || !langMenu) return; langBtn.setAttribute('aria-expanded', String(open)); langMenu.hidden = !open; };
  if (langBtn) langBtn.addEventListener('click', (e) => { e.stopPropagation(); setLang(langMenu.hidden); });
  document.addEventListener('click', (e) => { if (langWrap && !langWrap.contains(e.target)) setLang(false); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setLang(false); });

  // ---------- Header ----------
  const header = document.querySelector('[data-header]');
  const burger = document.querySelector('[data-burger]');
  const mnav = document.querySelector('[data-mnav]');
  const scrim = document.querySelector('[data-scrim]');
  const items = [...document.querySelectorAll('[data-item]')].filter((li) => li.querySelector('[data-panel]'));

  const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 40);
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  let closeTimer;
  const panelOf = (li) => li.querySelector('[data-panel]');
  const triggerOf = (li) => li.querySelector('[data-trigger]');

  // scrim inaanzia chini ya header (urefu wa header unabadilika: safu mbili kwenye desktop)
  const setH = () => header.style.setProperty('--hdr-h', header.querySelector('.hdr__in').offsetHeight + 'px');

  function open(li) {
    clearTimeout(closeTimer);
    setH(); setSearch(false);
    items.forEach((x) => x !== li && close(x));
    panelOf(li).hidden = false;
    requestAnimationFrame(() => li.classList.add('is-open'));
    triggerOf(li).setAttribute('aria-expanded', 'true');
    header.classList.add('is-mega');
    scrim.hidden = false;
  }
  function close(li) {
    li.classList.remove('is-open');
    panelOf(li).hidden = true;
    triggerOf(li).setAttribute('aria-expanded', 'false');
  }
  function closeAll() {
    items.forEach(close);
    header.classList.remove('is-mega');
    scrim.hidden = true;
  }

  const canHover = window.matchMedia('(hover: hover)').matches;
  items.forEach((li) => {
    // Kubofya "Safaris"/"Destinations" kunapeleka kwenye ukurasa wake. Paneli inafunguka kwa hover,
    // kwa kishale cha chini kwenye keyboard, na (kwenye skrini za kugusa) kwa mguso wa kwanza.
    triggerOf(li).addEventListener('click', (e) => { if (!canHover && !li.classList.contains('is-open')) { e.preventDefault(); open(li); } });
    triggerOf(li).addEventListener('keydown', (e) => { if (e.key === 'ArrowDown') { e.preventDefault(); open(li); const a = panelOf(li).querySelector('a'); if (a) a.focus(); } });
    if (canHover) {
      li.addEventListener('mouseenter', () => open(li));
      li.addEventListener('mouseleave', () => { closeTimer = window.setTimeout(closeAll, 180); });
    }
  });
  scrim.addEventListener('click', closeAll);
  document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;
    const openLi = items.find((li) => li.classList.contains('is-open'));
    closeAll();
    if (openLi) triggerOf(openLi).focus();
  });
  document.addEventListener('focusin', (e) => {
    if (!items.some((li) => li.contains(e.target))) closeAll();
  });

  // ---------- Search: kisanduku chini ya header ----------
  const sBtn = document.querySelector('[data-search-btn]');
  const sBox = document.querySelector('[data-search]');
  function setSearch(on) {
    if (!sBtn || !sBox) return;
    sBtn.setAttribute('aria-expanded', String(on));
    sBox.hidden = !on;
    header.classList.toggle('is-search', on);
    if (on) { setH(); scrim.hidden = false; sBox.querySelector('input').focus(); }
    else if (!header.classList.contains('is-mega')) scrim.hidden = true;
  }
  if (sBtn) sBtn.addEventListener('click', () => { closeAll(); setSearch(sBox.hidden); });
  scrim.addEventListener('click', () => setSearch(false));
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setSearch(false); });

  // Menu ya simu
  burger.addEventListener('click', () => {
    setSearch(false);
    const isOpen = burger.getAttribute('aria-expanded') === 'true';
    burger.setAttribute('aria-expanded', String(!isOpen));
    mnav.hidden = isOpen;
    header.classList.toggle('is-open', !isOpen);
    document.body.style.overflow = isOpen ? '' : 'hidden';
  });

  // ---------- Reveal on scroll ----------
  const io = new IntersectionObserver(
    (entries) => entries.forEach((e) => { if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); } }),
    { rootMargin: '0px 0px -10% 0px' }
  );
  document.querySelectorAll('.reveal').forEach((el) => io.observe(el));

  // ---------- Sarafu ----------
  // Bei zote ziko kwa USD (data-usd); mgeni akichagua EUR/GBP tunabadilisha zote na kukumbuka chaguo lake.
  // Rates zinatoka resources/data/site.php (window.SGS_CURRENCIES, imewekwa na layout).
  const currencies = window.SGS_CURRENCIES || { USD: { rate: 1, locale: 'en-US' } };
  const KEY = 'sgs-currency';
  const apply = (cur) => {
    const { rate, locale } = currencies[cur];
    const fmt = new Intl.NumberFormat(locale, { style: 'currency', currency: cur, maximumFractionDigits: 0 });
    document.querySelectorAll('[data-usd]').forEach((el) => {
      const usd = Number(el.dataset.usd);
      // zungusha kwa 10 kwa EUR/GBP ili bei zisionekane za ajabu
      el.textContent = fmt.format(cur === 'USD' ? usd : Math.round((usd * rate) / 10) * 10);
    });
    document.querySelectorAll('[data-currency]').forEach((s) => (s.value = cur));
    document.documentElement.dataset.currency = cur;
  };
  const saved = localStorage.getItem(KEY);
  if (saved && saved in currencies && saved !== 'USD') apply(saved);
  else document.querySelectorAll('[data-currency]').forEach((s) => (s.value = 'USD'));
  document.addEventListener('change', (e) => {
    const s = e.target;
    if (!s.matches('[data-currency]')) return;
    localStorage.setItem(KEY, s.value);
    apply(s.value);
  });
})();

// Hero ya ukurasa wa mwanzo: picha zinapishana kila sekunde 6 (zinasimama mgeni akipendelea mwendo mdogo)
(function () {
  const box = document.querySelector('[data-hero-slides]');
  if (!box || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const slides = [...box.children];
  if (slides.length < 2) return;
  let i = 0;
  setInterval(() => {
    if (document.hidden) return;
    slides[i].classList.remove('is-on');
    i = (i + 1) % slides.length;
    slides[i].classList.add('is-on');
  }, 6000);
})();
