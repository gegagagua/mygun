<?php
/**
 * MyGun Theme Options — a self-contained, data-driven admin content manager.
 *
 * Provides a "MyGun Content" admin screen where every piece of front-end text,
 * image, list and contact detail is editable in three languages (ka / en / ru).
 *
 * Storage: a single option `mygun_options` holding an associative array.
 *   - Translatable fields:  key => array( 'ka' => '', 'en' => '', 'ru' => '' )
 *   - Plain fields (url/tel/email/image/checkbox): key => scalar
 *   - Repeaters:            key => array( 0 => array( sub_key => value, … ), … )
 *
 * Front-end helpers:
 *   mygun_opt( $key )             Localized value for the current language (with fallback).
 *   mygun_opt_img( $key, $size )  Image URL for a stored attachment id.
 *   mygun_opt_raw( $key )         The raw stored value (all languages / scalar).
 *   mygun_opt_rows( $key )        Rows of a repeater field.
 *   mygun_row( $row, $sub )       Localized value inside a repeater row.
 *   mygun_row_img( $row, $sub )   Image URL inside a repeater row.
 *
 * Fixed interface labels live in inc/mygun-strings.php (MyGun Content → UI Strings).
 *
 * @package mygun
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ------------------------------------------------------------------ *
 * Language helpers
 * ------------------------------------------------------------------ */

/**
 * The languages this theme manages content for.
 *
 * @return array slug => native label
 */
function mygun_lang_list() {
	return array(
		'ka' => 'ქართული',
		'en' => 'English',
		'ru' => 'Русский',
	);
}

/**
 * Current front-end language slug (Polylang aware). Falls back to Georgian.
 */
function mygun_current_lang() {
	$lang = function_exists( 'pll_current_language' ) ? pll_current_language() : '';
	if ( ! $lang || ! array_key_exists( $lang, mygun_lang_list() ) ) {
		$lang = 'ka';
	}
	return $lang;
}

/* ------------------------------------------------------------------ *
 * Option access
 * ------------------------------------------------------------------ */

/**
 * The full stored options array (cached per request).
 */
function mygun_options_all() {
	global $mygun_options_cache;
	if ( ! is_array( $mygun_options_cache ) ) {
		$mygun_options_cache = get_option( 'mygun_options', array() );
		if ( ! is_array( $mygun_options_cache ) ) {
			$mygun_options_cache = array();
		}
	}
	return $mygun_options_cache;
}

/**
 * Drop the per-request options cache after a save.
 */
function mygun_options_flush_cache() {
	global $mygun_options_cache;
	$mygun_options_cache = null;
}

/**
 * Raw stored value for a key (array for translatable fields, scalar otherwise).
 *
 * @param string $key
 * @param mixed  $default
 * @return mixed
 */
function mygun_opt_raw( $key, $default = '' ) {
	$all = mygun_options_all();
	return array_key_exists( $key, $all ) ? $all[ $key ] : $default;
}

/**
 * Pick the best language out of a ka/en/ru array.
 *
 * @param array       $val
 * @param string      $default
 * @param string|null $lang
 * @return string
 */
function mygun_pick_lang( $val, $default = '', $lang = null ) {
	$lang  = $lang ? $lang : mygun_current_lang();
	$order = 'ru' === $lang ? array( 'ru', 'en', 'ka' ) : array( $lang, 'ka', 'en', 'ru' );
	foreach ( $order as $l ) {
		if ( isset( $val[ $l ] ) && '' !== trim( (string) $val[ $l ] ) ) {
			return (string) $val[ $l ];
		}
	}
	return $default;
}

/**
 * Localized text value for a translatable field, with graceful fallback.
 *
 * @param string      $key
 * @param string      $default Returned when the field is entirely empty.
 * @param string|null $lang    Force a language, otherwise the current one.
 * @return string
 */
function mygun_opt( $key, $default = '', $lang = null ) {
	$val = mygun_opt_raw( $key, null );
	if ( null === $val ) {
		return $default;
	}
	if ( is_array( $val ) ) {
		return mygun_pick_lang( $val, $default, $lang );
	}
	return '' !== trim( (string) $val ) ? $val : $default;
}

/**
 * Resolve a stored image value (attachment id or URL) to a URL.
 *
 * @param mixed  $val
 * @param string $size
 * @param string $fallback
 * @return string
 */
function mygun_img_url( $val, $size = 'large', $fallback = '' ) {
	if ( is_numeric( $val ) && (int) $val > 0 ) {
		$url = wp_get_attachment_image_url( (int) $val, $size );
		if ( $url ) {
			return $url;
		}
	} elseif ( is_string( $val ) && filter_var( $val, FILTER_VALIDATE_URL ) ) {
		// Stored defaults can carry http:// — serve own-site URLs on the current
		// scheme so HTTPS pages don't load mixed content.
		if ( wp_parse_url( $val, PHP_URL_HOST ) === wp_parse_url( home_url(), PHP_URL_HOST ) ) {
			return set_url_scheme( $val );
		}
		return $val;
	}
	return $fallback;
}

/**
 * Image URL for a stored attachment id (or a fallback URL).
 *
 * @param string $key
 * @param string $size
 * @param string $fallback Absolute URL used when nothing is set.
 * @return string
 */
function mygun_opt_img( $key, $size = 'large', $fallback = '' ) {
	return mygun_img_url( mygun_opt_raw( $key, '' ), $size, $fallback );
}

/**
 * Rows of a repeater field, in order, with empty rows dropped.
 *
 * @param string $key
 * @return array<int,array<string,mixed>>
 */
function mygun_opt_rows( $key ) {
	$rows = mygun_opt_raw( $key, array() );
	if ( ! is_array( $rows ) ) {
		return array();
	}
	$out = array();
	foreach ( $rows as $row ) {
		if ( is_array( $row ) && ! mygun_row_is_empty( $row ) ) {
			$out[] = $row;
		}
	}
	return $out;
}

