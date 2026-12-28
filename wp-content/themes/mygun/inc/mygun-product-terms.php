<?php
/**
 * Product category / caliber / firearm type pages: language-aware URLs,
 * headings, intro texts and breadcrumbs.
 *
 * Like products, these terms are not translated by Polylang. The Georgian page
 * is /product-category/<slug>/; English and Russian ones live under /en/ and /ru/.
 *
 * @package mygun
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Bump when the rules below change: rewrite rules are flushed once per version. */
const MYGUN_TERM_REWRITE_VERSION = '1';

/**
 * Product taxonomies that have pages in every language.
 *
 * @return string[]
 */
function mygun_product_term_taxonomies() {
	return array( 'product_cat', 'mygun_caliber', 'mygun_firearm_type' );
}

add_action( 'init', function () {
	$langs = implode( '|', array_keys( mygun_i18n_langs() ) );
	foreach ( mygun_product_term_taxonomies() as $tax ) {
		$object = get_taxonomy( $tax );
		if ( ! $object || empty( $object->rewrite['slug'] ) || ! $object->query_var ) {
			continue;
		}
		$base = '^(' . $langs . ')/' . trim( $object->rewrite['slug'], '/' ) . '/(.+?)';
		add_rewrite_rule( $base . '/page/([0-9]+)/?$', 'index.php?lang=$matches[1]&' . $object->query_var . '=$matches[2]&paged=$matches[3]', 'top' );
		add_rewrite_rule( $base . '/?$', 'index.php?lang=$matches[1]&' . $object->query_var . '=$matches[2]', 'top' );
	}
}, 20 );

// Deploys are a plain git pull, so flush the rules on the first request after one.
add_action( 'wp_loaded', function () {
	if ( get_option( 'mygun_term_rewrite_version' ) !== MYGUN_TERM_REWRITE_VERSION ) {
		update_option( 'mygun_term_rewrite_version', MYGUN_TERM_REWRITE_VERSION );
		flush_rewrite_rules( false );
	}
} );

/**
 * URL of a product term's page.
 *
 * @param WP_Term     $term Term.
 * @param string|null $lang Language; null for the current one, '' for Georgian.
 * @return string
 */
function mygun_product_term_url( $term, $lang = null ) {
	$url = get_term_link( $term );
	if ( is_wp_error( $url ) ) {
		return mygun_get_shop_page_url();
	}
	return in_array( $term->taxonomy, mygun_product_term_taxonomies(), true )
		? mygun_product_url_for_lang( $url, null === $lang ? mygun_i18n_target_lang() : $lang )
		: $url;
}

add_filter( 'term_link', function ( $url, $term, $taxonomy ) {
	$lang = mygun_i18n_target_lang();
	return '' !== $lang && in_array( $taxonomy, mygun_product_term_taxonomies(), true ) ? mygun_product_url_for_lang( $url, $lang ) : $url;
}, 20, 3 );

// Language switcher on a term page should stay on the same term.
add_filter( 'pll_the_language_link', function ( $url, $slug ) {
	return is_tax( mygun_product_term_taxonomies() ) ? mygun_product_term_url( get_queried_object(), $slug ) : $url;
}, 10, 2 );

// The listing shows 9 products a page; keep the main query's page count (and 404s) in step.
add_action( 'pre_get_posts', function ( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_tax( get_object_taxonomies( 'product' ) ) ) {
		$query->set( 'post_type', 'product' );
		$query->set( 'posts_per_page', 9 );
		// Products have no Polylang language, so filtering by it would find nothing on /en/ and /ru/.
		$query->set( 'lang', '' );
	}
} );

/**
 * Old category links were /shop/?product_cat=<slug>, which Google folds into
 * the shop page. Send them to the category page unless other filters are set.
 */
