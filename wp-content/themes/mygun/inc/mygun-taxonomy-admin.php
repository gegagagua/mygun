<?php
/**
 * Filter labels, spec-term translations and manufacturer-country names —
 * all stored in the database and edited under MyGun Content → Filters & Countries.
 *
 * Nothing here is fixed in code beyond the first-install seed:
 *   - option `mygun_tax_labels`  taxonomy slug => array( admin, ka, en, ru )
 *   - option `mygun_countries`   iso2 slug     => array( ka, en, ru )
 *   - term meta `mygun_name_ka|en|ru` on every specification term
 *
 * @package mygun
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ------------------------------------------------------------------ *
 * Taxonomy labels
 * ------------------------------------------------------------------ */

/**
 * First-install seed for the filter labels.
 *
 * @return array<string,array<string,string>>
 */
function mygun_tax_labels_seed() {
	return array(
		'mygun_charging'      => array( 'admin' => 'დატენვის მექანიზმი (Charging)', 'ka' => 'დატენვის მექანიზმი', 'en' => 'Charging mechanism', 'ru' => 'Механизм заряжания' ),
		'mygun_caliber'       => array( 'admin' => 'კალიბრი (Caliber)', 'ka' => 'კალიბრი', 'en' => 'Caliber', 'ru' => 'Калибр' ),
		'mygun_firearm_type'  => array( 'admin' => 'ცეცხლსასროლი იარაღის სახეობა (Firearm type)', 'ka' => 'ცეცხლსასროლი იარაღის სახეობა', 'en' => 'Firearm type', 'ru' => 'Тип оружия' ),
		'mygun_stock'         => array( 'admin' => 'კონდახი (Stock)', 'ka' => 'კონდახი', 'en' => 'Stock', 'ru' => 'Приклад' ),
		'mygun_double_barrel' => array( 'admin' => 'ორლულიანი (Double-barrel)', 'ka' => 'ორლულიანი', 'en' => 'Double-barrel', 'ru' => 'Двуствольное' ),
		'mygun_location'      => array( 'admin' => 'მდებარეობა (Location)', 'ka' => 'მდებარეობა', 'en' => 'Location', 'ru' => 'Местоположение' ),
		'mygun_delivery'      => array( 'admin' => 'მიწოდების ფორმა (Delivery)', 'ka' => 'მიწოდების ფორმა', 'en' => 'Delivery', 'ru' => 'Доставка' ),
		'mygun_installment'   => array( 'admin' => 'განვადებით (Installment)', 'ka' => 'განვადებით', 'en' => 'Installment', 'ru' => 'Рассрочка' ),
		'mygun_item_state'    => array( 'admin' => 'ნივთის მდგომარეობა (Condition)', 'ka' => 'ნივთის მდგომარეობა', 'en' => 'Condition', 'ru' => 'Состояние' ),
		'mygun_seller'        => array( 'admin' => 'გამყიდველის ტიპი (Seller type)', 'ka' => 'გამყიდველის ტიპი', 'en' => 'Seller type', 'ru' => 'Тип продавца' ),
		'mygun_store'         => array( 'admin' => 'მაღაზიები (Stores)', 'ka' => 'მაღაზიები', 'en' => 'Stores', 'ru' => 'Магазины' ),
		'mygun_ad_type'       => array( 'admin' => 'განცხადების ტიპი (Ad type)', 'ka' => 'განცხადების ტიპი', 'en' => 'Ad type', 'ru' => 'Тип объявления' ),
		'mygun_body'          => array( 'admin' => 'კორპუსი (Body)', 'ka' => 'კორპუსი', 'en' => 'Body', 'ru' => 'Корпус' ),
	);
}

/**
 * All filter labels, database over seed.
 *
 * @return array<string,array<string,string>>
 */
