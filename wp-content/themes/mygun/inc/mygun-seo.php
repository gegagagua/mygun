<?php
/**
 * SEO helpers that feed Yoast SEO with data only the theme knows:
 * fallback meta descriptions, localized titles, a default share image,
 * Organization + Product schema, and sitemap/robots rules for thin archives.
 *
 * Everything here is a fallback: anything set by hand in Yoast (per post,
 * per term or in Yoast settings) always wins.
 *
 * @package mygun
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'WPSEO_VERSION' ) ) {
	return;
}

/**
 * Spec taxonomies worth indexing. The rest (yes/no flags, seller type,
 * location, etc.) only produce thin duplicate lists of the shop.
 */
function mygun_seo_indexable_spec_taxonomies() {
	return array( 'mygun_caliber', 'mygun_firearm_type' );
}

/**
 * Theme spec taxonomies that should stay out of search results.
 *
 * @param string $taxonomy Taxonomy name.
 * @return bool
 */
function mygun_seo_is_thin_taxonomy( $taxonomy ) {
	return 0 === strpos( (string) $taxonomy, 'mygun_' ) && ! in_array( $taxonomy, mygun_seo_indexable_spec_taxonomies(), true );
}

/**
 * Whether WooCommerce "coming soon" hides store pages from visitors and bots.
 * Product schema is skipped then, so it never describes content Google can't see.
 */
function mygun_seo_store_hidden() {
	return 'yes' === get_option( 'woocommerce_coming_soon' );
}

/**
 * Template file of the current page, if it is a page.
 */
function mygun_seo_page_template() {
	return is_page() ? (string) get_page_template_slug( get_queried_object_id() ) : '';
}

/**
 * Localized term name (spec terms are stored as "ka / en").
 *
 * @param WP_Term $term Term.
 * @return string
 */
function mygun_seo_term_label( $term ) {
	if ( function_exists( 'mygun_product_spec_term_label' ) && 0 === strpos( $term->taxonomy, 'mygun_' ) ) {
		return mygun_product_spec_term_label( $term, mygun_get_lang() );
	}
	return $term->name;
}

/**
 * Plain text, trimmed to about $max characters on a word boundary.
 *
 * @param string $text Raw text or HTML.
 * @param int    $max  Max length.
 * @return string
 */
function mygun_seo_trim( $text, $max = 155 ) {
	// Space out block tags first so list items don't run together.
	$text = preg_replace( '/<\/?(p|li|ul|ol|br|h[1-6]|div|tr|td)[^>]*>/i', ' ', strip_shortcodes( (string) $text ) );
	$text = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( $text ) ) );
	if ( mb_strlen( $text ) <= $max ) {
		return $text;
	}
	$cut   = mb_substr( $text, 0, $max );
	$space = mb_strrpos( $cut, ' ' );
	return rtrim( $space > $max * 0.6 ? mb_substr( $cut, 0, $space ) : $cut, ' ,.;:-' ) . '…';
}

/**
 * Product price from theme or WooCommerce meta.
 *
 * @param int $post_id Product ID.
 * @return string
 */
function mygun_seo_product_price( $post_id ) {
	foreach ( array( '_product_price', '_price', '_regular_price' ) as $key ) {
		$v = get_post_meta( $post_id, $key, true );
		if ( '' !== $v && null !== $v && is_numeric( $v ) ) {
			return (string) ( 0 + $v );
		}
	}
	return '';
}

/**
 * Image URLs of a product: featured image first, then gallery.
 *
 * @param int $post_id Product ID.
 * @return string[]
 */
function mygun_seo_product_images( $post_id ) {
	$ids = array();
	if ( has_post_thumbnail( $post_id ) ) {
		$ids[] = (int) get_post_thumbnail_id( $post_id );
	}
	$ids = array_merge( $ids, array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $post_id, '_product_gallery', true ) ) ) ) );

	$urls = array();
	foreach ( array_unique( $ids ) as $id ) {
		$url = wp_get_attachment_image_url( $id, 'full' );
		if ( $url ) {
			$urls[] = $url;
		}
	}
	return $urls;
}

