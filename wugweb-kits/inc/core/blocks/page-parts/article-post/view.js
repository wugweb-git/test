(function () {
  var bar = document.getElementById('reading-progress');
  if (!bar) return;
  function update() {
    var h = document.documentElement.scrollHeight - window.innerHeight;
    if (h > 0) bar.style.width = Math.min(100, Math.max(0, (window.scrollY / h) * 100)) + '%';
  }
  window.addEventListener('scroll', update, { passive: true });
  update();
})();

/* Share button: handled by the Article Share & Newsletter block's own script. */

(function () {
  // Copy link button in the rail.
  document.querySelectorAll('[data-copy-link]').forEach(function (b) {
    b.addEventListener('click', function () {
      if (!navigator.clipboard) return;
      navigator.clipboard.writeText(b.getAttribute('data-copy-link') || '').then(function () {
        b.classList.add('is-copied'); b.setAttribute('aria-label', 'Link copied');
        setTimeout(function () { b.classList.remove('is-copied'); b.setAttribute('aria-label', 'Copy link'); }, 1500);
      }).catch(function () {});
    });
  });
  // Contents: collapsed on small screens, open on desktop; highlight the section in view.
  var det = document.querySelector('.toc-details');
  if (det) {
    var mq = window.matchMedia('(min-width: 1200px)');
    var sync = function () { det.open = mq.matches; };
    sync(); (mq.addEventListener ? mq.addEventListener('change', sync) : mq.addListener(sync));
    var links = [].slice.call(det.querySelectorAll('a[href^="#"]'));
    var map = links.map(function (a) { return [a, document.getElementById(a.getAttribute('href').slice(1))]; }).filter(function (p) { return p[1]; });
    var mark = function () {
      var cur = null;
      map.forEach(function (p) { if (p[1].getBoundingClientRect().top <= 140) cur = p[0]; });
      links.forEach(function (a) { a.classList.toggle('is-active', a === cur); if (a === cur) a.setAttribute('aria-current', 'location'); else a.removeAttribute('aria-current'); });
      // The list is clipped in the sidebar: keep the active item in view inside it, without moving the page.
      var ol = det.querySelector('ol');
      if (cur && ol && ol.scrollHeight > ol.clientHeight && cur !== last) {
        var li = cur.parentElement, top = li.getBoundingClientRect().top - ol.getBoundingClientRect().top + ol.scrollTop, pad = 24;
        if (top < ol.scrollTop + pad || top + li.offsetHeight > ol.scrollTop + ol.clientHeight - pad) {
          ol.scrollTo({ top: Math.max(0, top - pad), behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
        }
      }
      last = cur;
    };
    var last = null;
    window.addEventListener('scroll', mark, { passive: true }); mark();
  }
})();

(function () {
  // Code blocks: wrap each pre and add a Copy button; the pre is keyboard-scrollable.
  document.querySelectorAll('.article-body pre').forEach(function (pre) {
    if (pre.parentElement && pre.parentElement.classList.contains('code-wrap')) return;
    pre.tabIndex = 0;
    var w = document.createElement('div'); w.className = 'code-wrap';
    pre.parentNode.insertBefore(w, pre); w.appendChild(pre);
    var b = document.createElement('button'); b.type = 'button'; b.className = 'code-copy'; b.textContent = 'Copy'; b.setAttribute('aria-label', 'Copy code');
    b.addEventListener('click', function () {
      if (!navigator.clipboard) return;
      navigator.clipboard.writeText(pre.innerText).then(function () {
        b.textContent = 'Copied'; b.setAttribute('aria-label', 'Code copied');
        setTimeout(function () { b.textContent = 'Copy'; b.setAttribute('aria-label', 'Copy code'); }, 1500);
      }).catch(function () {});
    });
    w.appendChild(b);
  });
})();

(function () {
  // Rail taller than the screen: stick it by its foot (top = screen height - rail height), so its lower cards
  // (newsletter, promo) stay reachable; a rail that fits keeps the usual top under the header (style.css).
  var rail = document.querySelector('.wugweb-article-post .post-rail');
  if (!rail || !window.matchMedia) return;
  var mq = window.matchMedia('(min-width: 1200px)');
  var fit = function () {
    rail.style.removeProperty('--rail-top');
    if (!mq.matches) return;
    var gap = 24, top = parseFloat(getComputedStyle(rail).top) || 0, h = rail.offsetHeight;
    if (top + h + gap > window.innerHeight) rail.style.setProperty('--rail-top', Math.round(window.innerHeight - h - gap) + 'px');
  };
  var t; var later = function () { clearTimeout(t); t = setTimeout(fit, 150); };
  fit(); window.addEventListener('load', fit); window.addEventListener('resize', later);
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(fit);
})();
