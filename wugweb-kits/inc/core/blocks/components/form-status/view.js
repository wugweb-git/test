/* Move focus to the result so screen readers announce it and keyboard users start there. */
(function () { var c = document.querySelector('[data-form-status]'); if (c) c.focus({ preventScroll: false }); })();
/* Lead event: push wugweb_lead once (GTM sends it to GA4 as generate_lead), only after a real send from the contact form (flag set there), never on a reload or a bot redirect. */
(function () {
  var raw = null;
  try { raw = sessionStorage.getItem('wugweb_lead_pending'); sessionStorage.removeItem('wugweb_lead_pending'); } catch (e) { return; }
  if (!raw || !document.querySelector('.form-status.is-success')) return;
  var d = {}; try { d = JSON.parse(raw) || {}; } catch (e) {}
  window.dataLayer = window.dataLayer || [];
  window.dataLayer.push({ event: 'wugweb_lead', form_name: 'contact', lead_interests: d.interests || '', lead_budget: d.budget || '', lead_timeline: d.timeline || '' });
})();