/* ------------------------------------------------------------------ *
 * Titles
 * ------------------------------------------------------------------ */

/**
 * Replace Yoast's default "Term Archives" / "Video Gallery Archive" titles
 * and the plain "Home" title with localized ones. Custom Yoast titles win.
 *
 * @param string $title Title from Yoast.
 * @return string
 */
function mygun_seo_title( $title ) {
	$site = get_bloginfo( 'name' );
	$page = get_query_var( 'paged' ) > 1 ? ', ' . mygun_s( 'seo.page_n', array( '%n%' => (int) get_query_var( 'paged' ) ) ) : '';

	if ( is_front_page() && ! get_post_meta( get_queried_object_id(), '_yoast_wpseo_title', true ) ) {
		return mygun_s( 'seo.home_title' ) . ' - ' . $site;
	}

	if ( is_post_type_archive( 'video_gallery' ) ) {
		return mygun_s( 'common.videos' ) . $page . ' - ' . $site;
	}

	$by_template = array(
		'templates/tpl-shop.php' => 'seo.shop_title',
		'templates/tpl-news.php' => 'seo.news_title',
	);
	$tpl = mygun_seo_page_template();
	if ( isset( $by_template[ $tpl ] ) && ! get_post_meta( get_queried_object_id(), '_yoast_wpseo_title', true ) ) {
		return mygun_s( $by_template[ $tpl ] ) . $page . ' - ' . $site;
	}

	if ( is_singular( 'product' ) && ! get_post_meta( get_queried_object_id(), '_yoast_wpseo_title', true ) ) {
		$id    = get_queried_object_id();
		$price = mygun_seo_product_price( $id );
		$name  = html_entity_decode( wp_strip_all_tags( get_the_title( $id ) ), ENT_QUOTES, 'UTF-8' );
		return ( (float) $price > 0
			? mygun_s( 'seo.product_title', array( '%title%' => $name, '%price%' => number_format_i18n( (float) $price ) ) )
			: $name ) . ' - ' . $site;
	}

	if ( is_tax() || is_category() ) {
		$term = get_queried_object();
		if ( ! $term instanceof WP_Term ) {
			return $title;
		}
		$titles   = get_option( 'wpseo_titles', array() );
		$template = isset( $titles[ 'title-tax-' . $term->taxonomy ] ) ? (string) $titles[ 'title-tax-' . $term->taxonomy ] : '';
		$custom   = class_exists( 'WPSEO_Taxonomy_Meta' ) ? WPSEO_Taxonomy_Meta::get_term_meta( $term, $term->taxonomy, 'title' ) : '';
		if ( ! $custom && false !== strpos( $template, 'Archives' ) ) {
			$label = mygun_seo_is_product_term( $term )
				? mygun_s( 'seo.term_title', array( '%term%' => mygun_product_term_heading( $term ) ) )
				: mygun_seo_term_label( $term );
			return $label . $page . ' - ' . $site;
		}
	}

	return $title;
}
add_filter( 'wpseo_title', 'mygun_seo_title' );

/**
 * Social titles follow the same rule for the front page and archives.
 *
 * @param string $title Open Graph / Twitter title.
 * @return string
 */
function mygun_seo_social_title( $title ) {
	if ( is_front_page() || is_post_type_archive( 'video_gallery' ) || is_tax() || is_category() || is_singular( 'product' ) || mygun_seo_page_template() ) {
		return mygun_seo_title( $title );
	}
	return $title;
}
add_filter( 'wpseo_opengraph_title', 'mygun_seo_social_title' );
add_filter( 'wpseo_twitter_title', 'mygun_seo_social_title' );

/* ------------------------------------------------------------------ *
 * Meta descriptions
 * ------------------------------------------------------------------ */

/**
 * Description for the current request when Yoast has none.
 *
 * @return string
 */