function mygun_tax_labels_all() {
	global $mygun_tax_labels_cache;
	if ( is_array( $mygun_tax_labels_cache ) ) {
		return $mygun_tax_labels_cache;
	}

	$stored = get_option( 'mygun_tax_labels', array() );
	if ( ! is_array( $stored ) ) {
		$stored = array();
	}

	$out = mygun_tax_labels_seed();
	foreach ( $stored as $tax => $row ) {
		if ( ! is_array( $row ) || ! isset( $out[ $tax ] ) ) {
			continue;
		}
		foreach ( array( 'admin', 'ka', 'en', 'ru' ) as $f ) {
			if ( isset( $row[ $f ] ) && '' !== trim( (string) $row[ $f ] ) ) {
				$out[ $tax ][ $f ] = (string) $row[ $f ];
			}
		}
	}

	$mygun_tax_labels_cache = $out;
	return $out;
}

/**
 * Drop the cached labels after a save.
 */
function mygun_tax_labels_flush_cache() {
	global $mygun_tax_labels_cache;
	$mygun_tax_labels_cache = null;
}

/* ------------------------------------------------------------------ *
 * Specification term names, per language
 * ------------------------------------------------------------------ */

/**
 * The taxonomies whose terms carry their own ka/en/ru names.
 *
 * @return array<int,string>
 */
function mygun_translatable_spec_taxonomies() {
	return array_keys( mygun_product_spec_taxonomy_definitions() );
}

/**
 * Add ka/en/ru name fields to the "add term" form.
 *
 * @param string $taxonomy
 */
function mygun_term_add_fields( $taxonomy ) {
	if ( ! in_array( $taxonomy, mygun_translatable_spec_taxonomies(), true ) ) {
		return;
	}
	wp_nonce_field( 'mygun_term_names', 'mygun_term_names_nonce' );
	foreach ( mygun_lang_list() as $slug => $native ) {
		?>
		<div class="form-field">
			<label for="mygun_name_<?php echo esc_attr( $slug ); ?>">
				<?php
				/* translators: %s: language name. */
				printf( esc_html__( 'Name (%s)', 'mygun' ), esc_html( $native ) );
				?>
			</label>
			<input type="text" name="mygun_name_<?php echo esc_attr( $slug ); ?>" id="mygun_name_<?php echo esc_attr( $slug ); ?>" value="" />
		</div>
		<?php
	}
}
add_action( 'created_term', 'mygun_term_save_names', 10, 3 );

/**
 * Add ka/en/ru name fields to the "edit term" form.
 *
 * @param WP_Term $term
 * @param string  $taxonomy
 */
function mygun_term_edit_fields( $term, $taxonomy ) {
	if ( ! in_array( $taxonomy, mygun_translatable_spec_taxonomies(), true ) ) {
		return;
	}
	wp_nonce_field( 'mygun_term_names', 'mygun_term_names_nonce' );
	foreach ( mygun_lang_list() as $slug => $native ) {
		$value = get_term_meta( $term->term_id, 'mygun_name_' . $slug, true );
		if ( '' === $value ) {
			// Fall back to the legacy "ka / en" name so the fields open populated.
			$value = mygun_legacy_term_label( $term, $slug );
		}
		?>
		<tr class="form-field">
			<th scope="row">
				<label for="mygun_name_<?php echo esc_attr( $slug ); ?>">
					<?php
					/* translators: %s: language name. */
					printf( esc_html__( 'Name (%s)', 'mygun' ), esc_html( $native ) );
					?>
				</label>
			</th>
			<td>
				<input type="text" name="mygun_name_<?php echo esc_attr( $slug ); ?>" id="mygun_name_<?php echo esc_attr( $slug ); ?>" value="<?php echo esc_attr( $value ); ?>" class="regular-text" />
			</td>
		</tr>
		<?php
	}
}

/**
 * Persist the per-language term names.
 *
 * @param int    $term_id
 * @param int    $tt_id
 * @param string $taxonomy
 */
