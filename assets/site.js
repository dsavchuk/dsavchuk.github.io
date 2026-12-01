
(() => {
  const toggle = document.querySelector('.nav-toggle');
  const nav = document.querySelector('.nav-links');
  if (toggle && nav) toggle.addEventListener('click', () => {
    const open = nav.classList.toggle('open');
    toggle.setAttribute('aria-expanded', String(open));
  });
  document.querySelectorAll('[data-year]').forEach(el => el.textContent = new Date().getFullYear());
  const search = document.querySelector('[data-publication-search]');
  const items = [...document.querySelectorAll('.publication-list > li')];
  const count = document.querySelector('[data-search-count]');
  if (search && items.length) {
    const update = () => {
      const q = search.value.trim().toLowerCase();
      let visible = 0;
      items.forEach(li => {
        const show = !q || li.textContent.toLowerCase().includes(q);
        li.hidden = !show; if (show) visible++;
      });
      if (count) count.textContent = `${visible} of ${items.length} entries shown`;
    };
    search.addEventListener('input', update); update();
  }
  const randomPhoto = document.querySelector('[data-random-photo]');
  if (randomPhoto) {
    const photos = ['pics/front.jpg','pics/peyto.jpg','pics/barcelona.jpg','pics/bigbend.jpg','pics/kavkaz99.jpg','pics/ny.jpg'];
    randomPhoto.src = photos[Math.floor(Math.random()*photos.length)];
  }
})();
