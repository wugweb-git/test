(function () {
  var bar = document.querySelector('.wugweb-announcement');
  if (!bar) return;
  var sh = document.querySelector('.site-header');
  var header = sh ? sh.parentElement : null; // the header template part, which holds the bar too
  // The bar scrolls away and only the nav stays pinned: --ann-h lifts the
  // sticky header by the bar's height (site-shell.css), and --header-height
  // (sticky rails, anchors) is the nav alone.
  var root = document.documentElement.style;
  function sync() {
    if (!header || !sh || bar.hidden) return;
    root.setProperty('--ann-h', Math.round(bar.getBoundingClientRect().height) + 'px');
    root.setProperty('--header-height', Math.round(sh.getBoundingClientRect().height) + 'px');
  }
  var close = bar.querySelector('.ann-close');
  if (close) close.addEventListener('click', function () {
    bar.hidden = true;
    try { localStorage.setItem(bar.getAttribute('data-key'), '1'); } catch (e) {}
    root.removeProperty('--ann-h');
    root.removeProperty('--header-height');
  });
  window.addEventListener('resize', sync, { passive: true });
  sync();
})();
