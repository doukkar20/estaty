/* Customer account: photo/compare switch, sorting, removal with undo, profile house. Links work without this file. */
(function () {
  'use strict';
  const gsap = window.gsap;
  const Flip = window.Flip;
  if (gsap && Flip) gsap.registerPlugin(Flip);
  const calm = function () { return !gsap || !Flip || window.matchMedia('(prefers-reduced-motion: reduce)').matches; };

  // Keep the current section visible in the scrolling navigation on phones.
  const current = document.querySelector('.account-nav [aria-current]');
  if (current) {
    const nav = current.parentElement;
    nav.scrollLeft += current.getBoundingClientRect().left - nav.getBoundingClientRect().left - 24;
  }

  // Profile photo preview.
  const photo = document.querySelector('[data-photo]');
  if (photo) photo.addEventListener('change', function () {
    const file = photo.files[0];
    if (file && file.type.startsWith('image/')) document.querySelector('[data-photo-preview]').src = URL.createObjectURL(file);
  });

  // Draw only the lines added since the last visit in this session.
  const house = document.querySelector('[data-house]');
  if (house) {
    const done = Number(house.dataset.house);
    let drawn = 0;
    try {
      drawn = Number(sessionStorage.getItem('rafa-house')) || 0;
      sessionStorage.setItem('rafa-house', String(done));
    } catch (error) { /* Storage can be blocked; draw every line. */ }
    const fresh = Array.from(house.querySelectorAll('.house-line')).slice(drawn);
    if (fresh.length && !calm()) {
      gsap.from(fresh, { strokeDashoffset: 1, autoAlpha: 0, duration: 0.35, stagger: 0.18, delay: 0.2, ease: 'power1.inOut', clearProps: 'all' });
    }
  }

  const list = document.querySelector('[data-homes]');
  if (!list) return;
  const cards = function () { return Array.from(list.querySelectorAll('[data-home]')); };
  cards().forEach(function (card, index) { card.dataset.order = String(index); });

  // Run a layout change and let every card travel to its new place.
  let moving = null;
  function rearrange(change) {
    if (calm()) { change(); return; }
    if (moving) moving.progress(1);
    const state = Flip.getState(list.querySelectorAll('.saved-home, .saved-photo'));
    const wasCompare = list.classList.contains('is-compare');
    change();
    moving = Flip.from(state, {
      duration: 0.5, ease: 'power2.inOut', nested: true,
      onEnter: function (elements) { return gsap.fromTo(elements, { autoAlpha: 0 }, { autoAlpha: 1, duration: 0.3, clearProps: 'opacity,visibility' }); }
    });
    if (wasCompare !== list.classList.contains('is-compare')) {
      gsap.fromTo(list.querySelectorAll('.saved-name, .saved-facts'), { autoAlpha: 0 }, { autoAlpha: 1, duration: 0.25, delay: 0.35, overwrite: true, clearProps: 'opacity,visibility' });
    }
  }

  document.querySelectorAll('[data-view]').forEach(function (button) {
    button.addEventListener('click', function () {
      if (button.getAttribute('aria-pressed') === 'true') return;
      document.querySelectorAll('[data-view]').forEach(function (other) { other.setAttribute('aria-pressed', String(other === button)); });
      rearrange(function () { list.classList.toggle('is-compare', button.dataset.view === 'compare'); });
    });
  });

  const sort = document.querySelector('[data-sort]');
  const number = function (card, key) { return Number(card.dataset[key]) || 0; };
  function applySort() {
    const by = sort ? sort.value : 'recent';
    cards().sort(function (a, b) {
      // Homes without a price go last, never first.
      if (by === 'price') return (number(a, 'price') || Infinity) - (number(b, 'price') || Infinity) || number(a, 'order') - number(b, 'order');
      if (by === 'area') return number(b, 'area') - number(a, 'area') || number(a, 'order') - number(b, 'order');
      return number(a, 'order') - number(b, 'order');
    }).forEach(function (card) { list.appendChild(card); });
  }
  if (sort) sort.addEventListener('change', function () { rearrange(applySort); });

  // Remove a home in place, with a way back.
  const undo = document.querySelector('[data-undo]');
  const empty = document.querySelector('[data-empty]');
  const tools = document.querySelector('[data-tools]');
  let removed = null;
  let timer = null;
  function refresh() {
    const count = cards().length;
    if (empty) empty.hidden = count > 0;
    if (tools) tools.hidden = count < 2;
  }
  function send(url) {
    return fetch(url, { credentials: 'same-origin', headers: { Accept: 'application/json' } }).then(function (response) {
      if (!response.ok || /\/login/.test(new URL(response.url).pathname)) throw new Error('Request failed');
    });
  }
  function hideUndo() { clearTimeout(timer); undo.hidden = true; }

  if (undo && window.fetch) {
    list.addEventListener('click', function (event) {
      const link = event.target.closest('[data-remove]');
      if (!link || event.ctrlKey || event.metaKey || event.shiftKey) return;
      event.preventDefault();
      if (link.getAttribute('aria-disabled') === 'true') return;
      link.setAttribute('aria-disabled', 'true');
      const card = link.closest('[data-home]');
      send(link.href).then(function () {
        link.removeAttribute('aria-disabled');
        const finish = function () {
          rearrange(function () { card.remove(); refresh(); });
          removed = card;
          undo.hidden = false;
          undo.querySelector('button').focus({ preventScroll: true });
          clearTimeout(timer);
          timer = setTimeout(function () {
            if (undo.contains(document.activeElement)) document.getElementById('saved-title').focus({ preventScroll: true });
            hideUndo();
          }, 10000);
        };
        if (calm()) finish();
        else gsap.to(card, { autoAlpha: 0, scale: 0.96, duration: 0.2, ease: 'power2.in', onComplete: finish });
      }).catch(function () { window.location.href = link.href; });
    });

    undo.querySelector('button').addEventListener('click', function () {
      if (!removed) return;
      const card = removed;
      removed = null;
      send(card.dataset.add).then(function () {
        rearrange(function () {
          // Drop whatever the exit left on the card before it comes back.
          [card].concat(Array.from(card.querySelectorAll('[style]'))).forEach(function (element) {
            if (gsap) gsap.killTweensOf(element);
            element.removeAttribute('style');
          });
          list.appendChild(card);
          applySort();
          refresh();
        });
        hideUndo();
        card.querySelector('[data-remove]').focus({ preventScroll: true });
      }).catch(function () { window.location.href = card.dataset.add; });
    });
  }
}());