/**
 * Whether every value in a repeater row is blank.
 *
 * @param array $row
 * @return bool
 */
function mygun_row_is_empty( $row ) {
	foreach ( $row as $value ) {
		if ( is_array( $value ) ) {
			foreach ( $value as $v ) {
				if ( '' !== trim( (string) $v ) ) {
					return false;
				}
			}
		} elseif ( '' !== trim( (string) $value ) && '0' !== (string) $value ) {
			return false;
		}
	}
	return true;
}

/**
 * Localized value of one sub-field inside a repeater row.
 *
 * @param array       $row
 * @param string      $sub
 * @param string      $default
 * @param string|null $lang
 * @return string
 */
function mygun_row( $row, $sub, $default = '', $lang = null ) {
	if ( ! isset( $row[ $sub ] ) ) {
		return $default;
	}
	if ( is_array( $row[ $sub ] ) ) {
		return mygun_pick_lang( $row[ $sub ], $default, $lang );
	}
	return '' !== trim( (string) $row[ $sub ] ) ? (string) $row[ $sub ] : $default;
}

/**
 * Image URL of one sub-field inside a repeater row.
 *
 * @param array  $row
 * @param string $sub
 * @param string $size
 * @param string $fallback
 * @return string
 */
function mygun_row_img( $row, $sub, $size = 'large', $fallback = '' ) {
	return mygun_img_url( isset( $row[ $sub ] ) ? $row[ $sub ] : '', $size, $fallback );
}

/* ------------------------------------------------------------------ *
 * Derived settings used across the theme
 * ------------------------------------------------------------------ */

/**
 * Where the contact form is delivered. Falls back to the site admin address.
 *
 * @return string
 */
function mygun_contact_form_recipient() {
	$to = trim( (string) mygun_opt_raw( 'contact_form_email', '' ) );
	if ( '' === $to || ! is_email( $to ) ) {
		$to = trim( (string) mygun_opt_raw( 'contact_email', '' ) );
	}
	if ( '' === $to || ! is_email( $to ) ) {
		$to = get_option( 'admin_email' );
	}
	return $to;
}

/**
 * Fallback product image (Media Library pick, then the bundled placeholder).
 *
 * @return string
 */
function mygun_placeholder_product_image() {
	return mygun_opt_img(
		'placeholder_product',
		'large',
		get_template_directory_uri() . '/assets/images/products/1.jpg'
	);
}

/* ------------------------------------------------------------------ *
 * Schema — the single source of truth for every editable field
 * ------------------------------------------------------------------ */

/**
 * Field schema grouped into admin tabs.
 *
 * Field types: text, textarea, url, email, tel, image, checkbox, html, code,
 * select, sep, repeater.
 * `i18n => true` renders one input per language and stores an array.
 *
 * @return array
 */
