/* Editorial case study (template 4): marks the contents link of the chapter being read. Without the script the links still jump. */
(function () {
	'use strict';
	var links = Array.prototype.slice.call(document.querySelectorAll('.cs-editorial .ce-toc a'));
	if (!links.length || !('IntersectionObserver' in window)) return;
	var byId = {};
	links.forEach(function (a) { byId[a.getAttribute('href').slice(1)] = a; });
	function mark(id) {
		links.forEach(function (a) {
			var on = a === byId[id];
			a.classList.toggle('is-active', on);
			if (on) { a.setAttribute('aria-current', 'location'); } else { a.removeAttribute('aria-current'); }
		});
	}
	var io = new IntersectionObserver(function (entries) {
		entries.forEach(function (e) { if (e.isIntersecting) mark(e.target.id); });
	}, { rootMargin: '-35% 0px -60% 0px' });
	Object.keys(byId).forEach(function (id) { var s = document.getElementById(id); if (s) io.observe(s); });
})();
