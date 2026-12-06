/* Announcement bar, mobile variant: moved to <body> (so no sticky header ancestor traps position:fixed),
   fixed to the bottom, shown once the reader scrolls past SHOW_AFTER px. When the sticky CTA bar is also
   showing (posts), the bar sits on top of it instead of underneath. */
(function () {
  var bar = document.querySelector('.wugweb-announcement');
  if (!bar) return;
  var SHOW_AFTER = 400;
  document.body.appendChild(bar);
  var sticky = document.querySelector('.wugweb-sticky-bar');
  function tick() {
    if (bar.hidden) return;
    var below = 0;
    if (sticky && sticky.classList.contains('is-visible') && getComputedStyle(sticky).display !== 'none') below = sticky.offsetHeight;
    bar.style.setProperty('--ann-bottom', below + 'px');
    bar.classList.toggle('is-shown', window.scrollY > SHOW_AFTER);
  }
  var close = bar.querySelector('.ann-close');
  if (close) close.addEventListener('click', function () {
    bar.classList.remove('is-shown');
    bar.hidden = true;
    try { localStorage.setItem(bar.getAttribute('data-key'), '1'); } catch (e) {}
  });
  window.addEventListener('scroll', tick, { passive: true });
  window.addEventListener('resize', tick, { passive: true });
  if (sticky && window.MutationObserver) new MutationObserver(tick).observe(sticky, { attributes: true, attributeFilter: ['class', 'hidden'] });
  tick();
})();
