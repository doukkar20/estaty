(function () {
  'use strict';
  document.querySelectorAll('[data-rafa-scroll-top]').forEach(function (button) {
    button.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
    });
  });
  document.querySelectorAll('.sidebar-search').forEach(function (input) {
    input.setAttribute('aria-label', input.placeholder || 'Search navigation');
    input.setAttribute('type', 'search');
    const sidebar = input.closest('.sidebar');
    if (!sidebar) return;
    const items = Array.from(sidebar.querySelectorAll('li.nav-item'));
    const empty = document.createElement('p');
    empty.className = 'px-4 py-3 text-white';
    empty.setAttribute('role', 'status');
    empty.hidden = true;
    empty.textContent = input.dataset.emptyLabel || 'No matching menu items';
    input.parentElement.appendChild(empty);
    let initialExpanded = null;
    function search() {
      const term = input.value.trim().toLocaleLowerCase();
      if (term && !initialExpanded) initialExpanded = new Map(Array.from(sidebar.querySelectorAll('.collapse')).map(function (panel) {
        return [panel, panel.classList.contains('show')];
      }));
      let visible = 0;
      items.forEach(function (item) {
        const matches = !term || item.textContent.toLocaleLowerCase().includes(term);
        item.classList.toggle('d-none', !matches);
        item.classList.remove('d-block');
        if (matches) visible++;
        if (term && matches && window.jQuery) window.jQuery(item).find('.collapse').collapse('show');
      });
      if (!term && initialExpanded) {
        if (window.jQuery) initialExpanded.forEach(function (expanded, panel) {
          window.jQuery(panel).collapse(expanded ? 'show' : 'hide');
        });
        initialExpanded = null;
      }
      empty.hidden = visible > 0 || !term;
    }
    input.addEventListener('input', search);
    input.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') { input.value = ''; search(); }
    });
  });
  document.querySelectorAll('.rafa-dashboard .table-responsive').forEach(function (table) {
    table.setAttribute('tabindex', '0');
    table.setAttribute('role', 'region');
    const card = table.closest('.card');
    const heading = card && card.querySelector('.card-title');
    table.setAttribute('aria-label', heading ? heading.textContent.trim() : 'Table');
  });
  // Chart.js 2 adapter. Monthly totals are separate amounts, so they are drawn as columns.
  window.RafaCharts = {
    monthly: function (id, labels, values, options) {
      const canvas = document.getElementById(id);
      if (!canvas || typeof window.Chart !== 'function') return;
      const points = Array.isArray(values) ? values.map(function (value) {
        const number = Number(value);
        return Number.isFinite(number) ? number : 0;
      }) : [];
      const holder = canvas.closest('.rafa-chart');
      if (!points.some(function (number) { return number > 0; })) {
        const message = holder && holder.querySelector('.rafa-chart-empty');
        if (message) { message.hidden = false; canvas.parentElement.hidden = true; }
        return;
      }
      const dark = document.body.dataset.backgroundColor === 'dark';
      const text = dark ? '#a9b9cc' : '#566880';
      const locale = document.documentElement.lang || undefined;
      const format = function (value) { return Number(value).toLocaleString(locale); };
      const heading = holder && holder.querySelector('h2');
      canvas.setAttribute('role', 'img');
      canvas.setAttribute('aria-label', (heading ? heading.textContent.trim() + '. ' : '') + labels.map(function (label, index) {
        return label + ' ' + format(points[index]);
      }).join(', '));
      const context = canvas.getContext('2d');
      if (!context) return;
      window.Chart.defaults.global.defaultFontFamily = '"Readex Pro", system-ui, sans-serif';
      return new window.Chart(context, {
        type: 'bar',
        data: { labels: labels, datasets: [{ data: points, backgroundColor: dark ? options.dark : options.light, maxBarThickness: 24 }] },
        options: {
          responsive: true, maintainAspectRatio: false,
          animation: { duration: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 500 },
          legend: { display: false },
          tooltips: {
            mode: 'index', intersect: false, displayColors: false, backgroundColor: '#091f3a', xPadding: 12, yPadding: 10, cornerRadius: 6,
            callbacks: { label: function (item) { return format(item.yLabel); } }
          },
          scales: {
            xAxes: [{ maxBarThickness: 24, gridLines: { display: false }, ticks: { fontColor: text, maxRotation: 0, autoSkip: true } }],
            yAxes: [{ gridLines: { color: dark ? '#28415f' : '#e6ebf0', drawBorder: false, zeroLineColor: dark ? '#4a6484' : '#b9c5d1' },
              ticks: { beginAtZero: true, fontColor: text, maxTicksLimit: 5, padding: 8, callback: function (value) { return Number.isInteger(value) ? format(value) : null; } } }]
          },
          layout: { padding: { top: 8 } }
        }
      });
    }
  };
}());
