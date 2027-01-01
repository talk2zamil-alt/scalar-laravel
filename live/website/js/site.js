// The phone menu.
const burger = document.querySelector('.burger');
const menu = document.getElementById('menu');
burger.hidden = false;

function showMenu(open) {
  menu.hidden = !open;
  burger.setAttribute('aria-expanded', open);
  document.documentElement.classList.toggle('menu-open', open);
}

burger.addEventListener('click', () => showMenu(menu.hidden));
menu.addEventListener('click', (event) => {
  if (event.target.closest('a')) showMenu(false);
});
addEventListener('keydown', (event) => {
  if (event.key === 'Escape' && !menu.hidden) {
    showMenu(false);
    burger.focus();
  }
});
matchMedia('(min-width: 960px)').addEventListener('change', () => showMenu(false));

// The footer knows the time in Nigeria. From 8 PM to 7 AM most shops are closed.
function tellTime() {
  const now = new Date();
  const time = new Intl.DateTimeFormat('en-GB', { timeZone: 'Africa/Lagos', hour: 'numeric', minute: '2-digit', hour12: true }).format(now);
  const hour = Number(new Intl.DateTimeFormat('en-GB', { timeZone: 'Africa/Lagos', hour: 'numeric', hourCycle: 'h23' }).format(now));
  const night = hour >= 20 || hour < 7;

  document.querySelector('[data-time]').textContent = `It is ${time.toUpperCase()} in Nigeria`;
  document.querySelector('[data-shops]').textContent = night ? 'Most shops are closed now.' : 'Shops will close tonight.';
  document.querySelector('[data-page]').textContent = night ? 'This page is still open.' : 'This page will stay open.';
}

tellTime();
setInterval(tellTime, 20000);
