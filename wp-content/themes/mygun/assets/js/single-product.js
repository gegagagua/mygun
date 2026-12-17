(function ($) {
	'use strict';

	$(function () {
		var $slider = $('.product-single-slider');
		var $thumbs = $('.product-single-thumb');
		var $current = $('.product-single-counter-current');
		var slideCount = $slider.find('.product-single-slide').length;

		// Highlight the matching thumbnail and keep it in view.
		function setActive(index) {
			$current.text(index + 1);
			$thumbs.removeClass('is-active');
			var $t = $thumbs.eq(index).addClass('is-active');
			var strip = $t.parent()[0];
			if (strip && $t[0]) {
				var left = $t[0].offsetLeft - (strip.clientWidth - $t[0].clientWidth) / 2;
				strip.scrollTo({ left: left, behavior: 'smooth' });
			}
		}

		if ($slider.length && slideCount > 0 && typeof $slider.owlCarousel === 'function') {
			$slider.owlCarousel({
				autoPlay: false,
				slideSpeed: 400,
				paginationSpeed: 400,
				pagination: false,
				navigation: slideCount > 1,
				singleItem: true,
				rewindNav: true,
				navigationText: [
					"<i class='fas fa-chevron-left' aria-hidden='true'></i>",
					"<i class='fas fa-chevron-right' aria-hidden='true'></i>"
				],
				afterAction: function () {
					setActive(this.owl.currentItem);
				}
			});

			var owl = $slider.data('owlCarousel');
			$thumbs.on('click', function () {
				if (owl) {
					owl.goTo(parseInt($(this).data('index'), 10) || 0);
				}
			});

			// Keyboard arrows when the lightbox is closed.
			$(document).on('keydown', function (e) {
				if (!owl || $('.mfp-ready').length || $(e.target).is('input, textarea, select')) {
					return;
				}
				if (e.key === 'ArrowLeft') { owl.prev(); }
				if (e.key === 'ArrowRight') { owl.next(); }
			});
		}

		if (typeof $.fn.magnificPopup === 'function') {
			$('.product-single-media-gallery').each(function () {
				$(this).magnificPopup({
					delegate: 'a.product-single-lightbox',
					type: 'image',
					closeOnContentClick: false,
					closeBtnInside: false,
					closeMarkup: '<button title="%title%" type="button" class="mfp-close mygun-mfp-close" aria-label="Close"><i class="fas fa-times mfp-close" aria-hidden="true"></i></button>',
					gallery: {
						enabled: true,
						navigateByImgClick: true,
						tCounter: '%curr% / %total%',
						arrowMarkup: '<button title="%title%" type="button" class="mfp-arrow mfp-arrow-%dir% mygun-mfp-arrow"><i class="fas fa-chevron-%dir%" aria-hidden="true"></i></button>'
					},
					mainClass: 'mfp-with-zoom mfp-img-mobile mygun-mfp',
					callbacks: {
						// Opening from the slider: start on the slide shown.
						change: function () {
							var owl = $slider.data('owlCarousel');
							if (owl && this.index !== owl.currentItem) {
								owl.jumpTo(this.index);
							}
						}
					}
				});
			});
		}
	});
})(jQuery);
