<?php
/**
 * mygun functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package mygun
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Version string for a theme asset, taken from the file's modification time.
 *
 * Static theme files are served with a 30-day browser cache, so a fixed
 * version (or none) keeps returning visitors on stale CSS/JS after an update.
 *
 * @param string $path Path relative to the theme root, e.g. 'assets/js/main.js'.
 * @return string
 */
function mygun_asset_ver( $path ) {
	$file = get_template_directory() . '/' . ltrim( $path, '/' );
	return file_exists( $file ) ? (string) filemtime( $file ) : _S_VERSION;
}

/**
 * Cache-busted URL of a theme asset.
 *
 * @param string $path Path relative to the theme root.
 * @return string
 */
function mygun_asset_uri( $path ) {
	$path = ltrim( $path, '/' );
	return get_template_directory_uri() . '/' . $path . '?ver=' . mygun_asset_ver( $path );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function mygun_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on mygun, use a find and replace
		* to change 'mygun' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'mygun', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'mygun' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'mygun_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'mygun_setup' );

/**
 * Declare WooCommerce support so product pages use the theme templates
 * instead of WooCommerce injecting its own product markup into the content.
 */
function mygun_woocommerce_support() {
	add_theme_support( 'woocommerce' );
}
add_action( 'after_setup_theme', 'mygun_woocommerce_support' );

/**
 * If the WooCommerce shop page uses one of the theme's page templates
 * (templates/tpl-shop.php), keep that template rather than WooCommerce's
 * product archive.
 *
 * @param string $template Template path chosen so far.
 * @return string
 */
function mygun_keep_page_template( $template ) {
	if ( is_page() ) {
		$slug = get_page_template_slug( get_queried_object_id() );
		if ( $slug ) {
			$own = locate_template( $slug );
			if ( $own ) {
				return $own;
			}
		}
	}
	return $template;
}
add_filter( 'template_include', 'mygun_keep_page_template', 20 );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function mygun_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'mygun_content_width', 640 );
}
add_action( 'after_setup_theme', 'mygun_content_width', 0 );

/**
 * Permalink for the page using the Shop template (templates/tpl-shop.php).
 * Respects Polylang translation for the current language when available.
 *
 * @return string
 */
function mygun_get_shop_page_url() {
	$pages = get_pages(
		array(
			'meta_key'   => '_wp_page_template',
			'meta_value' => 'templates/tpl-shop.php',
			'number'     => 1,
		)
	);
	if ( empty( $pages ) ) {
		return home_url( '/shop/' );
	}
	$page_id = (int) $pages[0]->ID;
	if ( function_exists( 'pll_get_post' ) && function_exists( 'pll_current_language' ) ) {
		$translated = pll_get_post( $page_id, pll_current_language() );
		if ( $translated ) {
			$page_id = (int) $translated;
		}
	}
	$permalink = get_permalink( $page_id );
	return $permalink ? $permalink : home_url( '/shop/' );
}

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function mygun_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'mygun' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'mygun' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'mygun_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function mygun_scripts() {
	// Styles and scripts are bundled; see inc/mygun-performance.php.
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'mygun_scripts' );

/**
 * Custom fallback for desktop menu when no WP menu is assigned.
 */
function mygun_fallback_menu() {
	echo '<ul class="mamnu">';
	wp_list_pages( array(
		'title_li' => '',
		'depth'    => 2,
	));
	echo '</ul>';
}

/**
 * Get current Polylang language slug.
 */
function mygun_get_lang() {
	return function_exists( 'pll_current_language' ) ? pll_current_language() : 'ka';
}

/**
 * Output localized data for front-end scripts (loaded directly in footer.php).
 */
function mygun_auth_inline_data() {
	?>
	<script>
		var mygun_auth = <?php echo wp_json_encode( array(
			'ajax_url' => admin_url( 'admin-ajax.php' ),
			'lang'     => mygun_get_lang(),
			'i18n'     => function_exists( 'mygun_strings_for_js' ) ? mygun_strings_for_js() : array(),
		)); ?>;
	</script>
	<?php
}
add_action( 'wp_footer', 'mygun_auth_inline_data', 5 );

/**
 * AJAX Login Handler
 */
function mygun_ajax_login() {
	$lang = isset( $_POST['lang'] ) ? sanitize_text_field( $_POST['lang'] ) : 'ka';

	// Verify nonce
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'mygun_login_nonce' ) ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.security_check_failed', $lang ) ) );
	}

	$username = sanitize_text_field( $_POST['username'] );
	$password = $_POST['password'];
	$remember = isset( $_POST['remember'] ) && $_POST['remember'] == 1;

	if ( empty( $username ) || empty( $password ) ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.please_fill_in_all_fields', $lang ) ) );
	}

	$creds = array(
		'user_login'    => $username,
		'user_password' => $password,
		'remember'      => $remember,
	);

	$user = wp_signon( $creds, false );

	if ( is_wp_error( $user ) ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.invalid_username_or_password', $lang ) ) );
	}

	wp_send_json_success( array( 'message' => mygun_s_lang( 'messages.successfully_logged_in', $lang ) ) );
}
add_action( 'wp_ajax_nopriv_mygun_login', 'mygun_ajax_login' );
add_action( 'wp_ajax_mygun_login', 'mygun_ajax_login' );

/**
 * AJAX Register Handler
 */
function mygun_ajax_register() {
	$lang = isset( $_POST['lang'] ) ? sanitize_text_field( $_POST['lang'] ) : 'ka';

	// Verify nonce
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'mygun_register_nonce' ) ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.security_check_failed', $lang ) ) );
	}

	$username = sanitize_user( $_POST['username'] );
	$email    = sanitize_email( $_POST['email'] );
	$password = $_POST['password'];

	// Validate
	if ( empty( $username ) || empty( $email ) || empty( $password ) ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.please_fill_in_all_fields', $lang ) ) );
	}

	if ( strlen( $username ) < 3 ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.username_must_be_at_least_3_characters', $lang ) ) );
	}

	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.please_enter_a_valid_email_address', $lang ) ) );
	}

	if ( strlen( $password ) < 6 ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.password_must_be_at_least_6_characters', $lang ) ) );
	}

	if ( username_exists( $username ) ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.this_username_is_already_taken', $lang ) ) );
	}

	if ( email_exists( $email ) ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.this_email_is_already_registered', $lang ) ) );
	}

	$user_id = wp_create_user( $username, $password, $email );

	if ( is_wp_error( $user_id ) ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.registration_failed_please_try_again_later', $lang ) ) );
	}

	// Auto-login after registration
	wp_set_current_user( $user_id );
	wp_set_auth_cookie( $user_id );

	wp_send_json_success( array( 'message' => mygun_s_lang( 'messages.registration_completed_successfully', $lang ) ) );
}
add_action( 'wp_ajax_nopriv_mygun_register', 'mygun_ajax_register' );
add_action( 'wp_ajax_mygun_register', 'mygun_ajax_register' );

/**
 * Register Product Custom Post Type and Taxonomy.
 *
 * When WooCommerce is active it already registers the `product` post type and
 * `product_cat` taxonomy. Re-registering here overwrites WooCommerce's args
 * (capabilities, supports, admin UI) and can break the Products admin screen.
 */
function mygun_register_product_cpt() {
	if ( class_exists( 'WooCommerce' ) ) {
		return;
	}

	register_post_type( 'product', array(
		'labels' => array(
			'name'               => 'Products',
			'singular_name'      => 'Product',
			'add_new'            => 'Add New',
			'add_new_item'       => 'Add New Product',
			'edit_item'          => 'Edit Product',
			'view_item'          => 'View Product',
			'all_items'          => 'All Products',
			'search_items'       => 'Search Products',
			'not_found'          => 'No products found',
			'not_found_in_trash' => 'No products found in Trash',
		),
		'public'       => true,
		'has_archive'  => true,
		'rewrite'      => array( 'slug' => 'products' ),
		'supports'     => array( 'title', 'editor', 'thumbnail', 'author' ),
		'menu_icon'    => 'dashicons-cart',
		'show_in_rest' => true,
	));

	register_taxonomy( 'product_cat', 'product', array(
		'labels' => array(
			'name'          => 'Product Categories',
			'singular_name' => 'Product Category',
			'search_items'  => 'Search Categories',
			'all_items'     => 'All Categories',
			'parent_item'   => 'Parent Category',
			'edit_item'     => 'Edit Category',
			'add_new_item'  => 'Add New Category',
		),
		'hierarchical' => true,
		'public'       => true,
		'rewrite'      => array( 'slug' => 'product-category' ),
		'show_in_rest' => true,
	));
}
add_action( 'init', 'mygun_register_product_cpt' );

/**
 * Count published products in a product_cat term (matches shop query; includes child categories).
 *
 * @param int  $term_id Term ID.
 * @param bool $include_children Whether to count posts in child terms.
 * @return int
 */
