/* Aurelia landing: countdown, coupon copy, sticky header, mobile menu, hero parallax, review carousel, back-to-top. */
(function () {
	'use strict';
	var doc = document;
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
	doc.querySelectorAll('.au-coupon').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var label = btn.querySelector('em');
			function done() {
				btn.classList.add('is-copied');
				label.textContent = 'Copied';
				setTimeout(function () { btn.classList.remove('is-copied'); label.textContent = 'Copy'; }, 1800);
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

	/* Promo close (remembered for this browser session) */
	var promo = doc.getElementById('au-promo');
	try { if (promo && sessionStorage.getItem('au-promo-closed')) { promo.remove(); promo = null; } } catch (e) {}
	var close = promo && promo.querySelector('.au-promo-close');
	if (close) {
		close.addEventListener('click', function () {
			promo.remove();
			try { sessionStorage.setItem('au-promo-closed', '1'); } catch (e) {}
		});
	}

	/* Sticky header + back-to-top */
	var header = doc.getElementById('au-header');
	var toTop = doc.querySelector('.au-to-top');
	function onScroll() {
		var y = window.scrollY;
		if (header) header.classList.toggle('is-scrolled', y > 40);
		if (toTop) toTop.classList.toggle('is-visible', y > 600);
	}
	window.addEventListener('scroll', onScroll, { passive: true });
	onScroll();

	/* Mobile menu */
	var burger = doc.querySelector('.au-burger');
	var nav = doc.getElementById('au-nav');
	if (burger && nav) {
		function setOpen(open) {
			burger.setAttribute('aria-expanded', open ? 'true' : 'false');
			nav.classList.toggle('is-open', open);
			header.classList.toggle('menu-open', open);
		}
		burger.addEventListener('click', function () { setOpen(!nav.classList.contains('is-open')); });
		nav.addEventListener('click', function (e) { if (e.target.closest('a')) setOpen(false); });
	}

	/* Active link while scrolling */
	var links = doc.querySelectorAll('.au-nav a[href^="#"]');
	if ('IntersectionObserver' in window && links.length) {
		var map = {};
		links.forEach(function (a) { var s = doc.getElementById(a.getAttribute('href').slice(1)); if (s) map[s.id] = a; });
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (en.isIntersecting && map[en.target.id]) {
					links.forEach(function (a) { a.classList.remove('is-active'); });
					map[en.target.id].classList.add('is-active');
				}
			});
		}, { rootMargin: '-45% 0px -50% 0px' });
		Object.keys(map).forEach(function (id) { io.observe(doc.getElementById(id)); });
	}

	/* Hero side screenshots drift down as the page scrolls (like the original's scroll parallax). */
	var shots = doc.querySelectorAll('.au-shot img');
	if (shots.length && !reduce) {
		var ticking = false;
		window.addEventListener('scroll', function () {
			if (ticking) return;
			ticking = true;
			requestAnimationFrame(function () {
				var y = Math.min(window.scrollY, 900) * 0.55;
				shots.forEach(function (img) { img.style.transform = 'translate3d(0,' + y + 'px,0)'; });
				ticking = false;
			});
		}, { passive: true });
	}

	/* Review carousel: arrows scroll the track by one card. */
	doc.querySelectorAll('.au-reviews').forEach(function (wrap) {
		var track = wrap.querySelector('.au-review-track');
		if (!track) return;
		var nav = doc.createElement('div');
		nav.className = 'au-review-nav';
		nav.innerHTML = '<button type="button" aria-label="Previous reviews">&larr;</button><button type="button" aria-label="Next reviews">&rarr;</button>';
		wrap.appendChild(nav);
		function step(dir) {
			var card = track.firstElementChild;
			var w = card ? card.getBoundingClientRect().width + 30 : 300;
			var max = track.scrollWidth - track.clientWidth - 4;
			if (dir > 0 && track.scrollLeft >= max) track.scrollTo({ left: 0, behavior: 'smooth' });
			else if (dir < 0 && track.scrollLeft <= 4) track.scrollTo({ left: max, behavior: 'smooth' });
			else track.scrollBy({ left: dir * w, behavior: 'smooth' });
		}
		var b = nav.querySelectorAll('button');
		b[0].addEventListener('click', function () { step(-1); });
		b[1].addEventListener('click', function () { step(1); });
		if (!reduce) {
			var timer = setInterval(function () { step(1); }, 5000);
			wrap.addEventListener('pointerenter', function () { clearInterval(timer); }, { once: true });
		}
	});
})();