function mygun_options_schema() {
	$schema = array(

		'general' => array(
			'label'  => __( 'General & Contact', 'mygun' ),
			'icon'   => 'dashicons-admin-generic',
			'fields' => array(
				array( 'key' => 'site_logo', 'label' => 'Logo', 'type' => 'image' ),
				array( 'key' => 'site_logo_light', 'label' => 'Logo (footer / light)', 'type' => 'image' ),
				array( 'key' => 'placeholder_product', 'label' => 'Fallback product image', 'type' => 'image', 'desc' => 'Shown for products that have no image of their own.' ),
				array( 'key' => 'contact_sep', 'label' => '— Contact details —', 'type' => 'sep' ),
				array( 'key' => 'contact_phone', 'label' => 'Phone', 'type' => 'tel' ),
				array( 'key' => 'contact_phone2', 'label' => 'Phone (secondary)', 'type' => 'tel' ),
				array( 'key' => 'contact_email', 'label' => 'Email', 'type' => 'email' ),
				array( 'key' => 'contact_form_email', 'label' => 'Contact form recipient', 'type' => 'email', 'desc' => 'Where contact-form messages are delivered. Falls back to the address above, then the site admin address.' ),
				array( 'key' => 'contact_address', 'label' => 'Address', 'type' => 'text', 'i18n' => true ),
				array( 'key' => 'contact_hours', 'label' => 'Working hours', 'type' => 'text', 'i18n' => true ),
				array( 'key' => 'social_sep', 'label' => '— Social links —', 'type' => 'sep' ),
				array(
					'key'        => 'social_links',
					'label'      => 'Social links',
					'type'       => 'repeater',
					'item_label' => 'Link',
					'desc'       => 'Shown in the footer, in this order. Rows with no URL are skipped. The icon is a Font Awesome class.',
					'fields'     => array(
						array( 'key' => 'icon', 'label' => 'Icon class', 'type' => 'text', 'placeholder' => 'fab fa-facebook-f' ),
						array( 'key' => 'url', 'label' => 'URL', 'type' => 'url' ),
						array( 'key' => 'title', 'label' => 'Title (tooltip)', 'type' => 'text', 'i18n' => true ),
					),
				),
			),
		),

		'hero' => array(
			'label'  => __( 'Homepage — Hero Slider', 'mygun' ),
			'icon'   => 'dashicons-images-alt2',
			'fields' => array(
				array(
					'key'        => 'hero_slides',
					'label'      => 'Slides',
					'type'       => 'repeater',
					'item_label' => 'Slide',
					'desc'       => 'Add as many slides as you need; they appear in this order.',
					'fields'     => array(
						array( 'key' => 'image', 'label' => 'Background image', 'type' => 'image' ),
						array( 'key' => 'title', 'label' => 'Title', 'type' => 'text', 'i18n' => true ),
						array( 'key' => 'subtitle', 'label' => 'Subtitle', 'type' => 'textarea', 'i18n' => true ),
						array(
							'key'     => 'align',
							'label'   => 'Text alignment',
							'type'    => 'select',
							'choices' => array(
								'text-center' => 'Center',
								'text-left'   => 'Left',
								'text-right'  => 'Right',
							),
						),
						array( 'key' => 'btn1_text', 'label' => 'Button 1 text', 'type' => 'text', 'i18n' => true ),
						array( 'key' => 'btn1_url', 'label' => 'Button 1 URL', 'type' => 'url' ),
						array( 'key' => 'btn2_text', 'label' => 'Button 2 text', 'type' => 'text', 'i18n' => true ),
						array( 'key' => 'btn2_url', 'label' => 'Button 2 URL', 'type' => 'url' ),
					),
				),
			),
		),

		'home_products' => array(
			'label'  => __( 'Homepage — Products', 'mygun' ),
			'icon'   => 'dashicons-cart',
			'fields' => array(
				array( 'key' => 'products_heading', 'label' => 'Section heading', 'type' => 'text', 'i18n' => true ),
				array( 'key' => 'products_subheading', 'label' => 'Section subheading', 'type' => 'textarea', 'i18n' => true ),
				array( 'key' => 'products_btn', 'label' => 'Button text', 'type' => 'text', 'i18n' => true ),
			),
		),

		'home_about' => array(
			'label'  => __( 'Homepage — Who We Are', 'mygun' ),
			'icon'   => 'dashicons-groups',
			'fields' => array(
				array( 'key' => 'about_heading', 'label' => 'Heading', 'type' => 'text', 'i18n' => true ),
				array( 'key' => 'about_text1', 'label' => 'Intro paragraph', 'type' => 'textarea', 'i18n' => true ),
				array( 'key' => 'about_quote', 'label' => 'Highlighted quote', 'type' => 'textarea', 'i18n' => true ),
				array( 'key' => 'about_text2', 'label' => 'Closing paragraph', 'type' => 'textarea', 'i18n' => true ),
				array( 'key' => 'about_btn1_text', 'label' => 'Button 1 text', 'type' => 'text', 'i18n' => true ),
				array( 'key' => 'about_btn1_url', 'label' => 'Button 1 URL', 'type' => 'url' ),
				array( 'key' => 'about_btn2_text', 'label' => 'Button 2 text', 'type' => 'text', 'i18n' => true ),
				array( 'key' => 'about_btn2_url', 'label' => 'Button 2 URL', 'type' => 'url' ),
				array( 'key' => 'about_services_sep', 'label' => '— Service cards —', 'type' => 'sep' ),
				array(
					'key'        => 'about_services',
					'label'      => 'Service cards',
					'type'       => 'repeater',
					'item_label' => 'Service',
					'fields'     => array(
						array( 'key' => 'title', 'label' => 'Title', 'type' => 'text', 'i18n' => true ),
						array( 'key' => 'url', 'label' => 'Link URL', 'type' => 'url' ),
						array( 'key' => 'icon', 'label' => 'Icon image', 'type' => 'image' ),
					),
				),
			),
		),

		'home_gallery' => array(
			'label'  => __( 'Homepage — Gallery', 'mygun' ),
			'icon'   => 'dashicons-format-gallery',
			'fields' => array(
				array( 'key' => 'gallery_heading', 'label' => 'Heading', 'type' => 'text', 'i18n' => true ),
				array( 'key' => 'gallery_subheading', 'label' => 'Subheading', 'type' => 'textarea', 'i18n' => true ),
				array(
					'key'        => 'gallery_items',
					'label'      => 'Images',
					'type'       => 'repeater',
					'item_label' => 'Image',
					'desc'       => 'The first two images render wide, the rest in three-up rows.',
					'fields'     => array(
						array( 'key' => 'image', 'label' => 'Image', 'type' => 'image' ),
						array( 'key' => 'title', 'label' => 'Title', 'type' => 'text', 'i18n' => true ),
						array( 'key' => 'desc', 'label' => 'Description', 'type' => 'text', 'i18n' => true ),
					),
				),
			),
		),

		'home_training' => array(
			'label'  => __( 'Homepage — Training', 'mygun' ),
			'icon'   => 'dashicons-awards',
			'fields' => array(
				array( 'key' => 'training_enabled', 'label' => 'Enable training form (uncheck = "Coming soon")', 'type' => 'checkbox' ),
				array( 'key' => 'training_badge', 'label' => '"Coming soon" badge text', 'type' => 'text', 'i18n' => true ),
				array( 'key' => 'training_heading', 'label' => 'Heading', 'type' => 'text', 'i18n' => true ),
				array( 'key' => 'training_text1', 'label' => 'Intro paragraph', 'type' => 'textarea', 'i18n' => true ),
				array( 'key' => 'training_phone', 'label' => 'Phone (displayed big)', 'type' => 'tel', 'desc' => 'Leave empty to use the main contact phone.' ),
				array( 'key' => 'training_text2', 'label' => 'Second paragraph', 'type' => 'textarea', 'i18n' => true ),
				array( 'key' => 'training_features_sep', 'label' => '— Feature list —', 'type' => 'sep' ),
				array(
					'key'        => 'training_features',
					'label'      => 'Features',
					'type'       => 'repeater',
					'item_label' => 'Feature',
					'fields'     => array(
						array( 'key' => 'text', 'label' => 'Text', 'type' => 'text', 'i18n' => true ),
					),
				),
				array( 'key' => 'training_plans_sep', 'label' => '— Form dropdowns —', 'type' => 'sep' ),
				array(
					'key'        => 'training_plans',
					'label'      => 'Training plan options',
					'type'       => 'repeater',
					'item_label' => 'Plan',
					'fields'     => array(
						array( 'key' => 'text', 'label' => 'Option text', 'type' => 'text', 'i18n' => true ),
					),
				),
				array(
					'key'        => 'training_genders',
					'label'      => 'Gender options',
					'type'       => 'repeater',
					'item_label' => 'Option',
					'fields'     => array(
						array( 'key' => 'text', 'label' => 'Option text', 'type' => 'text', 'i18n' => true ),
					),
				),
			),
		),

		'home_news' => array(
			'label'  => __( 'Homepage — News', 'mygun' ),
			'icon'   => 'dashicons-megaphone',
			'fields' => array(
				array( 'key' => 'news_heading', 'label' => 'Heading', 'type' => 'text', 'i18n' => true ),
				array( 'key' => 'news_subheading', 'label' => 'Subheading', 'type' => 'textarea', 'i18n' => true ),
			),
		),

		'home_subscribe' => array(
			'label'  => __( 'Homepage — Subscribe', 'mygun' ),
			'icon'   => 'dashicons-email-alt',
			'fields' => array(
				array( 'key' => 'subscribe_heading', 'label' => 'Heading', 'type' => 'text', 'i18n' => true ),
				array( 'key' => 'subscribe_text', 'label' => 'Text', 'type' => 'text', 'i18n' => true ),
				array( 'key' => 'subscribe_btn', 'label' => 'Button text', 'type' => 'text', 'i18n' => true ),
			),
		),

		'footer' => array(
			'label'  => __( 'Footer', 'mygun' ),
			'icon'   => 'dashicons-align-wide',
			'fields' => array(
				array( 'key' => 'footer_about', 'label' => 'About text', 'type' => 'textarea', 'i18n' => true ),
				array( 'key' => 'footer_about_btn', 'label' => 'About button text', 'type' => 'text', 'i18n' => true ),
				array( 'key' => 'footer_about_btn_url', 'label' => 'About button URL', 'type' => 'url', 'desc' => 'Leave empty to link to the shop page.' ),
				array( 'key' => 'footer_shop_heading', 'label' => 'Shop column heading', 'type' => 'text', 'i18n' => true ),
				array( 'key' => 'footer_shop_text', 'label' => 'Shop column text', 'type' => 'text', 'i18n' => true ),
				array( 'key' => 'footer_shop_btn', 'label' => 'Shop column button text', 'type' => 'text', 'i18n' => true ),
				array( 'key' => 'footer_col2_heading', 'label' => 'Links column heading', 'type' => 'text', 'i18n' => true ),
				array( 'key' => 'footer_copyright', 'label' => 'Copyright (use %year% for the year)', 'type' => 'text', 'i18n' => true ),
				array( 'key' => 'footer_links_sep', 'label' => '— Bottom links —', 'type' => 'sep' ),
				array(
					'key'        => 'footer_links',
					'label'      => 'Bottom links',
					'type'       => 'repeater',
					'item_label' => 'Link',
					'fields'     => array(
						array( 'key' => 'text', 'label' => 'Text', 'type' => 'text', 'i18n' => true ),
						array( 'key' => 'url', 'label' => 'URL', 'type' => 'url' ),
					),
				),
			),
		),

		'contact' => array(
			'label'  => __( 'Contact Page', 'mygun' ),
			'icon'   => 'dashicons-phone',
			'fields' => array(
				array( 'key' => 'contactp_heading', 'label' => 'Page heading', 'type' => 'text', 'i18n' => true ),
				array( 'key' => 'contactp_subheading', 'label' => 'Page subheading', 'type' => 'textarea', 'i18n' => true ),
				array( 'key' => 'contactp_form_heading', 'label' => 'Form heading', 'type' => 'text', 'i18n' => true ),
				array( 'key' => 'contactp_info_heading', 'label' => 'Info block heading', 'type' => 'text', 'i18n' => true ),
				array( 'key' => 'contactp_map', 'label' => 'Google Maps embed (iframe)', 'type' => 'html' ),
			),
		),

		'integrations' => array(
			'label'  => __( 'Analytics & Scripts', 'mygun' ),
			'icon'   => 'dashicons-chart-line',
			'fields' => array(
				array(
					'key'   => 'ga4_id',
					'label' => 'Google Analytics ID',
					'type'  => 'text',
					'desc'  => 'e.g. G-XXXXXXXXXX. Leave empty to load no analytics at all.',
				),
				array(
					'key'   => 'head_code',
					'label' => 'Extra &lt;head&gt; code',
					'type'  => 'code',
					'desc'  => 'Verification tags, pixels and other third-party snippets. Output verbatim in the page head.',
				),
				array(
					'key'   => 'footer_code',
					'label' => 'Extra footer code',
					'type'  => 'code',
					'desc'  => 'Output verbatim just before &lt;/body&gt;.',
				),
			),
		),
	);

	/**
	 * Allow other code to extend the schema.
	 */
	return apply_filters( 'mygun_options_schema', $schema );
}

