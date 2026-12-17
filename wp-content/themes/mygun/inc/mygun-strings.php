<?php
/**
 * MyGun UI strings — database-backed, editable in every language from the admin.
 *
 * Storage: option `mygun_strings` = array( key => array( 'ka' => '', 'en' => '', 'ru' => '' ) ).
 * The seed catalogue in mygun-strings-registry.php populates that option on first
 * run and backfills keys added by a later theme update; after that the database is
 * the source of truth and MyGun Content → UI Strings is where the site is edited.
 *
 * @package mygun
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/mygun-strings-registry.php';

/** Option holding every stored string. */
const MYGUN_STRINGS_OPTION = 'mygun_strings';

/** Bumped whenever the seed catalogue gains keys, so they get backfilled. */
const MYGUN_STRINGS_SEED_VERSION = '7';

/* ------------------------------------------------------------------ *
 * Reading
 * ------------------------------------------------------------------ */

/**
 * Every string, database values layered over the seed catalogue.
 *
 * @return array<string,array<string,string>> key => array( ka, en, ru )
 */
function mygun_strings_all() {
	global $mygun_strings_cache;
	if ( is_array( $mygun_strings_cache ) ) {
		return $mygun_strings_cache;
	}

	$stored = get_option( MYGUN_STRINGS_OPTION, array() );
	if ( ! is_array( $stored ) ) {
		$stored = array();
	}

	$cache = array();
	foreach ( mygun_strings_registry() as $key => $seed ) {
		$cache[ $key ] = array(
			'ka' => isset( $seed['ka'] ) ? $seed['ka'] : '',
			'en' => isset( $seed['en'] ) ? $seed['en'] : '',
			'ru' => isset( $seed['ru'] ) ? $seed['ru'] : '',
		);
	}
	foreach ( $stored as $key => $langs ) {
		if ( ! is_array( $langs ) ) {
			continue;
		}
		foreach ( array( 'ka', 'en', 'ru' ) as $l ) {
			if ( isset( $langs[ $l ] ) && '' !== trim( (string) $langs[ $l ] ) ) {
				$cache[ $key ][ $l ] = (string) $langs[ $l ];
			}
		}
	}

	$mygun_strings_cache = $cache;
	return $mygun_strings_cache;
}

/**
 * Drop the per-request cache so the next read picks up a just-saved value.
 */
function mygun_strings_flush_cache() {
	global $mygun_strings_cache;
	$mygun_strings_cache = null;
}

/**
 * A localized UI string.
 *
 * @param string               $key  Registry key, e.g. 'common.read_more'.
 * @param array<string,string> $args Optional %placeholder% => value replacements.
 * @return string
 */
function mygun_s( $key, $args = array() ) {
	return mygun_s_lang( $key, mygun_current_lang(), $args );
}

/**
 * A UI string in an explicit language — for AJAX handlers, where the language
 * arrives with the request rather than from Polylang.
 *
 * @param string               $key  Registry key.
 * @param string               $lang ka|en|ru.
 * @param array<string,string> $args Optional %placeholder% => value replacements.
 * @return string
 */
function mygun_s_lang( $key, $lang, $args = array() ) {
	$all = mygun_strings_all();
	if ( ! isset( $all[ $key ] ) ) {
		return $key;
	}

	$row  = $all[ $key ];
	$lang = in_array( $lang, array( 'ka', 'en', 'ru' ), true ) ? $lang : 'ka';

	// ru falls back to en, en and ka to each other, so nothing renders empty.
	$order = 'ru' === $lang ? array( 'ru', 'en', 'ka' ) : array( $lang, 'ka', 'en', 'ru' );

	$value = '';
	foreach ( $order as $l ) {
		if ( isset( $row[ $l ] ) && '' !== trim( (string) $row[ $l ] ) ) {
			$value = (string) $row[ $l ];
			break;
		}
	}

	if ( ! empty( $args ) && is_array( $args ) ) {
		$value = strtr( $value, $args );
	}

	return $value;
}

/**
 * The strings the front-end JavaScript needs, in the current language.
 *
 * @return array<string,string>
 */
function mygun_strings_for_js() {
	$out = array();
	foreach ( mygun_strings_js_keys() as $key ) {
		$out[ $key ] = mygun_s( $key );
	}
	return $out;
}

/* ------------------------------------------------------------------ *
 * Seeding
 * ------------------------------------------------------------------ */

/**
 * Write the seed catalogue into the option so the admin screen opens fully
 * populated, and backfill keys added by a later theme update. Existing values
 * are never overwritten.
 */
