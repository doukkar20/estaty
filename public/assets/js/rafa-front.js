/* Homepage: the arcade opens once per session, then follows the pointer; hearts save in place. */
(function () {
  'use strict';
  const gsap = window.gsap;
  const calm = function () { return !gsap || window.matchMedia('(prefers-reduced-motion: reduce)').matches; };
  const arcade = document.querySelector('[data-arcade]');

  if (arcade) {
    const items = Array.from(arcade.children);
    let lastSpot = '';
    const open = function (item) {
      items.forEach(function (other) { other.classList.toggle('is-open', other === item); });
    };
    items.forEach(function (item) {
      // Browsers also report a resting mouse when arches slide under it; only follow real movement.
      item.addEventListener('pointermove', function (event) {
        const spot = event.screenX + ',' + event.screenY;
        if (event.pointerType !== 'mouse' || spot === lastSpot) return;
        lastSpot = spot;
        open(item);
      });
      item.addEventListener('focusin', function () { open(item); });
    });

    if (arcade.classList.contains('is-waiting') && !calm()) {
      try { sessionStorage.setItem('rafa-arcade', '1'); } catch (error) { /* Plays again next time. */ }
      const arches = arcade.querySelectorAll('.rafa-arch');
      gsap.timeline({ defaults: { ease: 'power3.out' } })
        .fromTo(arches, { clipPath: 'inset(100% 0% 0% 0%)' }, { clipPath: 'inset(0% 0% 0% 0%)', duration: 0.9, stagger: 0.07, clearProps: 'clipPath' })
        .fromTo(arcade.querySelectorAll('.rafa-arch img'), { yPercent: 14 }, { yPercent: 0, duration: 1.1, stagger: 0.07, clearProps: 'transform' }, 0);
    }
    arcade.classList.remove('is-waiting');
  }

  document.querySelectorAll('[data-save]').forEach(function (heart) {
    heart.addEventListener('click', function (event) {
      if (event.ctrlKey || event.metaKey || event.shiftKey || !window.fetch) return;
      event.preventDefault();
      if (heart.getAttribute('aria-busy') === 'true') return;
      heart.setAttribute('aria-busy', 'true');
      const target = heart.href;
      fetch(target, { credentials: 'same-origin', headers: { Accept: 'application/json' } }).then(function (response) {
        if (!response.ok) throw new Error('Request failed');
        const saved = heart.classList.toggle('is-saved');
        heart.href = saved ? heart.dataset.remove : heart.dataset.add;
        heart.setAttribute('aria-label', saved ? heart.dataset.labelRemove : heart.dataset.labelAdd);
        heart.removeAttribute('aria-busy');
        if (!calm()) gsap.fromTo(heart.firstElementChild, { scale: saved ? 0.5 : 0.85 }, { scale: 1, duration: 0.45, ease: 'back.out(3)', clearProps: 'transform' });
      }).catch(function () { window.location.href = target; });
    });
  });
}());