function mygun_term_save_names( $term_id, $tt_id, $taxonomy ) {
	if ( ! in_array( $taxonomy, mygun_translatable_spec_taxonomies(), true ) ) {
		return;
	}
	if ( ! isset( $_POST['mygun_term_names_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mygun_term_names_nonce'] ) ), 'mygun_term_names' ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	foreach ( array_keys( mygun_lang_list() ) as $slug ) {
		$field = 'mygun_name_' . $slug;
		$value = isset( $_POST[ $field ] ) ? sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) : '';
		if ( '' === $value ) {
			delete_term_meta( $term_id, $field );
		} else {
			update_term_meta( $term_id, $field, $value );
		}
	}
}
add_action( 'edited_term', 'mygun_term_save_names', 10, 3 );

/**
 * Hook the term-form fields onto every specification taxonomy.
 */
function mygun_register_term_field_hooks() {
	foreach ( mygun_translatable_spec_taxonomies() as $taxonomy ) {
		add_action( $taxonomy . '_add_form_fields', 'mygun_term_add_fields' );
		add_action( $taxonomy . '_edit_form_fields', 'mygun_term_edit_fields', 10, 2 );
	}
}
add_action( 'admin_init', 'mygun_register_term_field_hooks' );

/**
 * The old convention: a single term name holding "ქართული / English".
 *
 * @param WP_Term $term
 * @param string  $lang
 * @return string
 */
function mygun_legacy_term_label( $term, $lang = 'ka' ) {
	$name = $term->name;
	if ( strpos( $name, ' / ' ) !== false ) {
		$parts = explode( ' / ', $name, 2 );
		return 'ka' === $lang ? trim( $parts[0] ) : trim( $parts[1] );
	}
	return $name;
}

/* ------------------------------------------------------------------ *
 * Manufacturer countries
 * ------------------------------------------------------------------ */

/**
 * Store the country list so the admin can edit every name in every language.
 * Built once from WooCommerce plus the Georgian overrides that used to be in code.
 */
function mygun_countries_maybe_seed() {
	$stored = get_option( 'mygun_countries', null );
	if ( is_array( $stored ) && ! empty( $stored ) ) {
		return;
	}

	$seed = mygun_countries_build_seed();
	if ( ! empty( $seed ) ) {
		update_option( 'mygun_countries', $seed );
	}
}
add_action( 'admin_init', 'mygun_countries_maybe_seed', 7 );

/**
 * Build the initial country table from WooCommerce (English + localized) and the
 * Georgian overrides.
 *
 * @return array<string,array<string,string>>
 */
function mygun_countries_build_seed() {
	$overrides = mygun_country_ka_overrides();
	$ru_names  = mygun_countries_russian_names();
	$out       = array();

	$wc_en = mygun_wc_countries_english_untranslated();
	if ( empty( $wc_en ) ) {
		foreach ( mygun_manufacturer_country_fallback_list() as $slug => $pair ) {
			$wc_en[ strtoupper( $slug ) ] = $pair['en'];
		}
	}

	foreach ( $wc_en as $code => $en_name ) {
		$slug = strtolower( sanitize_text_field( (string) $code ) );
		if ( strlen( $slug ) !== 2 ) {
			continue;
		}
		$en = wp_strip_all_tags( html_entity_decode( (string) $en_name, ENT_QUOTES, 'UTF-8' ) );
		$out[ $slug ] = array(
			'ka' => isset( $overrides[ $slug ] ) ? $overrides[ $slug ] : $en,
			'en' => $en,
			'ru' => isset( $ru_names[ $slug ] ) ? $ru_names[ $slug ] : '',
		);
	}

	uasort(
		$out,
		static function ( $a, $b ) {
			return strcasecmp( $a['en'], $b['en'] );
		}
	);

	return $out;
}

/**
 * Russian names for the countries most likely to come up, so the Russian column
 * does not start out empty. Everything else is filled in from the admin.
 *
 * @return array<string,string>
 */
