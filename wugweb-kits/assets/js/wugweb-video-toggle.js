/* Pause and play control for core Video blocks (inc/core/includes/video.php). Shown only once JS runs. */
(function () {
  var rm = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)');
  function sync(b, v) {
    var paused = v.paused;
    b.setAttribute('aria-pressed', paused ? 'true' : 'false');
    b.setAttribute('aria-label', paused ? 'Play video' : 'Pause video');
    b.classList.toggle('is-paused', paused);
  }
  function init() {
    document.querySelectorAll('.wp-block-video .wugweb-video-toggle').forEach(function (b) {
      var v = b.parentNode.querySelector('video');
      if (!v) { return; }
      b.hidden = false;
      sync(b, v);
      ['play', 'pause'].forEach(function (e) { v.addEventListener(e, function () { sync(b, v); }); });
      b.addEventListener('click', function () {
        if (v.paused) {
          if (!v.getAttribute('src') && v.dataset.src) { v.src = v.dataset.src; }
          v.dataset.userPlay = '1';
          var p = v.play(); if (p && p.catch) { p.catch(function () {}); }
        } else {
          v.pause();
          v.dataset.userPaused = '1';
        }
      });
      // Respect a reader who paused: the lazy loader must not restart it when it scrolls back in.
      v.addEventListener('play', function () {
        if (v.dataset.userPaused === '1' && v.dataset.userPlay !== '1') { v.pause(); }
        if (v.dataset.userPlay === '1') { v.dataset.userPaused = ''; v.dataset.userPlay = ''; }
      });
      if (rm && rm.matches) { v.pause(); }
    });
  }
  if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', init); } else { init(); }
})();