/* ------------------------------------------------------------------ *
 * Migration — fold the old numbered fields into repeaters
 * ------------------------------------------------------------------ */

/** Bumped when the stored shape changes. */
const MYGUN_OPTIONS_SCHEMA_VERSION = '2';

/**
 * Convert the previous hero1…3 / gallery1…5 / about_s1…3 / training_f1…4 /
 * footer_link1…2 / social_* fields into repeater rows, once, and move the
 * values that used to be hardcoded in templates into the database.
 */
function mygun_options_maybe_migrate() {
	if ( (string) get_option( 'mygun_options_schema_version', '' ) === MYGUN_OPTIONS_SCHEMA_VERSION ) {
		return;
	}

	$all = get_option( 'mygun_options', array() );
	if ( ! is_array( $all ) ) {
		$all = array();
	}

	$tpl_uri = get_template_directory_uri();

	// Hero slides.
	if ( empty( $all['hero_slides'] ) ) {
		$aligns = array( 1 => 'text-center', 2 => 'text-left', 3 => 'text-right' );
		$rows   = array();
		for ( $i = 1; $i <= 3; $i++ ) {
			$rows[] = array(
				'image'     => ! empty( $all[ "hero{$i}_image" ] ) ? $all[ "hero{$i}_image" ] : $tpl_uri . '/assets/images/sliders/' . $i . '.jpg',
				'title'     => isset( $all[ "hero{$i}_title" ] ) ? $all[ "hero{$i}_title" ] : array(),
				'subtitle'  => isset( $all[ "hero{$i}_subtitle" ] ) ? $all[ "hero{$i}_subtitle" ] : array(),
				'align'     => $aligns[ $i ],
				'btn1_text' => isset( $all[ "hero{$i}_btn1_text" ] ) ? $all[ "hero{$i}_btn1_text" ] : array(),
				'btn1_url'  => isset( $all[ "hero{$i}_btn1_url" ] ) ? $all[ "hero{$i}_btn1_url" ] : '',
				'btn2_text' => isset( $all[ "hero{$i}_btn2_text" ] ) ? $all[ "hero{$i}_btn2_text" ] : array(),
				'btn2_url'  => isset( $all[ "hero{$i}_btn2_url" ] ) ? $all[ "hero{$i}_btn2_url" ] : '',
			);
		}
		$all['hero_slides'] = $rows;
	}

	// Gallery items (the old layout drew assets 1, 5, 2, 3, 4 in that order).
	if ( empty( $all['gallery_items'] ) ) {
		$legacy_assets = array( 1, 5, 2, 3, 4 );
		$rows          = array();
		foreach ( $legacy_assets as $idx => $asset ) {
			$i      = $idx + 1;
			$rows[] = array(
				'image' => ! empty( $all[ "gallery{$i}_image" ] ) ? $all[ "gallery{$i}_image" ] : $tpl_uri . '/assets/images/gallery/' . $asset . '.jpg',
				'title' => isset( $all[ "gallery{$i}_title" ] ) ? $all[ "gallery{$i}_title" ] : array(),
				'desc'  => isset( $all[ "gallery{$i}_desc" ] ) ? $all[ "gallery{$i}_desc" ] : array(),
			);
		}
		$all['gallery_items'] = $rows;
	}

	// Service cards.
	if ( empty( $all['about_services'] ) ) {
		$rows = array();
		for ( $i = 1; $i <= 3; $i++ ) {
			$rows[] = array(
				'title' => isset( $all[ "about_s{$i}_title" ] ) ? $all[ "about_s{$i}_title" ] : array(),
				'url'   => isset( $all[ "about_s{$i}_url" ] ) ? $all[ "about_s{$i}_url" ] : '',
				'icon'  => ! empty( $all[ "about_s{$i}_icon" ] )
					? $all[ "about_s{$i}_icon" ]
					: $tpl_uri . '/assets/images/icons/0' . $i . '.png',
			);
		}
		$all['about_services'] = $rows;
	}

	// Training features.
	if ( empty( $all['training_features'] ) ) {
		$rows = array();
		for ( $i = 1; $i <= 4; $i++ ) {
			$rows[] = array( 'text' => isset( $all[ "training_f{$i}" ] ) ? $all[ "training_f{$i}" ] : array() );
		}
		$all['training_features'] = $rows;
	}

	// Footer bottom links.
	if ( empty( $all['footer_links'] ) ) {
		$rows = array();
		for ( $i = 1; $i <= 2; $i++ ) {
			$rows[] = array(
				'text' => isset( $all[ "footer_link{$i}_text" ] ) ? $all[ "footer_link{$i}_text" ] : array(),
				'url'  => isset( $all[ "footer_link{$i}_url" ] ) ? $all[ "footer_link{$i}_url" ] : '',
			);
		}
		$all['footer_links'] = $rows;
	}

	// Social links.
	if ( empty( $all['social_links'] ) ) {
		$legacy = array(
			'social_facebook'  => array( 'fab fa-facebook-f', 'Facebook' ),
			'social_youtube'   => array( 'fab fa-youtube', 'YouTube' ),
			'social_instagram' => array( 'fab fa-instagram', 'Instagram' ),
			'social_tiktok'    => array( 'fab fa-tiktok', 'TikTok' ),
			'social_linkedin'  => array( 'fab fa-linkedin-in', 'LinkedIn' ),
		);
		$rows = array();
		foreach ( $legacy as $old_key => $meta ) {
			$rows[] = array(
				'icon'  => $meta[0],
				'url'   => isset( $all[ $old_key ] ) ? $all[ $old_key ] : '',
				'title' => array( 'ka' => $meta[1], 'en' => $meta[1], 'ru' => $meta[1] ),
			);
		}
		$all['social_links'] = $rows;
	}

	// Analytics: carry over the measurement ID the footer used to hardcode.
	if ( ! isset( $all['ga4_id'] ) ) {
		$all['ga4_id'] = 'G-M08KFZ8XZM';
	}

	update_option( 'mygun_options', $all );
	update_option( 'mygun_options_schema_version', MYGUN_OPTIONS_SCHEMA_VERSION );
	mygun_options_flush_cache();
}
add_action( 'admin_init', 'mygun_options_maybe_migrate', 6 );
add_action( 'after_switch_theme', 'mygun_options_maybe_migrate' );