function mygun_countries_russian_names() {
	return array(
		'ge' => 'Грузия',
		'us' => 'США',
		'gb' => 'Великобритания',
		'ru' => 'Россия',
		'ua' => 'Украина',
		'tr' => 'Турция',
		'de' => 'Германия',
		'fr' => 'Франция',
		'it' => 'Италия',
		'es' => 'Испания',
		'pl' => 'Польша',
		'cz' => 'Чехия',
		'sk' => 'Словакия',
		'at' => 'Австрия',
		'ch' => 'Швейцария',
		'nl' => 'Нидерланды',
		'be' => 'Бельгия',
		'se' => 'Швеция',
		'no' => 'Норвегия',
		'fi' => 'Финляндия',
		'dk' => 'Дания',
		'ro' => 'Румыния',
		'bg' => 'Болгария',
		'hu' => 'Венгрия',
		'rs' => 'Сербия',
		'hr' => 'Хорватия',
		'ba' => 'Босния и Герцеговина',
		'al' => 'Албания',
		'mk' => 'Северная Македония',
		'gr' => 'Греция',
		'il' => 'Израиль',
		'cn' => 'Китай',
		'jp' => 'Япония',
		'kr' => 'Южная Корея',
		'in' => 'Индия',
		'au' => 'Австралия',
		'ca' => 'Канада',
		'mx' => 'Мексика',
		'br' => 'Бразилия',
		'ar' => 'Аргентина',
		'za' => 'ЮАР',
		'eg' => 'Египет',
		'sa' => 'Саудовская Аравия',
		'ae' => 'ОАЭ',
		'ir' => 'Иран',
		'iq' => 'Ирак',
		'sy' => 'Сирия',
		'pk' => 'Пакистан',
		'af' => 'Афганистан',
		'kz' => 'Казахстан',
		'uz' => 'Узбекистан',
		'tm' => 'Туркменистан',
		'az' => 'Азербайджан',
		'am' => 'Армения',
		'by' => 'Беларусь',
		'md' => 'Молдова',
		'lt' => 'Литва',
		'lv' => 'Латвия',
		'ee' => 'Эстония',
		'ie' => 'Ирландия',
		'pt' => 'Португалия',
		'is' => 'Исландия',
		'cy' => 'Кипр',
		'mt' => 'Мальта',
		'lu' => 'Люксембург',
		'si' => 'Словения',
		'me' => 'Черногория',
		'xk' => 'Косово',
	);
}

/* ------------------------------------------------------------------ *
 * Admin screen — MyGun Content → Filters & Countries
 * ------------------------------------------------------------------ */

add_action( 'admin_menu', 'mygun_taxonomy_admin_menu', 21 );
function mygun_taxonomy_admin_menu() {
	add_submenu_page(
		'mygun-content',
		__( 'Filters & Countries', 'mygun' ),
		__( 'Filters & Countries', 'mygun' ),
		'manage_options',
		'mygun-taxonomies',
		'mygun_taxonomy_render_page'
	);
}

add_action( 'admin_enqueue_scripts', 'mygun_taxonomy_admin_assets' );
function mygun_taxonomy_admin_assets( $hook ) {
	if ( false === strpos( (string) $hook, 'mygun-taxonomies' ) ) {
		return;
	}
	wp_enqueue_style( 'mygun-options-admin', get_template_directory_uri() . '/inc/mygun-options-admin.css', array(), _S_VERSION );
}

/**
 * Render (and save) the Filters & Countries screen.
 */
