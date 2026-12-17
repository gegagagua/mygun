<?php
/**
 * Manufacturer country: choices (WooCommerce countries + Georgian labels), helpers.
 *
 * @package mygun
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Georgian names for common ISO2 codes (lowercase). Others fall back to English from WC.
 *
 * @return array<string, string>
 */
function mygun_country_ka_overrides() {
	return array(
		'ge' => 'საქართველო',
		'us' => 'აშშ',
		'gb' => 'დიდი ბრიტანეთი',
		'ru' => 'რუსეთი',
		'ua' => 'უკრაინა',
		'tr' => 'თურქეთი',
		'de' => 'გერმანია',
		'fr' => 'საფრანგეთი',
		'it' => 'იტალია',
		'es' => 'ესპანეთი',
		'pl' => 'პოლონეთი',
		'cz' => 'ჩეხეთი',
		'sk' => 'სლოვაკეთი',
		'at' => 'ავსტრია',
		'ch' => 'შვეიცარია',
		'nl' => 'ნიდერლანდები',
		'be' => 'ბელგია',
		'se' => 'შვედეთი',
		'no' => 'ნორვეგია',
		'fi' => 'ფინეთი',
		'dk' => 'დანია',
		'ro' => 'რუმინეთი',
		'bg' => 'ბულგარეთი',
		'hu' => 'უნგრეთი',
		'rs' => 'სერბეთი',
		'hr' => 'ხორვატია',
		'ba' => 'ბოსნია და ჰერცეგოვინა',
		'al' => 'ალბანეთი',
		'mk' => 'ჩრდილოეთი მაკედონია',
		'gr' => 'საბერძნეთი',
		'il' => 'ისრაელი',
		'cn' => 'ჩინეთი',
		'jp' => 'იაპონია',
		'kr' => 'სამხრეთი კორეა',
		'in' => 'ინდოეთი',
		'au' => 'ავსტრალია',
		'ca' => 'კანადა',
		'mx' => 'მექსიკა',
		'br' => 'ბრაზილია',
		'ar' => 'არგენტინა',
		'za' => 'სამხრეთ აფრიკის რესპუბლიკა',
		'eg' => 'ეგვიპტე',
		'sa' => 'საუდის არაბეთი',
		'ae' => 'არაბთა გაერთიანებული საამიროები',
		'ir' => 'ირანი',
		'iq' => 'ერაყი',
		'sy' => 'სირია',
		'pk' => 'პაკისტანი',
		'af' => 'ავღანეთი',
		'kz' => 'ყაზახეთი',
		'uz' => 'უზბეკეთი',
		'tm' => 'თურქმენეთი',
		'az' => 'აზერბაიჯანი',
		'am' => 'სომხეთი',
		'by' => 'ბელარუსი',
		'md' => 'მოლდოვა',
		'lt' => 'ლიტვა',
		'lv' => 'ლატვია',
		'ee' => 'ესტონეთი',
		'ie' => 'ირლანდია',
		'pt' => 'პორტუგალია',
		'is' => 'ისლანდია',
		'cy' => 'კვიპროსი',
		'mt' => 'მალტა',
		'lu' => 'ლუქსემბურგი',
		'si' => 'სლოვენია',
		'me' => 'მონტენეგრო',
		'xk' => 'კოსოვო',
	);
}

/**
 * Minimal list if WooCommerce is not available (slug => en/ka, ka defaults to en).
 *
 * @return array<string, array{en:string,ka:string}>
 */
function mygun_manufacturer_country_fallback_list() {
	$en_list = array(
		'ge' => 'Georgia',
		'us' => 'United States',
		'gb' => 'United Kingdom',
		'ru' => 'Russia',
		'ua' => 'Ukraine',
		'tr' => 'Turkey',
		'de' => 'Germany',
		'fr' => 'France',
		'it' => 'Italy',
		'es' => 'Spain',
		'at' => 'Austria',
		'ch' => 'Switzerland',
		'be' => 'Belgium',
		'nl' => 'Netherlands',
		'se' => 'Sweden',
		'no' => 'Norway',
		'fi' => 'Finland',
		'dk' => 'Denmark',
		'pl' => 'Poland',
		'cz' => 'Czech Republic',
		'cn' => 'China',
		'jp' => 'Japan',
		'kr' => 'South Korea',
		'il' => 'Israel',
		'ca' => 'Canada',
		'au' => 'Australia',
		'br' => 'Brazil',
		'in' => 'India',
		'pk' => 'Pakistan',
		'af' => 'Afghanistan',
		'iq' => 'Iraq',
		'ir' => 'Iran',
		'sa' => 'Saudi Arabia',
		'ae' => 'United Arab Emirates',
		'eg' => 'Egypt',
		'za' => 'South Africa',
		'ar' => 'Argentina',
		'mx' => 'Mexico',
		'hu' => 'Hungary',
		'ro' => 'Romania',
		'bg' => 'Bulgaria',
		'rs' => 'Serbia',
		'hr' => 'Croatia',
		'az' => 'Azerbaijan',
		'am' => 'Armenia',
		'by' => 'Belarus',
		'md' => 'Moldova',
		'kz' => 'Kazakhstan',
	);
	$out = array();
	foreach ( $en_list as $slug => $en ) {
		$out[ $slug ] = array( 'en' => $en, 'ka' => $en );
	}
	return $out;
}