function mygun_seo_fallback_description() {
	if ( is_singular( 'product' ) ) {
		$id    = get_queried_object_id();
		$price = mygun_seo_product_price( $id );
		$lead  = get_the_title( $id ) . ( $price ? ' - ' . number_format_i18n( (float) $price ) . ' ₾' : '' ) . '. ';
		return mygun_seo_trim( $lead . ( function_exists( 'mygun_product_description' ) ? mygun_product_description( $id ) : get_post_field( 'post_content', $id ) ) );
	}

	if ( is_tax() || is_category() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			if ( ! mygun_seo_is_product_term( $term ) ) {
				$desc = trim( wp_strip_all_tags( term_description( $term ) ) );
				return mygun_seo_trim( $desc ? $desc : mygun_s( 'seo.news_category_desc', array( '%term%' => $term->name ) ) );
			}
			$desc = mygun_product_term_intro( $term );
			return mygun_seo_trim( $desc ? $desc : mygun_s( 'seo.category_desc', array( '%term%' => mygun_product_term_heading( $term ) ) ) );
		}
	}

	if ( is_post_type_archive( 'product' ) || ( function_exists( 'is_shop' ) && is_shop() ) ) {
		return mygun_s( 'seo.shop_desc' );
	}

	if ( is_post_type_archive( 'video_gallery' ) ) {
		return mygun_s( 'seo.videos_desc' );
	}

	if ( is_front_page() ) {
		return mygun_s( 'seo.home_desc' );
	}

	$by_template = array(
		'templates/tpl-shop.php'    => 'seo.shop_desc',
		'templates/tpl-contact.php' => 'seo.contact_desc',
		'templates/tpl-news.php'    => 'seo.news_desc',
		'templates/tpl-videos.php'  => 'seo.videos_desc',
	);
	$tpl = mygun_seo_page_template();
	if ( isset( $by_template[ $tpl ] ) ) {
		return mygun_s( $by_template[ $tpl ] );
	}

	if ( is_singular() ) {
		$post = get_queried_object();
		return mygun_seo_trim( has_excerpt( $post ) ? $post->post_excerpt : $post->post_content );
	}

	return '';
}

/**
 * Fill empty descriptions (meta, Open Graph, Twitter).
 *
 * @param string $desc Description from Yoast.
 * @return string
 */
function mygun_seo_description( $desc ) {
	if ( '' !== trim( (string) $desc ) ) {
		return $desc;
	}
	return mygun_seo_fallback_description();
}
add_filter( 'wpseo_metadesc', 'mygun_seo_description' );
add_filter( 'wpseo_opengraph_desc', 'mygun_seo_description' );
add_filter( 'wpseo_twitter_description', 'mygun_seo_description' );

/* ------------------------------------------------------------------ *
 * Share image
 * ------------------------------------------------------------------ */

/**
 * When Yoast found no image: use the product's gallery, else the first hero slide.
 *
 * @param Yoast\WP\SEO\Values\Open_Graph\Images $images Image container.
 */
function mygun_seo_default_og_image( $images ) {
	if ( ! is_object( $images ) || ! method_exists( $images, 'has_images' ) || $images->has_images() ) {
		return;
	}

	if ( is_singular( 'product' ) ) {
		$product_images = mygun_seo_product_images( get_queried_object_id() );
		if ( $product_images ) {
			$images->add_image_by_url( $product_images[0] );
			return;
		}
	}

	// Branded 1200×630 share card (assets/images/og-default.jpg).
	$images->add_image(
		array(
			'url'    => set_url_scheme( get_template_directory_uri() . '/assets/images/og-default.jpg', 'https' ),
			'width'  => 1200,
			'height' => 630,
			'type'   => 'image/jpeg',
			'alt'    => get_bloginfo( 'name' ),
		)
	);
}
add_action( 'wpseo_add_opengraph_additional_images', 'mygun_seo_default_og_image' );

/* ------------------------------------------------------------------ *
 * Schema
 * ------------------------------------------------------------------ */

/**
 * Organization node from theme options (only if Yoast has none configured).
 *
 * @return array
 */
