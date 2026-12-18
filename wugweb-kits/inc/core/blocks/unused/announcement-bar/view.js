/* Announcement bar. Desktop (1200px and up): stays in its slot in the content.
   Below 1200px: moved to <body> and fixed to the bottom; shown while the reader is in the bar's part of the page:
   from when its slot reaches the bottom of the screen until the section holding it (the slot's parent) has
   scrolled out above. Sits on top of the sticky CTA bar when that is showing. */
(function () {
  var slots = Array.prototype.slice.call(document.querySelectorAll('.wugweb-announcement-slot'));
  if (!slots.length) return;
  var mq = window.matchMedia('(min-width: 1200px)');
  var sticky = document.querySelector('.wugweb-sticky-bar');
  var items = slots.map(function (slot) { return { slot: slot, bar: slot.querySelector('.wugweb-announcement'), section: slot.parentElement }; })
    .filter(function (it) { return it.bar; });

  function place() {
    items.forEach(function (it) {
      if (mq.matches) {
        if (it.bar.parentElement !== it.slot) it.slot.appendChild(it.bar);
        it.bar.classList.remove('is-floating', 'is-shown');
      } else {
        if (it.bar.parentElement !== document.body) document.body.appendChild(it.bar);
        it.bar.classList.add('is-floating');
      }
    });
    tick();
  }
  function tick() {
    if (mq.matches) return;
    var below = 0;
    if (sticky && sticky.classList.contains('is-visible') && getComputedStyle(sticky).display !== 'none') below = sticky.offsetHeight;
    var vh = window.innerHeight, active = null;
    items.forEach(function (it) {
      if (it.slot.hidden || it.bar.hidden) return;
      var reached = it.slot.getBoundingClientRect().top <= vh;
      var inside = it.section.getBoundingClientRect().bottom > 0;
      if (reached && inside) active = it; // the last one reached wins
    });
    items.forEach(function (it) {
      it.bar.style.setProperty('--ann-bottom', below + 'px');
      it.bar.classList.toggle('is-shown', it === active);
    });
  }
  items.forEach(function (it) {
    var close = it.bar.querySelector('.ann-close');
    if (close) close.addEventListener('click', function () {
      it.bar.classList.remove('is-shown');
      it.bar.hidden = true; it.slot.hidden = true;
      try { localStorage.setItem(it.bar.getAttribute('data-key'), '1'); } catch (e) {}
    });
  });
  window.addEventListener('scroll', tick, { passive: true });
  window.addEventListener('resize', tick, { passive: true });
  if (mq.addEventListener) mq.addEventListener('change', place); else if (mq.addListener) mq.addListener(place);
  if (sticky && window.MutationObserver) new MutationObserver(tick).observe(sticky, { attributes: true, attributeFilter: ['class', 'hidden'] });
  place();
})();
