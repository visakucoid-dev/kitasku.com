/* Kitasku — JS ringan tanpa dependensi */
(function () {
  'use strict';
  document.documentElement.classList.add('js');

  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  /* Header: bayangan saat scroll */
  var header = $('[data-k-header]');
  if (header) {
    var onScroll = function () { header.classList.toggle('is-stuck', window.scrollY > 8); };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* Menu mobile */
  var burger = $('[data-k-burger]');
  var nav = $('[data-k-nav]');
  if (burger && nav) {
    burger.addEventListener('click', function () {
      var open = nav.classList.toggle('is-open');
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && nav.classList.contains('is-open')) {
        nav.classList.remove('is-open');
        burger.setAttribute('aria-expanded', 'false');
        burger.focus();
      }
    });
  }

  /* Visa Finder */
  var finder = $('[data-k-finder]');
  if (finder) {
    var data = [];
    try { data = JSON.parse(finder.getAttribute('data-options') || '[]'); } catch (e) { data = []; }
    var sel = $('[data-k-finder-select]', finder);
    var out = $('[data-k-finder-out]', finder);
    data.forEach(function (row, i) {
      var o = document.createElement('option');
      o.value = String(i);
      o.textContent = row.label;
      sel.appendChild(o);
    });
    sel.addEventListener('change', function () {
      out.textContent = '';
      if (sel.value === '') { return; }
      var row = data[parseInt(sel.value, 10)];
      if (!row) { return; }
      row.items.forEach(function (it) {
        var a = document.createElement('a');
        a.href = it.url;
        var t = document.createElement('span');
        t.textContent = it.title;
        var c = document.createElement('small');
        c.textContent = /^[A-F]\d/.test(it.code) ? it.code : 'Layanan';
        a.appendChild(t);
        a.appendChild(c);
        out.appendChild(a);
      });
    });
  }

  /* Filter katalog */
  var fwrap = $('[data-k-filter]');
  var catalog = $('[data-k-catalog]');
  if (fwrap && catalog) {
    var input = $('[data-k-filter-input]', fwrap);
    var items = $$('[data-k-item]', catalog);
    var groups = $$('[data-k-group]', catalog);
    var empty = $('[data-k-empty]', catalog);
    input.addEventListener('input', function () {
      var q = input.value.trim().toLowerCase();
      var shown = 0;
      items.forEach(function (el) {
        var hit = !q || (el.getAttribute('data-k-text') || '').indexOf(q) !== -1;
        el.hidden = !hit;
        if (hit) { shown++; }
      });
      groups.forEach(function (g) {
        g.hidden = !$$('[data-k-item]:not([hidden])', g).length;
      });
      if (empty) { empty.hidden = shown !== 0; }
    });
  }

  /* Reveal saat scroll */
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) {
        if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); }
      });
    }, { rootMargin: '0px 0px -8% 0px' });
    $$('.k-card, .k-tile, .k-steps li, .k-why article, .k-faq__item, .k-section__head').forEach(function (el) {
      el.classList.add('k-reveal');
      io.observe(el);
    });
  } else {
    document.documentElement.classList.remove('js');
  }

  /* Formulir: cegah kirim ganda */
  $$('[data-k-form]').forEach(function (f) {
    f.addEventListener('submit', function () {
      var b = $('button[type=submit]', f);
      if (b) { b.disabled = true; var sp = $('span', b); if (sp) { sp.textContent = 'Mengirim…'; } }
    });
  });
})();
