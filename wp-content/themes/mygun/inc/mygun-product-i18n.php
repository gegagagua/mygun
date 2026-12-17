<?php
/**
 * English / Russian translations for products and product categories.
 *
 * Products are not Polylang-translated posts, so each product keeps one post
 * (Georgian) and stores its other languages in meta:
 *   _mygun_title_en, _mygun_title_ru, _mygun_desc_en, _mygun_desc_ru
 * Product categories store their names in term meta: mygun_name_en, mygun_name_ru.
 *
 * On /en/ and /ru/ pages these replace the Georgian text; when a translation
 * is empty the Georgian original is shown.
 *
 * @package mygun
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Languages that have translation fields (Georgian is the original).
 *
 * @return array
 */
function mygun_i18n_langs() {
	return array(
		'en' => 'English',
		'ru' => 'Русский',
	);
}

/**
 * Language to display, or '' when the original (Georgian) should be used.
 *
 * @return string
 */
function mygun_i18n_target_lang() {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return '';
	}
	$lang = '';
	if ( wp_doing_ajax() && isset( $_REQUEST['lang'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$lang = sanitize_key( wp_unslash( $_REQUEST['lang'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	} elseif ( function_exists( 'pll_current_language' ) ) {
		$lang = (string) pll_current_language();
	}
	return isset( mygun_i18n_langs()[ $lang ] ) ? $lang : '';
}

/**
 * Translated product field for the current language ('' if none).
 *
 * @param int    $post_id
 * @param string $field   'title' or 'desc'.
 * @param string $lang    Optional; defaults to the current language.
 * @return string
 */
function mygun_product_tr( $post_id, $field, $lang = null ) {
	$lang = null === $lang ? mygun_i18n_target_lang() : $lang;
	if ( '' === $lang || ! $post_id ) {
		return '';
	}
	return trim( (string) get_post_meta( $post_id, '_mygun_' . $field . '_' . $lang, true ) );
}

/**
 * Product description in the current language (raw, unformatted).
 *
 * @param int|WP_Post $post
 * @return string
 */
function mygun_product_description( $post ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	$tr = 'product' === $post->post_type ? mygun_product_tr( $post->ID, 'desc' ) : '';
	return '' !== $tr ? $tr : $post->post_content;
}

/* ------------------------------------------------------------------ *
 * Front-end output
 * ------------------------------------------------------------------ */

add_filter( 'the_title', function ( $title, $post_id = 0 ) {
	if ( $post_id && 'product' === get_post_type( $post_id ) ) {
		$tr = mygun_product_tr( $post_id, 'title' );
		if ( '' !== $tr ) {
			return esc_html( $tr );
		}
	}
	return $title;
}, 10, 2 );

// Swap the description before WordPress formats it (wpautop etc. run later).
add_filter( 'the_content', function ( $content ) {
	$post = get_post();
	if ( $post && 'product' === $post->post_type && $content === $post->post_content ) {
		$tr = mygun_product_tr( $post->ID, 'desc' );
		if ( '' !== $tr ) {
			return $tr;
		}
	}
	return $content;
}, 1 );

add_filter( 'get_term', function ( $term, $taxonomy ) {
	if ( 'product_cat' !== $taxonomy || ! ( $term instanceof WP_Term ) ) {
		return $term;
	}
	$lang = mygun_i18n_target_lang();
	if ( '' === $lang ) {
		return $term;
	}
	$name = trim( (string) get_term_meta( $term->term_id, 'mygun_name_' . $lang, true ) );
	if ( '' !== $name ) {
		$term       = clone $term;
		$term->name = $name;
	}
	return $term;
}, 10, 2 );

// Yoast builds product titles from the raw post title, so translate it there too.
add_filter( 'wpseo_title', function ( $title ) {
	if ( is_singular( 'product' ) ) {
		$id = get_queried_object_id();
		$tr = mygun_product_tr( $id, 'title' );
		if ( '' !== $tr ) {
			$orig = get_post_field( 'post_title', $id );
			if ( $orig && false !== strpos( $title, $orig ) ) {
				return str_replace( $orig, $tr, $title );
			}
		}
	}
	return $title;
}, 20 );

/* ------------------------------------------------------------------ *
 * Admin: product meta box
 * ------------------------------------------------------------------ */

add_action( 'add_meta_boxes_product', function () {
	add_meta_box( 'mygun-product-i18n', 'Translations (EN / RU)', 'mygun_product_i18n_box', 'product', 'normal', 'high' );
} );

/**
 * @param WP_Post $post
 */
function mygun_product_i18n_box( $post ) {
	wp_nonce_field( 'mygun_product_i18n', 'mygun_product_i18n_nonce' );
	echo '<p class="description">Leave empty to show the Georgian text in that language.</p>';
	foreach ( mygun_i18n_langs() as $code => $label ) {
		$title = get_post_meta( $post->ID, '_mygun_title_' . $code, true );
		$desc  = get_post_meta( $post->ID, '_mygun_desc_' . $code, true );
		printf( '<h4 style="margin:16px 0 6px">%s</h4>', esc_html( $label ) );
		printf(
			'<p><label>Title<br><input type="text" class="widefat" name="mygun_title_%1$s" value="%2$s"></label></p>',
			esc_attr( $code ),
			esc_attr( $title )
		);
		printf(
			'<p><label>Description<br><textarea class="widefat" rows="5" name="mygun_desc_%1$s">%2$s</textarea></label></p>',
			esc_attr( $code ),
			esc_textarea( $desc )
		);
	}
}

add_action( 'save_post_product', function ( $post_id ) {
	if ( ! isset( $_POST['mygun_product_i18n_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mygun_product_i18n_nonce'] ) ), 'mygun_product_i18n' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array_keys( mygun_i18n_langs() ) as $code ) {
		if ( isset( $_POST[ 'mygun_title_' . $code ] ) ) {
			update_post_meta( $post_id, '_mygun_title_' . $code, sanitize_text_field( wp_unslash( $_POST[ 'mygun_title_' . $code ] ) ) );
		}
		if ( isset( $_POST[ 'mygun_desc_' . $code ] ) ) {
			update_post_meta( $post_id, '_mygun_desc_' . $code, wp_kses_post( wp_unslash( $_POST[ 'mygun_desc_' . $code ] ) ) );
		}
	}
} );

/* ------------------------------------------------------------------ *
 * Admin: category name fields
 * ------------------------------------------------------------------ */

add_action( 'product_cat_add_form_fields', function () {
	foreach ( mygun_i18n_langs() as $code => $label ) {
		printf(
			'<div class="form-field"><label for="mygun_name_%1$s">Name (%2$s)</label><input type="text" id="mygun_name_%1$s" name="mygun_name_%1$s" value=""></div>',
			esc_attr( $code ),
			esc_html( $label )
		);
	}
} );

add_action( 'product_cat_edit_form_fields', function ( $term ) {
	foreach ( mygun_i18n_langs() as $code => $label ) {
		printf(
			'<tr class="form-field"><th scope="row"><label for="mygun_name_%1$s">Name (%2$s)</label></th><td><input type="text" id="mygun_name_%1$s" name="mygun_name_%1$s" value="%3$s"></td></tr>',
			esc_attr( $code ),
			esc_html( $label ),
			esc_attr( get_term_meta( $term->term_id, 'mygun_name_' . $code, true ) )
		);
	}
} );

$mygun_save_cat_names = function ( $term_id ) {
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	foreach ( array_keys( mygun_i18n_langs() ) as $code ) {
		if ( isset( $_POST[ 'mygun_name_' . $code ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- core term form nonce already checked.
			update_term_meta( $term_id, 'mygun_name_' . $code, sanitize_text_field( wp_unslash( $_POST[ 'mygun_name_' . $code ] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
		}
	}
};
add_action( 'created_product_cat', $mygun_save_cat_names );
add_action( 'edited_product_cat', $mygun_save_cat_names );

/* ------------------------------------------------------------------ *
 * Language-aware product URLs: /en/product/<slug>/ and /ru/product/<slug>/
 * Products are not Polylang posts, so without this every product page
 * opened in Georgian.
 * ------------------------------------------------------------------ */

add_action( 'init', function () {
	$langs = implode( '|', array_keys( mygun_i18n_langs() ) );
	add_rewrite_rule( '^(' . $langs . ')/product/([^/]+)/?$', 'index.php?lang=$matches[1]&product=$matches[2]', 'top' );
}, 20 );

/**
 * Product URL for a language ('' or 'ka' gives the plain Georgian URL).
 *
 * @param string $url  Plain product permalink.
 * @param string $lang
 * @return string
 */
function mygun_product_url_for_lang( $url, $lang ) {
	$base = trailingslashit( get_option( 'home' ) );
	$url  = preg_replace( '#^' . preg_quote( $base, '#' ) . '(?:(?:' . implode( '|', array_keys( mygun_i18n_langs() ) ) . ')/)?#', $base, $url );
	if ( isset( mygun_i18n_langs()[ $lang ] ) ) {
		$url = $base . $lang . '/' . substr( $url, strlen( $base ) );
	}
	return $url;
}

add_filter( 'post_type_link', function ( $url, $post ) {
	if ( 'product' !== $post->post_type || 'publish' !== $post->post_status ) {
		return $url;
	}
	$lang = mygun_i18n_target_lang();
	return '' === $lang ? $url : mygun_product_url_for_lang( $url, $lang );
}, 20, 2 );

// Language switcher on a product page should stay on the same product.
add_filter( 'pll_the_language_link', function ( $url, $slug ) {
	if ( is_singular( 'product' ) ) {
		$plain = get_option( 'home' ) . '/?p=' . get_queried_object_id();
		$link  = get_post_permalink( get_queried_object_id(), false, false );
		return mygun_product_url_for_lang( $link ? $link : $plain, $slug );
	}
	return $url;
}, 10, 2 );
