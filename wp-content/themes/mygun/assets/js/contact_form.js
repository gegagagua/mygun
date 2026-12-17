(function ($) {
	'use strict';

	function getLang() {
		if (typeof mygun_auth !== 'undefined' && mygun_auth.lang) {
			return mygun_auth.lang;
		}
		return 'ka';
	}

	function t(key) {
		var dict = (typeof mygun_auth !== 'undefined' && mygun_auth.i18n) ? mygun_auth.i18n : {};
		return Object.prototype.hasOwnProperty.call(dict, key) ? dict[key] : key;
	}

	function showResponse($target, type, text) {
		var color = type === 'success' ? '#5cb85c' : '#d82e2e';
		$target.html('<p style="color:' + color + ';">' + text + '</p>');
	}

	function validateForm($form, $response) {
		var isValid = true;
		var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

		$response.html('');
		$form.find('.error').removeClass('error');

		$form.find('input.require, textarea.require').each(function () {
			if ($.trim($(this).val()) === '') {
				$(this).addClass('error');
				if (isValid) {
					$(this).focus();
				}
				isValid = false;
			}
		});

		var $email = $form.find('input[name="email"]');
		if ($email.length && $.trim($email.val()) !== '' && !emailRegex.test($.trim($email.val()))) {
			$email.addClass('error');
			if (isValid) {
				$email.focus();
			}
			isValid = false;
			showResponse($response, 'error', t('messages.please_enter_a_valid_email_address'));
			return false;
		}

		if (!isValid) {
			showResponse($response, 'error', t('messages.please_fill_in_all_required_fields'));
		}

		return isValid;
	}

	$(document).on('click', '.submitForm', function (e) {
		e.preventDefault();

		var $btn = $(this);
		var $form = $btn.closest('form');
		var $response = $form.find('.response');
		var nonce = $form.find('input[name="contact_nonce"]').val();

		if (!validateForm($form, $response)) {
			return;
		}

		$btn.prop('disabled', true);

		$.ajax({
			type: 'POST',
			url: (typeof mygun_auth !== 'undefined' ? mygun_auth.ajax_url : '/wp-admin/admin-ajax.php'),
			dataType: 'json',
			data: {
				action: 'mygun_contact_form',
				nonce: nonce,
				lang: getLang(),
				full_name: $.trim($form.find('input[name="full_name"]').val()),
				email: $.trim($form.find('input[name="email"]').val()),
				subject: $.trim($form.find('input[name="subject"]').val()),
				message: $.trim($form.find('textarea[name="message"]').val())
			}
		}).done(function (resp) {
			if (resp && resp.success) {
				$form[0].reset();
				showResponse($response, 'success', resp.data && resp.data.message ? resp.data.message : t('messages.your_message_has_been_sent_successfully'));
			} else {
				showResponse($response, 'error', resp && resp.data && resp.data.message ? resp.data.message : t('messages.failed_to_send_message_please_try_again_late'));
			}
		}).fail(function () {
			showResponse($response, 'error', t('js.something_went_wrong_please_try_again_later'));
		}).always(function () {
			$btn.prop('disabled', false);
		});
	});

})(jQuery);