/* ------------------------------------------------------------------ *
 * Admin screen
 * ------------------------------------------------------------------ */

add_action( 'admin_menu', 'mygun_options_admin_menu' );
function mygun_options_admin_menu() {
	add_menu_page(
		__( 'MyGun Content', 'mygun' ),
		__( 'MyGun Content', 'mygun' ),
		'manage_options',
		'mygun-content',
		'mygun_options_render_page',
		'dashicons-admin-customizer',
		3
	);
	add_submenu_page(
		'mygun-content',
		__( 'Content', 'mygun' ),
		__( 'Content', 'mygun' ),
		'manage_options',
		'mygun-content',
		'mygun_options_render_page'
	);
}

add_action( 'admin_enqueue_scripts', 'mygun_options_admin_assets' );
function mygun_options_admin_assets( $hook ) {
	if ( 'toplevel_page_mygun-content' !== $hook ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'mygun-options-admin', get_template_directory_uri() . '/inc/mygun-options-admin.css', array(), _S_VERSION );
	wp_enqueue_script( 'mygun-options-admin', get_template_directory_uri() . '/inc/mygun-options-admin.js', array( 'jquery', 'jquery-ui-sortable' ), _S_VERSION, true );
}

/**
 * Render the tabbed options screen and handle saving.
 */