function mygun_seo_organization_node() {
	$id   = home_url( '/#organization' );
	$logo = function_exists( 'mygun_opt_img' ) ? mygun_opt_img( 'site_logo', 'full', '' ) : '';
	if ( ! $logo ) {
		$logo = get_template_directory_uri() . '/assets/images/logo/logo.png';
	}

	$node = array(
		'@type' => 'Organization',
		'@id'   => $id,
		'name'  => get_bloginfo( 'name' ),
		'url'   => home_url( '/' ),
		'logo'  => array(
			'@type'      => 'ImageObject',
			'@id'        => home_url( '/#logo' ),
			'url'        => set_url_scheme( $logo, 'https' ),
			'contentUrl' => set_url_scheme( $logo, 'https' ),
			'caption'    => get_bloginfo( 'name' ),
		),
	);
	$node['image'] = array( '@id' => home_url( '/#logo' ) );

	if ( function_exists( 'mygun_opt_raw' ) ) {
		$phone = trim( (string) mygun_opt_raw( 'contact_phone', '' ) );
		$email = trim( (string) mygun_opt_raw( 'contact_email', '' ) );
		if ( $phone ) {
			$node['telephone'] = $phone;
		}
		if ( $email && is_email( $email ) ) {
			$node['email'] = $email;
		}
		$address = function_exists( 'mygun_opt' ) ? trim( (string) mygun_opt( 'contact_address', '' ) ) : '';
		if ( $address ) {
			$node['address'] = array(
				'@type'          => 'PostalAddress',
				'streetAddress'  => $address,
				'addressCountry' => 'GE',
			);
		}
	}

	$same_as = array();
	if ( function_exists( 'mygun_opt_rows' ) ) {
		foreach ( mygun_opt_rows( 'social_links' ) as $row ) {
			$url = function_exists( 'mygun_row' ) ? mygun_row( $row, 'url' ) : '';
			// Skip placeholders such as https://facebook.com/ that name no profile.
			if ( $url && 0 === strpos( $url, 'http' ) && '' !== trim( (string) wp_parse_url( $url, PHP_URL_PATH ), '/' ) ) {
				$same_as[] = esc_url_raw( $url );
			}
		}
	}
	if ( $same_as ) {
		$node['sameAs'] = array_values( array_unique( $same_as ) );
	}

	return $node;
}

/**
 * Product node for theme / member products.
 *
 * @param int    $post_id   Product ID.
 * @param string $canonical Canonical URL (Yoast WebPage @id).
 * @param string $org_id    Organization @id.
 * @return array|null
 */