/**
 * WooCommerce i18n/countries.php with gettext bypass so names stay English (not current locale).
 *
 * @return array<string, string> Uppercase ISO2 => English label.
 */
function mygun_wc_countries_english_untranslated() {
	$path = '';
	if ( function_exists( 'WC' ) && WC() ) {
		$path = WC()->plugin_path() . '/i18n/countries.php';
	} elseif ( defined( 'WC_PLUGIN_FILE' ) ) {
		$path = dirname( WC_PLUGIN_FILE ) . '/i18n/countries.php';
	}
	if ( '' === $path || ! is_readable( $path ) ) {
		return array();
	}
	$filter = static function ( $translated, $text, $domain ) {
		return ( 'woocommerce' === $domain ) ? $text : $translated;
	};
	add_filter( 'gettext', $filter, 10, 3 );
	$countries = include $path;
	remove_filter( 'gettext', $filter, 10 );
	return is_array( $countries ) ? $countries : array();
}

/**
 * All manufacturer country options, sorted by English name. Keys are lowercase ISO2.
 *
 * @return array<string, array{en:string,ka:string}>
 */
function mygun_manufacturer_country_choices() {
	global $mygun_country_choices_cache;
	if ( is_array( $mygun_country_choices_cache ) ) {
		return $mygun_country_choices_cache;
	}

	$stored = get_option( 'mygun_countries', array() );
	if ( ! is_array( $stored ) || empty( $stored ) ) {
		// Not seeded yet (front-end first hit) — build the list on the fly.
		$stored = function_exists( 'mygun_countries_build_seed' ) ? mygun_countries_build_seed() : array();
	}

	$out = array();
	foreach ( $stored as $slug => $row ) {
		$slug = strtolower( (string) $slug );
		if ( strlen( $slug ) !== 2 || ! is_array( $row ) ) {
			continue;
		}
		$out[ $slug ] = array(
			'ka' => isset( $row['ka'] ) ? (string) $row['ka'] : '',
			'en' => isset( $row['en'] ) ? (string) $row['en'] : '',
			'ru' => isset( $row['ru'] ) ? (string) $row['ru'] : '',
		);
	}

	uasort(
		$out,
		static function ( $a, $b ) {
			return strcasecmp( $a['en'], $b['en'] );
		}
	);

	$mygun_country_choices_cache = $out;
	return $out;
}

/**
 * @param string $slug Lowercase ISO2.
 * @param string $lang ka|en|ru
 */
function mygun_manufacturer_country_label( $slug, $lang = 'ka' ) {
	$slug = strtolower( sanitize_text_field( (string) $slug ) );
	if ( '' === $slug ) {
		return '';
	}
	$choices = mygun_manufacturer_country_choices();
	if ( ! isset( $choices[ $slug ] ) ) {
		return '';
	}
	$lang  = in_array( $lang, array( 'ka', 'en', 'ru' ), true ) ? $lang : 'ka';
	$order = 'ru' === $lang ? array( 'ru', 'en', 'ka' ) : array( $lang, 'ka', 'en', 'ru' );
	foreach ( $order as $l ) {
		if ( isset( $choices[ $slug ][ $l ] ) && '' !== trim( $choices[ $slug ][ $l ] ) ) {
			return $choices[ $slug ][ $l ];
		}
	}
	return '';
}

/**
 * @param string $slug Lowercase ISO2.
 */
function mygun_manufacturer_country_is_valid_slug( $slug ) {
	$slug = strtolower( sanitize_text_field( (string) $slug ) );
	return '' !== $slug && isset( mygun_manufacturer_country_choices()[ $slug ] );
}