function mygun_count_products_in_product_cat( $term_id, $include_children = true ) {
	static $cache = array();
	$term_id = (int) $term_id;
	if ( $term_id <= 0 ) {
		return 0;
	}
	$key = $term_id . ':' . ( $include_children ? '1' : '0' );
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}
	$q = new WP_Query(
		array(
			'post_type'              => 'product',
			'post_status'            => 'publish',
			'posts_per_page'         => 1,
			'fields'                 => 'ids',
			'no_found_rows'          => false,
			'update_post_term_cache' => false,
			'update_post_meta_cache' => false,
			'tax_query'              => array(
				array(
					'taxonomy'         => 'product_cat',
					'field'            => 'term_id',
					'terms'            => $term_id,
					'include_children' => $include_children,
				),
			),
		)
	);
	$cache[ $key ] = (int) $q->found_posts;
	wp_reset_postdata();
	return $cache[ $key ];
}

/**
 * News runs on the core `post` type and the core `category` taxonomy.
 * The old `news` CPT (and its `news_cat` taxonomy) is gone: its rewrite slug
 * stole /news/ from the News page template and gave the generic archive.php
 * fallback instead of the designed listing.
 */

/**
 * Register Video Gallery Custom Post Type.
 * Fields: title, featured image, youtube url (meta box).
 */