function mygun_taxonomy_render_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$tabs   = array(
		'filters'   => __( 'Filter labels', 'mygun' ),
		'countries' => __( 'Countries', 'mygun' ),
	);
	$active = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'filters';
	if ( ! isset( $tabs[ $active ] ) ) {
		$active = 'filters';
	}

	$saved = false;
	if ( isset( $_POST['mygun_tax_save'] ) ) {
		check_admin_referer( 'mygun_tax_save', 'mygun_tax_nonce' );
		if ( 'countries' === $active ) {
			mygun_countries_save();
		} else {
			mygun_tax_labels_save();
		}
		$saved = true;
	}

	$langs = mygun_lang_list();
	?>
	<div class="wrap mygun-options-wrap">
		<h1><span class="dashicons dashicons-filter"></span> <?php esc_html_e( 'Filters & Countries', 'mygun' ); ?></h1>
		<p class="description"><?php esc_html_e( 'The shop filter headings and the country list, in every language. Individual filter options are edited on their own taxonomy screen under Products.', 'mygun' ); ?></p>

		<?php if ( $saved ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Saved.', 'mygun' ); ?></p></div>
		<?php endif; ?>

		<div class="mygun-options-layout">
			<nav class="mygun-options-tabs">
				<?php foreach ( $tabs as $tab_key => $tab_label ) : ?>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=mygun-taxonomies&tab=' . $tab_key ) ); ?>"
					   class="<?php echo $tab_key === $active ? 'active' : ''; ?>">
						<span class="dashicons dashicons-<?php echo 'countries' === $tab_key ? 'admin-site' : 'filter'; ?>"></span>
						<?php echo esc_html( $tab_label ); ?>
					</a>
				<?php endforeach; ?>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=mygun-content' ) ); ?>">
					<span class="dashicons dashicons-arrow-left-alt"></span>
					<?php esc_html_e( 'Back to Content', 'mygun' ); ?>
				</a>
			</nav>

			<form method="post" class="mygun-options-form">
				<?php wp_nonce_field( 'mygun_tax_save', 'mygun_tax_nonce' ); ?>
				<h2><?php echo esc_html( $tabs[ $active ] ); ?></h2>

				<?php if ( 'countries' === $active ) : ?>
					<?php mygun_countries_render_table( $langs ); ?>
				<?php else : ?>
					<?php mygun_tax_labels_render_table( $langs ); ?>
				<?php endif; ?>

				<p class="submit">
					<button type="submit" name="mygun_tax_save" value="1" class="button button-primary button-large">
						<?php esc_html_e( 'Save changes', 'mygun' ); ?>
					</button>
				</p>
			</form>
		</div>
	</div>
	<?php
}

/**
 * The filter-labels table.
 *
 * @param array $langs
 */
function mygun_tax_labels_render_table( $langs ) {
	$labels = mygun_tax_labels_all();
	?>
	<p class="description">
		<?php esc_html_e( 'The heading shown above each shop filter, plus the label used inside wp-admin.', 'mygun' ); ?>
	</p>
	<table class="mygun-tax-table">
		<thead>
			<tr>
				<th class="col-slug"><?php esc_html_e( 'Filter', 'mygun' ); ?></th>
				<th><?php esc_html_e( 'Admin label', 'mygun' ); ?></th>
				<?php foreach ( $langs as $native ) : ?>
					<th><?php echo esc_html( $native ); ?></th>
				<?php endforeach; ?>
			</tr>
		</thead>
		<tbody>
			<?php foreach ( $labels as $tax => $row ) : ?>
				<tr>
					<td class="col-slug"><?php echo esc_html( $tax ); ?></td>
					<td><input type="text" name="mygun_tax[<?php echo esc_attr( $tax ); ?>][admin]" value="<?php echo esc_attr( $row['admin'] ); ?>" /></td>
					<?php foreach ( array_keys( $langs ) as $slug ) : ?>
						<td><input type="text" name="mygun_tax[<?php echo esc_attr( $tax ); ?>][<?php echo esc_attr( $slug ); ?>]" value="<?php echo esc_attr( isset( $row[ $slug ] ) ? $row[ $slug ] : '' ); ?>" /></td>
					<?php endforeach; ?>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<?php
}

/**
 * Persist the filter labels.
 */
