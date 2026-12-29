// A small copy of the Westlux store for visitors of scalar.ng.
// Prices are samples. Nothing is sent or saved, and nobody can order here.
const shirts = [
  { id: 'dream', name: 'Dream tee', price: 28000, colours: ['White', 'Black'], text: 'A red spider in its web, with the words “If your dream don’t scare you, they are not big enough”. Westlux logo on the back.' },
  { id: 'limits', name: 'Limits tee', price: 28000, colours: ['Black', 'White'], text: '“The fears we don’t face become limits” across the front. “Everything could change, depends on what you do today” on the back.' },
  { id: 'history', name: 'History tee', price: 28000, colours: ['White', 'Black'], text: 'A green street car with the words “History is made, the rules”. Westlux logo in green on the back.' },
  { id: 'outfit', name: 'Outfit tee', price: 30000, colours: ['Black', 'White'], text: '“Life isn’t perfect but your outfit can be” around a masked figure. Large West Lux print on the back.' },
  { id: 'heart', name: 'Heart tee', price: 30000, colours: ['White'], text: 'A small Westlux Original print on the front. Two hands around a glowing purple heart on the back.' },
];
const sizes = ['S', 'M', 'L', 'XL'];
const delivery = 4000;

const store = document.querySelector('#store');
let bag = []; // { id, colour, size, count }
let colour = '';
let size = '';

const naira = (amount) => '₦' + amount.toLocaleString('en-NG');
const find = (id) => shirts.find((shirt) => shirt.id === id);
const total = () => bag.reduce((sum, line) => sum + line.count * find(line.id).price, 0);
const logo = '<svg aria-hidden="true"><use href="#w"/></svg>';

// The front and the back. The heart is on the back, so that side comes first.
const pictures = (shirt, colour = shirt.colours[0]) =>
  (shirt.id === 'heart' ? [2, 1] : [1, 2]).map((side) => `images/${shirt.id}-${colour.toLowerCase()}-${side}.webp`);

const card = (shirt) => `
  <a class="card" href="#${shirt.id}">
    <span class="pic">
      <img src="${pictures(shirt)[0]}" width="900" height="1125" alt="${shirt.name}">
      <img src="${pictures(shirt)[1]}" width="900" height="1125" loading="lazy" alt="">
    </span>
    <span class="t"><h3>${shirt.name}</h3><span class="mut">${naira(shirt.price)}</span><span class="mut colours">${shirt.colours.join(' and ')}</span></span>
  </a>`;

const page = (content, look = '') => `
  <div class="${look}">
    <header class="head">
      <nav aria-label="Store"><a href="#shop">Shop</a><a href="#story">Our story</a><a href="#delivery">Delivery</a></nav>
      <a class="l" href="#home" aria-label="Westlux home">${logo}</a>
      <a class="b" href="#bag">Bag (${bag.reduce((sum, line) => sum + line.count, 0)})</a>
    </header>
    <main id="main" tabindex="-1">${content}</main>
    <footer class="foot">
      <div>${logo}<p>Westlux Originals. The art of luxury.</p></div>
      <div><a href="#shop">Shop</a><a href="#story">Our story</a><a href="#delivery">Delivery</a></div>
      <div><a href="https://www.instagram.com/westluxoriginals/" target="_blank" rel="noopener noreferrer">Instagram</a></div>
    </footer>
  </div>`;

const home = () => page(`
  <section class="hero">
    <picture><source media="(max-width:640px)" srcset="images/hero-m.webp"><img src="images/hero.webp" alt="The Westlux mark in steel and red, resting on black satin"></picture>
    <div><div><h1>The art of luxury</h1><p>Graphic tees by Westlux Originals.</p></div><a class="btn lt" href="#shop">Shop the collection</a></div>
  </section>
  <section class="sec">
    <div class="sh"><h2>The collection</h2><a href="#shop">See all pieces</a></div>
    <div class="duo">${shirts.slice(0, 2).map(card).join('')}</div>
    <div class="grid">${shirts.slice(2).map(card).join('')}</div>
  </section>
  <section class="split">
    <img src="images/limits-white-1.webp" width="900" height="1125" alt="White Limits tee, front">
    <div><h2>Westlux Originals</h2><p>Graphic tees with large prints and words to live by. The brand’s own story goes here when the store opens.</p><a class="btn lt" href="#limits">See the limits tee</a></div>
  </section>
  <section class="sec facts">
    <div><h3>Choose your size</h3><p>The store counts every size, so only pieces in stock can be ordered.</p></div>
    <div><h3>Delivery in 3 to 5 days</h3><p>Orders go to your door, anywhere in Nigeria.</p></div>
    <div><h3>Talk to a person</h3><p>Each order comes with a ready WhatsApp message to the owner.</p></div>
  </section>`, 'home');