function mygun_seo_product_node( $post_id, $canonical, $org_id ) {
	$post = get_post( $post_id );
	if ( ! $post ) {
		return null;
	}

	$node = array(
		'@type'            => 'Product',
		'@id'              => $canonical . '#product',
		'name'             => get_the_title( $post ),
		'url'              => $canonical,
		'mainEntityOfPage' => array( '@id' => $canonical ),
		'description'      => mygun_seo_trim( function_exists( 'mygun_product_description' ) ? mygun_product_description( $post ) : $post->post_content, 500 ),
	);

	$images = mygun_seo_product_images( $post_id );
	if ( $images ) {
		$node['image'] = $images;
	}

	$cats = get_the_terms( $post_id, 'product_cat' );
	if ( $cats && ! is_wp_error( $cats ) ) {
		$node['category'] = $cats[0]->name;
	}

	// Specs as additionalProperty.
	$props = array();
	$labels = function_exists( 'mygun_product_spec_public_tax_labels' ) ? mygun_product_spec_public_tax_labels() : array();
	$lang   = mygun_get_lang();
	foreach ( array( 'mygun_caliber', 'mygun_firearm_type', 'mygun_body', 'mygun_location' ) as $tax ) {
		$terms = taxonomy_exists( $tax ) ? get_the_terms( $post_id, $tax ) : false;
		if ( ! $terms || is_wp_error( $terms ) ) {
			continue;
		}
		$name = isset( $labels[ $tax ][ $lang ] ) ? $labels[ $tax ][ $lang ] : ( isset( $labels[ $tax ]['en'] ) ? $labels[ $tax ]['en'] : $tax );
		$props[] = array(
			'@type' => 'PropertyValue',
			'name'  => $name,
			'value' => mygun_seo_term_label( $terms[0] ),
		);
	}
	$length = get_post_meta( $post_id, '_mygun_length_mm', true );
	if ( '' !== $length && (int) $length > 0 ) {
		$props[] = array( '@type' => 'PropertyValue', 'name' => 'Length', 'value' => (int) $length, 'unitCode' => 'MMT' );
	}
	$weight = get_post_meta( $post_id, '_mygun_weight_g', true );
	if ( '' !== $weight && (int) $weight > 0 ) {
		$props[] = array( '@type' => 'PropertyValue', 'name' => 'Weight', 'value' => (int) $weight, 'unitCode' => 'GRM' );
	}
	if ( $props ) {
		$node['additionalProperty'] = $props;
	}

	$country = get_post_meta( $post_id, '_mygun_manufacturer_country', true );
	if ( $country && function_exists( 'mygun_manufacturer_country_label' ) ) {
		$node['countryOfOrigin'] = mygun_manufacturer_country_label( $country, 'en' );
	}

	// Offer.
	$price = mygun_seo_product_price( $post_id );
	if ( '' !== $price ) {
		$condition = get_post_meta( $post_id, '_product_condition', true );
		$offer     = array(
			'@type'         => 'Offer',
			'url'           => $canonical,
			'price'         => $price,
			'priceCurrency' => 'GEL',
			'availability'  => 'https://schema.org/InStock',
			'itemCondition' => 'used' === $condition ? 'https://schema.org/UsedCondition' : 'https://schema.org/NewCondition',
		);

		$author_id = (int) $post->post_author;
		if ( $author_id > 0 && ! user_can( $author_id, 'manage_options' ) ) {
			$offer['seller'] = array(
				'@type' => 'Person',
				'name'  => get_the_author_meta( 'display_name', $author_id ),
			);
		} else {
			$offer['seller'] = array( '@id' => $org_id );
		}
		$node['offers'] = $offer;
	}

	return $node;
}

/**
 * Add Organization (if missing) and Product nodes to Yoast's graph.
 *
 * @param array  $graph   Schema pieces.
 * @param object $context Yoast Meta_Tags_Context.
 * @return array
 */
function mygun_seo_schema_graph( $graph, $context ) {
	if ( ! is_array( $graph ) ) {
		return $graph;
	}

	$has_org = false;
	foreach ( $graph as $piece ) {
		$types = isset( $piece['@type'] ) ? (array) $piece['@type'] : array();
		if ( in_array( 'Organization', $types, true ) ) {
			$has_org = true;
			break;
		}
	}

	$org_id = home_url( '/#organization' );
	if ( ! $has_org ) {
		$graph[] = mygun_seo_organization_node();
		foreach ( $graph as $i => $piece ) {
			if ( isset( $piece['@type'] ) && 'WebSite' === $piece['@type'] && empty( $piece['publisher'] ) ) {
				$graph[ $i ]['publisher'] = array( '@id' => $org_id );
			}
		}
	}

	if ( is_singular( 'product' ) && ! mygun_seo_store_hidden() ) {
		$canonical = ( is_object( $context ) && ! empty( $context->canonical ) ) ? $context->canonical : get_permalink();
		$product   = mygun_seo_product_node( get_queried_object_id(), $canonical, $org_id );
		if ( $product ) {
			$graph[] = $product;
		}
	}

	return $graph;
}
add_filter( 'wpseo_schema_graph', 'mygun_seo_schema_graph', 10, 2 );

/* ------------------------------------------------------------------ *
 * Sitemaps & robots
 * ------------------------------------------------------------------ */

/**
 * Keep thin spec taxonomies out of the XML sitemap.
 *
 * @param bool   $exclude  Exclude?
 * @param string $taxonomy Taxonomy name.
 * @return bool
 */
function mygun_seo_sitemap_exclude_taxonomy( $exclude, $taxonomy ) {
	return mygun_seo_is_thin_taxonomy( $taxonomy ) ? true : $exclude;
}
add_filter( 'wpseo_sitemap_exclude_taxonomy', 'mygun_seo_sitemap_exclude_taxonomy', 10, 2 );

