/**
 * Product page gallery: scroll-snap slider, thumbnails, counter, keyboard
 * arrows and the shared lightbox (window.mygunLightbox from mygun-ui.js).
 */
(function () {
	'use strict';

	var media = document.querySelector('.product-single-media-gallery');
	if (!media) {
		return;
	}
	var slider = media.querySelector('.product-single-slider');
	var links = Array.prototype.slice.call(media.querySelectorAll('a.product-single-lightbox'));
	var thumbs = Array.prototype.slice.call(document.querySelectorAll('.product-single-thumb'));
	var current = document.querySelector('.product-single-counter-current');
	var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var index = 0;

	function setActive(i) {
		index = i;
		if (current) { current.textContent = i + 1; }
		thumbs.forEach(function (t, n) { t.classList.toggle('is-active', n === i); });
		var t = thumbs[i];
		if (t && t.parentNode) {
			var strip = t.parentNode;
			strip.scrollTo({ left: t.offsetLeft - (strip.clientWidth - t.clientWidth) / 2, behavior: reduce ? 'auto' : 'smooth' });
		}
	}

	function goTo(i) {
		if (!slider) { return; }
		var n = slider.children.length;
		i = (i + n) % n;
		slider.scrollTo({ left: slider.children[i].offsetLeft - slider.offsetLeft, behavior: reduce ? 'auto' : 'smooth' });
		setActive(i);
	}

	if (slider && slider.children.length > 1) {
		slider.classList.remove('owl-carousel');
		slider.classList.add('mg-snap');
		var nav = document.createElement('div');
		nav.className = 'product-single-nav';
		nav.innerHTML = '<button type="button" class="is-prev" aria-label="Previous"><i class="fas fa-chevron-left" aria-hidden="true"></i></button>' +
			'<button type="button" class="is-next" aria-label="Next"><i class="fas fa-chevron-right" aria-hidden="true"></i></button>';
		slider.parentNode.insertBefore(nav, slider.nextSibling);
		nav.querySelector('.is-prev').addEventListener('click', function () { goTo(index - 1); });
		nav.querySelector('.is-next').addEventListener('click', function () { goTo(index + 1); });

		var ticking = false;
		slider.addEventListener('scroll', function () {
			if (ticking) { return; }
			ticking = true;
			requestAnimationFrame(function () {
				ticking = false;
				var i = Math.round(slider.scrollLeft / slider.clientWidth);
				if (i !== index) { setActive(i); }
			});
		}, { passive: true });

		thumbs.forEach(function (t) {
			t.addEventListener('click', function () { goTo(parseInt(t.getAttribute('data-index'), 10) || 0); });
		});

		document.addEventListener('keydown', function (e) {
			if (document.querySelector('.mg-lightbox[open]') || /^(INPUT|TEXTAREA|SELECT)$/.test(e.target.tagName)) { return; }
			if (e.key === 'ArrowLeft') { goTo(index - 1); }
			if (e.key === 'ArrowRight') { goTo(index + 1); }
		});
	}

	links.forEach(function (a, n) {
		a.addEventListener('click', function (e) {
			if (!window.mygunLightbox) { return; }
			e.preventDefault();
			var lb = window.mygunLightbox(links, n);
			lb.addEventListener('mg:lightbox', function (ev) {
				if (slider && ev.detail.index !== index) { goTo(ev.detail.index); }
			});
		});
	});
})();