add_action( 'template_redirect', function () {
	if ( ! is_page_template( 'templates/tpl-shop.php' ) || empty( $_GET['product_cat'] ) || is_paged() ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	$args = mygun_shop_collect_filter_query_args();
	if ( array( 'product_cat' ) !== array_keys( $args ) ) {
		return;
	}
	$term = get_term_by( 'slug', $args['product_cat'], 'product_cat' );
	if ( $term ) {
		wp_safe_redirect( mygun_product_term_url( $term ), 301 );
		exit;
	}
} );

/**
 * Whether a product has its own text in a language.
 *
 * @param int    $post_id Product ID.
 * @param string $lang    Language ('' = Georgian original).
 * @return bool
 */
function mygun_product_has_translation( $post_id, $lang ) {
	if ( '' === $lang ) {
		return true;
	}
	return '' !== mygun_product_tr( $post_id, 'desc', $lang )
		|| ( '' === trim( (string) get_post_field( 'post_content', $post_id ) ) && '' !== mygun_product_tr( $post_id, 'title', $lang ) );
}

/**
 * Page heading for a product term ("12 GA" alone says little).
 *
 * @param WP_Term $term Term.
 * @return string
 */
function mygun_product_term_heading( $term ) {
	if ( 0 !== strpos( $term->taxonomy, 'mygun_' ) ) {
		return $term->name;
	}
	$label = mygun_product_spec_term_label( $term, mygun_get_lang() );
	$keys  = array(
		'mygun_caliber'      => 'seo.caliber_heading',
		'mygun_firearm_type' => 'seo.type_heading',
	);
	return isset( $keys[ $term->taxonomy ] ) ? mygun_s( $keys[ $term->taxonomy ], array( '%term%' => $label ) ) : $label;
}

/**
 * Intro text: the description set in wp-admin (Georgian), else a built-in one.
 *
 * @param WP_Term $term Term.
 * @return string
 */
function mygun_product_term_intro( $term ) {
	$lang = mygun_get_lang();
	if ( 'ka' === $lang ) {
		$own = trim( wp_strip_all_tags( term_description( $term ) ) );
		if ( '' !== $own ) {
			return $own;
		}
	}
	$intros = array(
		'ar-15' => array(
			'en' => 'AR-15 pattern semi-automatic rifles and carbines. Compare caliber, barrel length, condition and price, and contact the seller directly.',
			'ka' => 'AR-15 ტიპის ნახევრად ავტომატური შაშხანები და კარაბინები. შეადარეთ კალიბრი, სიგრძე, მდგომარეობა და ფასი და პირდაპირ დაუკავშირდით გამყიდველს.',
			'ru' => 'Полуавтоматические винтовки и карабины типа AR-15. Сравните калибр, длину, состояние и цену и свяжитесь с продавцом напрямую.',
		),
		'bolt-action' => array(
			'en' => 'Bolt-action rifles for hunting and precision shooting. Compare calibers, condition and prices from sellers in Georgia.',
			'ka' => 'მექანიკური გადატენვის (Bolt Action) შაშხანები ნადირობისა და ზუსტი სროლისთვის. შეადარეთ კალიბრები, მდგომარეობა და ფასები საქართველოში.',
			'ru' => 'Винтовки с продольно-скользящим затвором для охоты и точной стрельбы. Сравните калибры, состояние и цены в Грузии.',
		),
		'kalashnikov' => array(
			'en' => 'Kalashnikov pattern rifles and carbines: listings, specifications and prices in Georgia.',
			'ka' => 'კალაშნიკოვის ტიპის შაშხანები და კარაბინები: განცხადებები, მახასიათებლები და ფასები საქართველოში.',
			'ru' => 'Винтовки и карабины системы Калашникова: объявления, характеристики и цены в Грузии.',
		),
		'pistols' => array(
			'en' => 'Pistols from sellers in Georgia. Compare caliber, magazine capacity, condition and price.',
			'ka' => 'პისტოლეტები საქართველოში. შეადარეთ კალიბრი, მჭიდის ტევადობა, მდგომარეობა და ფასი.',
			'ru' => 'Пистолеты от продавцов в Грузии. Сравните калибр, ёмкость магазина, состояние и цену.',
		),
		'rifles' => array(
			'en' => 'Rifled long guns for hunting and sport shooting. Compare calibers, specifications and prices.',
			'ka' => 'ხრახნილლულიანი შაშხანები ნადირობისა და სპორტული სროლისთვის. შეადარეთ კალიბრები, მახასიათებლები და ფასები.',
			'ru' => 'Нарезные винтовки для охоты и спортивной стрельбы. Сравните калибры, характеристики и цены.',
		),
		'shotguns' => array(
			'en' => 'Smoothbore shotguns for hunting and clay shooting: semi-automatic, pump and double-barrel models. Compare gauge, barrel length and price.',
			'ka' => 'გლუვლულიანი თოფები ნადირობისა და სტენდური სროლისთვის: ნახევრად ავტომატური, პომპური და ორლულიანი მოდელები. შეადარეთ კალიბრი, ლულის სიგრძე და ფასი.',
			'ru' => 'Гладкоствольные ружья для охоты и стендовой стрельбы: полуавтоматы, помповые и двуствольные модели. Сравните калибр, длину ствола и цену.',
		),
		'optics' => array(
			'en' => 'Rifle scopes, red dots and other optics. Compare models, condition and prices and contact the seller.',
			'ka' => 'ოპტიკური სამიზნეები, კოლიმატორები და სხვა ოპტიკა. შეადარეთ მოდელები, მდგომარეობა და ფასები და დაუკავშირდით გამყიდველს.',
			'ru' => 'Оптические и коллиматорные прицелы и другая оптика. Сравните модели, состояние и цены и свяжитесь с продавцом.',
		),
		'accessories' => array(
			'en' => 'Shooting accessories: targets, mounts and rails, and protective gear, with prices in Georgia.',
			'ka' => 'სროლის აქსესუარები: სამიზნეები, სამაგრები და რელსები, დამცავი ეკიპირება. ფასები საქართველოში.',
			'ru' => 'Аксессуары для стрельбы: мишени, крепления и планки, защитное снаряжение. Цены в Грузии.',
		),
		'mounts-rails' => array(
			'en' => 'Mounts, rings and Picatinny / Weaver rails for scopes, lights and lasers.',
			'ka' => 'სამაგრები, რგოლები და Picatinny / Weaver რელსები ოპტიკის, ფანრისა და ლაზერისთვის.',
			'ru' => 'Крепления, кольца и планки Picatinny / Weaver для прицелов, фонарей и лазеров.',
		),
		'targets' => array(
			'en' => 'Shooting targets for the range and outdoor practice: steel, adhesive and paper. Compare types and prices.',
			'ka' => 'სამიზნეები ტირისა და გარე ვარჯიშისთვის: ლითონის, წებოვანი და ქაღალდის. შეადარეთ სახეობები და ფასები.',
			'ru' => 'Мишени для тира и тренировок на открытом воздухе: металлические, клейкие и бумажные. Сравните виды и цены.',
		),
		'protective-gear' => array(
			'en' => 'Protective gear for shooters: hearing and eye protection, gloves and pads.',
			'ka' => 'დამცავი ეკიპირება მსროლელებისთვის: ყურსასმენები, სათვალეები, ხელთათმანები და მუხლ-იდაყვის დამცავები.',
			'ru' => 'Защитное снаряжение для стрелков: наушники, очки, перчатки и накладки.',
		),
	);
	return 'product_cat' === $term->taxonomy && isset( $intros[ $term->slug ][ $lang ] ) ? $intros[ $term->slug ][ $lang ] : '';
}

/**
 * Breadcrumb items after "Home": shop, parent categories, category, product.
 *
 * @param WP_Term|null $term    Category of the product, or the current term.
 * @param string       $current Current product title, if on a product.
 * @return array<int, array{text: string, url: string}>
 */
function mygun_product_trail( $term, $current = '' ) {
	$trail = array( array( 'text' => mygun_s( 'common.shop' ), 'url' => mygun_get_shop_page_url() ) );
	if ( $term instanceof WP_Term ) {
		foreach ( array_reverse( get_ancestors( $term->term_id, $term->taxonomy, 'taxonomy' ) ) as $parent_id ) {
			$parent = get_term( $parent_id, $term->taxonomy );
			if ( $parent instanceof WP_Term ) {
				$trail[] = array( 'text' => $parent->name, 'url' => mygun_product_term_url( $parent ) );
			}
		}
		$trail[] = array( 'text' => mygun_product_term_heading( $term ), 'url' => mygun_product_term_url( $term ) );
	}
	if ( '' !== $current ) {
		$trail[] = array( 'text' => html_entity_decode( wp_strip_all_tags( $current ), ENT_QUOTES, 'UTF-8' ), 'url' => '' );
	}
	return $trail;
}

/**
 * Print the visible breadcrumb.
 *
 * @param WP_Term|null $term    See mygun_product_trail().
 * @param string       $current See mygun_product_trail().
 */
function mygun_product_breadcrumb( $term, $current = '' ) {
	$items = array_merge( array( array( 'text' => mygun_s( 'common.home' ), 'url' => home_url( '/' ) ) ), mygun_product_trail( $term, $current ) );
	$last  = count( $items ) - 1;
	echo '<nav class="mg-breadcrumb" aria-label="Breadcrumb">';
	foreach ( $items as $i => $item ) {
		echo $i ? '<span aria-hidden="true">/</span>' : '';
		if ( $i < $last && $item['url'] ) {
			printf( '<a href="%s">%s</a>', esc_url( $item['url'] ), esc_html( $item['text'] ) );
		} else {
			printf( '<span aria-current="page">%s</span>', esc_html( $item['text'] ) );
		}
	}
	echo '</nav>';
}