function mygun_options_render_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$schema     = mygun_options_schema();
	$tab_keys   = array_keys( $schema );
	$active_tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : $tab_keys[0];
	if ( ! isset( $schema[ $active_tab ] ) ) {
		$active_tab = $tab_keys[0];
	}

	// Handle save.
	if ( isset( $_POST['mygun_options_save'] ) ) {
		check_admin_referer( 'mygun_options_save', 'mygun_options_nonce' );
		mygun_options_save( $schema, $active_tab );
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Content saved.', 'mygun' ) . '</p></div>';
	}

	$langs = mygun_lang_list();
	?>
	<div class="wrap mygun-options-wrap">
		<h1><span class="dashicons dashicons-admin-customizer"></span> <?php esc_html_e( 'MyGun Content', 'mygun' ); ?></h1>
		<p class="description"><?php esc_html_e( 'Edit every front-end text, image, list and contact detail in three languages. Leave a language blank to fall back automatically.', 'mygun' ); ?></p>

		<div class="mygun-options-layout">
			<nav class="mygun-options-tabs">
				<?php foreach ( $schema as $tab_key => $tab ) : ?>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=mygun-content&tab=' . $tab_key ) ); ?>"
					   class="<?php echo $tab_key === $active_tab ? 'active' : ''; ?>">
						<span class="dashicons <?php echo esc_attr( $tab['icon'] ); ?>"></span>
						<?php echo esc_html( $tab['label'] ); ?>
					</a>
				<?php endforeach; ?>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=mygun-strings' ) ); ?>">
					<span class="dashicons dashicons-translation"></span>
					<?php esc_html_e( 'UI Strings', 'mygun' ); ?>
				</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=mygun-taxonomies' ) ); ?>">
					<span class="dashicons dashicons-filter"></span>
					<?php esc_html_e( 'Filters & Countries', 'mygun' ); ?>
				</a>
				<a href="<?php echo esc_url( admin_url( 'options-general.php?page=mygun-youtube' ) ); ?>">
					<span class="dashicons dashicons-video-alt3"></span>
					<?php esc_html_e( 'YouTube Videos', 'mygun' ); ?>
				</a>
			</nav>

			<form method="post" class="mygun-options-form">
				<?php wp_nonce_field( 'mygun_options_save', 'mygun_options_nonce' ); ?>
				<input type="hidden" name="mygun_active_tab" value="<?php echo esc_attr( $active_tab ); ?>" />

				<h2><?php echo esc_html( $schema[ $active_tab ]['label'] ); ?></h2>

				<div class="mygun-fields">
					<?php
					foreach ( $schema[ $active_tab ]['fields'] as $field ) {
						mygun_options_render_field( $field, $langs );
					}
					?>
				</div>

				<p class="submit">
					<button type="submit" name="mygun_options_save" value="1" class="button button-primary button-large">
						<?php esc_html_e( 'Save changes', 'mygun' ); ?>
					</button>
				</p>
			</form>
		</div>
	</div>
	<?php
}

/**
 * Render a single field row.
 *
 * @param array $field
 * @param array $langs
 */
function mygun_options_render_field( $field, $langs ) {
	$type  = $field['type'];
	$label = $field['label'];

	if ( 'sep' === $type ) {
		echo '<h3 class="mygun-field-sep">' . esc_html( $label ) . '</h3>';
		return;
	}

	if ( 'repeater' === $type ) {
		mygun_options_render_repeater( $field, $langs );
		return;
	}

	echo '<div class="mygun-field mygun-field-' . esc_attr( $type ) . '">';
	echo '<label class="mygun-field-label">' . wp_kses_post( $label );
	if ( ! empty( $field['desc'] ) ) {
		echo '<span class="mygun-field-desc">' . wp_kses_post( $field['desc'] ) . '</span>';
	}
	echo '</label>';
	echo '<div class="mygun-field-control">';

	$val = mygun_opt_raw( $field['key'], empty( $field['i18n'] ) ? '' : array() );
	mygun_options_render_input( 'mygun_field[' . $field['key'] . ']', $field, $val, $langs );

	echo '</div></div>';
}

/**
 * Render the control(s) for one field, at an arbitrary input name.
 *
 * @param string $name  Input name prefix.
 * @param array  $field Field definition.
 * @param mixed  $val   Current value.
 * @param array  $langs Language list.
 */
