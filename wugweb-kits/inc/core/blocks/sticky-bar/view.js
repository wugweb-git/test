(function () {
  var bar = document.querySelector('.wugweb-sticky-bar');
  if (!bar) return;
  var key = bar.getAttribute('data-key');
  try { if (sessionStorage.getItem(key)) { bar.remove(); return; } } catch (e) {}
  var after = parseInt(bar.getAttribute('data-after'), 10) || 0;
  var mq = window.matchMedia('(max-width: 767.98px)');
  var last = window.scrollY, ticking = false, closed = false;
  bar.hidden = false;
  function cookieOpen() { var c = document.getElementById('wugweb-cookie-banner'); return !!(c && !c.hidden); }
  function show(on) { bar.classList.toggle('is-visible', on && !closed && mq.matches && !cookieOpen()); }
  var idle = null;
  function frame() {
    ticking = false;
    var y = window.scrollY, d = y - last;
    if (y < after) { show(false); last = y; return; }
    if (d < -8) { show(true); last = y; }                 // scrolling up: come back
    else if (d > 8) {                                      // scrolling down: go away, return once the reader pauses
      show(false); last = y;
      clearTimeout(idle); idle = setTimeout(function () { if (window.scrollY >= after) show(true); }, 900);
    }
  }
  window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(frame); } }, { passive: true });
  var close = bar.querySelector('.sticky-close');
  if (close) close.addEventListener('click', function () {
    closed = true; bar.classList.remove('is-visible');
    try { sessionStorage.setItem(key, '1'); } catch (e) {}
    setTimeout(function () { bar.remove(); }, 400);
  });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && bar.classList.contains('is-visible') && bar.contains(document.activeElement)) { close && close.click(); } });
})();
