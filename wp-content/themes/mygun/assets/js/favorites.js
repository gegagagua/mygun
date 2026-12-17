(function ($) {
	'use strict';

	if (typeof mygun_fav === 'undefined') {
		return;
	}

	function openLogin() {
		var modal = document.getElementById('loginModal');
		if (modal && window.bootstrap && bootstrap.Modal) {
			bootstrap.Modal.getOrCreateInstance(modal).show();
		} else if (modal && $.fn.modal) {
			$(modal).modal('show');
		}
	}

	// Update every heart for this product on the page (card + product page).
	function setState(id, active, label) {
		$('.mg-fav-btn[data-product-id="' + id + '"]').each(function () {
			var $b = $(this);
			$b.toggleClass('is-active', active)
				.attr('aria-pressed', active ? 'true' : 'false')
				.attr('title', label)
				.attr('aria-label', label);
			$b.find('i').toggleClass('fas', active).toggleClass('far', !active);
			$b.find('.mg-fav-label').text(label);
			if (active) {
				$b.removeClass('is-pop');
				void this.offsetWidth; // restart animation
				$b.addClass('is-pop');
			}
		});
	}

	$(document).on('click', '.mg-fav-btn', function (e) {
		e.preventDefault();
		e.stopPropagation();

		if (!mygun_fav.logged_in) {
			openLogin();
			return;
		}

		var $btn = $(this);
		if ($btn.hasClass('is-busy')) {
			return;
		}
		var id = $btn.data('product-id');
		$btn.addClass('is-busy');

		$.post(mygun_fav.ajax_url, {
			action: 'mygun_toggle_favorite',
			nonce: mygun_fav.nonce,
			product_id: id
		}).done(function (res) {
			if (!res || !res.success) {
				return;
			}
			setState(id, res.data.active, res.data.label);

			// On the favorites page, removed items disappear.
			if (mygun_fav.is_page && !res.data.active) {
				var $card = $btn.closest('.mg-fav-item');
				$card.fadeOut(200, function () {
					$card.remove();
					if (!$('.mg-fav-item').length) {
						$('.mg-fav-grid').hide();
						$('.mg-fav-empty').removeAttr('hidden');
					}
					$('.mg-fav-count').text($('.mg-fav-item').length);
				});
			}
		}).fail(function (xhr) {
			if (xhr && xhr.status === 401) {
				openLogin();
			}
		}).always(function () {
			$btn.removeClass('is-busy');
		});
	});
})(jQuery);
