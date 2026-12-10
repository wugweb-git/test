/* Landing UI behaviour (theme 0.9.272). Works on core-block markup styled by the landing block styles
   (styles/landing/*.json). Tabs and fold-outs are core Tabs and core Accordion, so nothing here drives them.
   Filter pills and request pop-up (.is-style-filter-grid), request queue (.is-style-window.is-queue),
   pipeline (.is-style-window.is-pipeline), subscription controls preview (.is-style-window.is-controls),
   chip strip (.is-style-marquee), timeline (.is-style-timeline).
   Without the script every part still reads, and each request card links to the contact page.
   Nothing moves on its own when the visitor asks for reduced motion. */
(function () {
	'use strict';
	var still = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	function each(sel, fn) { Array.prototype.forEach.call(document.querySelectorAll(sel), fn); }
	function text(el) { return (el && el.textContent || '').replace(/\s+/g, ' ').trim(); }
	function live(parent) { var p = document.createElement('p'); p.className = 'lp-live'; p.setAttribute('aria-live', 'polite'); parent.appendChild(p); return p; }
	function when(el, fn) {
		if (!('IntersectionObserver' in window)) { fn(); return; }
		var io = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { io.disconnect(); fn(); } }); }, { threshold: 0.35 });
		io.observe(el);
	}
	function visible(el, fn) {
		if (!('IntersectionObserver' in window)) { fn(true); return; }
		new IntersectionObserver(function (es) { es.forEach(function (e) { fn(e.isIntersecting); }); }, { threshold: 0.1 }).observe(el);
	}
	/* A core Button used as a control on the page: no navigation, keyboard like a button. */
	function asButton(link, fn) {
		link.setAttribute('role', 'button');
		link.removeAttribute('href'); link.tabIndex = 0;
		link.addEventListener('click', function (e) { e.preventDefault(); if (link.getAttribute('aria-disabled') !== 'true') fn(); });
		link.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); if (link.getAttribute('aria-disabled') !== 'true') fn(); } });
	}

	/* Filter pills: cards carry cat-<name> classes; the pills are All plus each category in order of first use. */
	each('.is-style-filter-grid', function (box) {
		var cards = Array.prototype.slice.call(box.querySelectorAll('.filter-card'));
		var cats = [];
		cards.forEach(function (c) { c.className.split(/\s+/).forEach(function (k) { if (k.indexOf('cat-') === 0 && cats.indexOf(k.slice(4)) < 0) cats.push(k.slice(4)); }); });
		if (!cats.length) return;
		var bar = document.createElement('div');
		bar.className = 'lp-filters'; bar.setAttribute('role', 'group'); bar.setAttribute('aria-label', 'Filter request types');
		var say = live(box);
		var btns = [];
		['all'].concat(cats).forEach(function (cat) {
			var b = document.createElement('button');
			b.type = 'button'; b.className = 'lp-filter';
			b.textContent = cat === 'all' ? 'All' : cat.charAt(0).toUpperCase() + cat.slice(1);
			b.setAttribute('aria-pressed', cat === 'all' ? 'true' : 'false');
			b.addEventListener('click', function () {
				btns.forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
				var n = 0;
				cards.forEach(function (c, i) {
					var show = cat === 'all' || c.classList.contains('cat-' + cat);
					var was = !c.hidden; c.hidden = !show;
					if (show) { n++; if (!was && !still) { c.classList.remove('is-entering'); void c.offsetWidth; c.style.animationDelay = (i % 9) * 30 + 'ms'; c.classList.add('is-entering'); } }
				});
				say.textContent = n + ' request types shown';
			});
			btns.push(b); bar.appendChild(b);
		});
		box.insertBefore(bar, box.firstChild);
	});

	/* Request pop-up: each card's hidden .request-detail group opens in one shared <dialog>. */
	var dialog = null, body = null, opener = null;
	function ensureDialog() {
		if (dialog) return;
		dialog = document.createElement('dialog');
		dialog.className = 'lp-dialog';
		dialog.setAttribute('aria-labelledby', 'lp-dialog-title');
		var close = document.createElement('button');
		close.type = 'button'; close.className = 'lp-dialog-close'; close.setAttribute('aria-label', 'Close'); close.textContent = '×';
		close.addEventListener('click', function () { dialog.close(); });
		body = document.createElement('div'); body.className = 'lp-dialog-body';
		dialog.appendChild(close); dialog.appendChild(body);
		dialog.addEventListener('click', function (e) { if (e.target === dialog) dialog.close(); });
		dialog.addEventListener('close', function () { body.innerHTML = ''; if (opener) { opener.focus(); opener = null; } });
		document.body.appendChild(dialog);
	}
	if (typeof HTMLDialogElement === 'function') {
		each('.is-style-filter-grid .filter-card', function (card) {
			var detail = card.querySelector('.request-detail');
			var link = card.querySelector('a');
			if (!detail || !link) return;
			link.setAttribute('aria-haspopup', 'dialog');
			link.addEventListener('click', function (e) {
				e.preventDefault();
				ensureDialog();
				body.innerHTML = '';
				Array.prototype.forEach.call(detail.children, function (n) { body.appendChild(n.cloneNode(true)); });
				var h = body.querySelector('h1,h2,h3,h4');
				if (h) h.id = 'lp-dialog-title';
				opener = link;
				dialog.showModal();
			});
		});
	}

	function setRow(row, state, labels) {
		row.classList.remove('is-active', 'is-done');
		if (state !== 'queued') row.classList.add('is-' + state);
		var s = row.querySelector('.wr-status');
		if (s) s.textContent = labels ? labels[state] : (state === 'active' ? 'Active' : state === 'done' ? 'Done' : 'Queued');
	}

	/* Request queue: the active request moves down the list on its own while the card is on screen. */
	each('.is-style-window.is-queue', function (win) {
		var rows = Array.prototype.slice.call(win.querySelectorAll('.window-row'));
		if (rows.length < 2 || still) return;
		var at = Math.max(0, rows.findIndex(function (r) { return r.classList.contains('is-active'); }));
		var on = false, timer = null;
		function step() {
			at = (at + 1) % rows.length;
			rows.forEach(function (r, i) { setRow(r, i < at ? 'done' : i === at ? 'active' : 'queued'); });
		}
		visible(win, function (v) { if (v && !on) { on = true; timer = setInterval(step, 2400); } else if (!v && on) { on = false; clearInterval(timer); } });
	});

	/* Pipeline: the button finishes the active request, starts the next and sends the oldest finished one back to the queue. */
	each('.is-style-window.is-pipeline', function (win) {
		var box = win.querySelector('.window-rows');
		var btn = win.querySelector('.window-bar .wp-block-button__link');
		if (!box || !btn) return;
		var say = live(win);
		asButton(btn, function () {
			var rows = Array.prototype.slice.call(box.querySelectorAll('.window-row'));
			var a = rows.findIndex(function (r) { return r.classList.contains('is-active'); });
			if (a < 0) a = 0;
			setRow(rows[a], 'done');
			var n = rows[a + 1];
			if (!n) { rows.forEach(function (r) { setRow(r, 'queued'); }); setRow(rows[0], 'active'); say.textContent = text(rows[0].querySelector('.wr-title')) + ' is active'; return; }
			setRow(n, 'active');
			say.textContent = text(rows[a].querySelector('.wr-title')) + ' completed. ' + text(n.querySelector('.wr-title')) + ' is active';
			var done = rows.filter(function (r) { return r.classList.contains('is-done'); });
			if (done.length > 1) {
				var old = done[0];
				setRow(old, 'queued');
				box.appendChild(old);
				if (!still) { old.classList.remove('is-entering'); void old.offsetWidth; old.classList.add('is-entering'); }
			}
		});
	});

	/* Subscription controls preview: Pause, Resume and Cancel change the status shown here only. Nothing is saved. */
	each('.is-style-window.is-controls', function (win) {
		var row = win.querySelector('.window-row');
		var links = Array.prototype.slice.call(win.querySelectorAll('.wp-block-button__link'));
		if (!row || links.length < 3) return;
		var pause = links[0], resume = links[1], cancel = links[2];
		var say = live(win);
		var labels = { active: 'Active', done: 'Cancelled', queued: 'Paused' };
		function set(state) {
			setRow(row, state, labels);
			pause.setAttribute('aria-disabled', state === 'active' ? 'false' : 'true');
			resume.setAttribute('aria-disabled', state === 'active' ? 'true' : 'false');
			cancel.setAttribute('aria-disabled', state === 'done' ? 'true' : 'false');
			say.textContent = 'Status: ' + labels[state] + '. Preview only, nothing is saved.';
		}
		asButton(pause, function () { set('queued'); });
		asButton(resume, function () { set('active'); });
		asButton(cancel, function () { set('done'); });
		setRow(row, 'active', labels);
		pause.setAttribute('aria-disabled', 'false'); resume.setAttribute('aria-disabled', 'true'); cancel.setAttribute('aria-disabled', 'false');
	});

	/* Chip strip: copies the chips once (hidden from screen readers) so the loop is seamless. */
	each('.is-style-marquee', function (m) {
		if (still) return;
		var chips = Array.prototype.slice.call(m.children);
		if (!chips.length) return;
		var track = document.createElement('div'); track.className = 'marquee-track';
		chips.forEach(function (c) { track.appendChild(c); });
		chips.forEach(function (c) { var d = c.cloneNode(true); d.setAttribute('aria-hidden', 'true'); track.appendChild(d); });
		m.appendChild(track); m.classList.add('is-ready');
		/* Moving for more than 5 seconds, so it gets a pause control (as the logo marquee has). */
		var btn = document.createElement('button'); btn.type = 'button'; btn.className = 'btn btn-ghost btn-sm marquee-toggle';
		btn.setAttribute('aria-pressed', 'false'); btn.setAttribute('aria-label', 'Pause scrolling list'); btn.textContent = 'Pause';
		btn.addEventListener('click', function () {
			var paused = m.classList.toggle('is-paused');
			btn.setAttribute('aria-pressed', String(paused)); btn.textContent = paused ? 'Play' : 'Pause';
			btn.setAttribute('aria-label', paused ? 'Play scrolling list' : 'Pause scrolling list');
		});
		m.parentNode.insertBefore(btn, m.nextSibling);
	});

	/* Timeline: the line draws and the dots fill once it is on screen. */
	each('.is-style-timeline', function (t) { if (still) { t.classList.add('is-seen'); return; } when(t, function () { t.classList.add('is-seen'); }); });
})();