function mygun_strings_maybe_seed() {
	$stored = get_option( MYGUN_STRINGS_OPTION, null );
	$seeded = get_option( 'mygun_strings_seed_version', '' );

	if ( is_array( $stored ) && (string) $seeded === MYGUN_STRINGS_SEED_VERSION ) {
		return;
	}

	if ( ! is_array( $stored ) ) {
		$stored = array();
	}

	foreach ( mygun_strings_registry() as $key => $seed ) {
		if ( ! isset( $stored[ $key ] ) || ! is_array( $stored[ $key ] ) ) {
			$stored[ $key ] = array();
		}
		foreach ( array( 'ka', 'en', 'ru' ) as $l ) {
			if ( ! isset( $stored[ $key ][ $l ] ) || '' === trim( (string) $stored[ $key ][ $l ] ) ) {
				$stored[ $key ][ $l ] = isset( $seed[ $l ] ) ? $seed[ $l ] : '';
			}
		}
	}

	update_option( MYGUN_STRINGS_OPTION, $stored );
	update_option( 'mygun_strings_seed_version', MYGUN_STRINGS_SEED_VERSION );
}
add_action( 'admin_init', 'mygun_strings_maybe_seed' );
add_action( 'after_switch_theme', 'mygun_strings_maybe_seed' );

/* ------------------------------------------------------------------ *
 * Admin screen — MyGun Content → UI Strings
 * ------------------------------------------------------------------ */

add_action( 'admin_menu', 'mygun_strings_admin_menu', 20 );
function mygun_strings_admin_menu() {
	add_submenu_page(
		'mygun-content',
		__( 'UI Strings', 'mygun' ),
		__( 'UI Strings', 'mygun' ),
		'manage_options',
		'mygun-strings',
		'mygun_strings_render_page'
	);
}

add_action( 'admin_enqueue_scripts', 'mygun_strings_admin_assets' );
function mygun_strings_admin_assets( $hook ) {
	if ( false === strpos( (string) $hook, 'mygun-strings' ) ) {
		return;
	}
	wp_enqueue_style( 'mygun-options-admin', get_template_directory_uri() . '/inc/mygun-options-admin.css', array(), _S_VERSION );
}

/**
 * Render (and save) the UI Strings screen.
 */