/**
 * Noindex thin spec archives and the members-only pages.
 *
 * @param array $robots Robots directives.
 * @return array
 */
function mygun_seo_robots( $robots ) {
	$noindex = false;

	if ( is_tax() && mygun_seo_is_thin_taxonomy( get_queried_object()->taxonomy ?? '' ) ) {
		$noindex = true;
	}
	// Product archives with nothing to show, and WordPress's default "Uncategorized".
	$term = ( is_tax() || is_category() ) ? get_queried_object() : null;
	if ( $term instanceof WP_Term ) {
		if ( mygun_seo_is_product_term( $term ) && ! $GLOBALS['wp_query']->found_posts ) {
			$noindex = true;
		}
		if ( 'category' === $term->taxonomy && (int) get_option( 'default_category' ) === $term->term_id && 'uncategorized' === $term->slug ) {
			$noindex = true;
		}
	}
	if ( in_array( mygun_seo_page_template(), array( 'templates/tpl-add-product.php', 'templates/tpl-profile.php', 'templates/tpl-my-products.php', 'templates/tpl-favorites.php' ), true ) ) {
		$noindex = true;
	}

	if ( $noindex ) {
		$robots['index']  = 'noindex';
		$robots['follow'] = 'follow';
	}
	return $robots;
}
add_filter( 'wpseo_robots_array', 'mygun_seo_robots' );

/**
 * Members-only pages don't belong in the page sitemap.
 *
 * @param int[] $ids Excluded post IDs.
 * @return int[]
 */
function mygun_seo_sitemap_exclude_posts( $ids ) {
	$pages = get_posts( array(
		'post_type'      => 'page',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'meta_key'       => '_wp_page_template',
		'meta_value'     => array( 'templates/tpl-add-product.php', 'templates/tpl-profile.php', 'templates/tpl-my-products.php', 'templates/tpl-favorites.php' ),
		'meta_compare'   => 'IN',
		'lang'           => '',
	) );
	// WooCommerce cart / checkout / account are noindex, so listing them only confuses crawlers.
	foreach ( array( 'cart', 'checkout', 'myaccount' ) as $wc_page ) {
		$pages[] = (int) get_option( 'woocommerce_' . $wc_page . '_page_id' );
	}
	return array_merge( (array) $ids, array_filter( $pages ) );
}
add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', 'mygun_seo_sitemap_exclude_posts' );

/* ------------------------------------------------------------------ *
 * Canonicals & hreflang
 * ------------------------------------------------------------------ */

/**
 * Whether a term belongs to a product taxonomy with its own listing page.
 *
 * @param mixed $term Term.
 * @return bool
 */
function mygun_seo_is_product_term( $term ) {
	return $term instanceof WP_Term && in_array( $term->taxonomy, get_object_taxonomies( 'product' ), true );
}

/**
 * Page suffix for the current paged request.
 *
 * @param string $url Base URL.
 * @return string
 */
function mygun_seo_paged_url( $url ) {
	$paged = (int) get_query_var( 'paged' );
	return $paged > 1 ? user_trailingslashit( trailingslashit( $url ) . 'page/' . $paged ) : $url;
}

/**
 * Yoast points page 2+ of the shop and news pages at page 1, which hides the
 * items listed there. Products without a translation point at the original.
 *
 * @param string $canonical Canonical URL.
 * @return string
 */