function mygun_register_video_cpt() {
	register_post_type( 'video_gallery', array(
		'labels' => array(
			'name'               => 'Video Gallery',
			'singular_name'      => 'Video',
			'add_new'            => 'Add New',
			'add_new_item'       => 'Add New Video',
			'edit_item'          => 'Edit Video',
			'view_item'          => 'View Video',
			'all_items'          => 'All Videos',
			'search_items'       => 'Search Videos',
			'not_found'          => 'No videos found',
			'not_found_in_trash' => 'No videos found in Trash',
		),
		'public'       => true,
		'has_archive'  => true,
		'rewrite'      => array( 'slug' => 'videos' ),
		'supports'     => array( 'title', 'thumbnail' ),
		'menu_icon'    => 'dashicons-video-alt3',
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'mygun_register_video_cpt' );

/**
 * Video Gallery meta box: YouTube URL field.
 */
function mygun_add_video_meta_box() {
	add_meta_box(
		'mygun_video_youtube_url',
		'YouTube URL',
		'mygun_render_video_meta_box',
		'video_gallery',
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes', 'mygun_add_video_meta_box' );

/**
 * Render YouTube URL field for video post type.
 */
function mygun_render_video_meta_box( $post ) {
	wp_nonce_field( 'mygun_save_video_youtube_url', 'mygun_video_youtube_nonce' );
	$youtube_url = get_post_meta( $post->ID, '_youtube_url', true );
	?>
	<p>
		<label for="mygun_youtube_url"><strong><?php echo esc_html__( 'YouTube URL', 'mygun' ); ?></strong></label>
	</p>
	<input
		type="url"
		id="mygun_youtube_url"
		name="mygun_youtube_url"
		value="<?php echo esc_attr( $youtube_url ); ?>"
		placeholder="https://www.youtube.com/watch?v=..."
		style="width:100%;"
	/>
	<?php
}

/**
 * Save YouTube URL for video post type.
 */
function mygun_save_video_meta_box( $post_id ) {
	if ( ! isset( $_POST['mygun_video_youtube_nonce'] ) || ! wp_verify_nonce( $_POST['mygun_video_youtube_nonce'], 'mygun_save_video_youtube_url' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( isset( $_POST['post_type'] ) && 'video_gallery' !== $_POST['post_type'] ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$youtube_url = isset( $_POST['mygun_youtube_url'] ) ? esc_url_raw( wp_unslash( $_POST['mygun_youtube_url'] ) ) : '';

	if ( '' !== $youtube_url ) {
		update_post_meta( $post_id, '_youtube_url', $youtube_url );
	} else {
		delete_post_meta( $post_id, '_youtube_url' );
	}
}
add_action( 'save_post', 'mygun_save_video_meta_box' );

add_image_size( 'news-thumb', 600, 400, true );
add_image_size( 'news-single', 1200, 500, true );

/**
 * Add product image sizes.
 */
add_image_size( 'product-thumb', 600, 600, true );
add_image_size( 'product-gallery', 800, 800, true );

/**
 * URL of the first page that uses a given page template.
 *
 * @param string $template Template path, e.g. 'templates/tpl-profile.php'.
 * @return string Empty string when no page uses it.
 */
function mygun_page_url_by_template( $template ) {
	$ids = get_posts( array(
		'post_type'        => 'page',
		'post_status'      => 'publish',
		'posts_per_page'   => 1,
		'fields'           => 'ids',
		'meta_key'         => '_wp_page_template',
		'meta_value'       => $template,
		'lang'             => '', // all languages; the right translation is picked below
		'suppress_filters' => false,
	) );
	if ( empty( $ids ) ) {
		return '';
	}
	$id = (int) $ids[0];

	// Polylang: use the translation in the current language.
	if ( function_exists( 'pll_get_post' ) && function_exists( 'pll_current_language' ) && pll_current_language() ) {
		$tr = pll_get_post( $id, pll_current_language() );
		if ( $tr ) {
			$id = (int) $tr;
		}
	}
	return get_permalink( $id );
}

/**
 * Whether a user may edit / hide / delete a product from the front end.
 *
 * Regular members have no WordPress edit rights, so ownership is checked on
 * the post author. Admins can manage any product.
 *
 * @param int      $post_id Product ID.
 * @param int|null $user_id Defaults to the current user.
 * @return bool
 */
function mygun_user_can_manage_product( $post_id, $user_id = null ) {
	$user_id = $user_id ? (int) $user_id : get_current_user_id();
	$post    = get_post( (int) $post_id );

	if ( ! $user_id || ! $post || 'product' !== $post->post_type || 'trash' === $post->post_status ) {
		return false;
	}

	return (int) $post->post_author === $user_id || user_can( $user_id, 'manage_options' );
}

/**
 * Whether $_FILES[ $field ] is an uploaded image of at most 5 MB.
 *
 * @param string $field $_FILES key.
 * @return bool
 */
function mygun_product_image_is_valid( $field ) {
	if ( empty( $_FILES[ $field ] ) || UPLOAD_ERR_OK !== $_FILES[ $field ]['error'] ) {
		return false;
	}
	if ( $_FILES[ $field ]['size'] > 5 * MB_IN_BYTES ) {
		return false;
	}
	$check = wp_check_filetype_and_ext( $_FILES[ $field ]['tmp_name'], $_FILES[ $field ]['name'] );
	return ! empty( $check['type'] ) && 0 === strpos( $check['type'], 'image/' );
}

/**
 * Upload one file from $_FILES and attach it to a product.
 *
 * @param string $field   $_FILES key.
 * @param int    $post_id Product ID.
 * @return int Attachment ID, or 0 on failure.
 */
function mygun_product_upload_image( $field, $post_id ) {
	if ( ! mygun_product_image_is_valid( $field ) ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';

	$id = media_handle_upload( $field, $post_id );
	if ( is_wp_error( $id ) ) {
		return 0;
	}
	// Alt text = product name, so search engines and screen readers know what the photo shows.
	update_post_meta( $id, '_wp_attachment_image_alt', sanitize_text_field( get_post_field( 'post_title', $post_id ) ) );
	return (int) $id;
}

/**
 * Delete an image only if it was uploaded for this product.
 *
 * @param int $attachment_id Attachment ID.
 * @param int $post_id       Product ID.
 */
function mygun_product_delete_own_image( $attachment_id, $post_id ) {
	$att = get_post( (int) $attachment_id );
	if ( $att && 'attachment' === $att->post_type && (int) $att->post_parent === (int) $post_id ) {
		wp_delete_attachment( $att->ID, true );
	}
}

/**
 * Set a single-term taxonomy from a posted slug, or clear it when empty.
 *
 * @param int    $post_id  Product ID.
 * @param string $field    $_POST key.
 * @param string $taxonomy Taxonomy name.
 * @return WP_Term|null The assigned term.
 */
function mygun_product_set_term_from_post( $post_id, $field, $taxonomy ) {
	if ( ! taxonomy_exists( $taxonomy ) ) {
		return null;
	}

	$slug = isset( $_POST[ $field ] ) ? sanitize_title( wp_unslash( $_POST[ $field ] ) ) : '';
	$term = $slug ? get_term_by( 'slug', $slug, $taxonomy ) : false;

	if ( $term && ! is_wp_error( $term ) ) {
		wp_set_object_terms( $post_id, array( (int) $term->term_id ), $taxonomy, false );
		return $term;
	}

	wp_set_object_terms( $post_id, array(), $taxonomy, false );
	return null;
}

/**
 * AJAX: create a product, or update one the user owns (when product_id is sent).
 */
function mygun_ajax_add_product() {
	$lang = isset( $_POST['lang'] ) ? sanitize_text_field( $_POST['lang'] ) : 'ka';

	if ( ! is_user_logged_in() ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.you_must_be_logged_in', $lang ) ) );
	}

	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'mygun_add_product_nonce' ) ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.security_check_failed', $lang ) ) );
	}

	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	$is_edit    = $product_id > 0;

	if ( $is_edit && ! mygun_user_can_manage_product( $product_id ) ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.product_not_found_or_no_permission', $lang ) ) );
	}

	$title       = sanitize_text_field( wp_unslash( $_POST['product_title'] ?? '' ) );
	$description = wp_kses_post( wp_unslash( $_POST['product_description'] ?? '' ) );
	$price       = sanitize_text_field( wp_unslash( $_POST['product_price'] ?? '' ) );
	$category    = isset( $_POST['product_category'] ) ? intval( $_POST['product_category'] ) : 0;
	$phone       = sanitize_text_field( wp_unslash( $_POST['product_phone'] ?? '' ) );
	$condition   = sanitize_text_field( wp_unslash( $_POST['product_condition'] ?? 'new' ) );
	$condition   = in_array( $condition, array( 'new', 'used' ), true ) ? $condition : 'new';

	// Validate
	if ( empty( $title ) ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.please_enter_a_product_name', $lang ) ) );
	}
	if ( '' === $price || ! is_numeric( $price ) || floatval( $price ) < 0 ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.please_enter_a_valid_price', $lang ) ) );
	}
	if ( '' === trim( $phone ) ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.please_enter_a_phone_number', $lang ) ) );
	}
	if ( empty( $description ) ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.please_enter_a_description', $lang ) ) );
	}

	$has_new_main = ! empty( $_FILES['product_image'] ) && UPLOAD_ERR_NO_FILE !== $_FILES['product_image']['error'];
	if ( $has_new_main && ! mygun_product_image_is_valid( 'product_image' ) ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'js.image_must_be_less_than_5mb', $lang ) ) );
	}
	if ( ! $has_new_main && ( ! $is_edit || ! has_post_thumbnail( $product_id ) ) ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'js.please_upload_a_main_image', $lang ) ) );
	}

	if ( $is_edit ) {
		$post_id = wp_update_post( array(
			'ID'           => $product_id,
			'post_title'   => $title,
			'post_content' => $description,
		), true );
	} else {
		$post_id = wp_insert_post( array(
			'post_title'   => $title,
			'post_content' => $description,
			'post_status'  => 'publish',
			'post_type'    => 'product',
			'post_author'  => get_current_user_id(),
		), true );
	}

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.failed_to_add_product_please_try_again', $lang ) ) );
	}

	// Meta fields
	update_post_meta( $post_id, '_product_price', floatval( $price ) );
	update_post_meta( $post_id, '_product_phone', $phone );
	update_post_meta( $post_id, '_product_condition', $condition );

	// Category
	$cat_term = $category > 0 ? get_term( $category, 'product_cat' ) : null;
	if ( $cat_term && ! is_wp_error( $cat_term ) ) {
		wp_set_object_terms( $post_id, array( (int) $cat_term->term_id ), 'product_cat' );
	} elseif ( $is_edit ) {
		wp_set_object_terms( $post_id, array(), 'product_cat' );
	}

	// Spec taxonomies
	$loc_term       = mygun_product_set_term_from_post( $post_id, 'mygun_location', 'mygun_location' );
	$location_label = '';
	if ( $loc_term ) {
		$location_label = function_exists( 'mygun_product_spec_term_label' ) ? mygun_product_spec_term_label( $loc_term, 'en' === $lang ? 'en' : 'ka' ) : $loc_term->name;
	}
	update_post_meta( $post_id, '_product_location', $location_label );

	mygun_product_set_term_from_post( $post_id, 'mygun_caliber', 'mygun_caliber' );
	mygun_product_set_term_from_post( $post_id, 'mygun_firearm_type', 'mygun_firearm_type' );
	mygun_product_set_term_from_post( $post_id, 'mygun_body', 'mygun_body' );

	$stock_inc = isset( $_POST['mygun_stock_included'] ) ? sanitize_text_field( wp_unslash( $_POST['mygun_stock_included'] ) ) : '';
	if ( in_array( $stock_inc, array( '', 'yes', 'no' ), true ) ) {
		update_post_meta( $post_id, '_mygun_stock_included', $stock_inc );
	}

	$len_mm = isset( $_POST['mygun_length_mm'] ) ? sanitize_text_field( wp_unslash( $_POST['mygun_length_mm'] ) ) : '';
	$len_mm = '' === $len_mm ? '' : max( 0, (int) $len_mm );
	update_post_meta( $post_id, '_mygun_length_mm', $len_mm );

	$w_g = isset( $_POST['mygun_weight_g'] ) ? sanitize_text_field( wp_unslash( $_POST['mygun_weight_g'] ) ) : '';
	$w_g = '' === $w_g ? '' : max( 0, (int) $w_g );
	update_post_meta( $post_id, '_mygun_weight_g', $w_g );

	$mfc = isset( $_POST['mygun_manufacturer_country'] ) ? strtolower( sanitize_text_field( wp_unslash( $_POST['mygun_manufacturer_country'] ) ) ) : '';
	if ( '' !== $mfc && function_exists( 'mygun_manufacturer_country_is_valid_slug' ) && mygun_manufacturer_country_is_valid_slug( $mfc ) ) {
		update_post_meta( $post_id, '_mygun_manufacturer_country', $mfc );
	} elseif ( '' === $mfc ) {
		delete_post_meta( $post_id, '_mygun_manufacturer_country' );
	}

	// Main image: a new upload replaces the old one.
	if ( $has_new_main ) {
		$old_thumb = (int) get_post_thumbnail_id( $post_id );
		$new_thumb = mygun_product_upload_image( 'product_image', $post_id );
		if ( $new_thumb ) {
			set_post_thumbnail( $post_id, $new_thumb );
			if ( $old_thumb && $old_thumb !== $new_thumb ) {
				mygun_product_delete_own_image( $old_thumb, $post_id );
			}
		} elseif ( ! $old_thumb ) {
			wp_send_json_error( array( 'message' => mygun_s_lang( 'js.please_upload_a_main_image', $lang ) ) );
		}
	}

	// Gallery: keep the existing images the user did not remove, then add new uploads (max 5).
	$max_gallery = 5;
	$old_gallery = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $post_id, '_product_gallery', true ) ) ) );
	$gallery_ids = array();

	if ( $is_edit ) {
		$keep        = isset( $_POST['keep_gallery'] ) ? array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_POST['keep_gallery'] ) ) ) ) : array();
		$gallery_ids = array_values( array_intersect( $old_gallery, $keep ) );
		foreach ( array_diff( $old_gallery, $gallery_ids ) as $removed_id ) {
			mygun_product_delete_own_image( $removed_id, $post_id );
		}
	}

	if ( ! empty( $_FILES['product_gallery'] ) && is_array( $_FILES['product_gallery']['name'] ) ) {
		$files = $_FILES['product_gallery'];
		$count = count( $files['name'] );
		for ( $i = 0; $i < $count && count( $gallery_ids ) < $max_gallery; $i++ ) {
			if ( UPLOAD_ERR_OK !== $files['error'][ $i ] ) {
				continue;
			}
			$_FILES['product_gallery_single'] = array(
				'name'     => $files['name'][ $i ],
				'type'     => $files['type'][ $i ],
				'tmp_name' => $files['tmp_name'][ $i ],
				'error'    => $files['error'][ $i ],
				'size'     => $files['size'][ $i ],
			);
			$gal_id = mygun_product_upload_image( 'product_gallery_single', $post_id );
			if ( $gal_id ) {
				$gallery_ids[] = $gal_id;
			}
		}
	}

	if ( ! empty( $gallery_ids ) ) {
		update_post_meta( $post_id, '_product_gallery', implode( ',', $gallery_ids ) );
	} else {
		delete_post_meta( $post_id, '_product_gallery' );
	}

	if ( function_exists( 'wc_format_decimal' ) ) {
		mygun_product_sync_to_wc( $post_id );
	}

	$listings_url = mygun_page_url_by_template( 'templates/tpl-my-products.php' );

	wp_send_json_success( array(
		'message'  => $is_edit
			? mygun_s_lang( 'messages.product_updated_successfully', $lang )
			: mygun_s_lang( 'messages.product_added_successfully_it_will_be_visibl', $lang ),
		'redirect' => $listings_url,
	) );
}
add_action( 'wp_ajax_mygun_add_product', 'mygun_ajax_add_product' );

/*
 * Price & gallery sync between the theme and the WooCommerce admin.
 *
 * The front end reads `_product_price` / `_product_gallery`, while the
 * WooCommerce edit screen edits `_regular_price` / `_price` / `_product_image_gallery`.
 * Keep both sets equal so editing in either place shows on the site.
 */

