(function ($) {
	'use strict';

	var lang = mygun_auth.lang || 'ka';
	var isEdit = parseInt($('#product_id').val(), 10) > 0;
	var MAX_GALLERY = 5;

	function t(key) {
		var dict = (typeof mygun_auth !== 'undefined' && mygun_auth.i18n) ? mygun_auth.i18n : {};
		return Object.prototype.hasOwnProperty.call(dict, key) ? dict[key] : key;
	}

	/* ========================================
	   Alert Helper
	   ======================================== */
	function showAlert(type, message) {
		var $alert = $('#addProductAlert');
		$alert.removeClass('alert-success alert-error').addClass('alert-' + type).html(message).show();
		$('html, body').animate({ scrollTop: $alert.offset().top - 150 }, 300);
	}

	function hideAlert() {
		$('#addProductAlert').removeClass('alert-success alert-error').html('').hide();
	}

	/* ========================================
	   Main Image Preview
	   ======================================== */
	$('#product_image').on('change', function () {
		var file = this.files[0];
		if (!file) return;

		if (!file.type.match('image.*')) {
			showAlert('error', t('js.please_select_an_image_file'));
			$(this).val('');
			return;
		}

		if (file.size > 5 * 1024 * 1024) {
			showAlert('error', t('js.image_must_be_less_than_5mb'));
			$(this).val('');
			return;
		}

		var reader = new FileReader();
		reader.onload = function (e) {
			$('#mainImagePreviewImg').attr('src', e.target.result);
			$('#mainImagePreview').show();
			$('#mainImagePlaceholder').hide();
		};
		reader.readAsDataURL(file);
	});

	// Remove main image
	$(document).on('click', '.ap-remove-image[data-target="main"]', function (e) {
		e.preventDefault();
		e.stopPropagation();
		$('#product_image').val('');
		$('#mainImageUpload').attr('data-has-existing', '0');
		$('#mainImagePreviewImg').attr('src', '');
		$('#mainImagePreview').hide();
		$('#mainImagePlaceholder').show();
	});

	/* ========================================
	   Gallery Images Preview
	   ======================================== */
	var galleryFiles = [];

	function existingGalleryCount() {
		return $('#galleryPreview .gallery-thumb[data-existing-id]').length;
	}

	function newGalleryCount() {
		return galleryFiles.filter(function (f) { return f; }).length;
	}

	function togglePlaceholder() {
		$('#galleryPlaceholder').toggle(existingGalleryCount() + newGalleryCount() === 0);
	}

	$('#product_gallery').on('change', function () {
		var files = Array.from(this.files);
		$(this).val('');

		if (existingGalleryCount() + newGalleryCount() + files.length > MAX_GALLERY) {
			showAlert('error', t('js.maximum_5_gallery_images_allowed'));
			return;
		}

		files.forEach(function (file) {
			if (!file.type.match('image.*')) return;
			if (file.size > 5 * 1024 * 1024) {
				showAlert('error', t('js.image_must_be_less_than_5mb'));
				return;
			}

			var idx = galleryFiles.push(file) - 1;
			var $thumb = $('<div class="gallery-thumb"><img src="" alt=""><button type="button" class="ap-remove-image" data-target="gallery"><i class="fas fa-times"></i></button></div>');
			$thumb.attr('data-index', idx);
			$('#galleryPreview').append($thumb);

			var reader = new FileReader();
			reader.onload = function (e) {
				$thumb.find('img').attr('src', e.target.result);
			};
			reader.readAsDataURL(file);
		});

		togglePlaceholder();
	});

	// Remove a newly picked gallery image
	$(document).on('click', '.ap-remove-image[data-target="gallery"]', function (e) {
		e.preventDefault();
		e.stopPropagation();
		var $thumb = $(this).closest('.gallery-thumb');
		galleryFiles[parseInt($thumb.attr('data-index'), 10)] = null;
		$thumb.remove();
		togglePlaceholder();
	});

	// Remove an image that was already saved (edit mode)
	$(document).on('click', '.ap-remove-image[data-target="gallery-existing"]', function (e) {
		e.preventDefault();
		e.stopPropagation();
		$(this).closest('.gallery-thumb').remove();
		togglePlaceholder();
	});

	/* ========================================
	   Drag & Drop
	   ======================================== */
	$('.ap-file-upload').on('dragover dragenter', function (e) {
		e.preventDefault();
		$(this).addClass('dragover');
	}).on('dragleave drop', function (e) {
		e.preventDefault();
		$(this).removeClass('dragover');
	});

	/* ========================================
	   Form Submit
	   ======================================== */
	$('#addProductForm').on('submit', function (e) {
		e.preventDefault();
		hideAlert();

		var title       = $.trim($('#product_title').val());
		var price       = $.trim($('#product_price').val());
		var description = $.trim($('#product_description').val());
		var mainImage   = $('#product_image')[0].files[0];

		// Validate
		$('.ap-form-control').removeClass('error');

		if (!title) {
			$('#product_title').addClass('error');
			showAlert('error', t('messages.please_enter_a_product_name'));
			return;
		}

		if (!price || isNaN(price) || parseFloat(price) < 0) {
			$('#product_price').addClass('error');
			showAlert('error', t('messages.please_enter_a_valid_price'));
			return;
		}

		if (!$.trim($('#product_phone').val())) {
			$('#product_phone').addClass('error');
			showAlert('error', t('messages.please_enter_a_phone_number'));
			return;
		}

		if (!description) {
			$('#product_description').addClass('error');
			showAlert('error', t('messages.please_enter_a_description'));
			return;
		}

		if (!mainImage && $('#mainImageUpload').attr('data-has-existing') !== '1') {
			showAlert('error', t('js.please_upload_a_main_image'));
			return;
		}

		// Build FormData
		var formData = new FormData();
		formData.append('action', 'mygun_add_product');
		formData.append('nonce', $('[name="add_product_nonce"]').val());
		formData.append('lang', lang);
		formData.append('product_id', $('#product_id').val() || '0');
		formData.append('keep_gallery', $('#galleryPreview .gallery-thumb[data-existing-id]').map(function () {
			return $(this).attr('data-existing-id');
		}).get().join(','));
		formData.append('product_title', title);
		formData.append('product_price', price);
		formData.append('product_description', description);
		formData.append('product_category', $('#product_category').val());
		formData.append('product_condition', $('#product_condition').val());
		formData.append('mygun_location', $('#mygun_location').length ? ($('#mygun_location').val() || '') : '');
		formData.append('product_phone', $('#product_phone').val());
		formData.append('mygun_caliber', $('#mygun_caliber').val() || '');
		formData.append('mygun_firearm_type', $('#mygun_firearm_type').val() || '');
		formData.append('mygun_stock_included', $('#mygun_stock_included').length ? ($('#mygun_stock_included').val() || '') : '');
		formData.append('mygun_body', $('#mygun_body').length ? ($('#mygun_body').val() || '') : '');
		formData.append('mygun_length_mm', $('#mygun_length_mm').length ? ($('#mygun_length_mm').val() || '') : '');
		formData.append('mygun_weight_g', $('#mygun_weight_g').length ? ($('#mygun_weight_g').val() || '') : '');
		formData.append('mygun_manufacturer_country', $('#mygun_manufacturer_country').length ? ($('#mygun_manufacturer_country').val() || '') : '');
		if (mainImage) {
			formData.append('product_image', mainImage);
		}

		// Add gallery files
		galleryFiles.forEach(function (file) {
			if (file) {
				formData.append('product_gallery[]', file);
			}
		});

		var $btn = $('#addProductSubmit');
		$btn.prop('disabled', true);
		$btn.find('.btn-text').hide();
		$btn.find('.btn-loader').show();

		$.ajax({
			url: mygun_auth.ajax_url,
			type: 'POST',
			data: formData,
			processData: false,
			contentType: false,
			success: function (response) {
				if (response.success && response.data.redirect) {
					// Added or saved: show the message, then go to "My listings".
					showAlert('success', response.data.message);
					setTimeout(function () { window.location.href = response.data.redirect; }, 1200);
					return;
				} else if (response.success && isEdit) {
					showAlert('success', response.data.message);
				} else if (response.success) {
					showAlert('success', response.data.message);
					$('#addProductForm')[0].reset();
					$('#mainImagePreview').hide();
					$('#mainImagePlaceholder').show();
					$('#galleryPreview').html('');
					$('#galleryPlaceholder').show();
					galleryFiles = [];
				} else {
					showAlert('error', response.data.message);
				}
				$btn.prop('disabled', false);
				$btn.find('.btn-text').show();
				$btn.find('.btn-loader').hide();
			},
			error: function () {
				showAlert('error', t('js.an_error_occurred_please_try_again_later'));
				$btn.prop('disabled', false);
				$btn.find('.btn-text').show();
				$btn.find('.btn-loader').hide();
			}
		});
	});

})(jQuery);
