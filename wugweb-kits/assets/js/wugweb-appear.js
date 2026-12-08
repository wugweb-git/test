/* Entrances as on wugweb.com (measured there, 8 Dec 2026, at 1440 and 390 wide).
   Every section plays its entrance once, timed rather than scrubbed, and has no exit: what has come in stays.
   - Section headings: word by word, each from blur 10px, 10px down and transparent, 50ms apart, 0.58s each.
   - Text and buttons under a heading: 40px rise and fade, 0.4s. Cards: 70px rise, 0.48s, alternate columns 0.1s later.
   - Larger blocks: 80px rise, 0.6s. Closing yellow banner: 150px rise, 0.55s.
   - Trusted by wall: pinned while tiles grow from half size, fade in and close on the centre, tied to scroll
     (desktop: over 1000px from when the band top is 28% down the screen; phones: the whole wall, over 900px).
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
  var KIND = { 'fade-up': 'block', 'rise': 'block', 'scale': 'block', '': 'block', 'banner': 'banner' };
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
    el.setAttribute('data-appear', /^H[1-3]$/.test(el.tagName) ? 'words' : 'text');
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

  /* Column of each card: alternate columns (sectors grid, as on wugweb.com) or left-to-right cascade (other grids). */
  var stagger = function () {
    lists.forEach(function (p) {
      var kids = Array.prototype.filter.call(p.children, function (c) { return c.getAttribute('data-appear') === 'card'; });
      var xs = []; kids.forEach(function (c) { var x = Math.round(c.offsetLeft); if (xs.indexOf(x) < 0) { xs.push(x); } });
      xs.sort(function (a, b) { return a - b; });
      var alt = p.classList.contains('sectors-grid');
      kids.forEach(function (c) {
        var col = xs.indexOf(Math.round(c.offsetLeft));
        c.style.setProperty('--appear-wait', ((alt ? col % 2 : Math.min(col, 5)) * 0.1).toFixed(2) + 's');
      });
    });
  };

  /* Headings: one span per word, so each word can come in on its own. Text nodes only; markup inside stays. */
  var split = function (h) {
    var n = 0, walk = function (node) {
      Array.prototype.slice.call(node.childNodes).forEach(function (c) {
        if (c.nodeType === 3) {
          var parts = c.textContent.split(/(\s+)/), frag = d.createDocumentFragment();
          parts.forEach(function (w) {
            if (!w) { return; }
            if (/^\s+$/.test(w)) { frag.appendChild(d.createTextNode(w)); return; }
            var s = d.createElement('span'); s.className = 'appear-word'; s.style.setProperty('--i', n++); s.textContent = w; frag.appendChild(s);
          });
          c.parentNode.replaceChild(frag, c);
        } else if (c.nodeType === 1 && !/^(SVG|IMG|BR)$/i.test(c.tagName)) { walk(c); }
      });
    };
    walk(h);
  };
  each('[data-appear="words"]', split);
  each('[data-appear-wait]', function (el) { el.style.setProperty('--appear-wait', (parseFloat(el.getAttribute('data-appear-wait')) || 0) + 's'); });

  /* ── 2. Play once when seen ─────────────────────────────────────────── */
  var show = function (el) { el.classList.add('is-in'); };
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (list) {
      list.forEach(function (e) {
        if (e.isIntersecting || e.boundingClientRect.bottom < 0) { show(e.target); io.unobserve(e.target); }
      });
    }, { rootMargin: '0px 0px -4% 0px', threshold: 0 });
    each('[data-appear]', function (el) { io.observe(el); });
  } else {
    each('[data-appear]', show);
  }
  var ready = function () { stagger(); clearTimeout(window.__revealWatchdog); };
  if (d.readyState === 'loading') { d.addEventListener('DOMContentLoaded', ready); } else { ready(); }
  window.addEventListener('load', stagger);

  /* ── 3. Trusted by wall ─────────────────────────────────────────────── */
  each('[data-logowall]', function (grid) {
    var stage = grid.closest('[data-logowall-stage]'), band = stage && stage.parentElement;
    if (!band) { return; }
    var tiles = Array.prototype.filter.call(grid.children, function (c) { return !c.classList.contains('logo-grid-title'); });
    var phone = false, off = [], ticking = false;
    band.classList.add('is-pinned');
    var layout = function () {
      phone = window.innerWidth < 640;
      tiles.forEach(function (t) { t.style.transform = ''; t.style.opacity = ''; });
      stage.style.transform = ''; stage.style.opacity = '';
      band.style.height = (stage.offsetHeight + (phone ? 900 : 800)) + 'px';
      var gx = grid.offsetWidth / 2, gy = grid.offsetHeight / 2;
      off = tiles.map(function (t) { return [t.offsetLeft + t.offsetWidth / 2 - gx, t.offsetTop + t.offsetHeight / 2 - gy]; });
      stage.style.transformOrigin = '50% ' + Math.round(Math.min(stage.offsetHeight, window.innerHeight) / 2) + 'px';
      update();
    };
    var update = function () {
      ticking = false;
      var r = band.getBoundingClientRect(), vh = window.innerHeight;
      if (r.bottom < -vh || r.top > vh * 2) { return; }
      var p = phone ? -r.top / 900 : (vh * 0.28 - r.top) / 1000;
      p = p < 0 ? 0 : p > 1 ? 1 : p;
      var s = 0.5 + 0.5 * p, q = 1 - p;
      if (phone) {
        stage.style.transform = 'scale(' + s.toFixed(4) + ')'; stage.style.opacity = p.toFixed(3);
      } else {
        tiles.forEach(function (t, i) {
          t.style.transform = 'translate(' + (-off[i][0] * 0.49 * q).toFixed(1) + 'px,' + (-off[i][1] * 0.38 * q).toFixed(1) + 'px) scale(' + s.toFixed(4) + ')';
          t.style.opacity = p.toFixed(3);
        });
      }
    };
    var onScroll = function () { if (!ticking) { ticking = true; requestAnimationFrame(update); } };
    var t; var onResize = function () { clearTimeout(t); t = setTimeout(layout, 150); };
    layout();
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onResize);
    window.addEventListener('load', layout);
    if (d.fonts && d.fonts.ready) { d.fonts.ready.then(layout); }
  });
})();
