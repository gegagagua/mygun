<?php
/**
 * Product favorites (per user) and the view-count / heart overlay on product cards.
 *
 * Favorites are stored in user meta `_mygun_favorites` as an array of product IDs.
 * View counts live in post meta `_mygun_views` (see mygun_ajax_product_view()).
 *
 * @package mygun
 */

defined( 'ABSPATH' ) || exit;

/**
 * Favorite product IDs of a user (newest first).
 *
 * @param int $user_id 0 = current user.
 * @return int[]
 */
function mygun_get_favorites( $user_id = 0 ) {
	$user_id = $user_id ? (int) $user_id : get_current_user_id();
	if ( ! $user_id ) {
		return array();
	}
	$ids = get_user_meta( $user_id, '_mygun_favorites', true );
	return is_array( $ids ) ? array_values( array_unique( array_map( 'absint', $ids ) ) ) : array();
}

/**
 * @param int $product_id Product ID.
 * @return bool
 */
function mygun_is_favorite( $product_id ) {
	return in_array( (int) $product_id, mygun_get_favorites(), true );
}

/**
 * Product view count.
 *
 * @param int $product_id Product ID.
 * @return int
 */
function mygun_get_product_views( $product_id ) {
	return (int) get_post_meta( $product_id, '_mygun_views', true );
}

/**
 * Heart button. Works for guests too: the JS opens the login window.
 *
 * @param int    $product_id Product ID.
 * @param string $extra_class Extra CSS class.
 * @param bool   $with_label Show text next to the icon.
 * @return string
 */
function mygun_favorite_button( $product_id, $extra_class = '', $with_label = false ) {
	$active = mygun_is_favorite( $product_id );
	$label  = $active ? mygun_s( 'favorites.remove' ) : mygun_s( 'favorites.add' );
	$html   = '<button type="button" class="mg-fav-btn' . ( $active ? ' is-active' : '' ) . ( $extra_class ? ' ' . esc_attr( $extra_class ) : '' ) . '"'
		. ' data-product-id="' . (int) $product_id . '"'
		. ' aria-pressed="' . ( $active ? 'true' : 'false' ) . '"'
		. ' title="' . esc_attr( $label ) . '" aria-label="' . esc_attr( $label ) . '">'
		. '<i class="' . ( $active ? 'fas' : 'far' ) . ' fa-heart" aria-hidden="true"></i>';
	if ( $with_label ) {
		$html .= '<span class="mg-fav-label">' . esc_html( $label ) . '</span>';
	}
	return $html . '</button>';
}

/**
 * Overlay for product cards: view count (top-left) + heart (top-right).
 * Place it inside the card's figure (or any position:relative box around the image).
 *
 * @param int $product_id Product ID.
 * @return string
 */
function mygun_product_card_overlay( $product_id ) {
	$views = mygun_get_product_views( $product_id );
	return '<span class="mg-card-views" title="' . esc_attr( mygun_s( 'product.views' ) ) . '">'
		. '<i class="far fa-eye" aria-hidden="true"></i> '
		. '<span class="screen-reader-text">' . esc_html( mygun_s( 'product.views' ) ) . ': </span>'
		. esc_html( number_format_i18n( $views ) ) . '</span>'
		. mygun_favorite_button( $product_id, 'mg-fav-btn--card' );
}

/**
 * AJAX: add / remove a favorite. Returns the new state.
 */
function mygun_ajax_toggle_favorite() {
	if ( ! is_user_logged_in() ) {
		wp_send_json_error( array( 'login' => true ), 401 );
	}
	check_ajax_referer( 'mygun_favorites', 'nonce' );

	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	if ( ! $product_id || 'product' !== get_post_type( $product_id ) ) {
		wp_send_json_error();
	}

	$user_id = get_current_user_id();
	$ids     = mygun_get_favorites( $user_id );
	$active  = in_array( $product_id, $ids, true );

	if ( $active ) {
		$ids = array_values( array_diff( $ids, array( $product_id ) ) );
	} else {
		array_unshift( $ids, $product_id );
	}
	update_user_meta( $user_id, '_mygun_favorites', $ids );

	wp_send_json_success( array(
		'active' => ! $active,
		'count'  => count( $ids ),
		'label'  => ! $active ? mygun_s( 'favorites.remove' ) : mygun_s( 'favorites.add' ),
	) );
}
add_action( 'wp_ajax_mygun_toggle_favorite', 'mygun_ajax_toggle_favorite' );
add_action( 'wp_ajax_nopriv_mygun_toggle_favorite', 'mygun_ajax_toggle_favorite' );

/**
 * Data for assets/js/favorites.js.
 */
function mygun_favorites_inline_data() {
	?>
	<script>
		var mygun_fav = <?php echo wp_json_encode( array(
			'ajax_url'  => admin_url( 'admin-ajax.php' ),
			'nonce'     => is_user_logged_in() ? wp_create_nonce( 'mygun_favorites' ) : '',
			'logged_in' => is_user_logged_in(),
			'is_page'   => is_page_template( 'templates/tpl-favorites.php' ),
		) ); ?>;
	</script>
	<?php
}
add_action( 'wp_footer', 'mygun_favorites_inline_data', 5 );
