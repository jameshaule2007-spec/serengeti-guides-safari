// Fomu ya hatua 3 ya "Plan my safari"
(function () {
  const form = document.querySelector('[data-form]');
  if (!form) return;
  const steps = [...form.querySelectorAll('[data-step]')];
  const prev = form.querySelector('[data-prev]');
  const next = form.querySelector('[data-next]');
  const submit = form.querySelector('[data-submit]');
  const bar = form.querySelector('[data-bar]');
  // kama server imerudisha makosa, anza kwenye hatua yenye kosa la kwanza
  let i = Math.max(0, steps.findIndex((s) => s.querySelector('.field__err')));
  const render = () => {
    steps.forEach((s, j) => (s.hidden = j !== i));
    prev.hidden = i === 0;
    next.hidden = i === steps.length - 1;
    submit.hidden = i !== steps.length - 1;
    bar.style.width = `${((i + 1) / steps.length) * 100}%`;
  };
  next.addEventListener('click', () => {
    const invalid = [...steps[i].querySelectorAll('input,select,textarea')].find((el) => !el.checkValidity());
    if (invalid) return invalid.reportValidity();
    i++; render();
  });
  prev.addEventListener('click', () => { i--; render(); });
  render();
})();
