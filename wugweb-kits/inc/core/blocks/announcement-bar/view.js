/* Announcement strip: fixed to the bottom, shown once the reader scrolls past SHOW_AFTER px.
   Moved to <body> so no sticky or filtered header ancestor can trap the fixed position. */
(function () {
  var bar = document.querySelector('.wugweb-announcement.is-strip');
  if (!bar) return;
  var SHOW_AFTER = 400;
  document.body.appendChild(bar);
  function tick() {
    if (bar.hidden) return;
    bar.classList.toggle('is-shown', window.scrollY > SHOW_AFTER);
  }
  var close = bar.querySelector('.ann-close');
  if (close) close.addEventListener('click', function () {
    bar.classList.remove('is-shown');
    bar.hidden = true;
    try { localStorage.setItem(bar.getAttribute('data-key'), '1'); } catch (e) {}
  });
  window.addEventListener('scroll', tick, { passive: true });
  tick();
})();
/* Inline announcements: dismiss only hides that one line. */
document.querySelectorAll('.wugweb-announcement.is-inline .ann-close').forEach(function (b) {
  b.addEventListener('click', function () {
    var bar = b.closest('.wugweb-announcement');
    bar.hidden = true;
    try { localStorage.setItem(bar.getAttribute('data-key'), '1'); } catch (e) {}
  });
});
