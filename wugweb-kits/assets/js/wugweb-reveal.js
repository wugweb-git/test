/* Reveal fallback with no GSAP: only for browsers without CSS scroll-driven animations, on pages that did not load GSAP.
   Supported browsers are handled entirely by CSS (site-shell.css); GSAP pages by wugweb-motion.js. */
(function () {
  'use strict';
  /* Core-block service sections can't carry data-* attributes, so give them the same hooks the old PHP markup had
     (data-reveal on each piece, data-scroll="rise" on the stats row). Runs before wugweb-motion.js (GSAP), which waits for DOMContentLoaded. */
  var each = function (sel, fn) { Array.prototype.forEach.call(document.querySelectorAll(sel), fn); };
  each('.is-style-hero-service > :not(.hero-sub), .is-style-service-body > .wp-block-group, .service-stat, .is-style-service-tools h2, .service-tools-cat', function (el) {
    if (!el.hasAttribute('data-reveal')) { el.setAttribute('data-reveal', ''); }
  });
  each('.is-style-service-stats', function (el) {
    if (!el.hasAttribute('data-scroll')) { el.setAttribute('data-scroll', 'rise'); }
  });
  /* Stat cards come in one after another (GSAP reads data-reveal-delay; CSS staggers by animation-range). */
  each('.service-stats-grid', function (grid) {
    Array.prototype.forEach.call(grid.querySelectorAll(':scope > .service-stat'), function (el, i) {
      if (!el.hasAttribute('data-reveal-delay')) { el.setAttribute('data-reveal-delay', String(i * 0.12)); }
    });
  });
  /* Hero line under the title: words rise one by one (wugweb-motion.js [data-headline]). */
  var sub = document.querySelector('.is-style-hero-service > .hero-sub');
  if (sub && !document.querySelector('[data-headline]')) { sub.setAttribute('data-headline', ''); }
  /* No GSAP on this page (no block asked for it): nothing will split the line into words, so show it as written. */
  if (sub && !window.gsap) { sub.style.opacity = '1'; }
  /* CTA band: same lift-in and scroll sheen as the site's final CTA banner (data-scroll="banner" + .cta-sheen). */
  each('.is-style-service-cta > .wp-block-group', function (band) {
    if (!band.hasAttribute('data-scroll')) { band.setAttribute('data-scroll', 'banner'); }
    if (!band.querySelector(':scope > .cta-sheen')) {
      var sheen = document.createElement('span');
      sheen.className = 'cta-sheen'; sheen.setAttribute('aria-hidden', 'true');
      band.insertBefore(sheen, band.firstChild);
    }
  });
  /* Stat numbers count up once when seen. Only plain values like 70%, 5, 50ms; ranges, ratios and text stay as written. */
  var still = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!still && 'IntersectionObserver' in window) {
    var counter = new IntersectionObserver(function (list) {
      list.forEach(function (e) {
        var el = e.target, m = el.__count;
        /* Scrolled or jumped past before it was seen: show the real value, never a stray 0. */
        if (!e.isIntersecting && e.boundingClientRect.top < 0) { counter.unobserve(el); el.textContent = m.text; return; }
        if (e.intersectionRatio < 0.6) { return; }
        counter.unobserve(el);
        var start = null, dur = 1200;
        var step = function (t) {
          if (start === null) { start = t; }
          var k = Math.min(1, (t - start) / dur), v = m.n * (1 - Math.pow(1 - k, 3));
          el.textContent = m.pre + v.toFixed(m.dec) + m.post;
          if (k < 1) { requestAnimationFrame(step); } else { el.textContent = m.text; }
        };
        requestAnimationFrame(step);
      });
    }, { threshold: [0, 0.6] });
    each('.service-stat-n, .is-style-counter, .case-stat-value, .stat-num[data-count-to]', function (el) {
      var text = el.textContent.trim(), m = /^(\D*?)(\d+(?:\.\d+)?)(\D*)$/.exec(text);
      if (!m || Number(m[2]) === 0) { return; }
      el.__count = { text: text, pre: m[1], n: Number(m[2]), post: m[3], dec: (m[2].split('.')[1] || '').length };
      el.style.fontVariantNumeric = 'tabular-nums';
      el.textContent = m[1] + (0).toFixed(el.__count.dec) + m[3];
      counter.observe(el);
    });
  }
  clearTimeout(window.__revealWatchdog);
  if (window.gsap) { return; }
  if (window.CSS && CSS.supports && CSS.supports('animation-timeline: view()')) { return; }
  var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var els = Array.prototype.slice.call(document.querySelectorAll('[data-reveal], [data-scroll]'));
  if (reduced || !els.length || !('IntersectionObserver' in window)) { return; }
  var io = new IntersectionObserver(function (list) {
    list.forEach(function (e) {
      if (!e.isIntersecting) { return; }
      e.target.style.opacity = '1'; e.target.style.translate = '0 0'; io.unobserve(e.target);
    });
  }, { rootMargin: '0px 0px -12% 0px' });
  els.forEach(function (el) {
    var r = el.getBoundingClientRect();
    if (r.top < window.innerHeight * 0.88) { el.style.opacity = '1'; return; }
    el.style.opacity = '0'; el.style.translate = '0 24px';
    el.style.transition = 'opacity .6s ease, translate .6s ease';
    io.observe(el);
  });
})();