function mygun_options_render_input( $name, $field, $val, $langs ) {
	$type = $field['type'];

	if ( ! empty( $field['i18n'] ) ) {
		echo '<div class="mygun-i18n">';
		foreach ( $langs as $slug => $native ) {
			$v = is_array( $val ) && isset( $val[ $slug ] ) ? $val[ $slug ] : '';
			echo '<div class="mygun-i18n-row">';
			echo '<span class="mygun-lang-badge lang-' . esc_attr( $slug ) . '">' . esc_html( strtoupper( $slug ) ) . '</span>';
			$field_name = esc_attr( $name . '[' . $slug . ']' );
			if ( 'textarea' === $type ) {
				echo '<textarea name="' . $field_name . '" rows="2" class="large-text">' . esc_textarea( $v ) . '</textarea>';
			} else {
				echo '<input type="text" name="' . $field_name . '" value="' . esc_attr( $v ) . '" class="large-text" />';
			}
			echo '</div>';
		}
		echo '</div>';
		return;
	}

	$field_name  = esc_attr( $name );
	$placeholder = ! empty( $field['placeholder'] ) ? ' placeholder="' . esc_attr( $field['placeholder'] ) . '"' : '';

	switch ( $type ) {
		case 'image':
			$img_url = mygun_img_url( $val, 'medium', '' );
			echo '<div class="mygun-image-field">';
			echo '<div class="mygun-image-preview">' . ( $img_url ? '<img src="' . esc_url( $img_url ) . '" />' : '' ) . '</div>';
			echo '<input type="hidden" name="' . $field_name . '" value="' . esc_attr( is_scalar( $val ) ? $val : '' ) . '" class="mygun-image-id" />';
			echo '<button type="button" class="button mygun-image-select">' . esc_html__( 'Choose image', 'mygun' ) . '</button> ';
			echo '<button type="button" class="button mygun-image-remove"' . ( $img_url ? '' : ' style="display:none;"' ) . '>' . esc_html__( 'Remove', 'mygun' ) . '</button>';
			echo '</div>';
			break;

		case 'select':
			$choices = isset( $field['choices'] ) ? $field['choices'] : array();
			echo '<select name="' . $field_name . '" class="large-text">';
			foreach ( $choices as $c_val => $c_label ) {
				echo '<option value="' . esc_attr( $c_val ) . '"' . selected( (string) $val, (string) $c_val, false ) . '>' . esc_html( $c_label ) . '</option>';
			}
			echo '</select>';
			break;

		case 'textarea':
		case 'html':
		case 'code':
			$rows = 'code' === $type ? 6 : 4;
			echo '<textarea name="' . $field_name . '" rows="' . (int) $rows . '" class="large-text code">' . esc_textarea( is_scalar( $val ) ? $val : '' ) . '</textarea>';
			break;

		case 'checkbox':
			echo '<label class="mygun-check"><input type="checkbox" name="' . $field_name . '" value="1" ' . checked( '1', $val, false ) . ' /> ' . esc_html__( 'Enabled', 'mygun' ) . '</label>';
			break;

		case 'url':
		case 'email':
		case 'tel':
		default:
			$input_type = in_array( $type, array( 'url', 'email', 'tel' ), true ) ? $type : 'text';
			echo '<input type="' . esc_attr( $input_type ) . '" name="' . $field_name . '" value="' . esc_attr( is_scalar( $val ) ? $val : '' ) . '" class="large-text"' . $placeholder . ' />'; // phpcs:ignore WordPress.Security.EscapeOutput
			break;
	}
}

/**
 * Render a repeater: existing rows plus a hidden template the JS clones.
 *
 * @param array $field
 * @param array $langs
 */
function mygun_options_render_repeater( $field, $langs ) {
	$key        = $field['key'];
	$item_label = isset( $field['item_label'] ) ? $field['item_label'] : __( 'Item', 'mygun' );
	$rows       = mygun_opt_raw( $key, array() );
	if ( ! is_array( $rows ) ) {
		$rows = array();
	}
	$rows = array_values( $rows );
	?>
	<div class="mygun-repeater" data-key="<?php echo esc_attr( $key ); ?>">
		<div class="mygun-repeater-head">
			<h3><?php echo esc_html( $field['label'] ); ?></h3>
			<?php if ( ! empty( $field['desc'] ) ) : ?>
				<p class="description"><?php echo wp_kses_post( $field['desc'] ); ?></p>
			<?php endif; ?>
		</div>

		<div class="mygun-repeater-rows">
			<?php foreach ( $rows as $index => $row ) : ?>
				<?php mygun_options_render_repeater_row( $key, $field, (int) $index, is_array( $row ) ? $row : array(), $langs, $item_label ); ?>
			<?php endforeach; ?>
		</div>

		<script type="text/html" class="mygun-repeater-template">
			<?php mygun_options_render_repeater_row( $key, $field, '__INDEX__', array(), $langs, $item_label ); ?>
		</script>

		<p>
			<button type="button" class="button mygun-repeater-add">
				<span class="dashicons dashicons-plus-alt2"></span>
				<?php
				/* translators: %s: item name, e.g. "Slide". */
				printf( esc_html__( 'Add %s', 'mygun' ), esc_html( $item_label ) );
				?>
			</button>
		</p>
	</div>
	<?php
}

/**
 * Render one repeater row.
 *
 * @param string     $key
 * @param array      $field
 * @param int|string $index
 * @param array      $row
 * @param array      $langs
 * @param string     $item_label
 */
function mygun_options_render_repeater_row( $key, $field, $index, $row, $langs, $item_label ) {
	?>
	<div class="mygun-repeater-row">
		<div class="mygun-repeater-row-head">
			<span class="mygun-repeater-handle dashicons dashicons-menu" title="<?php esc_attr_e( 'Drag to reorder', 'mygun' ); ?>"></span>
			<strong class="mygun-repeater-row-title"><?php echo esc_html( $item_label ); ?> <span class="mygun-repeater-row-number"></span></strong>
			<button type="button" class="button-link mygun-repeater-remove" aria-label="<?php esc_attr_e( 'Remove', 'mygun' ); ?>">
				<span class="dashicons dashicons-trash"></span>
			</button>
		</div>
		<div class="mygun-repeater-row-body">
			<?php foreach ( $field['fields'] as $sub ) : ?>
				<div class="mygun-field mygun-field-<?php echo esc_attr( $sub['type'] ); ?>">
					<label class="mygun-field-label"><?php echo esc_html( $sub['label'] ); ?></label>
					<div class="mygun-field-control">
						<?php
						$sub_val  = isset( $row[ $sub['key'] ] ) ? $row[ $sub['key'] ] : ( empty( $sub['i18n'] ) ? '' : array() );
						$sub_name = 'mygun_field[' . $key . '][' . $index . '][' . $sub['key'] . ']';
						mygun_options_render_input( $sub_name, $sub, $sub_val, $langs );
						?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
}