/**
 * Copy theme price/gallery into the WooCommerce fields.
 *
 * @param int $post_id Product ID.
 */
function mygun_product_sync_to_wc( $post_id ) {
	$price = get_post_meta( $post_id, '_product_price', true );
	if ( '' !== $price && null !== $price ) {
		update_post_meta( $post_id, '_regular_price', wc_format_decimal( $price ) );
		update_post_meta( $post_id, '_price', wc_format_decimal( $price ) );
	}
	update_post_meta( $post_id, '_product_image_gallery', (string) get_post_meta( $post_id, '_product_gallery', true ) );
}

/**
 * Opening a product in the admin: fill empty WooCommerce fields from the theme fields.
 *
 * @param WP_Post $post Product being edited.
 */
function mygun_product_prefill_wc_fields( $post ) {
	if ( ! function_exists( 'wc_format_decimal' ) ) {
		return;
	}
	$id = $post->ID;
	if ( '' === (string) get_post_meta( $id, '_regular_price', true ) && '' !== (string) get_post_meta( $id, '_product_price', true ) ) {
		update_post_meta( $id, '_regular_price', wc_format_decimal( get_post_meta( $id, '_product_price', true ) ) );
		update_post_meta( $id, '_price', wc_format_decimal( get_post_meta( $id, '_product_price', true ) ) );
	}
	if ( '' === (string) get_post_meta( $id, '_product_image_gallery', true ) && '' !== (string) get_post_meta( $id, '_product_gallery', true ) ) {
		update_post_meta( $id, '_product_image_gallery', get_post_meta( $id, '_product_gallery', true ) );
	}
}
add_action( 'add_meta_boxes_product', 'mygun_product_prefill_wc_fields' );

/**
 * Saving in the admin (after WooCommerce saved its fields): copy them back to the theme fields.
 *
 * @param int $post_id Product ID.
 */
function mygun_product_sync_from_wc( $post_id ) {
	$price = get_post_meta( $post_id, '_price', true );
	if ( '' !== (string) $price ) {
		update_post_meta( $post_id, '_product_price', floatval( $price ) );
	}
	if ( isset( $_POST['product_image_gallery'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- WooCommerce verified the save.
		$ids = array_filter( array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_POST['product_image_gallery'] ) ) ) ) );
		if ( $ids ) {
			update_post_meta( $post_id, '_product_gallery', implode( ',', $ids ) );
		} else {
			delete_post_meta( $post_id, '_product_gallery' );
		}
	}
}
add_action( 'woocommerce_process_product_meta', 'mygun_product_sync_from_wc', 20 );

/**
 * AJAX: hide, show or delete one of the current user's products.
 *
 * Hiding moves a published product to draft and marks it, so "show" can only
 * re-publish products the user hid themselves (not ones an admin unpublished).
 */
function mygun_ajax_product_action() {
	$lang = isset( $_POST['lang'] ) ? sanitize_text_field( $_POST['lang'] ) : 'ka';

	if ( ! is_user_logged_in() ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.you_must_be_logged_in', $lang ) ) );
	}

	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'mygun_my_products_nonce' ) ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.security_check_failed', $lang ) ) );
	}

	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	$task       = isset( $_POST['task'] ) ? sanitize_key( $_POST['task'] ) : '';

	if ( ! mygun_user_can_manage_product( $product_id ) ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.product_not_found_or_no_permission', $lang ) ) );
	}

	$status = get_post_status( $product_id );

	switch ( $task ) {
		case 'delete':
			if ( ! wp_trash_post( $product_id ) ) {
				break;
			}
			wp_send_json_success( array( 'message' => mygun_s_lang( 'messages.product_deleted', $lang ) ) );

		case 'hide':
			if ( 'publish' !== $status ) {
				break;
			}
			update_post_meta( $product_id, '_mygun_user_hidden', 1 );
			wp_update_post( array( 'ID' => $product_id, 'post_status' => 'draft' ) );
			wp_send_json_success( array(
				'message' => mygun_s_lang( 'messages.product_hidden', $lang ),
				'status'  => 'hidden',
			) );

		case 'show':
			if ( 'draft' !== $status || ! get_post_meta( $product_id, '_mygun_user_hidden', true ) ) {
				break;
			}
			delete_post_meta( $product_id, '_mygun_user_hidden' );
			wp_update_post( array( 'ID' => $product_id, 'post_status' => 'publish' ) );
			wp_send_json_success( array(
				'message' => mygun_s_lang( 'messages.product_visible', $lang ),
				'status'  => 'publish',
				'url'     => get_permalink( $product_id ),
			) );
	}

	wp_send_json_error( array( 'message' => mygun_s_lang( 'js.something_went_wrong_please_try_again_later', $lang ) ) );
}
add_action( 'wp_ajax_mygun_product_action', 'mygun_ajax_product_action' );

/**
 * AJAX Update Profile Handler.
 */
function mygun_ajax_update_profile() {
	$lang = isset( $_POST['lang'] ) ? sanitize_text_field( $_POST['lang'] ) : 'ka';

	if ( ! is_user_logged_in() ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.you_must_be_logged_in', $lang ) ) );
	}

	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'mygun_update_profile_nonce' ) ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.security_check_failed', $lang ) ) );
	}

	$user_id      = get_current_user_id();
	$display_name = sanitize_text_field( $_POST['display_name'] );
	$phone        = sanitize_text_field( $_POST['phone'] ?? '' );
	$bio          = sanitize_textarea_field( $_POST['bio'] ?? '' );

	if ( empty( $display_name ) ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.please_enter_a_display_name', $lang ) ) );
	}

	$result = wp_update_user( array(
		'ID'           => $user_id,
		'display_name' => $display_name,
		'description'  => $bio,
	));

	if ( is_wp_error( $result ) ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.failed_to_update_profile', $lang ) ) );
	}

	update_user_meta( $user_id, '_user_phone', $phone );

	wp_send_json_success( array( 'message' => mygun_s_lang( 'messages.profile_updated_successfully', $lang ) ) );
}
add_action( 'wp_ajax_mygun_update_profile', 'mygun_ajax_update_profile' );

/**
 * AJAX Change Password Handler.
 */
function mygun_ajax_change_password() {
	$lang = isset( $_POST['lang'] ) ? sanitize_text_field( $_POST['lang'] ) : 'ka';

	if ( ! is_user_logged_in() ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.you_must_be_logged_in', $lang ) ) );
	}

	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'mygun_change_password_nonce' ) ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.security_check_failed', $lang ) ) );
	}

	$user         = wp_get_current_user();
	$current_pass = $_POST['current_password'];
	$new_pass     = $_POST['new_password'];

	if ( empty( $current_pass ) || empty( $new_pass ) ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.please_fill_in_all_fields', $lang ) ) );
	}

	if ( ! wp_check_password( $current_pass, $user->user_pass, $user->ID ) ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.current_password_is_incorrect', $lang ) ) );
	}

	if ( strlen( $new_pass ) < 6 ) {
		wp_send_json_error( array( 'message' => mygun_s_lang( 'messages.new_password_must_be_at_least_6_characters', $lang ) ) );
	}

	wp_set_password( $new_pass, $user->ID );

	// Re-authenticate to keep user logged in
	wp_set_current_user( $user->ID );
	wp_set_auth_cookie( $user->ID );

	wp_send_json_success( array( 'message' => mygun_s_lang( 'messages.password_changed_successfully', $lang ) ) );
}
add_action( 'wp_ajax_mygun_change_password', 'mygun_ajax_change_password' );

/**
 * AJAX Contact Form Handler.
 */
function mygun_ajax_contact_form() {
	$lang = isset( $_POST['lang'] ) ? sanitize_text_field( $_POST['lang'] ) : mygun_get_lang();

	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'mygun_contact_nonce' ) ) {
		wp_send_json_error( array(
			'message' => mygun_s_lang( 'messages.security_check_failed', $lang ),
		) );
	}

	$full_name = isset( $_POST['full_name'] ) ? sanitize_text_field( wp_unslash( $_POST['full_name'] ) ) : '';
	$email     = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$subject   = isset( $_POST['subject'] ) ? sanitize_text_field( wp_unslash( $_POST['subject'] ) ) : '';
	$message   = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( '' === $full_name || '' === $email || '' === $message ) {
		wp_send_json_error( array(
			'message' => mygun_s_lang( 'messages.please_fill_in_all_required_fields', $lang ),
		) );
	}

	if ( ! is_email( $email ) ) {
		wp_send_json_error( array(
			'message' => mygun_s_lang( 'messages.please_enter_a_valid_email_address', $lang ),
		) );
	}

	$to          = mygun_contact_form_recipient();
	$mail_subject = $subject ? $subject : ( mygun_s_lang( 'messages.new_contact_message_from_website', $lang ) );
	$mail_body    = "Name: {$full_name}\n";
	$mail_body   .= "Email: {$email}\n";
	$mail_body   .= "Subject: {$subject}\n\n";
	$mail_body   .= "Message:\n{$message}\n";

	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $full_name . ' <' . $email . '>',
	);

	$sent = wp_mail( $to, $mail_subject, $mail_body, $headers );

	if ( ! $sent ) {
		wp_send_json_error( array(
			'message' => mygun_s_lang( 'messages.failed_to_send_message_please_try_again_late', $lang ),
		) );
	}

	wp_send_json_success( array(
		'message' => mygun_s_lang( 'messages.your_message_has_been_sent_successfully', $lang ),
	) );
}
add_action( 'wp_ajax_nopriv_mygun_contact_form', 'mygun_ajax_contact_form' );

