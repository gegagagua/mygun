/* My listings page: filter tabs + hide / show / delete without reloading. */
(function ($) {
	'use strict';

	var lang = (typeof mygun_auth !== 'undefined' && mygun_auth.lang) || 'ka';

	function t(key) {
		var dict = (typeof mygun_auth !== 'undefined' && mygun_auth.i18n) ? mygun_auth.i18n : {};
		return Object.prototype.hasOwnProperty.call(dict, key) ? dict[key] : key;
	}

	function showAlert(type, message) {
		var $alert = $('#myProductsAlert');
		$alert.removeClass('alert-success alert-error').addClass('alert-' + type).text(message).show();
	}

	function currentFilter() {
		return $('.ml-tab.is-active').attr('data-filter') || 'all';
	}

	function applyFilter() {
		var filter = currentFilter();
		var visible = 0;
		$('.ml-item').each(function () {
			var show = filter === 'all' || $(this).attr('data-state') === filter;
			$(this).prop('hidden', !show);
			if (show) visible++;
		});
		$('.ml-empty-filter').prop('hidden', visible > 0 || $('.ml-item').length === 0);
	}

	function updateCounts() {
		var counts = { all: 0, publish: 0, hidden: 0, other: 0 };
		$('.ml-item').each(function () {
			counts.all++;
			counts[$(this).attr('data-state')]++;
		});
		$('.ml-tab-count').each(function () {
			$(this).text(counts[$(this).attr('data-count')] || 0);
		});
	}

	$(document).on('click', '.ml-tab', function () {
		$('.ml-tab').removeClass('is-active').attr('aria-selected', 'false');
		$(this).addClass('is-active').attr('aria-selected', 'true');
		applyFilter();
	});

	$(document).on('click', '.js-product-action', function () {
		var $btn  = $(this);
		var $item = $btn.closest('.ml-item');
		var task  = $btn.attr('data-task');

		if (task === 'delete' && !window.confirm(t('profile.confirm_delete_product'))) {
			return;
		}

		$('#myProductsAlert').hide();
		$item.addClass('is-busy');

		$.post(mygun_auth.ajax_url, {
			action: 'mygun_product_action',
			nonce: $('.my-products-list').attr('data-nonce'),
			lang: lang,
			product_id: $item.attr('data-id'),
			task: task
		}).done(function (response) {
			$item.removeClass('is-busy');
			if (!response || !response.success) {
				showAlert('error', response && response.data ? response.data.message : t('js.an_error_occurred_please_try_again_later'));
				return;
			}
			showAlert('success', response.data.message);

			if (task === 'delete') {
				$item.slideUp(200, function () {
					$item.remove();
					updateCounts();
					if ($('.ml-item').length === 0) {
						window.location.reload();
						return;
					}
					applyFilter();
				});
				return;
			}

			var hidden = response.data.status === 'hidden';
			$item.attr('data-state', hidden ? 'hidden' : 'publish');

			$item.find('.my-product-status')
				.attr('class', 'my-product-status status-' + (hidden ? 'hidden' : 'publish'))
				.text(hidden ? t('profile.hidden') : t('profile.published'));

			$btn.attr('data-task', hidden ? 'show' : 'hide');
			$btn.find('i').attr('class', 'fas ' + (hidden ? 'fa-eye' : 'fa-eye-slash'));
			$btn.find('span').text(hidden ? t('profile.show') : t('profile.hide'));

			$item.find('.js-view').prop('hidden', hidden);

			var $title = $item.find('.ml-item-title');
			var text   = $.trim($title.text());
			if (hidden) {
				$title.text(text);
			} else if (response.data.url) {
				$title.empty().append($('<a>').attr('href', response.data.url).text(text));
			}

			updateCounts();
			applyFilter();
		}).fail(function () {
			$item.removeClass('is-busy');
			showAlert('error', t('js.an_error_occurred_please_try_again_later'));
		});
	});
})(jQuery);
