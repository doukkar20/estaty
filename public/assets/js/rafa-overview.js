/* Dashboard overview motion. Everything is visible in the HTML; this only adds the entrance and the approval feedback. */
(function () {
  'use strict';
  const gsap = window.gsap;
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');

  // The street goes up once per browser session: a welcome, not a wait on every visit.
  const street = document.querySelector('[data-rafa-street]');
  let seen = false;
  try {
    seen = sessionStorage.getItem('rafa-street') === '1';
    sessionStorage.setItem('rafa-street', '1');
  } catch (error) { /* Storage can be blocked; play the entrance. */ }

  if (gsap && street && !seen && !reduced.matches) {
    const targets = function (selector) { return street.querySelectorAll(selector); };
    if (targets('.rafa-building').length) {
      gsap.timeline({ defaults: { ease: 'power3.out' } })
        .from(targets('.rafa-building'), { yPercent: 101, duration: 0.7, stagger: 0.05, clearProps: 'transform' })
        .from(targets('.is-lit'), { backgroundColor: '#1c3a5f', duration: 0.25, ease: 'none', stagger: { amount: 0.6, from: 'random' }, clearProps: 'backgroundColor' }, 0.55);
    }
  }

  // Approve in place. If anything unexpected happens, the form is submitted the normal way.
  const live = document.querySelector('[data-rafa-live]');
  document.addEventListener('submit', function (event) {
    const form = event.target.closest('[data-rafa-approve]');
    if (!form || !window.fetch || !window.DOMParser) return;
    event.preventDefault();
    const button = form.querySelector('button');
    if (button.getAttribute('aria-disabled') === 'true') return;
    button.setAttribute('aria-disabled', 'true');

    fetch(form.action, { method: 'POST', body: new FormData(form), credentials: 'same-origin' })
      .then(function (response) {
        if (!response.ok) throw new Error('Approval failed');
        return response.text();
      })
      .then(function (html) {
        const page = new DOMParser().parseFromString(html, 'text/html');
        const queue = page.getElementById('rafa-approvals');
        const status = page.querySelector('[data-rafa-status]');
        if (!queue || !status) throw new Error('Unexpected response');
        const refresh = function () {
          document.getElementById('rafa-approvals').replaceWith(queue);
          document.querySelector('[data-rafa-status]').replaceWith(status);
          queue.querySelector('h2').focus({ preventScroll: true });
          if (live) live.textContent = live.dataset.approved;
        };
        const row = form.closest('[data-rafa-approval]');
        if (!gsap || reduced.matches) { refresh(); return; }
        const following = [];
        for (let next = row.nextElementSibling; next; next = next.nextElementSibling) following.push(next);
        const distance = row.offsetHeight;
        gsap.timeline({ onComplete: refresh })
          .to(row, { x: 24, autoAlpha: 0, duration: 0.2, ease: 'power2.in' })
          .to(following, { y: -distance, duration: 0.25, ease: 'power2.out' });
      })
      .catch(function () { form.submit(); });
  });
}());
