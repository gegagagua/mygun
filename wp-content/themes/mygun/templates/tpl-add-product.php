<?php
/* Template Name: Add Product */

// Redirect if not logged in
if ( ! is_user_logged_in() ) {
	wp_redirect( home_url() );
	exit;
}

// Edit mode: ?edit=<product id>, only for the product's owner (or an admin).
$ap_edit_id = isset( $_GET['edit'] ) ? absint( $_GET['edit'] ) : 0;
if ( $ap_edit_id && ! mygun_user_can_manage_product( $ap_edit_id ) ) {
	$ap_back = mygun_page_url_by_template( 'templates/tpl-profile.php' );
	wp_safe_redirect( $ap_back ? $ap_back : home_url() );
	exit;
}

get_header();

$lang = function_exists( 'pll_current_language' ) ? pll_current_language() : 'ka';

/**
 * Current values for the form (empty when adding a new product).
 */
$ap = array(
	'title'       => '',
	'price'       => '',
	'condition'   => 'new',
	'category'    => 0,
	'location'    => '',
	'caliber'     => '',
	'firearm'     => '',
	'stock'       => '',
	'body'        => '',
	'length'      => '',
	'weight'      => '',
	'country'     => '',
	'phone'       => '',
	'description' => '',
	'thumb_url'   => '',
	'gallery'     => array(),
);

if ( $ap_edit_id ) {
	$ap_post  = get_post( $ap_edit_id );
	$ap_first = function ( $tax, $field = 'slug' ) use ( $ap_edit_id ) {
		$terms = get_the_terms( $ap_edit_id, $tax );
		return ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->$field : '';
	};

	$ap_price = get_post_meta( $ap_edit_id, '_product_price', true );
	if ( '' === $ap_price ) {
		$ap_price = get_post_meta( $ap_edit_id, '_price', true );
	}

	$ap['title']       = $ap_post->post_title;
	$ap['price']       = $ap_price;
	$ap['condition']   = get_post_meta( $ap_edit_id, '_product_condition', true ) ?: 'new';
	$ap['category']    = (int) $ap_first( 'product_cat', 'term_id' );
	$ap['location']    = $ap_first( 'mygun_location' );
	$ap['caliber']     = $ap_first( 'mygun_caliber' );
	$ap['firearm']     = $ap_first( 'mygun_firearm_type' );
	$ap['body']        = $ap_first( 'mygun_body' );
	$ap['stock']       = get_post_meta( $ap_edit_id, '_mygun_stock_included', true );
	$ap['length']      = get_post_meta( $ap_edit_id, '_mygun_length_mm', true );
	$ap['weight']      = get_post_meta( $ap_edit_id, '_mygun_weight_g', true );
	$ap['country']     = get_post_meta( $ap_edit_id, '_mygun_manufacturer_country', true );
	$ap['phone']       = get_post_meta( $ap_edit_id, '_product_phone', true );
	$ap['description'] = $ap_post->post_content;
	$ap['thumb_url']   = get_the_post_thumbnail_url( $ap_edit_id, 'product-thumb' );

	$ap_gallery_ids = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $ap_edit_id, '_product_gallery', true ) ) ) );
	foreach ( $ap_gallery_ids as $ap_gid ) {
		$ap_gurl = wp_get_attachment_image_url( $ap_gid, 'thumbnail' );
		if ( $ap_gurl ) {
			$ap['gallery'][ $ap_gid ] = $ap_gurl;
		}
	}
}

// Get product categories
$categories = get_terms( array(
	'taxonomy'   => 'product_cat',
	'hide_empty' => false,
) );
$ap_locations = get_terms( array(
	'taxonomy'   => 'mygun_location',
	'hide_empty' => false,
	'orderby'    => 'name',
	'order'      => 'ASC',
) );
// Tbilisi first.
if ( ! empty( $ap_locations ) && ! is_wp_error( $ap_locations ) ) {
	usort( $ap_locations, function ( $a, $b ) {
		return (int) ( 'tbilisi' === $b->slug ) - (int) ( 'tbilisi' === $a->slug );
	} );
}
?>