const shop = () => page(`
  <section class="sec"><div class="sh"><h1 class="big">Shop</h1></div><div class="grid">${shirts.map(card).join('')}</div></section>`);

const choice = (kind, options, chosen) => `
  <div role="group" aria-label="${kind}"><p class="kind">${kind}</p><div class="sz">${options.map((option) =>
    `<button type="button" data-${kind.toLowerCase()}="${option}" aria-pressed="${option === chosen}">${option}</button>`).join('')}</div></div>`;

const product = (shirt) => {
  if (!shirt.colours.includes(colour)) colour = shirt.colours[0];

  return page(`
    <section class="prod">
      <div class="shots">${pictures(shirt, colour).map((picture, i) => `<img src="${picture}" width="900" height="1125" alt="${shirt.name} in ${colour.toLowerCase()}${i ? ', other side' : ''}">`).join('')}</div>
      <div class="info">
        <a href="#shop" class="mut">Back to the shop</a>
        <h1>${shirt.name}</h1>
        <p class="price">${naira(shirt.price)}</p>
        <p>${shirt.text}</p>
        ${shirt.colours.length > 1 ? choice('Colour', shirt.colours, colour) : ''}
        ${choice('Size', sizes, size)}
        <p class="err" role="status"></p>
        <button type="button" class="btn" data-add="${shirt.id}">Add to bag</button>
        <p class="mut">Delivery anywhere in Nigeria: ${naira(delivery)}, in 3 to 5 days.</p>
      </div>
    </section>
    <section class="sec"><div class="sh"><h2>More from Westlux</h2></div><div class="grid">${shirts.filter((other) => other !== shirt).slice(0, 3).map(card).join('')}</div></section>`);
};

const yourBag = () => page(`
  <section class="sec">
    <div class="sh"><h1 class="big">Your bag</h1></div>
    ${bag.length ? `<div class="two">
      <div>${bag.map((line, i) => `
        <div class="line">
          <img src="${pictures(find(line.id), line.colour)[0]}" width="900" height="1125" alt="">
          <div>
            <a href="#${line.id}">${find(line.id).name}</a>
            <p class="mut">${line.colour}, ${line.size}</p>
            <div class="q"><button type="button" data-change="-1" data-line="${i}" aria-label="One less">−</button><b>${line.count}</b><button type="button" data-change="1" data-line="${i}" aria-label="One more">+</button></div>
          </div>
          <b>${naira(line.count * find(line.id).price)}</b>
        </div>`).join('')}
      </div>
      <aside class="sum">
        <div class="r"><span>Pieces</span><span>${naira(total())}</span></div>
        <div class="r"><span>Delivery</span><span>${naira(delivery)}</span></div>
        <div class="r tot"><span>Total</span><span>${naira(total() + delivery)}</span></div>
        <p><strong>This preview stops here.</strong> In the real store, the customer adds an address, gets an order number and sends the order on WhatsApp.</p>
        <a class="btn" href="#shop">Keep looking</a>
      </aside>
    </div>` : '<p class="empty">There is nothing in your bag yet.</p><a class="btn" href="#shop">Shop the collection</a>'}
  </section>`);

function show(moved) {
  const name = location.hash.slice(1);
  const shirt = find(name);
  store.innerHTML = shirt ? product(shirt) : name === 'shop' ? shop() : name === 'bag' ? yourBag() : home();

  if (!moved) return;
  const part = { story: '.split', delivery: '.facts' }[name];
  if (part) document.querySelector(part).scrollIntoView();
  else scrollTo(0, 0);
  document.querySelector('#main').focus({ preventScroll: true });
}

// Show the page again after a choice, and keep the keyboard where it was.
function refresh(button) {
  const y = scrollY;
  show();
  scrollTo(0, y);
  document.querySelector(button)?.focus({ preventScroll: true });
}

store.addEventListener('click', (event) => {
  const button = event.target.closest('button');
  if (!button) return;
  const { add, change, line } = button.dataset;

  if (button.dataset.colour) {
    colour = button.dataset.colour;
    refresh(`[data-colour="${colour}"]`);
  } else if (button.dataset.size) {
    size = button.dataset.size;
    refresh(`[data-size="${size}"]`);
  } else if (add) {
    if (!size) {
      document.querySelector('.err').textContent = 'Choose a size first.';
      return;
    }
    const same = bag.find((each) => each.id === add && each.colour === colour && each.size === size);
    if (same) same.count += 1;
    else bag.push({ id: add, colour, size, count: 1 });
    location.hash = 'bag';
  } else if (change) {
    bag[line].count += Number(change);
    if (bag[line].count < 1) bag.splice(line, 1);
    refresh(`[data-line="${line}"][data-change="${change}"]`);
  }
});

addEventListener('hashchange', () => { size = ''; show(true); });
show();