/* ------------------------------------------------------------------ *
 * Saving
 * ------------------------------------------------------------------ */

/**
 * Persist submitted fields for the active tab (merged into the full option).
 *
 * @param array  $schema
 * @param string $active_tab
 */
function mygun_options_save( $schema, $active_tab ) {
	$all = get_option( 'mygun_options', array() );
	if ( ! is_array( $all ) ) {
		$all = array();
	}

	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- sanitized per field below.
	$submitted = isset( $_POST['mygun_field'] ) && is_array( $_POST['mygun_field'] ) ? wp_unslash( $_POST['mygun_field'] ) : array();
	$fields    = $schema[ $active_tab ]['fields'];

	foreach ( $fields as $field ) {
		$key  = $field['key'];
		$type = $field['type'];

		if ( 'sep' === $type ) {
			continue;
		}

		if ( 'repeater' === $type ) {
			$raw_rows = isset( $submitted[ $key ] ) && is_array( $submitted[ $key ] ) ? $submitted[ $key ] : array();
			$rows     = array();
			foreach ( $raw_rows as $raw_row ) {
				if ( ! is_array( $raw_row ) ) {
					continue;
				}
				// Judge emptiness on what was typed: sanitizing fills in select defaults.
				if ( mygun_row_is_empty( $raw_row ) ) {
					continue;
				}
				$clean = array();
				foreach ( $field['fields'] as $sub ) {
					$clean[ $sub['key'] ] = mygun_options_sanitize_value(
						$sub,
						isset( $raw_row[ $sub['key'] ] ) ? $raw_row[ $sub['key'] ] : ''
					);
				}
				$rows[] = $clean;
			}
			$all[ $key ] = $rows;
			continue;
		}

		$all[ $key ] = mygun_options_sanitize_value( $field, isset( $submitted[ $key ] ) ? $submitted[ $key ] : '' );
	}

	update_option( 'mygun_options', $all );
	mygun_options_flush_cache();
}

/**
 * Sanitize one submitted value according to its field definition.
 *
 * @param array $field
 * @param mixed $value
 * @return mixed
 */
function mygun_options_sanitize_value( $field, $value ) {
	$type = $field['type'];

	if ( ! empty( $field['i18n'] ) ) {
		$out = array();
		$raw = is_array( $value ) ? $value : array();
		foreach ( array_keys( mygun_lang_list() ) as $slug ) {
			$v            = isset( $raw[ $slug ] ) ? $raw[ $slug ] : '';
			$out[ $slug ] = ( 'textarea' === $type ) ? sanitize_textarea_field( $v ) : sanitize_text_field( $v );
		}
		return $out;
	}

	if ( is_array( $value ) ) {
		$value = '';
	}

	switch ( $type ) {
		case 'image':
			// An attachment id, or a URL carried over from the bundled theme assets.
			if ( is_numeric( $value ) ) {
				return (int) $value;
			}
			return esc_url_raw( (string) $value );
		case 'url':
			return esc_url_raw( $value );
		case 'email':
			return sanitize_email( $value );
		case 'checkbox':
			return ( '1' === (string) $value ) ? '1' : '0';
		case 'html':
			return wp_kses( $value, mygun_options_allowed_html() );
		case 'code':
			// Third-party snippets: stored verbatim, and only an administrator can save them.
			return current_user_can( 'unfiltered_html' ) ? (string) $value : wp_kses_post( (string) $value );
		case 'select':
			$choices = isset( $field['choices'] ) ? array_keys( $field['choices'] ) : array();
			$value   = sanitize_text_field( $value );
			return in_array( $value, $choices, true ) ? $value : ( isset( $choices[0] ) ? $choices[0] : '' );
		case 'textarea':
			return sanitize_textarea_field( $value );
		case 'tel':
		default:
			return sanitize_text_field( $value );
	}
}

/**
 * Allowed HTML for embed fields (Google Maps iframe etc.).
 */
function mygun_options_allowed_html() {
	return array(
		'iframe' => array(
			'src'             => true,
			'width'           => true,
			'height'          => true,
			'style'           => true,
			'frameborder'     => true,
			'allow'           => true,
			'allowfullscreen' => true,
			'loading'         => true,
			'referrerpolicy'  => true,
			'title'           => true,
		),
	);
}

/* ------------------------------------------------------------------ *
 * Analytics & custom scripts (MyGun Content → Analytics & Scripts)
 * ------------------------------------------------------------------ */

add_action( 'wp_head', 'mygun_output_head_code', 99 );
function mygun_output_head_code() {
	$ga = trim( (string) mygun_opt_raw( 'ga4_id', '' ) );
	if ( '' !== $ga && preg_match( '/^(G|UA|AW|GT)-[A-Za-z0-9_-]+$/', $ga ) ) {
		?>
		<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $ga ); ?>"></script>
		<script>
			window.dataLayer = window.dataLayer || [];
			function gtag(){dataLayer.push(arguments);}
			gtag('js', new Date());
			gtag('config', <?php echo wp_json_encode( $ga ); ?>);
		</script>
		<?php
	}

	$head = trim( (string) mygun_opt_raw( 'head_code', '' ) );
	if ( '' !== $head ) {
		echo $head; // phpcs:ignore WordPress.Security.EscapeOutput -- verbatim admin-entered snippet.
	}
}

add_action( 'wp_footer', 'mygun_output_footer_code', 99 );
function mygun_output_footer_code() {
	$code = trim( (string) mygun_opt_raw( 'footer_code', '' ) );
	if ( '' !== $code ) {
		echo $code; // phpcs:ignore WordPress.Security.EscapeOutput -- verbatim admin-entered snippet.
	}
}
