/* Contact form: stamps the load time (bot check), checks fields before sending with the server's own rules and wording
   (data-min, data-messages from render.php), sends in the background and shows the result in place: the Form Status
   success or failure panel replaces the form, no page change (owner, 8 Dec 2026). Without JavaScript the form posts
   normally and the server sends the visitor back to Contact, where the same panel shows (cf=sent / cf=failed). */
(function () {
  var f = document.querySelector('[data-contact-form]');
  if (!f) return;
  var ts = f.querySelector('[data-ts]'); if (ts) ts.value = String(Date.now());
  var alertBox = document.querySelector('[data-form-alert]'); if (alertBox) alertBox.focus();
  var MIN = parseInt(f.getAttribute('data-min'), 10) || 20;
  var M = {}; try { M = JSON.parse(f.getAttribute('data-messages') || '{}'); } catch (e) {}
  var card = f.closest('.form-card') || f.parentNode;
  /* Back from a send without JavaScript (cf=sent / cf=failed): the panel is already shown; move focus to it. */
  var shownCard = card.querySelector('[data-cf-result]:not([hidden]) [data-form-result]'); if (shownCard) shownCard.focus();
  var panels = { success: card.querySelector('[data-cf-result="success"]'), error: card.querySelector('[data-cf-result="error"]') };
  var btn = f.querySelector('.submit-btn'), btnLabel = btn ? btn.querySelector('span') : null, btnText = btnLabel ? btnLabel.textContent : '';
  var rules = [
    ['cf-name', 'missing-name', function (v) { return !!v.trim(); }],
    ['cf-email', 'invalid-email', function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()); }],
    ['cf-topic', 'message-too-short', function (v) { return v.trim().length >= MIN; }]
  ];
  /* Any other field marked required in Fluent Forms (company, phone, etc.) also gets a native pre-send check. */
  Array.prototype.forEach.call(f.querySelectorAll('input[required], textarea[required]'), function (el) {
    if (!el.id) return;
    var covered = rules.some(function (r) { return r[0] === el.id; });
    if (!covered) rules.push([el.id, 'required', function (v) { return !!v.trim(); }]);
  });
  var byProblem = { 'missing-name': 'cf-name', 'invalid-email': 'cf-email', 'message-too-short': 'cf-topic' };
  function show(el, msg) {
    var id = 'err-' + el.name, old = document.getElementById(id);
    if (!msg) { if (old) old.remove(); el.removeAttribute('aria-invalid'); el.removeAttribute('aria-describedby'); return; }
    if (old && old.textContent === msg) return; /* unchanged: no new node, nothing re-read */
    if (old) old.remove();
    var p = document.createElement('p'); p.className = 'field-error wb-icon-before wb-i-circle-alert'; p.id = id; p.textContent = msg;
    el.parentNode.appendChild(p); el.setAttribute('aria-invalid', 'true'); el.setAttribute('aria-describedby', id);
  }
  /* Late in, early out (owner, 18 Dec 2026): a field stays quiet while it is first typed in and is checked on blur.
     Once it has shown an error it is re-checked on every input, so the error clears the moment the value is valid. */
  function check(r) { var el = document.getElementById(r[0]); if (!el) return null; var ok = r[2](el.value); if (!ok) el.setAttribute('data-cf-shown', '1'); show(el, ok ? '' : M[r[1]]); return ok ? null : el; }
  rules.forEach(function (r) {
    var el = document.getElementById(r[0]); if (!el) return;
    if (el.getAttribute('aria-invalid') === 'true') el.setAttribute('data-cf-shown', '1'); /* error sent back by the server */
    el.addEventListener('blur', function () { check(r); });
    el.addEventListener('input', function () { if (el.hasAttribute('data-cf-shown')) check(r); });
  });
  /* Scope counter: "{count} of {min} characters" until the minimum, then the met line. The number is not a live region;
     the separate polite region speaks only when the minimum is crossed, once each way. */
  var topic = document.getElementById('cf-topic'), counter = card.querySelector('[data-cf-count]'), live = card.querySelector('[data-cf-count-live]');
  if (topic && counter) {
    var cmin = parseInt(topic.getAttribute('data-min'), 10) || MIN, wasMet = null;
    var countLine = function (n) { return n >= cmin ? (M.countMet || '') : (M.countBelow || '').replace('{count}', n).replace('{min}', cmin); };
    var count = function () {
      var n = topic.value.trim().length, met = n >= cmin;
      counter.textContent = countLine(n);
      counter.classList.toggle('is-met', met);
      if (live && wasMet !== null && met !== wasMet) live.textContent = countLine(n);
      wasMet = met;
    };
    topic.addEventListener('input', count); count();
  }
  function goTo(el) { /* first invalid field: focus it and bring it, with its label, below the sticky header */
    var more = el.closest('details'); if (more && !more.open) more.open = true; /* a field in the closed optional group: open it first */
    var target = el.closest('.field-group') || el, still = matchMedia('(prefers-reduced-motion: reduce)').matches;
    el.focus({ preventScroll: true });
    target.scrollIntoView({ block: 'start', behavior: still ? 'auto' : 'smooth' });
  }
  function busy(on) { f.setAttribute('aria-busy', on ? 'true' : 'false'); if (!btn) return; btn.disabled = on; if (btnLabel) btnLabel.textContent = on ? (M.sending || 'Sending…') : btnText; }
  function result(state) {
    var panel = panels[state]; if (!panel) return false;
    if (state === 'success') { fillSummary(panel); }
    busy(false); f.hidden = true; panel.hidden = false;
    var c = panel.querySelector('[data-form-result]'); if (c) c.focus({ preventScroll: true });
    panel.scrollIntoView({ block: 'center', behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
    return true;
  }
  /* Offline or a stalled connection is not our failure: keep the form and the answers, say what happened, and let the
     visitor send again (installed app included; the service worker never handles this POST). */
  var note = null;
  function notice(msg) {
    if (!note) { note = document.createElement('div'); note.className = 'form-alert'; note.setAttribute('role', 'alert'); note.tabIndex = -1; note.appendChild(document.createElement('p')); f.parentNode.insertBefore(note, f); }
    note.firstChild.textContent = msg; note.hidden = false; note.focus();
  }
  window.addEventListener('online', function () { if (note && !note.hidden) { note.firstChild.textContent = M.online || ''; } });
  /* Receipt summary on the thank-you panel: real values the visitor just entered (label text, not raw option values). */
  function fillSummary(panel) {
    var box = panel.querySelector('[data-cf-summary]'); if (!box) return;
    var chipLabel = function (name) { var x = f.querySelector('input[name="' + name + '"]:checked'); if (!x || !x.parentNode) return ''; var sp = x.parentNode.querySelector('span'); return sp ? sp.textContent.trim() : x.value; };
    var ints = Array.prototype.map.call(f.querySelectorAll('input[name="interests[]"]:checked'), function (x) { var n = x.parentNode ? x.parentNode.querySelector('.pillar-name') : null; return (n ? n.textContent : x.value).trim(); });
    var emailEl = document.getElementById('cf-email');
    var vals = { replyTo: emailEl ? emailEl.value.trim() : '', budget: chipLabel('budget'), timeline: chipLabel('timeline'), interests: ints.join(', ') };
    var any = false;
    Array.prototype.forEach.call(box.querySelectorAll('[data-cf-summary-key]'), function (row) {
      var v = vals[row.getAttribute('data-cf-summary-key')] || '';
      var slot = row.querySelector('.summary-val'); if (slot) slot.textContent = v;
      row.hidden = !v; if (v) any = true;
    });
    box.hidden = !any;
  }
  function lead() {
    /* Lead event: once, after a real send (GTM sends it to GA4 as generate_lead). No personal data: pillars, budget, timeline. */
    var pick = function (n) { var x = f.querySelector('input[name="' + n + '"]:checked'); return x ? x.value : ''; };
    var ints = Array.prototype.map.call(f.querySelectorAll('input[name="interests[]"]:checked'), function (x) { return x.value; }).join(',');
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({ event: 'wugweb_lead', form_name: 'contact', lead_interests: ints, lead_budget: pick('budget'), lead_timeline: pick('timeline') });
  }
  if (panels.error) {
    var retry = panels.error.querySelector('[data-form-retry]');
    if (retry) retry.addEventListener('click', function (e) { e.preventDefault(); panels.error.hidden = true; f.hidden = false; busy(false); f.classList.remove('is-returning'); void f.offsetWidth; f.classList.add('is-returning'); var n = document.getElementById('cf-name'); if (n) n.focus({ preventScroll: true }); });
  }
  f.addEventListener('submit', function (e) {
    var first = null;
    rules.forEach(function (r) { var el = check(r); if (el && !first) first = el; });
    if (first) { e.preventDefault(); goTo(first); return; }
    if (!window.fetch || !window.FormData || !panels.success) return; /* plain post: the server redirects */
    e.preventDefault();
    busy(true);
    if (navigator.onLine === false) { busy(false); notice(M.offline); return; }
    if (note) note.hidden = true;
    var data = new FormData(f); data.append('wg_inline', '1');
    var ctl = window.AbortController ? new AbortController() : null, timer = ctl ? setTimeout(function () { ctl.abort(); }, 25000) : 0;
    fetch(f.getAttribute('action'), { /* not f.action: the hidden input named action shadows it */ method: 'POST', body: data, credentials: 'same-origin', headers: { 'Accept': 'application/json' }, signal: ctl ? ctl.signal : undefined })
      .then(function (res) { clearTimeout(timer); return res.json(); })
      .then(function (j) {
        var s = j && j.state;
        if (s === 'success') { lead(); result('success'); return; }
        if (s === 'invalid') {
          busy(false); var firstBad = null;
          (j.problems || []).forEach(function (p) { var id = byProblem[p] || ('cf-' + p.replace(/^missing-/, '')); var el = document.getElementById(id); if (el) { el.setAttribute('data-cf-shown', '1'); show(el, M[p] || M.required); if (!firstBad) firstBad = el; } });
          if (firstBad) goTo(firstBad);
          return;
        }
        if (s === 'rate') { busy(false); notice(M.rate); return; }
        result('error');
      })
      .catch(function (err) {
        clearTimeout(timer);
        if (navigator.onLine === false) { busy(false); notice(M.offline); return; }
        if (err && (err.name === 'AbortError' || err.name === 'TypeError')) { busy(false); notice(M.timeout); return; } /* no answer: unknown, not our failure */
        result('error');
      });
  });
})();
