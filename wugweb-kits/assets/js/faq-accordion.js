/* Native FAQ Accordion motion. Core owns state, keyboard behaviour and single-open (autoclose). */
(() => {
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const running = new WeakMap();

  const clearPanel = (panel) => {
    panel.style.height = '';
    panel.style.paddingBottom = '';
    panel.style.opacity = '';
  };

  const stop = (panel) => {
    const animation = running.get(panel);
    if (animation) animation.cancel();
    running.delete(panel);
    clearPanel(panel);
  };

  const animate = (item, panel, frames, closing = false) => {
    stop(panel);
    const styles = getComputedStyle(item);
    const token = styles.getPropertyValue('--duration-normal').trim();
    const duration = token.endsWith('ms') ? parseFloat(token) : token.endsWith('s') ? parseFloat(token) * 1000 : 240;
    const easing = styles.getPropertyValue('--easing-smooth').trim() || 'ease';
    const animation = panel.animate(frames, { duration, easing, fill: 'forwards' });
    running.set(panel, animation);
    animation.onfinish = () => {
      running.delete(panel);
      animation.cancel();
      clearPanel(panel);
      if (closing && !item.classList.contains('is-open')) panel.setAttribute('hidden', 'until-found');
    };
    animation.oncancel = () => {
      if (running.get(panel) === animation) {
        running.delete(panel);
        clearPanel(panel);
      }
    };
  };

  document.querySelectorAll('.wugweb-faq').forEach((accordion) => {
    accordion.addEventListener('click', (event) => {
      if (reducedMotion.matches || !(event.target instanceof Element)) return;
      const toggle = event.target.closest('.wp-block-accordion-heading__toggle');
      if (!toggle || !accordion.contains(toggle)) return;

      const items = [...accordion.querySelectorAll('.wp-block-accordion-item')];
      const before = new Map(items.map((item) => {
        const panel = item.querySelector('.wp-block-accordion-panel');
        return [item, {
          open: item.classList.contains('is-open'),
          height: panel.getBoundingClientRect().height,
          paddingBottom: parseFloat(getComputedStyle(panel).paddingBottom) || 0,
        }];
      }));

      requestAnimationFrame(() => {
        items.forEach((item) => {
          const panel = item.querySelector('.wp-block-accordion-panel');
          const prior = before.get(item);
          const isOpen = item.classList.contains('is-open');
          const offset = parseFloat(getComputedStyle(item).getPropertyValue('--gap-1')) || 4;
          if (isOpen && !prior.open) {
            stop(panel);
            const height = panel.getBoundingClientRect().height;
            const paddingBottom = parseFloat(getComputedStyle(panel).paddingBottom) || 0;
            animate(item, panel, [
              { height: '0px', paddingBottom: '0px', opacity: 0, transform: `translateY(-${offset}px)` },
              { height: `${height}px`, paddingBottom: `${paddingBottom}px`, opacity: 1, transform: 'translateY(0)' },
            ]);
          } else if (!isOpen && prior.open) {
            stop(panel);
            panel.removeAttribute('hidden');
            panel.style.height = `${prior.height}px`;
            panel.style.paddingBottom = `${prior.paddingBottom}px`;
            animate(item, panel, [
              { height: `${prior.height}px`, paddingBottom: `${prior.paddingBottom}px`, opacity: 1, transform: 'translateY(0)' },
              { height: '0px', paddingBottom: '0px', opacity: 0, transform: `translateY(-${offset}px)` },
            ], true);
          }
        });
      });
    }, true);
  });
})();