/**
 * Product view counter. Called from single-product.php via AJAX so it still
 * counts when the page itself is served from cache. Returns the current total.
 */
function mygun_ajax_product_view() {
	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	if ( ! $product_id || 'product' !== get_post_type( $product_id ) || 'publish' !== get_post_status( $product_id ) ) {
		wp_send_json_error();
	}
	$views = (int) get_post_meta( $product_id, '_mygun_views', true );

	$should_count = ! empty( $_POST['count'] ) && '1' === $_POST['count'];
	// Don't count the seller viewing their own product.
	if ( is_user_logged_in() && (int) get_post_field( 'post_author', $product_id ) === get_current_user_id() ) {
		$should_count = false;
	}
	if ( $should_count ) {
		$views++;
		update_post_meta( $product_id, '_mygun_views', $views );
	}
	wp_send_json_success( array(
		'views'           => $views,
		'views_formatted' => number_format_i18n( $views ),
	) );
}
add_action( 'wp_ajax_mygun_product_view', 'mygun_ajax_product_view' );
add_action( 'wp_ajax_nopriv_mygun_product_view', 'mygun_ajax_product_view' );
add_action( 'wp_ajax_mygun_contact_form', 'mygun_ajax_contact_form' );

/**
 * Merge WooCommerce "Additional information" into "Description" tab.
 */
function mygun_merge_woo_product_tabs( $tabs ) {
	if ( isset( $tabs['description'] ) ) {
		$tabs['description']['callback'] = 'mygun_render_merged_description_tab';
	}

	if ( isset( $tabs['additional_information'] ) ) {
		unset( $tabs['additional_information'] );
	}

	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'mygun_merge_woo_product_tabs', 98 );

/**
 * Render merged WooCommerce tab content.
 */
