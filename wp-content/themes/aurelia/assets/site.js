/* Aurelia landing: offer countdown + coupon copy, header (transparent, then fixed under the offer bar), mobile menu, hero parallax, back-to-top. */
(function () {
	'use strict';
	var doc = document;
	var root = doc.documentElement;
	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* Countdown */
	var end = (window.AU && +window.AU.saleEnds) || 0;
	var units = doc.querySelectorAll('.au-countdown [data-unit]');
	function pad(n) { return (n < 10 ? '0' : '') + n; }
	function tick() {
		var left = Math.max(0, Math.floor((end - Date.now()) / 1000));
		var v = { d: Math.floor(left / 86400), h: Math.floor(left / 3600) % 24, m: Math.floor(left / 60) % 60, s: left % 60 };
		units.forEach(function (el) { el.textContent = pad(v[el.dataset.unit]); });
	}
	if (units.length && end) { tick(); setInterval(tick, 1000); }

	/* Coupon copy */
	doc.querySelectorAll('.au-coupon-btn').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var chip = btn.closest('.au-coupon');
			var label = btn.querySelector('.au-copy-label');
			function done() {
				chip.classList.add('is-copied');
				label.textContent = 'Copied';
				setTimeout(function () { chip.classList.remove('is-copied'); label.textContent = 'Copy'; }, 1800);
			}
			if (navigator.clipboard) {
				navigator.clipboard.writeText(btn.dataset.code).then(done, done);
			} else {
				var t = doc.createElement('textarea');
				t.value = btn.dataset.code; doc.body.appendChild(t); t.select();
				try { doc.execCommand('copy'); } catch (e) {}
				t.remove(); done();
			}
		});
	});

	/* Offer bar: its height places the header; it can be dismissed for the browser session. */
	var promo = doc.getElementById('au-promo');
	try { if (promo && sessionStorage.getItem('au-promo-closed')) { promo.remove(); promo = null; } } catch (e) {}
	function promoHeight() {
		root.style.setProperty('--au-promo-h', (promo ? promo.offsetHeight : 0) + 'px');
	}
	promoHeight();
	window.addEventListener('resize', promoHeight);
	var close = promo && promo.querySelector('.au-stripe-close');
	if (close) {
		close.addEventListener('click', function () {
			promo.remove(); promo = null; promoHeight();
			try { sessionStorage.setItem('au-promo-closed', '1'); } catch (e) {}
		});
	}

	/* Header becomes fixed and dark after the first screen; back-to-top appears. */
	var header = doc.getElementById('au-header');
	var toTop = doc.querySelector('.au-to-top');
	function onScroll() {
		var y = window.scrollY;
		if (header) header.classList.toggle('is-scrolled', y > 300);
		if (toTop) toTop.classList.toggle('is-visible', y > 600);
	}
	window.addEventListener('scroll', onScroll, { passive: true });
	onScroll();

	/* Mobile menu */
	var burger = doc.querySelector('.au-burger');
	var nav = doc.getElementById('au-nav');
	if (burger && nav) {
		var setOpen = function (open) {
			burger.setAttribute('aria-expanded', open ? 'true' : 'false');
			nav.classList.toggle('is-open', open);
			header.classList.toggle('menu-open', open);
		};
		burger.addEventListener('click', function () { setOpen(!nav.classList.contains('is-open')); });
		nav.addEventListener('click', function (e) { if (e.target.closest('a')) setOpen(false); });
	}

	/* Active menu link while scrolling */
	var links = doc.querySelectorAll('.au-nav a[href^="#"]');
	if ('IntersectionObserver' in window && links.length) {
		var map = {};
		links.forEach(function (a) { var s = doc.getElementById(a.getAttribute('href').slice(1)); if (s) map[s.id] = a; });
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (!en.isIntersecting) return;
				links.forEach(function (a) { a.classList.remove('is-active'); });
				if (map[en.target.id]) map[en.target.id].classList.add('is-active');
			});
		}, { rootMargin: '-45% 0px -50% 0px' });
		// Every section is watched, so the highlight clears on sections that are not in the menu.
		doc.querySelectorAll('section[id]').forEach(function (s) { io.observe(s); });
	}

	/* Portfolio filter tabs: show only the projects of the chosen platform. */
	doc.querySelectorAll('.au-filter').forEach(function (bar) {
		var cards = doc.querySelectorAll('.au-project');
		bar.addEventListener('click', function (e) {
			var btn = e.target.closest('button[data-filter]');
			if (!btn) return;
			bar.querySelectorAll('button').forEach(function (b) { b.classList.toggle('is-active', b === btn); b.setAttribute('aria-pressed', b === btn ? 'true' : 'false'); });
			var f = btn.dataset.filter;
			cards.forEach(function (c) {
				var show = f === 'all' || c.classList.contains('au-g-' + f);
				c.classList.toggle('is-hidden', !show);
				c.classList.remove('is-shown');
				if (show) c.classList.remove('elementor-invisible'); // cards whose entrance animation has not run yet
				if (show && !reduce) { void c.offsetWidth; c.classList.add('is-shown'); }
			});
		});
	});

	/* Hero side screenshots move down as the page scrolls: 0 → 600px over the first 700px (as on the reference). */
	var shots = doc.querySelectorAll('.au-shot img');
	if (shots.length && !reduce) {
		var ticking = false;
		var move = function () {
			var y = Math.min(window.scrollY, 700) * (600 / 700);
			shots.forEach(function (img) { img.style.transform = 'translate3d(0,' + y + 'px,0)'; });
			ticking = false;
		};
		window.addEventListener('scroll', function () {
			if (!ticking) { ticking = true; requestAnimationFrame(move); }
		}, { passive: true });
	}
})();
