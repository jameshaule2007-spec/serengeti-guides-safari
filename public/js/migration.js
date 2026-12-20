// Ramani ya migration: kubofya mwezi kunasogeza kundi (herd) na kuonyesha maelezo ya mwezi huo.
(function () {
  const root = document.querySelector('[data-mig]');
  if (!root) return;
  const herd = root.querySelector('[data-herd]');
  const tabs = root.querySelectorAll('[data-m]');
  const panels = root.querySelectorAll('[data-p]');
  const show = (i) => {
    tabs.forEach((t, j) => t.setAttribute('aria-selected', String(i === j)));
    panels.forEach((p, j) => (p.hidden = i !== j));
    herd.setAttribute('cx', tabs[i].dataset.x);
    herd.setAttribute('cy', tabs[i].dataset.y);
  };
  tabs.forEach((t) => t.addEventListener('click', () => show(Number(t.dataset.m))));
})();