function mygun_tax_labels_save() {
	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- sanitized below.
	$submitted = isset( $_POST['mygun_tax'] ) && is_array( $_POST['mygun_tax'] ) ? wp_unslash( $_POST['mygun_tax'] ) : array();
	$out       = array();

	foreach ( array_keys( mygun_tax_labels_seed() ) as $tax ) {
		$row = isset( $submitted[ $tax ] ) && is_array( $submitted[ $tax ] ) ? $submitted[ $tax ] : array();
		foreach ( array( 'admin', 'ka', 'en', 'ru' ) as $f ) {
			$out[ $tax ][ $f ] = isset( $row[ $f ] ) ? sanitize_text_field( $row[ $f ] ) : '';
		}
	}

	update_option( 'mygun_tax_labels', $out );
	mygun_tax_labels_flush_cache();
}

/**
 * The countries table.
 *
 * @param array $langs
 */
function mygun_countries_render_table( $langs ) {
	$countries = get_option( 'mygun_countries', array() );
	if ( ! is_array( $countries ) || empty( $countries ) ) {
		$countries = mygun_countries_build_seed();
	}
	?>
	<p class="description">
		<?php esc_html_e( 'Names for the "Country of manufacture" field and the product specification table. Rows left blank in one language fall back to another.', 'mygun' ); ?>
	</p>
	<p class="mygun-strings-filter">
		<label for="mygun-country-search" class="screen-reader-text"><?php esc_html_e( 'Filter countries', 'mygun' ); ?></label>
		<input type="search" id="mygun-country-search" class="regular-text" placeholder="<?php esc_attr_e( 'Filter countries…', 'mygun' ); ?>" />
	</p>
	<table class="mygun-tax-table" id="mygun-countries-table">
		<thead>
			<tr>
				<th class="col-slug"><?php esc_html_e( 'Code', 'mygun' ); ?></th>
				<?php foreach ( $langs as $native ) : ?>
					<th><?php echo esc_html( $native ); ?></th>
				<?php endforeach; ?>
			</tr>
		</thead>
		<tbody>
			<?php foreach ( $countries as $slug => $row ) : ?>
				<tr data-search="<?php echo esc_attr( strtolower( $slug . ' ' . implode( ' ', (array) $row ) ) ); ?>">
					<td class="col-slug"><?php echo esc_html( strtoupper( $slug ) ); ?></td>
					<?php foreach ( array_keys( $langs ) as $l ) : ?>
						<td><input type="text" name="mygun_country[<?php echo esc_attr( $slug ); ?>][<?php echo esc_attr( $l ); ?>]" value="<?php echo esc_attr( isset( $row[ $l ] ) ? $row[ $l ] : '' ); ?>" /></td>
					<?php endforeach; ?>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<script>
	(function () {
		var box = document.getElementById('mygun-country-search');
		var table = document.getElementById('mygun-countries-table');
		if (!box || !table) { return; }
		var rows = Array.prototype.slice.call(table.querySelectorAll('tbody tr'));
		box.addEventListener('input', function () {
			var q = box.value.trim().toLowerCase();
			rows.forEach(function (row) {
				row.style.display = (!q || row.getAttribute('data-search').indexOf(q) !== -1) ? '' : 'none';
			});
		});
	})();
	</script>
	<?php
}

/**
 * Persist the country names.
 */
function mygun_countries_save() {
	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- sanitized below.
	$submitted = isset( $_POST['mygun_country'] ) && is_array( $_POST['mygun_country'] ) ? wp_unslash( $_POST['mygun_country'] ) : array();

	// Merge into what is stored, so a partial submission never drops countries.
	$out = get_option( 'mygun_countries', array() );
	if ( ! is_array( $out ) ) {
		$out = array();
	}

	foreach ( $submitted as $slug => $row ) {
		$slug = strtolower( sanitize_key( $slug ) );
		if ( strlen( $slug ) !== 2 || ! is_array( $row ) ) {
			continue;
		}
		foreach ( array( 'ka', 'en', 'ru' ) as $l ) {
			$out[ $slug ][ $l ] = isset( $row[ $l ] ) ? sanitize_text_field( $row[ $l ] ) : '';
		}
	}

	if ( ! empty( $out ) ) {
		update_option( 'mygun_countries', $out );
		global $mygun_country_choices_cache;
		$mygun_country_choices_cache = null;
	}
}