function mygun_render_merged_description_tab() {
	global $post;

	// Default WooCommerce description output.
	if ( $post instanceof WP_Post ) {
		$description = apply_filters( 'the_content', $post->post_content );
		if ( $description ) {
			echo $description; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}
}

/**
 * Theme content options (3-language admin content manager).
 */
require get_template_directory() . '/inc/mygun-theme-options.php';

/**
 * UI string catalogue (every fixed label, in every language, stored in the DB).
 */
require get_template_directory() . '/inc/mygun-strings.php';

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/mygun-product-spec.php';
require get_template_directory() . '/inc/mygun-product-i18n.php';
require get_template_directory() . '/inc/mygun-favorites.php';
require get_template_directory() . '/inc/mygun-seo.php';
require get_template_directory() . '/inc/mygun-performance.php';
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

/* ------------------------------------------------------------------
 * YouTube Videos page support (YouTube Data API v3)
 * ---------------------------------------------------------------- */

/**
 * Return the configured YouTube Data API key.
 * Prefers the MYGUN_YOUTUBE_API_KEY constant (wp-config.php), then the option.
 */
function mygun_youtube_api_key() {
	if ( defined( 'MYGUN_YOUTUBE_API_KEY' ) && MYGUN_YOUTUBE_API_KEY ) {
		return MYGUN_YOUTUBE_API_KEY;
	}
	return trim( (string) get_option( 'mygun_youtube_api_key', '' ) );
}

/**
 * Referer sent with API requests. YouTube Data API keys are often restricted
 * to a specific site (HTTP referrer restriction); server-side calls send no
 * referrer, so we set it explicitly. Falls back to the site URL.
 */
function mygun_youtube_referer() {
	if ( defined( 'MYGUN_YOUTUBE_REFERER' ) && MYGUN_YOUTUBE_REFERER ) {
		$ref = MYGUN_YOUTUBE_REFERER;
	} else {
		$ref = trim( (string) get_option( 'mygun_youtube_referer', '' ) );
	}
	if ( '' === $ref ) {
		$ref = home_url( '/' );
	}
	return apply_filters( 'mygun_youtube_referer', $ref );
}

/**
 * Default request args (incl. Referer header) for YouTube API calls.
 */
function mygun_youtube_request_args() {
	return array(
		'timeout' => 15,
		'headers' => array( 'Referer' => mygun_youtube_referer() ),
	);
}

/**
 * List of YouTube channel handles (or IDs / URLs) to pull videos from.
 */
function mygun_youtube_channels() {
	$stored  = (string) get_option( 'mygun_youtube_handles', '' );
	$handles = array();

	if ( trim( $stored ) !== '' ) {
		foreach ( preg_split( '/\r\n|\r|\n/', $stored ) as $line ) {
			$line = trim( $line );
			if ( $line === '' ) {
				continue;
			}
			// Accept a full channel URL, an @handle, or a bare handle/ID.
			if ( preg_match( '#youtube\.com/(?:@|channel/)?([^/?\s]+)#u', $line, $m ) ) {
				$line = $m[1];
			}
			$handles[] = ltrim( $line, '@' );
		}
	}

	return apply_filters( 'mygun_youtube_channels', $handles );
}

/**
 * Resolve a channel handle/ID into its uploads playlist + title.
 *
 * @return array|false { id, uploads, title, thumb }
 */
function mygun_youtube_resolve_channel( $handle, $api_key ) {
	$handle = ltrim( $handle, '@' );

	// A raw channel ID: derive the uploads playlist directly (UC... -> UU...).
	if ( preg_match( '/^UC[A-Za-z0-9_-]{22}$/', $handle ) ) {
		return array(
			'id'      => $handle,
			'uploads' => 'UU' . substr( $handle, 2 ),
			'title'   => $handle,
			'thumb'   => '',
		);
	}

	$url  = 'https://www.googleapis.com/youtube/v3/channels?part=contentDetails,snippet'
		. '&forHandle=' . rawurlencode( '@' . $handle )
		. '&key=' . rawurlencode( $api_key );
	$resp = wp_remote_get( $url, mygun_youtube_request_args() );

	if ( is_wp_error( $resp ) ) {
		return false;
	}

	$body = json_decode( wp_remote_retrieve_body( $resp ), true );
	if ( empty( $body['items'][0] ) ) {
		return false;
	}

	$item = $body['items'][0];

	return array(
		'id'      => isset( $item['id'] ) ? $item['id'] : '',
		'uploads' => isset( $item['contentDetails']['relatedPlaylists']['uploads'] ) ? $item['contentDetails']['relatedPlaylists']['uploads'] : '',
		'title'   => isset( $item['snippet']['title'] ) ? $item['snippet']['title'] : $handle,
		'thumb'   => isset( $item['snippet']['thumbnails']['default']['url'] ) ? $item['snippet']['thumbnails']['default']['url'] : '',
	);
}

/**
 * Minimum video length (seconds) to include. Excludes YouTube Shorts and clips
 * shorter than 5 minutes. Filterable.
 */
function mygun_youtube_min_duration() {
	return (int) apply_filters( 'mygun_youtube_min_duration', 300 );
}

/**
 * Convert an ISO-8601 duration (e.g. PT7M40S) to seconds.
 */
function mygun_parse_iso8601_duration( $iso ) {
	$iso = trim( (string) $iso );
	if ( '' === $iso ) {
		return 0;
	}
	try {
		$d = new DateInterval( $iso );
	} catch ( Exception $e ) {
		return 0;
	}
	return ( $d->d * 86400 ) + ( $d->h * 3600 ) + ( $d->i * 60 ) + $d->s;
}

/**
 * Fetch durations (in seconds) for up to 50 video IDs. Returns id => seconds.
 */
function mygun_youtube_fetch_durations( $ids, $api_key ) {
	$out = array();
	$ids = array_slice( array_values( array_unique( array_filter( $ids ) ) ), 0, 50 );
	if ( empty( $ids ) ) {
		return $out;
	}

	$url  = 'https://www.googleapis.com/youtube/v3/videos?part=contentDetails'
		. '&id=' . rawurlencode( implode( ',', $ids ) )
		. '&key=' . rawurlencode( $api_key );
	$resp = wp_remote_get( $url, mygun_youtube_request_args() );
	if ( is_wp_error( $resp ) ) {
		return $out;
	}

	$body = json_decode( wp_remote_retrieve_body( $resp ), true );
	if ( empty( $body['items'] ) ) {
		return $out;
	}

	foreach ( $body['items'] as $it ) {
		$id = isset( $it['id'] ) ? $it['id'] : '';
		if ( $id ) {
			$out[ $id ] = mygun_parse_iso8601_duration( isset( $it['contentDetails']['duration'] ) ? $it['contentDetails']['duration'] : '' );
		}
	}
	return $out;
}

/**
 * Fetch the latest videos from an uploads playlist, excluding Shorts and clips
 * shorter than mygun_youtube_min_duration(). Returns up to $max videos.
 */
function mygun_youtube_fetch_uploads( $uploads, $api_key, $max = 30 ) {
	if ( ! $uploads ) {
		return array();
	}

	$max        = max( 1, min( 50, (int) $max ) );
	$min        = mygun_youtube_min_duration();
	$max_pages  = (int) apply_filters( 'mygun_youtube_max_pages', 4 ); // up to 4 x 50 = 200 uploads scanned.
	$page_token = '';
	$videos     = array();

	// Paginate through uploads, filtering Shorts / sub-min-duration, until we
	// have $max qualifying videos or run out of pages.
	for ( $page = 0; $page < $max_pages; $page++ ) {
		$url = 'https://www.googleapis.com/youtube/v3/playlistItems?part=snippet'
			. '&maxResults=50'
			. '&playlistId=' . rawurlencode( $uploads )
			. ( $page_token ? '&pageToken=' . rawurlencode( $page_token ) : '' )
			. '&key=' . rawurlencode( $api_key );
		$resp = wp_remote_get( $url, mygun_youtube_request_args() );

		if ( is_wp_error( $resp ) ) {
			break;
		}

		$body = json_decode( wp_remote_retrieve_body( $resp ), true );
		if ( empty( $body['items'] ) ) {
			break;
		}

		$raw = array();
		foreach ( $body['items'] as $it ) {
			$sn  = isset( $it['snippet'] ) ? $it['snippet'] : array();
			$vid = isset( $sn['resourceId']['videoId'] ) ? $sn['resourceId']['videoId'] : '';
			if ( ! $vid ) {
				continue;
			}

			// Skip private/deleted placeholders (no thumbnail).
			$thumb = '';
			foreach ( array( 'maxres', 'standard', 'high', 'medium', 'default' ) as $q ) {
				if ( isset( $sn['thumbnails'][ $q ]['url'] ) ) {
					$thumb = $sn['thumbnails'][ $q ]['url'];
					break;
				}
			}
			if ( ! $thumb ) {
				continue;
			}

			$raw[] = array(
				'id'          => $vid,
				'title'       => isset( $sn['title'] ) ? $sn['title'] : '',
				'description' => isset( $sn['description'] ) ? $sn['description'] : '',
				'published'   => isset( $sn['publishedAt'] ) ? $sn['publishedAt'] : '',
				'thumb'       => $thumb,
			);
		}

		if ( $raw ) {
			$durations = mygun_youtube_fetch_durations( wp_list_pluck( $raw, 'id' ), $api_key );
			foreach ( $raw as $v ) {
				$sec = isset( $durations[ $v['id'] ] ) ? $durations[ $v['id'] ] : 0;
				if ( $sec < $min ) {
					continue;
				}
				$v['duration'] = $sec;
				$videos[]      = $v;
				if ( count( $videos ) >= $max ) {
					return $videos;
				}
			}
		}

		$page_token = isset( $body['nextPageToken'] ) ? $body['nextPageToken'] : '';
		if ( ! $page_token ) {
			break;
		}
	}

	return $videos;
}

/**
 * Aggregated, cached list of latest videos across all configured channels.
 * Cached per channel for 6 hours (30 min on empty so hiccups retry sooner).
 */
function mygun_get_youtube_videos( $per_channel = 30 ) {
	$api_key = mygun_youtube_api_key();
	if ( ! $api_key ) {
		return array();
	}

	$per_channel = max( 1, min( 50, (int) $per_channel ) );
	$all         = array();

	foreach ( mygun_youtube_channels() as $handle ) {
		$cache_key = 'mygun_yt_v2_' . md5( $handle . '|' . $per_channel );
		$videos    = get_transient( $cache_key );

		if ( false === $videos ) {
			$videos  = array();
			$channel = mygun_youtube_resolve_channel( $handle, $api_key );

			if ( $channel && $channel['uploads'] ) {
				foreach ( mygun_youtube_fetch_uploads( $channel['uploads'], $api_key, $per_channel ) as $v ) {
					$v['channel_title']  = $channel['title'];
					$v['channel_handle'] = $handle;
					$videos[]            = $v;
				}
			}

			set_transient( $cache_key, $videos, $videos ? 6 * HOUR_IN_SECONDS : 30 * MINUTE_IN_SECONDS );
		}

		$all = array_merge( $all, $videos );
	}

	return $all;
}

/**
 * Delete all cached YouTube video transients.
 */
function mygun_youtube_clear_cache() {
	foreach ( mygun_youtube_channels() as $handle ) {
		for ( $n = 1; $n <= 50; $n++ ) {
			delete_transient( 'mygun_yt_' . md5( $handle . '|' . $n ) );
			delete_transient( 'mygun_yt_v2_' . md5( $handle . '|' . $n ) );
			delete_transient( 'mygun_ytrss_' . md5( $handle . '|' . $n ) );
		}
	}
}

/* ------------------------------------------------------------------
 * Keyless YouTube fetch via public RSS feeds (no API key needed).
 * ---------------------------------------------------------------- */

/**
 * Resolve a channel handle (or ID / URL fragment) to its UC... channel ID.
 * Handles are resolved by reading the channel page's canonical link and
 * remembered permanently in an option (IDs never change).
 */
function mygun_youtube_channel_id( $handle ) {
	$handle = ltrim( trim( (string) $handle ), '@' );
	if ( preg_match( '/^UC[A-Za-z0-9_-]{22}$/', $handle ) ) {
		return $handle;
	}

	$map = get_option( 'mygun_youtube_channel_ids', array() );
	if ( ! is_array( $map ) ) {
		$map = array();
	}
	if ( ! empty( $map[ $handle ] ) ) {
		return $map[ $handle ];
	}

	// Avoid hammering YouTube when a handle can't be resolved.
	$fail_key = 'mygun_ytid_fail_' . md5( $handle );
	if ( get_transient( $fail_key ) ) {
		return '';
	}

	$resp = wp_remote_get(
		'https://www.youtube.com/@' . rawurlencode( $handle ),
		array(
			'timeout'    => 15,
			'user-agent' => 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120 Safari/537.36',
			// Skip the EU cookie-consent interstitial.
			'headers'    => array(
				'Accept-Language' => 'en',
				'Cookie'          => 'SOCS=CAI; CONSENT=YES+1',
			),
		)
	);
	$html = is_wp_error( $resp ) ? '' : wp_remote_retrieve_body( $resp );

	if ( $html && (
		preg_match( '#<link rel="canonical" href="https://www\.youtube\.com/channel/(UC[A-Za-z0-9_-]{22})"#', $html, $m )
		|| preg_match( '#"externalId":"(UC[A-Za-z0-9_-]{22})"#', $html, $m )
	) ) {
		$map[ $handle ] = $m[1];
		update_option( 'mygun_youtube_channel_ids', $map, false );
		return $m[1];
	}

	set_transient( $fail_key, 1, HOUR_IN_SECONDS );
	return '';
}

/**
 * Parse a YouTube Atom feed into video arrays. Skips Shorts.
 */
function mygun_youtube_parse_feed( $xml_body, $max ) {
	$out = array();
	if ( ! $xml_body || ! function_exists( 'simplexml_load_string' ) ) {
		return $out;
	}

	$prev = libxml_use_internal_errors( true );
	$xml  = simplexml_load_string( $xml_body );
	libxml_use_internal_errors( $prev );
	if ( ! $xml ) {
		return $out;
	}

	foreach ( $xml->entry as $entry ) {
		$yt    = $entry->children( 'http://www.youtube.com/xml/schemas/2015' );
		$media = $entry->children( 'http://search.yahoo.com/mrss/' );
		$id    = (string) $yt->videoId;
		$link  = isset( $entry->link ) ? (string) $entry->link['href'] : '';
		if ( ! $id || false !== strpos( $link, '/shorts/' ) ) {
			continue;
		}

		$out[] = array(
			'id'            => $id,
			'title'         => (string) $entry->title,
			'description'   => isset( $media->group ) ? (string) $media->group->description : '',
			'published'     => (string) $entry->published,
			'thumb'         => 'https://i.ytimg.com/vi/' . $id . '/hqdefault.jpg',
			'channel_title' => isset( $entry->author->name ) ? (string) $entry->author->name : '',
		);
		if ( count( $out ) >= $max ) {
			break;
		}
	}
	return $out;
}

/**
 * Latest $per_channel long-form videos (no Shorts) from every configured
 * channel, via RSS. Cached per channel for 3 hours (20 min when empty).
 */
function mygun_get_youtube_feed_videos( $per_channel = 5 ) {
	$per_channel = max( 1, min( 15, (int) $per_channel ) );
	$all         = array();

	foreach ( mygun_youtube_channels() as $handle ) {
		$cache_key = 'mygun_ytrss_' . md5( $handle . '|' . $per_channel );
		$videos    = get_transient( $cache_key );

		if ( false === $videos ) {
			$videos = array();
			$cid    = mygun_youtube_channel_id( $handle );

			if ( $cid ) {
				// UULF... = the channel's long-form uploads (excludes Shorts).
				$feeds = array(
					'https://www.youtube.com/feeds/videos.xml?playlist_id=UULF' . substr( $cid, 2 ),
					'https://www.youtube.com/feeds/videos.xml?channel_id=' . $cid,
				);
				foreach ( $feeds as $feed ) {
					$resp = wp_remote_get( $feed, array( 'timeout' => 15 ) );
					if ( is_wp_error( $resp ) || 200 !== (int) wp_remote_retrieve_response_code( $resp ) ) {
						continue;
					}
					$videos = mygun_youtube_parse_feed( wp_remote_retrieve_body( $resp ), $per_channel );
					if ( $videos ) {
						break;
					}
				}
			}

			foreach ( $videos as &$v ) {
				$v['channel_handle'] = $handle;
				if ( '' === $v['channel_title'] ) {
					$v['channel_title'] = $handle;
				}
			}
			unset( $v );

			set_transient( $cache_key, $videos, $videos ? 3 * HOUR_IN_SECONDS : 20 * MINUTE_IN_SECONDS );
		}

		$all = array_merge( $all, $videos );
	}

	return $all;
}

/**
 * Extract an 11-char YouTube video ID from a URL (watch / youtu.be / embed / shorts / live).
 */
function mygun_extract_youtube_id( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '';
	}
	if ( preg_match( '#(?:youtube\.com/(?:watch\?v=|embed/|shorts/|live/|v/)|youtu\.be/)([A-Za-z0-9_-]{11})#', $url, $m ) ) {
		return $m[1];
	}
	if ( preg_match( '/^[A-Za-z0-9_-]{11}$/', $url ) ) {
		return $url;
	}
	return '';
}

