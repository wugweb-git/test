/* Entrances per motion.md (owner, 11 Dec 2026): fade and 16px rise, 0.6s, power2.out, starting when the element
   top reaches 88% of the screen; card grids cascade 0.1s per column. Each entrance reverses when the element
   scrolls back out, past either edge, and plays again when it returns.
   data-scroll keeps its own distance from the doc: rise 50px, fade-up 30px, scale 0.95 to 1.
   Takes over the [data-reveal] and simple [data-scroll] hooks before wugweb-motion.js (GSAP) and the CSS
   scroll-driven rules in site-shell.css see them, so only one system animates an element.
   Reduced motion: nothing moves and nothing is hidden. */
(function () {
  'use strict';
  var d = document, root = d.documentElement;
  var each = function (sel, fn, ctx) { Array.prototype.forEach.call((ctx || d).querySelectorAll(sel), fn); };
  var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ── 1. Hooks → data-appear ─────────────────────────────────────────── */
  /* wugweb-reveal.js (no scroll-timeline browsers) may already have set its own inline start state: drop it. */
  var clean = function (el) { el.style.removeProperty('opacity'); el.style.removeProperty('translate'); el.style.removeProperty('transition'); };
  var KIND = { 'fade-up': 'fade-up', 'rise': 'rise', 'scale': 'scale', '': 'fade-up', 'banner': 'fade-up' };
  each('[data-scroll]', function (el) {
    var k = el.getAttribute('data-scroll') || '';
    if (!(k in KIND)) { return; } // bento, cardstack, processmap, parallax stay with GSAP / CSS
    el.removeAttribute('data-scroll'); clean(el);
    el.setAttribute('data-appear', KIND[k]);
    if (k === 'banner') { el.setAttribute('data-appear-banner', ''); }
  });
  each('[data-reveal]', function (el) {
    var delay = el.getAttribute('data-reveal-delay');
    el.removeAttribute('data-reveal'); el.removeAttribute('data-reveal-delay'); clean(el);
    if (el.closest('[data-appear-static]') || el.hasAttribute('data-appear-static')) { return; }
    el.setAttribute('data-appear', 'text');
    if (delay) { el.setAttribute('data-appear-wait', delay); }
  });
  /* Cards: an item of a list or grid that holds three or more entrances. */
  var lists = [];
  each('[data-appear="text"]', function (el) {
    var p = el.parentElement;
    if (!p || lists.indexOf(p) >= 0) { return; }
    var kids = Array.prototype.filter.call(p.children, function (c) { return c.getAttribute('data-appear') === 'text'; });
    if (kids.length >= 3 && /^(UL|OL)$/.test(p.tagName)) { lists.push(p); kids.forEach(function (c) { c.setAttribute('data-appear', 'card'); }); }
  });

  if (reduced) { each('[data-appear]', function (el) { el.classList.add('is-in'); }); clearTimeout(window.__revealWatchdog); return; }
  root.classList.add('js-appear');

  /* Column of each card: left-to-right cascade, 0.1s a column (motion.md data-reveal-delay). */
  var stagger = function () {
    lists.forEach(function (p) {
      var kids = Array.prototype.filter.call(p.children, function (c) { return c.getAttribute('data-appear') === 'card'; });
      var xs = []; kids.forEach(function (c) { var x = Math.round(c.offsetLeft); if (xs.indexOf(x) < 0) { xs.push(x); } });
      xs.sort(function (a, b) { return a - b; });
            kids.forEach(function (c) {
        var col = xs.indexOf(Math.round(c.offsetLeft));
        c.style.setProperty('--appear-wait', (Math.min(col, 5) * 0.1).toFixed(2) + 's');
      });
    });
  };

  each('[data-appear-wait]', function (el) { el.style.setProperty('--appear-wait', (parseFloat(el.getAttribute('data-appear-wait')) || 0) + 's'); });

  /* ── 2. In when seen, out when gone ─────────────────────────────────── */
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (list) {
      list.forEach(function (e) { e.target.classList.toggle('is-in', e.isIntersecting); });
    }, { rootMargin: '0px 0px -12% 0px', threshold: 0 });
    each('[data-appear]', function (el) { io.observe(el); });
  } else {
    each('[data-appear]', function (el) { el.classList.add('is-in'); });
  }
  var ready = function () { stagger(); clearTimeout(window.__revealWatchdog); };
  if (d.readyState === 'loading') { d.addEventListener('DOMContentLoaded', ready); } else { ready(); }
  window.addEventListener('load', stagger);

})();
