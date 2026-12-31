// The moving pictures on a work page. The pictures are in the page already;
// this file moves them and lets visitors stop them.
document.querySelectorAll('[data-preview]').forEach((preview) => {
  // No movement for people who asked their phone or computer for less of it.
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  preview.classList.add('moves');

  // Move only while the pictures are on the screen.
  new IntersectionObserver(([entry]) => {
    preview.classList.toggle('in-view', entry.isIntersecting);
  }).observe(preview);

  // Longer websites get more time.
  preview.querySelectorAll('img').forEach((picture) => {
    const setTime = () => {
      const screens = picture.naturalHeight / picture.naturalWidth;
      picture.style.setProperty('--time', `${Math.min(45, Math.max(12, Math.round(screens * 7)))}s`);
    };
    if (picture.complete && picture.naturalWidth) setTime();
    else picture.addEventListener('load', setTime);
  });

  const button = preview.querySelector('[data-pause]');
  button.addEventListener('click', () => {
    const paused = preview.classList.toggle('paused');
    button.setAttribute('aria-label', paused ? 'Move the pictures again' : 'Stop the moving pictures');
  });
});
