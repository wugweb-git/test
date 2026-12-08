/* Case study layout "framer": media scale with the scroll (owner, 8 Dec 2026, reference kyrik.studio case pages,
   measured there: a large image grows to full size as it reaches the middle of the screen and eases back a little
   as it leaves, scrubbed by GSAP ScrollTrigger). GSAP drives the custom property --fr-scale, which CSS applies
   as the scale property; the entrance rise from wugweb-appear.js is the translate property and transform stays untouched.
   Reduced motion: gsap.matchMedia adds nothing, so nothing moves. */
(function () {
  'use strict';
  var g = window.gsap, ST = window.ScrollTrigger;
  if (!g || !ST || !g.matchMedia) { return; }
  g.registerPlugin(ST);
  g.matchMedia().add('(prefers-reduced-motion: no-preference)', function () {
    g.utils.toArray('.wugweb-cs-framer .case-chapter > .case-figure, .wugweb-cs-framer .case-chapter > .case-video, .wugweb-cs-framer .case-pair, .wugweb-cs-framer .fr-mosaic').forEach(function (el) {
      g.timeline({ scrollTrigger: { trigger: el, start: 'top bottom', end: 'bottom top', scrub: true } })
        .fromTo(el, { '--fr-scale': 0.86 }, { '--fr-scale': 1, ease: 'none', duration: 0.5 })
        .to(el, { '--fr-scale': 0.94, ease: 'none', duration: 0.5 });
    });
  });
})();
