(function () {
  var bar = document.querySelector('.wugweb-announcement');
  if (!bar) return;
  var sh = document.querySelector('.site-header');
  var header = sh ? sh.parentElement : null; // the header template part, which holds the bar too
  // Keep sticky offsets (rail, anchors) right: --header-height includes the bar while it is visible.
  function sync() {
    if (!header || bar.hidden) return;
    document.documentElement.style.setProperty('--header-height', Math.round(header.getBoundingClientRect().height) + 'px');
  }
  var close = bar.querySelector('.ann-close');
  if (close) close.addEventListener('click', function () {
    bar.hidden = true;
    try { localStorage.setItem(bar.getAttribute('data-key'), '1'); } catch (e) {}
    document.documentElement.style.removeProperty('--header-height');
  });
  window.addEventListener('resize', sync, { passive: true });
  sync();
})();