function mygun_strings_render_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$groups     = mygun_strings_groups();
	$registry   = mygun_strings_registry();
	$group_keys = array_keys( $groups );

	$active = isset( $_GET['group'] ) ? sanitize_key( wp_unslash( $_GET['group'] ) ) : $group_keys[0];
	if ( ! isset( $groups[ $active ] ) ) {
		$active = $group_keys[0];
	}

	$saved = false;
	if ( isset( $_POST['mygun_strings_save'] ) ) {
		check_admin_referer( 'mygun_strings_save', 'mygun_strings_nonce' );
		mygun_strings_save( $active );
		$saved = true;
	}

	$all   = mygun_strings_all();
	$langs = mygun_lang_list();

	// Only the strings belonging to the open group.
	$rows = array();
	foreach ( $registry as $key => $meta ) {
		if ( ( isset( $meta['group'] ) ? $meta['group'] : 'misc' ) === $active ) {
			$rows[ $key ] = $meta;
		}
	}
	?>
	<div class="wrap mygun-options-wrap">
		<h1><span class="dashicons dashicons-translation"></span> <?php esc_html_e( 'UI Strings', 'mygun' ); ?></h1>
		<p class="description">
			<?php esc_html_e( 'Every fixed label, button and message the site renders. Edit any language; leave one blank and it falls back automatically.', 'mygun' ); ?>
		</p>

		<?php if ( $saved ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Strings saved.', 'mygun' ); ?></p></div>
		<?php endif; ?>

		<div class="mygun-options-layout">
			<nav class="mygun-options-tabs">
				<?php
				foreach ( $groups as $g_key => $g_label ) :
					$count = 0;
					foreach ( $registry as $meta ) {
						if ( ( isset( $meta['group'] ) ? $meta['group'] : 'misc' ) === $g_key ) {
							$count++;
						}
					}
					if ( ! $count ) {
						continue;
					}
					?>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=mygun-strings&group=' . $g_key ) ); ?>"
					   class="<?php echo $g_key === $active ? 'active' : ''; ?>">
						<span class="dashicons dashicons-editor-textcolor"></span>
						<?php echo esc_html( $g_label ); ?> <em>(<?php echo (int) $count; ?>)</em>
					</a>
				<?php endforeach; ?>
			</nav>

			<form method="post" class="mygun-options-form">
				<?php wp_nonce_field( 'mygun_strings_save', 'mygun_strings_nonce' ); ?>

				<h2><?php echo esc_html( $groups[ $active ] ); ?></h2>

				<p class="mygun-strings-filter">
					<label for="mygun-strings-search" class="screen-reader-text"><?php esc_html_e( 'Filter strings', 'mygun' ); ?></label>
					<input type="search" id="mygun-strings-search" class="regular-text"
						placeholder="<?php esc_attr_e( 'Filter strings…', 'mygun' ); ?>" />
				</p>

				<div class="mygun-fields mygun-strings-list">
					<?php foreach ( $rows as $key => $meta ) : ?>
						<div class="mygun-field mygun-field-text mygun-string-row"
							data-search="<?php echo esc_attr( strtolower( $key . ' ' . implode( ' ', $all[ $key ] ) ) ); ?>">
							<label class="mygun-field-label">
								<?php echo esc_html( $meta['en'] ); ?>
								<code class="mygun-string-key"><?php echo esc_html( $key ); ?></code>
							</label>
							<div class="mygun-field-control">
								<div class="mygun-i18n">
									<?php foreach ( $langs as $slug => $native ) : ?>
										<?php
										$value    = isset( $all[ $key ][ $slug ] ) ? $all[ $key ][ $slug ] : '';
										$long     = ( mb_strlen( $value ) > 90 );
										$name     = 'mygun_string[' . esc_attr( $key ) . '][' . esc_attr( $slug ) . ']';
										?>
										<div class="mygun-i18n-row">
											<span class="mygun-lang-badge lang-<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( strtoupper( $slug ) ); ?></span>
											<?php if ( $long ) : ?>
												<textarea name="<?php echo $name; // phpcs:ignore WordPress.Security.EscapeOutput ?>" rows="2" class="large-text"><?php echo esc_textarea( $value ); ?></textarea>
											<?php else : ?>
												<input type="text" name="<?php echo $name; // phpcs:ignore WordPress.Security.EscapeOutput ?>" value="<?php echo esc_attr( $value ); ?>" class="large-text" />
											<?php endif; ?>
										</div>
									<?php endforeach; ?>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>

				<p class="submit">
					<button type="submit" name="mygun_strings_save" value="1" class="button button-primary button-large">
						<?php esc_html_e( 'Save changes', 'mygun' ); ?>
					</button>
				</p>
			</form>
		</div>
	</div>
	<script>
	(function () {
		var box = document.getElementById('mygun-strings-search');
		if (!box) { return; }
		var rows = Array.prototype.slice.call(document.querySelectorAll('.mygun-string-row'));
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
 * Persist the submitted strings for one group, merged into the full option.
 *
 * @param string $group Group slug currently being edited.
 */
function mygun_strings_save( $group ) {
	$stored = get_option( MYGUN_STRINGS_OPTION, array() );
	if ( ! is_array( $stored ) ) {
		$stored = array();
	}

	$submitted = isset( $_POST['mygun_string'] ) && is_array( $_POST['mygun_string'] )
		? wp_unslash( $_POST['mygun_string'] ) // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		: array();

	foreach ( mygun_strings_registry() as $key => $meta ) {
		if ( ( isset( $meta['group'] ) ? $meta['group'] : 'misc' ) !== $group ) {
			continue;
		}
		$row = isset( $submitted[ $key ] ) && is_array( $submitted[ $key ] ) ? $submitted[ $key ] : array();
		foreach ( array( 'ka', 'en', 'ru' ) as $l ) {
			$value = isset( $row[ $l ] ) ? (string) $row[ $l ] : '';
			// Some strings legitimately carry inline markup (e.g. "Categ<span>ories</span>").
			$stored[ $key ][ $l ] = wp_kses( $value, mygun_strings_allowed_html() );
		}
	}

	update_option( MYGUN_STRINGS_OPTION, $stored );
	mygun_strings_flush_cache();
}

/**
 * Inline markup permitted inside a UI string.
 *
 * @return array<string,array<string,bool>>
 */
function mygun_strings_allowed_html() {
	return array(
		'a'      => array( 'href' => true, 'title' => true, 'target' => true, 'rel' => true ),
		'span'   => array( 'class' => true ),
		'strong' => array(),
		'em'     => array(),
		'b'      => array(),
		'i'      => array( 'class' => true ),
		'br'     => array(),
	);
}
