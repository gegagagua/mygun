/**
 * MyGun UI — dependency-free replacements for the old jQuery plugins
 * (bxSlider, Owl, Magnific Popup, MeanMenu, Bootstrap modal) plus the
 * motion layer: scroll reveals, 3D tilt, header state and counters.
 *
 * Everything degrades to plain, readable markup without JavaScript, and
 * every animation is skipped when the visitor prefers reduced motion.
 */
(function () {
	'use strict';

	var doc = document;
	var root = doc.documentElement;
	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

	function $(sel, ctx) { return (ctx || doc).querySelector(sel); }
	function $$(sel, ctx) { return Array.prototype.slice.call((ctx || doc).querySelectorAll(sel)); }
	function on(el, ev, fn, opts) { if (el) { el.addEventListener(ev, fn, opts || false); } }

	// html.mg-js is set by an inline script in <head> (see mygun-performance.php)
	// so adding it here doesn't restyle the whole page after first paint.
	root.classList.add('mg-js');

	// Run non-essential enhancements once the browser is idle after load,
	// so they never compete with the first render.
	function whenIdle(fn) {
		var run = function () {
			(window.requestIdleCallback || function (cb) { return setTimeout(cb, 1); })(fn, { timeout: 1200 });
		};
		if (doc.readyState === 'complete') { run(); } else { on(window, 'load', run); }
	}

	/* ------------------------------------------------------------------
	 * Header: solid background once the page scrolls, hide on scroll down
	 * ------------------------------------------------------------------ */
	var header = $('#mg-header');
	if (header) {
		var lastY = window.scrollY;
		var ticking = false;
		var update = function () {
			var y = window.scrollY;
			header.classList.toggle('is-scrolled', y > 24);
			header.classList.toggle('is-hidden', y > 400 && y > lastY && !root.classList.contains('mg-menu-open'));
			lastY = y;
			ticking = false;
		};
		on(window, 'scroll', function () {
			if (!ticking) { ticking = true; requestAnimationFrame(update); }
		}, { passive: true });
		if (window.scrollY > 0) { requestAnimationFrame(update); }
	}

	/* ------------------------------------------------------------------
	 * Mobile menu
	 * ------------------------------------------------------------------ */
	var burger = $('.mg-burger');
	var mobileNav = $('#mg-mobile-nav');
	if (burger && mobileNav) {
		var setMenu = function (open) {
			burger.setAttribute('aria-expanded', open ? 'true' : 'false');
			mobileNav.classList.toggle('is-open', open);
			root.classList.toggle('mg-menu-open', open);
		};
		on(burger, 'click', function () {
			setMenu(burger.getAttribute('aria-expanded') !== 'true');
		});
		on(mobileNav, 'click', function (e) {
			var a = e.target.closest('a');
			if (a && a.getAttribute('href') && a.getAttribute('href') !== '#') { setMenu(false); }
		});
		on(doc, 'keydown', function (e) {
			if (e.key === 'Escape' && root.classList.contains('mg-menu-open')) { setMenu(false); burger.focus(); }
		});
		on(window, 'resize', function () { if (window.innerWidth > 991) { setMenu(false); } }, { passive: true });
	}

	// Desktop dropdowns: open on keyboard focus too.
	$$('.main-menus .menu-item-has-children > a').forEach(function (a) {
		if (a.getAttribute('href') === '#') {
			on(a, 'click', function (e) { e.preventDefault(); });
		}
	});

	/* ------------------------------------------------------------------
	 * Bootstrap-compatible modal (data-bs-toggle="modal")
	 * Keeps the bootstrap.Modal API and the shown/hidden.bs.modal events
	 * that auth.js and favorites.js listen for.
	 * ------------------------------------------------------------------ */
	var openModal = null;
	var backdrop = null;
	var lastFocus = null;

	function fire(el, name) {
		el.dispatchEvent(new CustomEvent(name, { bubbles: true }));
		if (window.jQuery) { window.jQuery(el).trigger(name); }
	}

	function hideModal(el, silent) {
		if (!el || !el.classList.contains('show')) { return; }
		el.classList.remove('show');
		if (backdrop) { backdrop.classList.remove('show'); }
		var done = function () {
			el.style.display = 'none';
			el.setAttribute('aria-hidden', 'true');
			el.removeAttribute('aria-modal');
			if (backdrop && openModal === el) { backdrop.remove(); backdrop = null; }
			if (openModal === el) {
				openModal = null;
				doc.body.classList.remove('modal-open');
				if (lastFocus && !silent) { lastFocus.focus(); }
			}
			fire(el, 'hidden.bs.modal');
		};
		setTimeout(done, reduceMotion ? 0 : 200);
	}

	function showModal(el) {
		if (!el) { return; }
		if (openModal && openModal !== el) {
			var prev = openModal;
			prev.classList.remove('show');
			prev.style.display = 'none';
			prev.setAttribute('aria-hidden', 'true');
			fire(prev, 'hidden.bs.modal');
		} else {
			lastFocus = doc.activeElement;
		}
		openModal = el;
		if (!backdrop) {
			backdrop = doc.createElement('div');
			backdrop.className = 'modal-backdrop fade';
			doc.body.appendChild(backdrop);
		}
		doc.body.classList.add('modal-open');
		el.style.display = 'block';
		el.removeAttribute('aria-hidden');
		el.setAttribute('aria-modal', 'true');
		void el.offsetWidth;
		el.classList.add('show');
		backdrop.classList.add('show');
		setTimeout(function () { fire(el, 'shown.bs.modal'); }, reduceMotion ? 0 : 220);
	}

	on(doc, 'click', function (e) {
		var dismiss = e.target.closest('[data-bs-dismiss="modal"]');
		var toggle = e.target.closest('[data-bs-toggle="modal"]');
		if (dismiss && !toggle) {
			e.preventDefault();
			hideModal(dismiss.closest('.modal'));
			return;
		}
		if (toggle) {
			e.preventDefault();
			showModal($(toggle.getAttribute('data-bs-target') || toggle.getAttribute('href')));
			return;
		}
		if (openModal && e.target === openModal) { hideModal(openModal); }
	});
	on(doc, 'keydown', function (e) {
		if (e.key === 'Escape' && openModal) { hideModal(openModal); }
		if (e.key === 'Tab' && openModal) {
			var f = $$('a[href],button:not([disabled]),input:not([disabled]):not([type="hidden"]),select,textarea,[tabindex]:not([tabindex="-1"])', openModal)
				.filter(function (x) { return x.offsetParent !== null; });
			if (!f.length) { return; }
			if (e.shiftKey && doc.activeElement === f[0]) { e.preventDefault(); f[f.length - 1].focus(); }
			else if (!e.shiftKey && doc.activeElement === f[f.length - 1]) { e.preventDefault(); f[0].focus(); }
		}
	});

	window.bootstrap = window.bootstrap || {};
	window.bootstrap.Modal = window.bootstrap.Modal || {
		getOrCreateInstance: function (el) {
			return { show: function () { showModal(el); }, hide: function () { hideModal(el); } };
		},
		getInstance: function (el) {
			return { show: function () { showModal(el); }, hide: function () { hideModal(el); } };
		}
	};
	if (window.jQuery && !window.jQuery.fn.modal) {
		window.jQuery.fn.modal = function (action) {
			return this.each(function () { (action === 'hide' ? hideModal : showModal)(this); });
		};
	}

	/* ------------------------------------------------------------------
	 * Hero slider (fade, autoplay with progress, swipe, keyboard)
	 * ------------------------------------------------------------------ */
	$$('.mg-hero').forEach(function (hero) {
		var slides = $$('.mg-hero-slide', hero);
		var tabs = $$('.mg-hero-tab', hero);
		if (slides.length < 2) { return; }
		var index = 0;
		var timer = null;
		var DURATION = 6500;
		hero.style.setProperty('--mg-hero-duration', DURATION + 'ms');

		function go(i) {
			index = (i + slides.length) % slides.length;
			slides.forEach(function (s, n) {
				var active = n === index;
				s.classList.toggle('is-active', active);
				if (active) { s.removeAttribute('aria-hidden'); } else { s.setAttribute('aria-hidden', 'true'); }
				var img = $('img', s);
				if (img && active && img.loading === 'lazy') { img.loading = 'eager'; }
			});
			tabs.forEach(function (t, n) {
				t.classList.toggle('is-active', n === index);
				t.setAttribute('aria-selected', n === index ? 'true' : 'false');
			});
			hero.dispatchEvent(new CustomEvent('mg:slide', { detail: { index: index } }));
			restart();
		}
		function restart() {
			clearTimeout(timer);
			hero.classList.remove('is-playing');
			if (reduceMotion || hero.classList.contains('is-paused')) { return; }
			requestAnimationFrame(function () { requestAnimationFrame(function () { hero.classList.add('is-playing'); }); });
			timer = setTimeout(function () { go(index + 1); }, DURATION);
		}
		tabs.forEach(function (t, n) { on(t, 'click', function () { go(n); }); });
		on($('.mg-hero-prev', hero), 'click', function () { go(index - 1); });
		on($('.mg-hero-next', hero), 'click', function () { go(index + 1); });
		on(hero, 'mouseenter', function () { hero.classList.add('is-paused'); clearTimeout(timer); hero.classList.remove('is-playing'); });
		on(hero, 'mouseleave', function () { hero.classList.remove('is-paused'); restart(); });
		on(hero, 'focusin', function () { hero.classList.add('is-paused'); clearTimeout(timer); hero.classList.remove('is-playing'); });

		var x0 = null;
		on(hero, 'touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
		on(hero, 'touchend', function (e) {
			if (x0 === null) { return; }
			var dx = e.changedTouches[0].clientX - x0;
			if (Math.abs(dx) > 50) { go(index + (dx < 0 ? 1 : -1)); }
			x0 = null;
		}, { passive: true });

		// Preload the next slides once the page is idle.
		var idle = window.requestIdleCallback || function (cb) { return setTimeout(cb, 1500); };
		on(window, 'load', function () {
			idle(function () { slides.forEach(function (s) { var img = $('img', s); if (img) { img.loading = 'eager'; } }); });
		});
		doc.addEventListener('visibilitychange', function () { if (doc.hidden) { clearTimeout(timer); } else { restart(); } });
		whenIdle(restart);
	});

	/* ------------------------------------------------------------------
	 * Carousels: native scroll-snap tracks with arrow buttons.
	 * ------------------------------------------------------------------ */
	function carousel(track) {
		if (!track || track.dataset.mgCarousel) { return; }
		track.dataset.mgCarousel = '1';
		track.classList.add('mg-carousel-track');
		track.setAttribute('tabindex', '0');
		var wrap = doc.createElement('div');
		wrap.className = 'mg-carousel';
		track.parentNode.insertBefore(wrap, track);
		wrap.appendChild(track);

		var prev = doc.createElement('button');
		var next = doc.createElement('button');
		prev.type = next.type = 'button';
		prev.className = 'mg-carousel-btn is-prev';
		next.className = 'mg-carousel-btn is-next';
		var lang = root.lang || '';
		prev.setAttribute('aria-label', /^ka/.test(lang) ? 'წინა' : (/^ru/.test(lang) ? 'Назад' : 'Previous'));
		next.setAttribute('aria-label', /^ka/.test(lang) ? 'შემდეგი' : (/^ru/.test(lang) ? 'Далее' : 'Next'));
		prev.innerHTML = '<i class="fas fa-arrow-left" aria-hidden="true"></i>';
		next.innerHTML = '<i class="fas fa-arrow-right" aria-hidden="true"></i>';
		wrap.appendChild(prev);
		wrap.appendChild(next);

		function step() {
			var item = track.firstElementChild;
			return item ? item.getBoundingClientRect().width : track.clientWidth;
		}
		function state() {
			var max = track.scrollWidth - track.clientWidth - 2;
			prev.disabled = track.scrollLeft <= 2;
			next.disabled = track.scrollLeft >= max;
			wrap.classList.toggle('is-static', max <= 0);
		}
		on(prev, 'click', function () { track.scrollBy({ left: -step(), behavior: reduceMotion ? 'auto' : 'smooth' }); });
		on(next, 'click', function () { track.scrollBy({ left: step(), behavior: reduceMotion ? 'auto' : 'smooth' }); });
		on(track, 'scroll', function () { requestAnimationFrame(state); }, { passive: true });
		on(window, 'resize', state, { passive: true });
		state();
	}
	whenIdle(function () { $$('.pro-sliders, .ln-sliders, .events-img').forEach(carousel); });
	window.mygunCarousel = carousel;

	/* ------------------------------------------------------------------
	 * Lightbox (gallery + product images) on a native <dialog>
	 * ------------------------------------------------------------------ */
	var lb = null;
	function lightbox(links, start) {
		if (!lb) {
			lb = doc.createElement('dialog');
			lb.className = 'mg-lightbox';
			lb.innerHTML = '<figure><img alt=""><figcaption></figcaption></figure>' +
				'<button type="button" class="mg-lb-close" aria-label="Close"><i class="fas fa-times" aria-hidden="true"></i></button>' +
				'<button type="button" class="mg-lb-prev" aria-label="Previous"><i class="fas fa-chevron-left" aria-hidden="true"></i></button>' +
				'<button type="button" class="mg-lb-next" aria-label="Next"><i class="fas fa-chevron-right" aria-hidden="true"></i></button>' +
				'<span class="mg-lb-count" aria-live="polite"></span>';
			doc.body.appendChild(lb);
			on($('.mg-lb-close', lb), 'click', function () { lb.close(); });
			on(lb, 'click', function (e) { if (e.target === lb || e.target.tagName === 'FIGURE') { lb.close(); } });
			on(lb, 'close', function () { doc.body.classList.remove('mg-lb-open'); });
		}
		var i = start;
		var img = $('img', lb);
		var cap = $('figcaption', lb);
		var count = $('.mg-lb-count', lb);
		function show(n) {
			i = (n + links.length) % links.length;
			var a = links[i];
			img.classList.remove('is-in');
			img.onload = function () { img.classList.add('is-in'); };
			img.src = a.getAttribute('href');
			img.alt = (a.querySelector('img') && a.querySelector('img').alt) || '';
			cap.textContent = a.getAttribute('title') || img.alt;
			count.textContent = links.length > 1 ? (i + 1) + ' / ' + links.length : '';
			lb.dispatchEvent(new CustomEvent('mg:lightbox', { detail: { index: i } }));
		}
		$('.mg-lb-prev', lb).hidden = $('.mg-lb-next', lb).hidden = links.length < 2;
		$('.mg-lb-prev', lb).onclick = function () { show(i - 1); };
		$('.mg-lb-next', lb).onclick = function () { show(i + 1); };
		lb.onkeydown = function (e) {
			if (e.key === 'ArrowLeft') { show(i - 1); }
			if (e.key === 'ArrowRight') { show(i + 1); }
		};
		show(start);
		doc.body.classList.add('mg-lb-open');
		lb.showModal();
		return lb;
	}
	window.mygunLightbox = lightbox;

	$$('.gallery').forEach(function (g) {
		var links = $$('a', g).filter(function (a) { return /\.(jpe?g|png|webp|avif|gif)(\?|$)/i.test(a.getAttribute('href') || ''); });
		links.forEach(function (a, n) {
			on(a, 'click', function (e) { e.preventDefault(); lightbox(links, n); });
		});
	});

	/* ------------------------------------------------------------------
	 * Scroll reveal: only for content below the first screen, so nothing
	 * the visitor sees on load (or LCP) ever waits for JavaScript.
	 * ------------------------------------------------------------------ */
	var revealSel = [
		'.section-heading', '.section-heading2', '.about-contents', '.cata-list',
		'.catagories-lists', '.mg-carousel', '.gimg', '.training-forms', '.training-con',
		'.news_left_wrapper', '.subscribe', '.foo-about', '.products-foo',
		'.mygun-shop-grid > *', '.news-card', '.mg-news-card', '.contact-info-box',
		'.mg-fav-grid > *', '.video-card', '[data-reveal]'
	].join(',');

	if ('IntersectionObserver' in window && !reduceMotion) {
		whenIdle(function () {
			var io = new IntersectionObserver(function (entries) {
				entries.forEach(function (en) {
					if (en.isIntersecting) {
						en.target.classList.add('is-inview');
						io.unobserve(en.target);
					}
				});
			}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

			// Read every position first (one layout), then write.
			var vh = window.innerHeight + window.scrollY;
			var els = $$(revealSel);
			var below = els.filter(function (el) { return el.getBoundingClientRect().top + window.scrollY > vh; });
			var groups = new Map();
			below.forEach(function (el) {
				var p = el.parentElement;
				var n = groups.get(p) || 0;
				groups.set(p, n + 1);
				el.style.setProperty('--mg-delay', Math.min(n, 6) * 70 + 'ms');
				el.classList.add('mg-reveal');
				io.observe(el);
			});
		});
	}

	/* ------------------------------------------------------------------
	 * 3D tilt (desktop pointers only)
	 * ------------------------------------------------------------------ */
	if (finePointer && !reduceMotion) {
		var tiltSel = '.catagories-lists, .mygun-home-product-card, .mygun-shop-grid .products, .gimg, .cata-list, .news_left_wrapper, .main_news_right_box, .news-card, .mg-news-card, .product-single-media-gallery, [data-tilt]';
		var active = null;
		var raf = 0;
		var px = 0;
		var py = 0;
		var apply = function () {
			raf = 0;
			if (!active) { return; }
			var r = active.getBoundingClientRect();
			var x = (px - r.left) / r.width - 0.5;
			var y = (py - r.top) / r.height - 0.5;
			var max = r.width > 480 ? 5 : 11;
			active.style.setProperty('--mg-rx', (-y * max).toFixed(2) + 'deg');
			active.style.setProperty('--mg-ry', (x * max).toFixed(2) + 'deg');
			active.style.setProperty('--mg-mx', ((x + 0.5) * 100).toFixed(1) + '%');
			active.style.setProperty('--mg-my', ((y + 0.5) * 100).toFixed(1) + '%');
		};
		on(doc, 'pointermove', function (e) {
			var el = e.target.closest ? e.target.closest(tiltSel) : null;
			if (el !== active) {
				if (active) {
					active.classList.remove('is-tilting');
					active.style.removeProperty('--mg-rx');
					active.style.removeProperty('--mg-ry');
				}
				active = el;
				if (active) { active.classList.add('is-tilting'); }
			}
			px = e.clientX;
			py = e.clientY;
			if (active && !raf) { raf = requestAnimationFrame(apply); }
		}, { passive: true });
	}

	/* ------------------------------------------------------------------
	 * Count-up numbers (category counts, view counters)
	 * ------------------------------------------------------------------ */
	if ('IntersectionObserver' in window && !reduceMotion) {
		var cio = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (!en.isIntersecting) { return; }
				cio.unobserve(en.target);
				var el = en.target;
				var to = parseInt(el.textContent, 10);
				if (!to || to < 2) { return; }
				var t0 = null;
				var tick = function (t) {
					if (!t0) { t0 = t; }
					var p = Math.min(1, (t - t0) / 900);
					el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3)));
					if (p < 1) { requestAnimationFrame(tick); }
				};
				requestAnimationFrame(tick);
			});
		});
		whenIdle(function () {
			$$('.mygun-home-cat-count').forEach(function (el) {
				if (el.getBoundingClientRect().top > window.innerHeight) { cio.observe(el); }
			});
		});
	}

	/* ------------------------------------------------------------------
	 * Shop: sort dropdown applies immediately (was in main.js)
	 * ------------------------------------------------------------------ */
	on(doc, 'change', function (e) {
		if (!e.target.matches || !e.target.matches('#mygun-shop-order') || !e.target.value) { return; }
		var u = new URL(window.location.href);
		u.searchParams.set('shop_order', e.target.value);
		u.searchParams.delete('paged');
		u.searchParams.delete('page');
		window.location.assign(u.toString());
	});

	// List / grid toggle on the shop (was in main.js).
	on($('#listview'), 'click', function (e) { e.preventDefault(); $$('.products').forEach(function (p) { p.classList.add('list-item'); }); });
	on($('#gridview'), 'click', function (e) { e.preventDefault(); $$('.products').forEach(function (p) { p.classList.remove('list-item'); p.classList.add('grid-item'); }); });
	/* ------------------------------------------------------------------
	 * Shop (phones): the long filter form folds behind one button. The
	 * space for the button is reserved in CSS, so nothing shifts.
	 * ------------------------------------------------------------------ */
	var shopSidebar = $('.mygun-shop-sidebar');
	var shopFilters = shopSidebar && $('.mygun-shop-filters', shopSidebar);
	if (shopFilters) {
		var lang = (root.lang || 'ka').slice(0, 2);
		var label = { en: 'Filters', ru: 'Фильтры' }[lang] || 'ფილტრები';
		var active = 0;
		new URLSearchParams(window.location.search).forEach(function (v, k) { if (v && k !== 'shop_order' && k !== 'paged') { active++; } });
		var tgl = doc.createElement('button');
		tgl.type = 'button';
		tgl.className = 'mg-filter-toggle';
		tgl.setAttribute('aria-expanded', 'false');
		shopFilters.id = shopFilters.id || 'mg-shop-filters';
		tgl.setAttribute('aria-controls', shopFilters.id);
		tgl.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h10M18 6h2M4 12h4M12 12h8M4 18h12"/><circle cx="16" cy="6" r="2"/><circle cx="10" cy="12" r="2"/><circle cx="18" cy="18" r="2"/></svg><span>' + label + '</span>' + (active ? '<b>' + active + '</b>' : '') + '<i class="fas fa-chevron-right mg-filter-chev" aria-hidden="true"></i>';
		shopSidebar.insertBefore(tgl, shopSidebar.firstChild);
		on(tgl, 'click', function () {
			var open = shopSidebar.classList.toggle('is-open');
			tgl.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	}
})();