<!-- Page Title area -->
<style>
@media (min-width: 992px) {
	.page-title-area.ap-page-title { padding: 30px 0 0 0 !important; }
}
</style>
<section class="page-title-area ap-page-title" style="background:#111; padding:160px 0 40px;">
	<div class="container">
		<div class="row">
			<div class="col-sm-12 text-center">
				<h2 class="page-title-heading"><?= $ap_edit_id ? mygun_s( 'add_product.edit_product' ) : mygun_s( 'common.add_product' ); ?></h2>
				<p class="page-title-sub"><?= $ap_edit_id ? mygun_s( 'add_product.update_the_details_of_your_product' ) : mygun_s( 'add_product.fill_in_the_details_below_to_list_your_produ' ); ?></p>
			</div>
		</div>
	</div>
</section>

<!-- Add Product Form area -->
<section class="add-product-area section">
	<div class="container">
		<div class="row">
			<div class="col-md-8 offset-md-2">
				<div class="add-product-form-wrapper">

					<div class="ap-alert" id="addProductAlert"></div>

					<form id="addProductForm" enctype="multipart/form-data" novalidate>
						<?php wp_nonce_field( 'mygun_add_product_nonce', 'add_product_nonce' ); ?>
						<input type="hidden" id="product_id" name="product_id" value="<?= (int) $ap_edit_id; ?>">

						<!-- Product Name -->
						<div class="ap-form-group">
							<label for="product_title">
								<i class="fas fa-tag"></i>
								<?= mygun_s( 'add_product.product_name' ); ?> <span class="required">*</span>
							</label>
							<input type="text" class="ap-form-control" id="product_title" name="product_title" required
								value="<?= esc_attr( $ap['title'] ); ?>"
								placeholder="<?= mygun_s( 'add_product.enter_product_name' ); ?>">
						</div>

						<!-- Two columns: Price + Condition -->
						<div class="row">
							<div class="col-sm-6">
								<div class="ap-form-group">
									<label for="product_price">
										<i class="fas fa-dollar-sign"></i>
										<?= mygun_s( 'add_product.price' ); ?> (₾) <span class="required">*</span>
									</label>
									<input type="number" class="ap-form-control" id="product_price" name="product_price" required
										min="0" step="0.01"
										value="<?= esc_attr( $ap['price'] ); ?>"
										placeholder="<?= mygun_s( 'add_product.enter_price' ); ?>">
								</div>
							</div>
							<div class="col-sm-6">
								<div class="ap-form-group">
									<label for="product_condition">
										<i class="fas fa-check-circle"></i>
										<?= mygun_s( 'add_product.condition' ); ?>
									</label>
									<select class="ap-form-control" id="product_condition" name="product_condition">
										<option value="new" <?php selected( $ap['condition'], 'new' ); ?>><?= mygun_s( 'common.new' ); ?></option>
										<option value="used" <?php selected( $ap['condition'], 'used' ); ?>><?= mygun_s( 'common.used' ); ?></option>
									</select>
								</div>
							</div>
						</div>

						<!-- Two columns: Category + Location -->
						<div class="row">
							<div class="col-sm-6">
								<div class="ap-form-group">
									<label for="product_category">
										<i class="fas fa-folder"></i>
										<?= mygun_s( 'common.category' ); ?>
									</label>
									<select class="ap-form-control" id="product_category" name="product_category">
										<option value="0"><?= mygun_s( 'add_product.select_category' ); ?></option>
										<?php if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) : ?>
											<?php foreach ( $categories as $cat ) : ?>
												<option value="<?= esc_attr( $cat->term_id ); ?>" <?php selected( $ap['category'], (int) $cat->term_id ); ?>><?= esc_html( $cat->name ); ?></option>
											<?php endforeach; ?>
										<?php endif; ?>
									</select>
								</div>
							</div>
							<div class="col-sm-6">
								<div class="ap-form-group">
									<label for="mygun_location">
										<i class="fas fa-map-marker-alt"></i>
										<?= mygun_s( 'add_product.location' ); ?>
									</label>
									<select class="ap-form-control" id="mygun_location" name="mygun_location">
										<option value=""><?= mygun_s( 'add_product.not_set' ); ?></option>
										<?php if ( ! empty( $ap_locations ) && ! is_wp_error( $ap_locations ) ) : ?>
											<?php foreach ( $ap_locations as $ap_loc ) : ?>
												<option value="<?= esc_attr( $ap_loc->slug ); ?>" <?php selected( $ap['location'], $ap_loc->slug ); ?>>
													<?= esc_html( function_exists( 'mygun_product_spec_term_label' ) ? mygun_product_spec_term_label( $ap_loc, $lang ) : $ap_loc->name ); ?>
												</option>
											<?php endforeach; ?>
										<?php endif; ?>
									</select>
								</div>
							</div>
						</div>

						<?php
						$ap_calibers = get_terms( array(
							'taxonomy'   => 'mygun_caliber',
							'hide_empty' => false,
							'orderby'    => 'name',
							'order'      => 'ASC',
						) );
						$ap_firearm_types = get_terms( array(
							'taxonomy'   => 'mygun_firearm_type',
							'hide_empty' => false,
							'orderby'    => 'name',
							'order'      => 'ASC',
						) );
						$ap_bodies = get_terms( array(
							'taxonomy'   => 'mygun_body',
							'hide_empty' => false,
							'orderby'    => 'name',
							'order'      => 'ASC',
						) );
						?>
						<div class="row">
							<div class="col-sm-6">
								<div class="ap-form-group">
									<label for="mygun_caliber">
										<i class="fas fa-bullseye"></i>
										<?= mygun_s( 'add_product.caliber' ); ?>
									</label>
									<select class="ap-form-control" id="mygun_caliber" name="mygun_caliber">
										<option value=""><?= mygun_s( 'add_product.not_set' ); ?></option>
										<?php if ( ! empty( $ap_calibers ) && ! is_wp_error( $ap_calibers ) ) : ?>
											<?php foreach ( $ap_calibers as $ap_term ) : ?>
												<option value="<?= esc_attr( $ap_term->slug ); ?>" <?php selected( $ap['caliber'], $ap_term->slug ); ?>>
													<?= esc_html( function_exists( 'mygun_product_spec_term_label' ) ? mygun_product_spec_term_label( $ap_term, $lang ) : $ap_term->name ); ?>
												</option>
											<?php endforeach; ?>
										<?php endif; ?>
									</select>
								</div>
							</div>
							<div class="col-sm-6">
								<div class="ap-form-group">
									<label for="mygun_firearm_type">
										<i class="fas fa-crosshairs"></i>
										<?= mygun_s( 'add_product.firearm_type' ); ?>
									</label>
									<select class="ap-form-control" id="mygun_firearm_type" name="mygun_firearm_type">
										<option value=""><?= mygun_s( 'add_product.not_set' ); ?></option>
										<?php if ( ! empty( $ap_firearm_types ) && ! is_wp_error( $ap_firearm_types ) ) : ?>
											<?php foreach ( $ap_firearm_types as $ap_term ) : ?>
												<option value="<?= esc_attr( $ap_term->slug ); ?>" <?php selected( $ap['firearm'], $ap_term->slug ); ?>>
													<?= esc_html( function_exists( 'mygun_product_spec_term_label' ) ? mygun_product_spec_term_label( $ap_term, $lang ) : $ap_term->name ); ?>
												</option>
											<?php endforeach; ?>
										<?php endif; ?>
									</select>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-sm-6">
								<div class="ap-form-group">
									<label for="mygun_stock_included">
										<i class="fas fa-grip-lines-vertical"></i>
										<?= mygun_s( 'add_product.stock_buttstock' ); ?>
									</label>
									<select class="ap-form-control" id="mygun_stock_included" name="mygun_stock_included">
										<option value=""><?= mygun_s( 'add_product.not_set' ); ?></option>
										<option value="yes" <?php selected( $ap['stock'], 'yes' ); ?>><?= mygun_s( 'common.yes' ); ?></option>
										<option value="no" <?php selected( $ap['stock'], 'no' ); ?>><?= mygun_s( 'common.no' ); ?></option>
									</select>
								</div>
							</div>
							<div class="col-sm-6">
								<div class="ap-form-group">
									<label for="mygun_body">
										<i class="fas fa-cube"></i>
										<?= mygun_s( 'add_product.body' ); ?>
									</label>
									<select class="ap-form-control" id="mygun_body" name="mygun_body">
										<option value=""><?= mygun_s( 'add_product.not_set' ); ?></option>
										<?php if ( ! empty( $ap_bodies ) && ! is_wp_error( $ap_bodies ) ) : ?>
											<?php foreach ( $ap_bodies as $ap_term ) : ?>
												<option value="<?= esc_attr( $ap_term->slug ); ?>" <?php selected( $ap['body'], $ap_term->slug ); ?>>
													<?= esc_html( function_exists( 'mygun_product_spec_term_label' ) ? mygun_product_spec_term_label( $ap_term, $lang ) : $ap_term->name ); ?>
												</option>
											<?php endforeach; ?>
										<?php endif; ?>
									</select>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-sm-6">
								<div class="ap-form-group">
									<label for="mygun_length_mm">
										<i class="fas fa-ruler-horizontal"></i>
										<?= mygun_s( 'add_product.length_mm' ); ?>
									</label>
									<input type="number" class="ap-form-control" id="mygun_length_mm" name="mygun_length_mm" min="0" step="1"
										value="<?= esc_attr( $ap['length'] ); ?>"
										placeholder="<?= mygun_s( 'add_product.optional' ); ?>">
								</div>
							</div>
							<div class="col-sm-6">
								<div class="ap-form-group">
									<label for="mygun_weight_g">
										<i class="fas fa-weight-hanging"></i>
										<?= mygun_s( 'add_product.weight_g' ); ?>
									</label>
									<input type="number" class="ap-form-control" id="mygun_weight_g" name="mygun_weight_g" min="0" step="1"
										value="<?= esc_attr( $ap['weight'] ); ?>"
										placeholder="<?= mygun_s( 'add_product.optional' ); ?>">
								</div>
							</div>
						</div>

						<?php
						$ap_countries = function_exists( 'mygun_manufacturer_country_choices' ) ? mygun_manufacturer_country_choices() : array();
						?>
						<div class="ap-form-group">
							<label for="mygun_manufacturer_country">
								<i class="fas fa-globe"></i>
								<?= mygun_s( 'common.country_of_manufacture' ); ?>
							</label>
							<select class="ap-form-control" id="mygun_manufacturer_country" name="mygun_manufacturer_country">
								<option value=""><?= mygun_s( 'add_product.not_set' ); ?></option>
								<?php foreach ( $ap_countries as $cc_slug => $cc_pair ) : ?>
									<option value="<?= esc_attr( $cc_slug ); ?>" <?php selected( $ap['country'], $cc_slug ); ?>>
										<?= esc_html( mygun_manufacturer_country_label( $cc_slug, $lang ) ); ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>

						<!-- Phone -->
						<div class="ap-form-group">
							<label for="product_phone">
								<i class="fas fa-phone"></i>
								<?= mygun_s( 'common.phone_number' ); ?> <span class="required">*</span>
							</label>
							<input type="tel" class="ap-form-control" id="product_phone" name="product_phone" required
								value="<?= esc_attr( $ap['phone'] ); ?>"
								placeholder="<?= mygun_s( 'common.enter_phone_number' ); ?>">
						</div>

						<!-- Description -->
						<div class="ap-form-group">
							<label for="product_description">
								<i class="fas fa-align-left"></i>
								<?= mygun_s( 'add_product.description' ); ?> <span class="required">*</span>
							</label>
							<textarea class="ap-form-control" id="product_description" name="product_description" rows="6" required
								placeholder="<?= mygun_s( 'add_product.describe_your_product_in_detail' ); ?>"><?= esc_textarea( $ap['description'] ); ?></textarea>
						</div>

						<!-- Main Image -->
						<div class="ap-form-group">
							<label>
								<i class="fas fa-camera"></i>
								<?= mygun_s( 'add_product.main_image' ); ?> <span class="required">*</span>
							</label>
							<div class="ap-file-upload" id="mainImageUpload" data-has-existing="<?= $ap['thumb_url'] ? '1' : '0'; ?>">
								<input type="file" id="product_image" name="product_image" accept="image/*" class="ap-file-input">
								<div class="ap-file-placeholder" id="mainImagePlaceholder"<?= $ap['thumb_url'] ? ' style="display:none;"' : ''; ?>>
									<i class="fas fa-cloud-upload-alt"></i>
									<p><?= mygun_s( 'add_product.click_or_drag_to_upload_main_image' ); ?></p>
									<span><?= mygun_s( 'add_product.jpg_png_webp_max_5mb' ); ?></span>
								</div>
								<div class="ap-file-preview" id="mainImagePreview"<?= $ap['thumb_url'] ? '' : ' style="display:none;"'; ?>>
									<img src="<?= esc_url( $ap['thumb_url'] ); ?>" alt="" id="mainImagePreviewImg">
									<button type="button" class="ap-remove-image" data-target="main"><i class="fas fa-times"></i></button>
								</div>
							</div>
						</div>

						<!-- Gallery Images -->
						<div class="ap-form-group">
							<label>
								<i class="fas fa-images"></i>
								<?= mygun_s( 'add_product.gallery_images' ); ?>
								<small>(<?= mygun_s( 'add_product.up_to_5_images' ); ?>)</small>
							</label>
							<div class="ap-file-upload ap-gallery-upload" id="galleryUpload">
								<input type="file" id="product_gallery" name="product_gallery[]" accept="image/*" multiple class="ap-file-input" data-max="5">
								<div class="ap-file-placeholder" id="galleryPlaceholder"<?= $ap['gallery'] ? ' style="display:none;"' : ''; ?>>
									<i class="fas fa-cloud-upload-alt"></i>
									<p><?= mygun_s( 'add_product.click_or_drag_to_upload_gallery_images' ); ?></p>
									<span><?= mygun_s( 'add_product.jpg_png_webp_max_5mb_each' ); ?></span>
								</div>
								<div class="ap-gallery-preview" id="galleryPreview">
									<?php foreach ( $ap['gallery'] as $ap_gid => $ap_gurl ) : ?>
										<div class="gallery-thumb" data-existing-id="<?= (int) $ap_gid; ?>">
											<img src="<?= esc_url( $ap_gurl ); ?>" alt="">
											<button type="button" class="ap-remove-image" data-target="gallery-existing"><i class="fas fa-times"></i></button>
										</div>
									<?php endforeach; ?>
								</div>
							</div>
						</div>

						<!-- Submit -->
						<button type="submit" class="ap-submit-btn" id="addProductSubmit">
							<?php if ( $ap_edit_id ) : ?>
								<span class="btn-text"><i class="fas fa-save"></i> <?= mygun_s( 'profile.save_changes' ); ?></span>
								<span class="btn-loader" style="display:none;"><i class="fas fa-spinner fa-spin"></i> <?= mygun_s( 'profile.saving' ); ?></span>
							<?php else : ?>
								<span class="btn-text"><i class="fas fa-plus-circle"></i> <?= mygun_s( 'common.add_product' ); ?></span>
								<span class="btn-loader" style="display:none;"><i class="fas fa-spinner fa-spin"></i> <?= mygun_s( 'add_product.adding' ); ?></span>
							<?php endif; ?>
						</button>

					</form>
				</div>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