function mygun_seo_canonical( $canonical ) {
	if ( ! $canonical ) {
		return $canonical;
	}
	if ( is_singular( 'product' ) && ! get_post_meta( get_queried_object_id(), '_yoast_wpseo_canonical', true ) ) {
		$id   = get_queried_object_id();
		$lang = mygun_i18n_target_lang();
		return mygun_product_url_for_lang( get_permalink( $id ), mygun_product_has_translation( $id, $lang ) ? $lang : '' );
	}
	if ( is_tax() && mygun_seo_is_product_term( get_queried_object() ) ) {
		return mygun_seo_paged_url( mygun_product_term_url( get_queried_object() ) );
	}
	// A category with extra filters or sorting belongs to the category page.
	if ( 'templates/tpl-shop.php' === mygun_seo_page_template() && ! empty( $_GET['product_cat'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$term = get_term_by( 'slug', sanitize_title( wp_unslash( $_GET['product_cat'] ) ), 'product_cat' ); // phpcs:ignore WordPress.Security.NonceVerification
		if ( $term ) {
			return mygun_product_term_url( $term );
		}
	}
	if ( in_array( mygun_seo_page_template(), array( 'templates/tpl-shop.php', 'templates/tpl-news.php' ), true ) && get_query_var( 'paged' ) > 1 ) {
		return mygun_seo_paged_url( get_permalink( get_queried_object_id() ) );
	}
	return $canonical;
}
add_filter( 'wpseo_canonical', 'mygun_seo_canonical', 99 );
add_filter( 'wpseo_opengraph_url', 'mygun_seo_canonical' );

/**
 * Language versions of a product or product term.
 *
 * @param WP_Post|WP_Term $object Product or term.
 * @return array<string,string> Language code => URL.
 */
function mygun_seo_language_urls( $object ) {
	$is_term = $object instanceof WP_Term;
	$url     = $is_term ? mygun_product_term_url( $object, '' ) : mygun_product_url_for_lang( get_permalink( $object ), '' );
	$urls    = array( 'ka' => $url );
	foreach ( array_keys( mygun_i18n_langs() ) as $lang ) {
		if ( $is_term || mygun_product_has_translation( $object->ID, $lang ) ) {
			$urls[ $lang ] = mygun_product_url_for_lang( $url, $lang );
		}
	}
	return $urls;
}

/**
 * hreflang for products and product terms, which Polylang doesn't manage.
 */
function mygun_seo_print_hreflang() {
	$object = get_queried_object();
	if ( is_paged() || ! function_exists( 'pll_current_language' ) ) {
		return;
	}
	if ( is_post_type_archive( 'video_gallery' ) ) {
		// /videos/ is the archive, but it is also the Georgian version of the videos page.
		$page = get_page_by_path( 'videos' );
		$urls = array();
		if ( $page && function_exists( 'pll_get_post_translations' ) ) {
			foreach ( pll_get_post_translations( $page->ID ) as $lang => $id ) {
				$urls[ $lang ] = get_permalink( $id );
			}
		}
	} elseif ( is_singular( 'product' ) || ( is_tax() && mygun_seo_is_product_term( $object ) && ! mygun_seo_is_thin_taxonomy( $object->taxonomy ) ) ) {
		$urls = mygun_seo_language_urls( $object );
	} else {
		return;
	}
	if ( count( $urls ) < 2 || empty( $urls['ka'] ) ) {
		return;
	}
	$urls['x-default'] = $urls['ka'];
	foreach ( $urls as $lang => $url ) {
		printf( '<link rel="alternate" href="%s" hreflang="%s" />' . "\n", esc_url( $url ), esc_attr( $lang ) );
	}
}
add_action( 'wp_head', 'mygun_seo_print_hreflang', 1 );

/**
 * Georgian is the default for visitors whose language isn't covered.
 *
 * @param array $hreflangs Language => URL, from Polylang.
 * @return array
 */
function mygun_seo_x_default( $hreflangs ) {
	if ( isset( $hreflangs['ka'] ) && ! isset( $hreflangs['x-default'] ) ) {
		$hreflangs['x-default'] = $hreflangs['ka'];
	}
	return $hreflangs;
}
add_filter( 'pll_rel_hreflang_attributes', 'mygun_seo_x_default' );

/**
 * Add the English and Russian product / category URLs to the sitemaps.
 * Yoast only knows the Georgian ones.
 */
foreach ( array( 'product', 'product_cat', 'mygun_caliber', 'mygun_firearm_type' ) as $mygun_type ) {
	add_filter(
		'wpseo_sitemap_' . $mygun_type . '_content',
		static function ( $xml ) use ( $mygun_type ) {
			$items = 'product' === $mygun_type
				? get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => 1000 ) )
				: get_terms( array( 'taxonomy' => $mygun_type, 'hide_empty' => true ) );
			foreach ( is_wp_error( $items ) ? array() : $items as $item ) {
				$urls = mygun_seo_language_urls( $item );
				unset( $urls['ka'] );
				$mod = $item instanceof WP_Post ? '<lastmod>' . esc_html( get_post_modified_time( 'c', true, $item ) ) . '</lastmod>' : '';
				foreach ( $urls as $url ) {
					$xml .= '<url><loc>' . esc_url( $url ) . '</loc>' . $mod . "</url>\n";
				}
			}
			return $xml;
		}
	);
}
unset( $mygun_type );