/* ------------------------------------------------------------------ *
 * One-time seeding of per-language term names
 * ------------------------------------------------------------------ */

/**
 * Russian names for the terms the theme ships with, so the Russian column of the
 * filters starts out filled in rather than falling back to English.
 *
 * @return array<string,string> term slug => Russian name
 */
function mygun_spec_term_russian_seed() {
	return array(
		// Charging.
		'automatic'       => 'Автоматическое',
		'semi-auto'       => 'Полуавтоматическое',
		'manual'          => 'Механическое',
		// Firearm type.
		'pistol-revolver' => 'Пистолет / револьвер',
		'rifled'          => 'Нарезное',
		'smoothbore'      => 'Гладкоствольное',
		'shotgun-pellet'  => 'Дробовое',
		// Yes / no.
		'yes'             => 'Да',
		'no'              => 'Нет',
		// Condition.
		'used'            => 'Б/у',
		'new'             => 'Новое',
		'like-new'        => 'Как новое',
		'parts'           => 'На запчасти',
		'outlet'          => 'Outlet',
		// Seller type.
		'private'         => 'Частное лицо',
		'store'           => 'Магазин',
		// Body.
		'plastic'         => 'Пластик',
		'metal'           => 'Металл',
		'wood'            => 'Дерево',
		// Locations.
		'tbilisi'         => 'Тбилиси',
		'rustavi'         => 'Рустави',
		'kutaisi'         => 'Кутаиси',
		'batumi'          => 'Батуми',
		'poti'            => 'Поти',
		'abasha'          => 'Абаша',
		'adigeni'         => 'Адигени',
		'ambrolauri'      => 'Амбролаури',
		// Caliber.
		'caliber-other'   => 'Другой',
	);
}

/**
 * Split every existing "ქართული / English" term name into per-language term meta
 * so the names become editable — in all three languages — on the term screen.
 */
function mygun_terms_maybe_seed_translations() {
	if ( get_option( 'mygun_term_translations_v1' ) ) {
		return;
	}

	$russian = mygun_spec_term_russian_seed();

	foreach ( mygun_translatable_spec_taxonomies() as $taxonomy ) {
		if ( ! taxonomy_exists( $taxonomy ) ) {
			continue;
		}
		$terms = get_terms(
			array(
				'taxonomy'   => $taxonomy,
				'hide_empty' => false,
			)
		);
		if ( is_wp_error( $terms ) || empty( $terms ) ) {
			continue;
		}

		foreach ( $terms as $term ) {
			if ( '' === trim( (string) get_term_meta( $term->term_id, 'mygun_name_ka', true ) ) ) {
				update_term_meta( $term->term_id, 'mygun_name_ka', mygun_legacy_term_label( $term, 'ka' ) );
			}
			if ( '' === trim( (string) get_term_meta( $term->term_id, 'mygun_name_en', true ) ) ) {
				update_term_meta( $term->term_id, 'mygun_name_en', mygun_legacy_term_label( $term, 'en' ) );
			}
			if ( '' === trim( (string) get_term_meta( $term->term_id, 'mygun_name_ru', true ) ) ) {
				$ru = isset( $russian[ $term->slug ] ) ? $russian[ $term->slug ] : mygun_legacy_term_label( $term, 'en' );
				update_term_meta( $term->term_id, 'mygun_name_ru', $ru );
			}
		}
	}

	update_option( 'mygun_term_translations_v1', 1 );
}
add_action( 'admin_init', 'mygun_terms_maybe_seed_translations', 20 );

/* ------------------------------------------------------------------ *
 * Product category icon (used by the homepage category cards)
 * ------------------------------------------------------------------ */

/**
 * Icon picker on the "add category" form.
 */
