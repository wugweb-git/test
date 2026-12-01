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
  function frame() {
    ticking = false;
    var y = window.scrollY, d = y - last;
    var nearEnd = window.innerHeight + y >= document.documentElement.scrollHeight - 40;
    if (y < after) show(false);
    else if (d > 8) show(nearEnd);   // scrolling down: tuck away (back at the end of the page)
    else if (d < -8) show(true);     // scrolling up: return
    if (Math.abs(d) > 8) last = y;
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
