/* Silverlake: sticky header, mobile menu, active menu link. */
(function () {
	var header = document.getElementById('sl-header');
	if (!header) return;

	var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 40); };
	onScroll();
	window.addEventListener('scroll', onScroll, { passive: true });

	var burger = header.querySelector('.sl-burger');
	var setOpen = function (open) {
		header.classList.toggle('is-open', open);
		burger.setAttribute('aria-expanded', open ? 'true' : 'false');
		document.documentElement.classList.toggle('sl-lock', open);
	};
	burger.addEventListener('click', function () { setOpen(!header.classList.contains('is-open')); });
	header.querySelectorAll('.sl-nav a').forEach(function (a) { a.addEventListener('click', function () { setOpen(false); }); });
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setOpen(false); });

	// Highlight the menu link of the section in view.
	var links = {};
	header.querySelectorAll('.sl-nav ul a[href*="#"]').forEach(function (a) {
		var id = a.getAttribute('href').split('#')[1];
		if (id && document.getElementById(id)) links[id] = a;
	});
	if ('IntersectionObserver' in window) {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (!en.isIntersecting) return;
				Object.keys(links).forEach(function (k) { links[k].classList.toggle('is-active', k === en.target.id); });
			});
		}, { rootMargin: '-45% 0px -50% 0px' });
		Object.keys(links).forEach(function (id) { io.observe(document.getElementById(id)); });
		// The hero has no menu link: when it is in view, no link is active.
		var hero = document.getElementById('home');
		if (hero) io.observe(hero);
	}
})();