/**
 * Render the videos UI (filter + search + grid + inline player).
 * Shared by the video_gallery archive and the Videos page template.
 */
function mygun_render_videos_section() {
	$lang = function_exists( 'pll_current_language' ) ? pll_current_language() : 'ka';
	$t    = function( $en, $ka ) use ( $lang ) {
		return $lang === 'en' ? $en : $ka;
	};

	// Latest 5 long videos from each channel, in random order on every load.
	$videos = mygun_get_youtube_feed_videos( 5 );
	shuffle( $videos );

	$channels = array();
	foreach ( $videos as $v ) {
		if ( ! isset( $channels[ $v['channel_handle'] ] ) ) {
			$channels[ $v['channel_handle'] ] = $v['channel_title'];
		}
	}

	if ( empty( $videos ) ) :
		?>
		<div class="mygun-videos-empty">
			<p><?php echo esc_html( mygun_s( 'messages.no_videos_available_right_now' ) ); ?></p>
		</div>
		<?php
		return;
	endif;
	?>
	<div class="mygun-videos-controls">
		<div class="mygun-videos-search">
			<input type="text" id="mygunVideoSearch" placeholder="<?php echo esc_attr( mygun_s( 'messages.search_videos' ) ); ?>" />
		</div>
		<div class="mygun-videos-filters">
			<button type="button" class="mygun-video-filter active" data-channel="all"><?php echo esc_html( mygun_s( 'common.all' ) ); ?></button>
			<?php foreach ( $channels as $handle => $title ) : ?>
				<button type="button" class="mygun-video-filter" data-channel="<?php echo esc_attr( $handle ); ?>"><?php echo esc_html( $title ); ?></button>
			<?php endforeach; ?>
		</div>
	</div>

	<div class="row mygun-videos-grid" id="mygunVideosGrid">
		<?php
		foreach ( $videos as $v ) :
			$search_blob = strtolower( $v['title'] . ' ' . $v['description'] . ' ' . $v['channel_title'] );
			$date        = $v['published'] ? date_i18n( 'd-M-Y', strtotime( $v['published'] ) ) : '';
			?>
			<div class="col-md-4 col-sm-6 mygun-video-col" data-channel="<?php echo esc_attr( $v['channel_handle'] ); ?>" data-search="<?php echo esc_attr( $search_blob ); ?>">
				<article class="mygun-video-card">
					<div class="mygun-video-thumb" data-video-id="<?php echo esc_attr( $v['id'] ); ?>" data-title="<?php echo esc_attr( $v['title'] ); ?>" data-channel-title="<?php echo esc_attr( $v['channel_title'] ); ?>" data-thumb="<?php echo esc_url( $v['thumb'] ); ?>" role="button" tabindex="0" aria-label="<?php echo esc_attr( $v['title'] ); ?>">
						<img src="<?php echo esc_url( $v['thumb'] ); ?>" alt="<?php echo esc_attr( $v['title'] ); ?>" loading="lazy" />
						<span class="mygun-video-play"><i class="fa fa-play"></i></span>
					</div>
					<div class="mygun-video-body">
						<span class="mygun-video-channel"><?php echo esc_html( $v['channel_title'] ); ?></span>
						<h3 class="mygun-video-title"><?php echo esc_html( $v['title'] ); ?></h3>
						<?php if ( $date ) : ?>
							<span class="mygun-video-date"><i class="fa fa-calendar-alt"></i> <?php echo esc_html( $date ); ?></span>
						<?php endif; ?>
						<?php if ( '' !== trim( (string) $v['description'] ) ) : ?>
							<p class="mygun-video-desc"><?php echo esc_html( wp_trim_words( $v['description'], 24, '...' ) ); ?></p>
						<?php endif; ?>
					</div>
				</article>
			</div>
		<?php endforeach; ?>
	</div>

	<div class="mygun-videos-noresults" style="display:none;"><?php echo esc_html( mygun_s( 'messages.no_videos_match_your_search' ) ); ?></div>

	<div class="mygun-video-modal" id="mygunVideoModal" aria-hidden="true">
		<div class="mygun-video-modal-overlay" data-close="1"></div>
		<div class="mygun-video-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="mygunVideoModalTitle">
			<button type="button" class="mygun-video-modal-close" data-close="1" aria-label="Close">&times;</button>
			<div class="mygun-video-modal-stage">
				<button type="button" class="mygun-video-modal-nav prev" id="mygunVideoPrev" aria-label="Previous video"><i class="fa fa-chevron-left"></i></button>
				<div class="mygun-video-modal-frame" id="mygunVideoModalFrame"></div>
				<button type="button" class="mygun-video-modal-nav next" id="mygunVideoNext" aria-label="Next video"><i class="fa fa-chevron-right"></i></button>
			</div>
			<div class="mygun-video-modal-caption" id="mygunVideoCaption">
				<div class="mygun-video-modal-meta">
					<span class="mygun-video-modal-channel" id="mygunVideoModalChannel"></span>
					<span class="mygun-video-modal-counter" id="mygunVideoModalCounter"></span>
				</div>
				<h3 class="mygun-video-modal-title" id="mygunVideoModalTitle"></h3>
			</div>
			<div class="mygun-video-modal-strip" id="mygunVideoStrip"></div>
		</div>
	</div>

	<script>
	(function () {
		var grid = document.getElementById('mygunVideosGrid');
		if (!grid) return;

		var search    = document.getElementById('mygunVideoSearch');
		var cards     = Array.prototype.slice.call(grid.querySelectorAll('.mygun-video-col'));
		var filters   = Array.prototype.slice.call(document.querySelectorAll('.mygun-video-filter'));
		var noResults = document.querySelector('.mygun-videos-noresults');
		var activeChannel = 'all';

		function apply() {
			var q = (search ? search.value : '').trim().toLowerCase();
			var visible = 0;
			cards.forEach(function (card) {
				var okChannel = activeChannel === 'all' || card.getAttribute('data-channel') === activeChannel;
				var okSearch  = !q || card.getAttribute('data-search').indexOf(q) !== -1;
				var show = okChannel && okSearch;
				card.style.display = show ? '' : 'none';
				if (show) visible++;
			});
			if (noResults) noResults.style.display = visible ? 'none' : 'block';
		}

		if (search) search.addEventListener('input', apply);

		filters.forEach(function (btn) {
			btn.addEventListener('click', function () {
				filters.forEach(function (b) { b.classList.remove('active'); });
				btn.classList.add('active');
				activeChannel = btn.getAttribute('data-channel');
				apply();
			});
		});

		/* ---- Modal slider ---- */
		var modal     = document.getElementById('mygunVideoModal');
		var frame     = document.getElementById('mygunVideoModalFrame');
		var titleEl   = document.getElementById('mygunVideoModalTitle');
		var channelEl = document.getElementById('mygunVideoModalChannel');
		var counterEl = document.getElementById('mygunVideoModalCounter');
		var strip     = document.getElementById('mygunVideoStrip');
		var prevBtn   = document.getElementById('mygunVideoPrev');
		var nextBtn   = document.getElementById('mygunVideoNext');
		var slides    = [];
		var current   = 0;
		var lastFocus = null;

		// Move the modal to <body> so the fixed site header can't sit above it.
		document.body.appendChild(modal);

		// Slides follow the cards currently visible (respects filter + search).
		function collectSlides() {
			slides = cards.filter(function (c) { return c.style.display !== 'none'; }).map(function (c) {
				var t = c.querySelector('.mygun-video-thumb');
				return {
					id: t.getAttribute('data-video-id'),
					title: t.getAttribute('data-title') || '',
					channel: t.getAttribute('data-channel-title') || '',
					thumb: t.getAttribute('data-thumb') || ''
				};
			});
		}

		function buildStrip() {
			strip.innerHTML = '';
			slides.forEach(function (s, i) {
				var b = document.createElement('button');
				b.type = 'button';
				b.className = 'mygun-video-modal-thumb';
				b.setAttribute('aria-label', s.title);
				b.setAttribute('data-index', i);
				var img = document.createElement('img');
				img.src = s.thumb;
				img.alt = '';
				img.loading = 'lazy';
				b.appendChild(img);
				strip.appendChild(b);
			});
		}

		function show(i) {
			if (!slides.length) return;
			current = (i + slides.length) % slides.length;
			var s = slides[current];
			frame.innerHTML = '<iframe src="https://www.youtube.com/embed/' + encodeURIComponent(s.id) +
				'?autoplay=1&rel=0&playsinline=1" title="' + s.title.replace(/"/g, '&quot;') + '" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>';
			titleEl.textContent   = s.title;
			channelEl.textContent = s.channel;
			counterEl.textContent = (current + 1) + ' / ' + slides.length;
			var single = slides.length < 2;
			prevBtn.style.display = nextBtn.style.display = single ? 'none' : '';
			strip.style.display = single ? 'none' : '';
			Array.prototype.forEach.call(strip.children, function (el, k) {
				el.classList.toggle('active', k === current);
			});
			var act = strip.children[current];
			if (act) {
				strip.scrollLeft = act.offsetLeft - (strip.clientWidth - act.offsetWidth) / 2;
			}
		}

		function openModal(id) {
			collectSlides();
			var idx = 0;
			slides.forEach(function (s, k) { if (s.id === id) idx = k; });
			buildStrip();
			lastFocus = document.activeElement;
			modal.classList.add('open');
			modal.setAttribute('aria-hidden', 'false');
			document.body.style.overflow = 'hidden';
			show(idx);
			nextBtn.focus({ preventScroll: true });
		}
		function closeModal() {
			if (!modal.classList.contains('open')) return;
			modal.classList.remove('open');
			modal.setAttribute('aria-hidden', 'true');
			frame.innerHTML = '';
			document.body.style.overflow = '';
			if (lastFocus && lastFocus.focus) lastFocus.focus({ preventScroll: true });
		}

		grid.addEventListener('click', function (e) {
			var card = e.target.closest ? e.target.closest('.mygun-video-card') : null;
			var thumb = card ? card.querySelector('.mygun-video-thumb') : null;
			if (thumb) openModal(thumb.getAttribute('data-video-id'));
		});
		grid.addEventListener('keydown', function (e) {
			var thumb = e.target.closest ? e.target.closest('.mygun-video-thumb') : null;
			if (thumb && (e.key === 'Enter' || e.key === ' ')) {
				e.preventDefault();
				openModal(thumb.getAttribute('data-video-id'));
			}
		});

		prevBtn.addEventListener('click', function () { show(current - 1); });
		nextBtn.addEventListener('click', function () { show(current + 1); });
		strip.addEventListener('click', function (e) {
			var b = e.target.closest ? e.target.closest('.mygun-video-modal-thumb') : null;
			if (b) show(parseInt(b.getAttribute('data-index'), 10));
		});
		modal.addEventListener('click', function (e) {
			if (e.target.getAttribute && e.target.getAttribute('data-close')) closeModal();
		});
		document.addEventListener('keydown', function (e) {
			if (!modal.classList.contains('open')) return;
			if (e.key === 'Escape') closeModal();
			else if (e.key === 'ArrowLeft') show(current - 1);
			else if (e.key === 'ArrowRight') show(current + 1);
		});

		// Swipe left/right on the caption area (the iframe itself swallows touches).
		var cap = document.getElementById('mygunVideoCaption');
		var sx = null, sy = null;
		cap.addEventListener('touchstart', function (e) {
			sx = e.touches[0].clientX; sy = e.touches[0].clientY;
		}, { passive: true });
		cap.addEventListener('touchend', function (e) {
			if (sx === null) return;
			var dx = e.changedTouches[0].clientX - sx;
			var dy = e.changedTouches[0].clientY - sy;
			if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) show(current + (dx < 0 ? 1 : -1));
			sx = sy = null;
		});
	})();
	</script>
	<?php
}