function mygun_product_cat_add_icon_field() {
	wp_nonce_field( 'mygun_term_icon', 'mygun_term_icon_nonce' );
	?>
	<div class="form-field">
		<label for="mygun_term_icon"><?php esc_html_e( 'Icon', 'mygun' ); ?></label>
		<?php mygun_term_icon_control( 0 ); ?>
		<p><?php esc_html_e( 'Shown on the homepage category cards.', 'mygun' ); ?></p>
	</div>
	<?php
}
add_action( 'product_cat_add_form_fields', 'mygun_product_cat_add_icon_field' );

/**
 * Icon picker on the "edit category" form.
 *
 * @param WP_Term $term
 */
function mygun_product_cat_edit_icon_field( $term ) {
	wp_nonce_field( 'mygun_term_icon', 'mygun_term_icon_nonce' );
	?>
	<tr class="form-field">
		<th scope="row"><label for="mygun_term_icon"><?php esc_html_e( 'Icon', 'mygun' ); ?></label></th>
		<td>
			<?php mygun_term_icon_control( $term->term_id ); ?>
			<p class="description"><?php esc_html_e( 'Shown on the homepage category cards.', 'mygun' ); ?></p>
		</td>
	</tr>
	<?php
}
add_action( 'product_cat_edit_form_fields', 'mygun_product_cat_edit_icon_field' );

/**
 * The media-picker control shared by both term forms.
 *
 * @param int $term_id
 */
function mygun_term_icon_control( $term_id ) {
	$value = $term_id ? get_term_meta( $term_id, 'icon', true ) : '';
	$url   = mygun_img_url( $value, 'medium', '' );
	?>
	<div class="mygun-image-field">
		<div class="mygun-image-preview"><?php if ( $url ) : ?><img src="<?php echo esc_url( $url ); ?>" style="max-width:120px;height:auto;" /><?php endif; ?></div>
		<input type="hidden" name="mygun_term_icon" id="mygun_term_icon" value="<?php echo esc_attr( is_scalar( $value ) ? $value : '' ); ?>" class="mygun-image-id" />
		<button type="button" class="button mygun-image-select"><?php esc_html_e( 'Choose image', 'mygun' ); ?></button>
		<button type="button" class="button mygun-image-remove"<?php echo $url ? '' : ' style="display:none;"'; ?>><?php esc_html_e( 'Remove', 'mygun' ); ?></button>
	</div>
	<?php
}

/**
 * Save the category icon.
 *
 * @param int    $term_id
 * @param int    $tt_id
 * @param string $taxonomy
 */
function mygun_product_cat_save_icon( $term_id, $tt_id, $taxonomy ) {
	if ( 'product_cat' !== $taxonomy ) {
		return;
	}
	if ( ! isset( $_POST['mygun_term_icon_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mygun_term_icon_nonce'] ) ), 'mygun_term_icon' ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	$value = isset( $_POST['mygun_term_icon'] ) ? sanitize_text_field( wp_unslash( $_POST['mygun_term_icon'] ) ) : '';
	if ( '' === $value ) {
		delete_term_meta( $term_id, 'icon' );
	} else {
		update_term_meta( $term_id, 'icon', is_numeric( $value ) ? (int) $value : esc_url_raw( $value ) );
	}
}
add_action( 'created_term', 'mygun_product_cat_save_icon', 10, 3 );
add_action( 'edited_term', 'mygun_product_cat_save_icon', 10, 3 );

/**
 * The term screens need the media picker that the options screen uses.
 *
 * @param string $hook
 */
function mygun_term_admin_assets( $hook ) {
	if ( ! in_array( $hook, array( 'edit-tags.php', 'term.php' ), true ) ) {
		return;
	}
	$taxonomy = isset( $_GET['taxonomy'] ) ? sanitize_key( wp_unslash( $_GET['taxonomy'] ) ) : '';
	if ( 'product_cat' !== $taxonomy ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'mygun-options-admin', get_template_directory_uri() . '/inc/mygun-options-admin.css', array(), _S_VERSION );
	wp_enqueue_script( 'mygun-options-admin', get_template_directory_uri() . '/inc/mygun-options-admin.js', array( 'jquery' ), _S_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'mygun_term_admin_assets' );
