// The moving preview of your work. The pictures are in the page already;
// this file moves them, switches between websites and opens the real one.
document.querySelectorAll('[data-preview]').forEach((preview) => {
  const items = [...preview.querySelectorAll('[data-item]')];
  const picks = [...preview.querySelectorAll('[data-pick]')];
  const full = preview.querySelector('dialog');
  const screen = full.querySelector('.preview-screen');
  const find = (name) => full.querySelector(`[data-${name}]`);
  let current = 0;
  let size = 'phone';

  // Move the pictures, but only while they are on the screen,
  // and never for people who asked their phone or computer for less movement.
  if (!matchMedia('(prefers-reduced-motion: reduce)').matches) preview.classList.add('moves');
  new IntersectionObserver(([entry]) => {
    preview.classList.toggle('in-view', entry.isIntersecting);
  }).observe(preview);

  // Longer websites get more time, but never so much that the picture seems to stand still.
  preview.querySelectorAll('.preview-window img').forEach((picture) => {
    const setTime = () => {
      const screens = picture.naturalHeight / picture.naturalWidth;
      picture.style.setProperty('--time', `${Math.min(45, Math.max(12, Math.round(screens * 7)))}s`);
    };
    if (picture.complete && picture.naturalWidth) setTime();
    else picture.addEventListener('load', setTime);
  });

  preview.querySelectorAll('[data-pause]').forEach((button) => {
    button.addEventListener('click', () => {
      const paused = preview.classList.toggle('paused');
      preview.querySelectorAll('[data-pause]').forEach((each) => {
        each.setAttribute('aria-label', paused ? 'Move the pictures again' : 'Stop the moving pictures');
      });
    });
  });

  function show(index) {
    current = (index + items.length) % items.length;
    items.forEach((item, i) => { item.hidden = i !== current; });
    picks.forEach((pick, i) => pick.setAttribute('aria-pressed', i === current));
  }

  picks.forEach((pick, i) => pick.addEventListener('click', () => show(i)));

  // Put the real website in the preview, as a new frame each time,
  // so the browser's Back button keeps working.
  function load() {
    const { title, about, link } = items[current].dataset;
    find('about').textContent = about;
    full.querySelector('h2').textContent = title;
    find('new').href = link;
    const ask = new URL(find('ask').href);
    ask.search = `?text=${encodeURIComponent(`Hello Scalar, I want a website like ${title}.`)}`;
    find('ask').href = ask;
    if (find('count')) find('count').textContent = `${current + 1} of ${items.length}`;

    screen.querySelector('iframe')?.remove();
    const frame = document.createElement('iframe');
    frame.title = `${title}, the real website`;
    frame.setAttribute('sandbox', 'allow-scripts allow-same-origin allow-forms allow-popups');
    frame.src = link;
    screen.append(frame);
    fit();
  }

  // Phone: 390 wide. Computer: at least 1280 wide, made smaller to fit the screen.
  function fit() {
    const frame = screen.querySelector('iframe');
    if (!frame) return;
    const room = { width: screen.clientWidth, height: screen.clientHeight };
    const width = size === 'phone' ? Math.min(390, room.width) : Math.max(1280, room.width);
    const scale = Math.min(1, room.width / width);
    frame.style.width = `${width}px`;
    frame.style.height = `${room.height / scale}px`;
    frame.style.transform = `scale(${scale}) translateX(-50%)`;
    full.querySelectorAll('[data-size]').forEach((button) => {
      button.setAttribute('aria-pressed', button.dataset.size === size);
    });
  }

  preview.querySelectorAll('[data-open]').forEach((link) => {
    link.addEventListener('click', (event) => {
      // Ctrl or Command still opens a new tab.
      if (event.ctrlKey || event.metaKey || !full.showModal) return;
      event.preventDefault();
      size = innerWidth < 700 ? 'phone' : 'computer';
      full.showModal();
      document.documentElement.style.overflow = 'hidden';
      load();
    });
  });

  full.querySelectorAll('[data-size]').forEach((button) => {
    button.addEventListener('click', () => { size = button.dataset.size; fit(); });
  });
  full.querySelectorAll('[data-step]').forEach((button) => {
    button.addEventListener('click', () => { show(current + Number(button.dataset.step)); load(); });
  });
  find('close').addEventListener('click', () => full.close());
  full.addEventListener('close', () => {
    document.documentElement.style.overflow = '';
    screen.querySelector('iframe')?.remove();
  });
  addEventListener('resize', fit);
});