/**
 * Settings page: Settings -> YouTube Videos.
 */
add_action( 'admin_menu', 'mygun_youtube_admin_menu' );
function mygun_youtube_admin_menu() {
	add_options_page( 'YouTube Videos', 'YouTube Videos', 'manage_options', 'mygun-youtube', 'mygun_youtube_settings_page' );
}

add_action( 'admin_init', 'mygun_youtube_register_settings' );
function mygun_youtube_register_settings() {
	register_setting( 'mygun_youtube_group', 'mygun_youtube_api_key', array( 'sanitize_callback' => 'sanitize_text_field' ) );
	register_setting( 'mygun_youtube_group', 'mygun_youtube_referer', array( 'sanitize_callback' => 'esc_url_raw' ) );
	register_setting( 'mygun_youtube_group', 'mygun_youtube_handles', array( 'sanitize_callback' => 'sanitize_textarea_field' ) );
}

function mygun_youtube_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( isset( $_POST['mygun_yt_clear_cache'] ) && check_admin_referer( 'mygun_yt_clear_cache' ) ) {
		mygun_youtube_clear_cache();
		echo '<div class="notice notice-success is-dismissible"><p>YouTube video cache cleared.</p></div>';
	}

	$key_from_constant = defined( 'MYGUN_YOUTUBE_API_KEY' ) && MYGUN_YOUTUBE_API_KEY;
	?>
	<div class="wrap">
		<h1>YouTube Videos</h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'mygun_youtube_group' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="mygun_youtube_api_key">API Key</label></th>
					<td>
						<?php if ( $key_from_constant ) : ?>
							<p><em>Defined via the <code>MYGUN_YOUTUBE_API_KEY</code> constant in wp-config.php.</em></p>
						<?php else : ?>
							<input name="mygun_youtube_api_key" id="mygun_youtube_api_key" type="text" class="regular-text" value="<?php echo esc_attr( get_option( 'mygun_youtube_api_key', '' ) ); ?>" autocomplete="off" />
							<p class="description">YouTube Data API v3 key from Google Cloud Console.</p>
						<?php endif; ?>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="mygun_youtube_referer">Allowed Referer</label></th>
					<td>
						<input name="mygun_youtube_referer" id="mygun_youtube_referer" type="text" class="regular-text" value="<?php echo esc_attr( get_option( 'mygun_youtube_referer', '' ) ); ?>" placeholder="<?php echo esc_attr( home_url( '/' ) ); ?>" />
						<p class="description">Only needed if your API key has an HTTP referrer restriction (e.g. <code>https://mygun.ge/</code>). Sent as the Referer header so server-side calls pass the restriction. Leave empty to use the site URL.</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="mygun_youtube_handles">Channels</label></th>
					<td>
						<textarea name="mygun_youtube_handles" id="mygun_youtube_handles" rows="6" class="large-text code" placeholder="adventureslifegeo&#10;SSBBMarket"><?php echo esc_textarea( get_option( 'mygun_youtube_handles', '' ) ); ?></textarea>
						<p class="description">One channel per line — accepts <code>@handle</code>, bare handle, channel ID, or full channel URL. Leave empty to show no channel videos.</p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
		<hr />
		<form method="post">
			<?php wp_nonce_field( 'mygun_yt_clear_cache' ); ?>
			<input type="submit" name="mygun_yt_clear_cache" class="button" value="Clear cached videos" />
			<p class="description">Videos are cached for 6 hours per channel. Clear to pull fresh data now.</p>
		</form>
	</div>
	<?php
}

