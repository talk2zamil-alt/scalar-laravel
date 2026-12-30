// Slides: the row scrolls sideways by itself when you swipe.
// This file adds the buttons and keeps them in step with the row.
document.querySelectorAll('[data-slides]').forEach((slides) => {
  const row = slides.querySelector('.slides-row');
  const all = [...row.children];
  const names = [...slides.querySelectorAll('[data-slide]')];
  const calm = matchMedia('(prefers-reduced-motion: reduce)');
  let current = 0;

  slides.querySelectorAll('[hidden]').forEach((part) => { part.hidden = false; });

  function mark(index) {
    current = index;
    names.forEach((name, i) => name.setAttribute('aria-pressed', i === index));
    slides.querySelector('[data-now]').textContent = index + 1;
  }

  // After the last slide comes the first one again.
  function go(index) {
    const next = (index + all.length) % all.length;
    row.scrollTo({ left: all[next].offsetLeft - all[0].offsetLeft, behavior: calm.matches ? 'auto' : 'smooth' });
  }

  names.forEach((name, i) => name.addEventListener('click', () => go(i)));
  slides.querySelectorAll('[data-move]').forEach((button) => {
    button.addEventListener('click', () => go(current + Number(button.dataset.move)));
  });

  // The slide that is more than half visible is the current one.
  const watcher = new IntersectionObserver((entries) => {
    entries.forEach((entry) => { if (entry.isIntersecting) mark(all.indexOf(entry.target)); });
  }, { root: row, threshold: 0.6 });
  all.forEach((slide) => watcher.observe(slide));
});