/* ------------------------------------------------------------------ *
 * Breadcrumbs & news schema
 * ------------------------------------------------------------------ */

/**
 * Real page hierarchy for the BreadcrumbList Google shows in results.
 *
 * @param array $links Yoast crumbs.
 * @return array
 */
function mygun_seo_breadcrumb_links( $links ) {
	if ( ! is_array( $links ) || ! $links ) {
		return $links;
	}
	$links[0]['text'] = mygun_s( 'common.home' );

	$trail = null;
	if ( is_singular( 'product' ) ) {
		$cats  = get_the_terms( get_queried_object_id(), 'product_cat' );
		$trail = mygun_product_trail( $cats && ! is_wp_error( $cats ) ? $cats[0] : null, get_the_title( get_queried_object_id() ) );
	} elseif ( is_tax() && mygun_seo_is_product_term( get_queried_object() ) ) {
		$trail = mygun_product_trail( get_queried_object() );
	} elseif ( is_singular( 'post' ) || is_category() ) {
		$trail = array(
			array( 'text' => mygun_s( 'common.news' ), 'url' => mygun_page_url_by_template( 'templates/tpl-news.php' ) ),
			array( 'text' => is_category() ? single_cat_title( '', false ) : get_the_title( get_queried_object_id() ), 'url' => '' ),
		);
	}
	return null === $trail ? $links : array_merge( array( $links[0] ), $trail );
}
add_filter( 'wpseo_breadcrumb_links', 'mygun_seo_breadcrumb_links' );

/**
 * News posts are NewsArticle, published by the site.
 *
 * @param array $data Article schema.
 * @return array
 */
function mygun_seo_article_schema( $data ) {
	if ( ! is_singular( 'post' ) ) {
		return $data;
	}
	$org = array( '@id' => home_url( '/#organization' ) );

	$data['@type'] = 'NewsArticle';
	if ( empty( $data['publisher'] ) ) {
		$data['publisher'] = $org;
	}
	$author = isset( $data['author']['name'] ) ? $data['author']['name'] : '';
	if ( mygun_news_author_name( $author ) !== $author ) {
		$data['author'] = array( '@type' => 'Organization', 'name' => get_bloginfo( 'name' ), 'url' => home_url( '/' ) );
	}
	return $data;
}
add_filter( 'wpseo_schema_article', 'mygun_seo_article_schema' );

/**
 * Keep the schema page name in step with the visible title.
 *
 * @param array $data WebPage schema.
 * @return array
 */
function mygun_seo_webpage_schema( $data ) {
	if ( isset( $data['name'] ) ) {
		$data['name'] = mygun_seo_title( $data['name'] );
	}
	return $data;
}
add_filter( 'wpseo_schema_webpage', 'mygun_seo_webpage_schema' );

/* ------------------------------------------------------------------ *
 * Browser chrome
 * ------------------------------------------------------------------ */

/**
 * Brand colour for mobile browser UI, and a favicon fallback when no Site
 * Icon is set in Settings → General.
 */
function mygun_seo_head_brand() {
	echo '<meta name="theme-color" content="#0b0d10">' . "\n";
	echo '<meta name="color-scheme" content="dark">' . "\n";
	if ( ! has_site_icon() ) {
		printf( '<link rel="icon" href="%s">' . "\n", esc_url( get_template_directory_uri() . '/assets/images/logo/logo.png' ) );
		printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( get_template_directory_uri() . '/assets/images/logo/logo.png' ) );
	}
}
add_action( 'wp_head', 'mygun_seo_head_brand', 3 );
