(() => {
  const root = document.documentElement;
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const nav = document.querySelector('.nav');
  const temp = document.querySelector('[data-temp]');
  const stageName = document.querySelector('[data-stage-name]');

  // Roast readout: scroll progress maps to bean temperature.
  const steps = [[0, 'Green beans'], [0.25, 'Drying'], [0.5, 'First crack'], [0.75, 'Development']];

  let ticking = false;
  function update() {
    ticking = false;
    const max = Math.max(1, root.scrollHeight - innerHeight);
    const p = Math.min(1, Math.max(0, scrollY / max));

    root.style.setProperty('--progress', p.toFixed(4));
    if (!reduce) {
      root.style.setProperty('--rot', (scrollY * 0.06).toFixed(2));
      root.style.setProperty('--shift', Math.round(scrollY));
    }
    nav.classList.toggle('is-scrolled', scrollY > 24);

    temp.textContent = Math.round(22 + p * 208) + '\u00B0C';
    const label = steps.filter(s => p >= s[0]).pop()[1];
    if (stageName.textContent !== label) stageName.textContent = label;
  }
  addEventListener('scroll', () => {
    if (!ticking) { ticking = true; requestAnimationFrame(update); }
  }, { passive: true });
  addEventListener('resize', update);
  update();

  // Reveal content and draw hairlines when they enter the viewport.
  const items = document.querySelectorAll('.reveal');
  if (reduce || !('IntersectionObserver' in window)) {
    items.forEach(el => el.classList.add('is-in'));
  } else {
    const io = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); }
      });
    }, { rootMargin: '0px 0px -10% 0px', threshold: 0.05 });
    items.forEach(el => io.observe(el));
  }

  // Page stage follows whichever section crosses the middle of the screen.
  const stages = document.querySelectorAll('[data-stage]');
  if ('IntersectionObserver' in window) {
    const so = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) document.body.dataset.stage = e.target.dataset.stage;
      });
    }, { rootMargin: '-50% 0px -50% 0px' });
    stages.forEach(s => { if (s !== document.body) so.observe(s); });
  }
})();
