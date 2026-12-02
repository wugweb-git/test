(function () {
  // Filter chips + search for the case study list. ?topic=<pillar> and ?q=<text> are kept in the URL so a filtered view can be linked.
  var root = document.getElementById('work-grid-section'); if (!root) return;
  var chips = [].slice.call(root.querySelectorAll('.work-filters .filter-chip'));
  var items = [].slice.call(root.querySelectorAll('.work-grid > li'));
  var input = document.getElementById('work-search'), status = document.getElementById('work-status'), empty = document.getElementById('work-empty'), clear = document.getElementById('work-clear');
  var current = 'All';
  function apply() {
    var q = (input && input.value || '').trim().toLowerCase(), shown = 0;
    chips.forEach(function (c) { var on = c.dataset.category === current; c.classList.toggle('active', on); c.setAttribute('aria-pressed', String(on)); });
    items.forEach(function (li) {
      var ok = (current === 'All' || (li.dataset.categories || '').indexOf(current) > -1) && (!q || li.textContent.toLowerCase().indexOf(q) > -1);
      li.classList.toggle('hidden', !ok); if (ok) shown++;
    });
    var filtered = current !== 'All' || !!q;
    if (status) status.textContent = filtered ? shown + (shown === 1 ? ' case study found' : ' case studies found') : '';
    if (empty) empty.hidden = !(filtered && shown === 0);
    var url = new URL(location.href);
    if (current !== 'All') url.searchParams.set('topic', current.toLowerCase()); else url.searchParams.delete('topic');
    if (q) url.searchParams.set('q', q); else url.searchParams.delete('q');
    history.replaceState(null, '', url);
  }
  chips.forEach(function (chip) { chip.addEventListener('click', function () { current = chip.dataset.category || 'All'; apply(); }); });
  if (input) {
    input.addEventListener('input', apply);
    input.addEventListener('keydown', function (e) { if (e.key === 'Escape' && input.value) { input.value = ''; apply(); } });
  }
  if (clear) clear.addEventListener('click', function () { if (input) input.value = ''; current = 'All'; apply(); if (input) input.focus(); });
  var params = new URLSearchParams(location.search), t = (params.get('topic') || '').toLowerCase(), q0 = params.get('q');
  var match = chips.filter(function (c) { return (c.dataset.category || '').toLowerCase() === t; })[0];
  if (match) current = match.dataset.category;
  if (input && q0) input.value = q0;
  apply();
})();
