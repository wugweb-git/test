if (window.gsap && window.Draggable) { /* draggable-tags.ts (wugweb-motion.js) owns the field */ } else {
document.querySelectorAll('[data-tag-field]').forEach(function (field) {
  var tags = field.querySelectorAll('[data-tag]');
  tags.forEach(function (tag) {
    var face = tag.querySelector('.tag-face'), vid = tag.querySelector('video');
    face.addEventListener('click', function () {
      var open = !tag.classList.contains('is-open');
      tags.forEach(function (t) { t.classList.remove('is-open'); t.querySelector('.tag-face').setAttribute('aria-expanded', 'false'); });
      tag.classList.toggle('is-open', open); face.setAttribute('aria-expanded', String(open));
      if (vid) { if (open) { if (!vid.src) vid.src = vid.dataset.src; vid.play().catch(function () {}); } else vid.pause(); }
    });
  });
});
}

/* Open cards stay whole (service-tag-field.md, section 7 guardrails). The field clips (it is the drag
   boundary), and the load-time clamp only knows the closed pill, so an open card was cut off below the field
   and, on phones, at the sides. While a card opens: keep it inside the field, grow the field when the card is
   taller than it, and on phones stand a tilted card upright so it fits the width. Closing puts all of it back. */
(function () {
  if (!window.ResizeObserver) return;
  var pad = 8;
  document.querySelectorAll('[data-tag-field]').forEach(function (field) {
    var tags = Array.prototype.slice.call(field.querySelectorAll('[data-tag]'));
    var phone = window.matchMedia('(max-width: 639.98px)');
    function fit(tag) {
      var open = tag.classList.contains('is-open');
      if (open && tag.dataset.restLeft == null) {
        tag.dataset.restLeft = tag.style.left; tag.dataset.restTop = tag.style.top;
        if (phone.matches && window.gsap) { tag.dataset.restRot = String(window.gsap.getProperty(tag, 'rotation') || 0); window.gsap.to(tag, { rotation: 0, duration: 0.3, ease: 'power2.out' }); }
      }
      if (!open) {
        if (tag.dataset.restLeft != null) {
          tag.style.left = tag.dataset.restLeft; tag.style.top = tag.dataset.restTop;
          if (tag.dataset.restRot != null && window.gsap) window.gsap.to(tag, { rotation: Number(tag.dataset.restRot), duration: 0.3, ease: 'power2.out' });
          delete tag.dataset.restLeft; delete tag.dataset.restTop; delete tag.dataset.restRot;
        }
        if (!tags.some(function (t) { return t.classList.contains('is-open'); })) field.style.removeProperty('min-height');
        return;
      }
      var b = tag.getBoundingClientRect(); /* the tilted box, not the unrotated height */
      var need = Math.ceil(b.height) + 2 * pad;
      if (need > field.clientHeight) field.style.minHeight = need + 'px';
      var f = field.getBoundingClientRect(), dx = 0, dy = 0;
      if (b.right > f.right - pad) dx = f.right - pad - b.right;
      if (b.left + dx < f.left + pad) dx = f.left + pad - b.left;
      if (b.bottom > f.bottom - pad) dy = f.bottom - pad - b.bottom;
      if (b.top + dy < f.top + pad) dy = f.top + pad - b.top;
      if (dx || dy) { tag.style.left = (tag.offsetLeft + dx) + 'px'; tag.style.top = (tag.offsetTop + dy) + 'px'; }
    }
    var ro = new ResizeObserver(function (entries) { entries.forEach(function (e) { fit(e.target); }); });
    tags.forEach(function (t) { ro.observe(t); });
  });
})();
