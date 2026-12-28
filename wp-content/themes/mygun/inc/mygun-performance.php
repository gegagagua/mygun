<?php
/**
 * Front-end performance: one bundled stylesheet and script, self-hosted
 * fonts, no render-blocking third parties, lean WooCommerce assets, and
 * image attributes that keep LCP fast and CLS at zero.
 *
 * The bundles in assets/dist/ are built from the sources listed in
 * build/build.mjs (`npm run build` inside the theme). They are committed,
 * so the server never needs Node.
 *
 * @package mygun
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'mygun_t' ) ) {
	/**
	 * Inline translation for short UI labels that are not in the strings registry.
	 *
	 * @param string $en English.
	 * @param string $ka Georgian.
	 * @param string $ru Russian.
	 * @return string
	 */
	function mygun_t( $en, $ka, $ru ) {
		$lang = function_exists( 'mygun_get_lang' ) ? mygun_get_lang() : 'ka';
		return 'en' === $lang ? $en : ( 'ru' === $lang ? $ru : $ka );
	}
}

/**
 * Whether the current request renders a WooCommerce store page that needs
 * WooCommerce's own CSS/JS (cart, checkout, account). Product pages and the
 * shop use the theme's templates and don't.
 *
 * @return bool
 */
function mygun_needs_wc_assets() {
	if ( ! function_exists( 'is_woocommerce' ) ) {
		return false;
	}
	return is_cart() || is_checkout() || is_account_page();
}

/**
 * Enqueue the theme bundle and drop everything the theme doesn't use.
 */
function mygun_perf_enqueue() {
	$css = 'assets/dist/mygun.min.css';
	$js  = 'assets/dist/mygun.min.js';

	wp_enqueue_style( 'mygun', get_template_directory_uri() . '/' . $css, array(), mygun_asset_ver( $css ) );

	// jQuery is only needed by the account / listing / favourites scripts.
	wp_enqueue_script( 'mygun', get_template_directory_uri() . '/' . $js, array( 'jquery' ), mygun_asset_ver( $js ), array( 'in_footer' => true, 'strategy' => 'defer' ) );

	if ( is_page_template( 'templates/tpl-homepage.php' ) ) {
		$scene = 'assets/dist/mygun-3d.min.js';
		wp_enqueue_script( 'mygun-3d', get_template_directory_uri() . '/' . $scene, array( 'mygun' ), mygun_asset_ver( $scene ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}

	$page_scripts = array(
		'templates/tpl-contact.php'     => 'contact_form',
		'templates/tpl-add-product.php' => 'add-product',
		'templates/tpl-my-products.php' => 'my-products',
		'templates/tpl-profile.php'     => 'profile',
	);
	foreach ( $page_scripts as $tpl => $file ) {
		if ( is_page_template( $tpl ) ) {
			$path = 'assets/js/' . $file . '.js';
			wp_enqueue_script( 'mygun-' . $file, get_template_directory_uri() . '/' . $path, array( 'jquery', 'mygun' ), mygun_asset_ver( $path ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
		}
	}
	if ( is_singular( 'product' ) ) {
		$path = 'assets/js/single-product.js';
		wp_enqueue_script( 'mygun-single-product', get_template_directory_uri() . '/' . $path, array( 'mygun' ), mygun_asset_ver( $path ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}

	if ( ! mygun_needs_wc_assets() ) {
		foreach ( array( 'woocommerce-general', 'woocommerce-layout', 'woocommerce-smallscreen', 'woocommerce-inline', 'wc-blocks-style', 'wc-brands-styles' ) as $h ) {
			wp_dequeue_style( $h );
		}
		foreach ( array( 'wc-add-to-cart', 'woocommerce', 'wc-cart-fragments', 'jquery-blockui', 'js-cookie', 'wc-order-attribution', 'sourcebuster-js', 'wc-jquery-blockui', 'wc-js-cookie' ) as $h ) {
			wp_dequeue_script( $h );
		}
	}

	// Block-editor styles: the theme renders no blocks on the front end.
	foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'global-styles' ) as $h ) {
		wp_dequeue_style( $h );
	}
}
add_action( 'wp_enqueue_scripts', 'mygun_perf_enqueue', 100 );

/**
 * jQuery Migrate only shims code written for jQuery 1.x; none is left.
 *
 * @param WP_Scripts $scripts Scripts registry.
 */
function mygun_perf_drop_migrate( $scripts ) {
	if ( is_admin() || empty( $scripts->registered['jquery'] ) ) {
		return;
	}
	$scripts->registered['jquery']->deps = array_diff( $scripts->registered['jquery']->deps, array( 'jquery-migrate' ) );
}
add_action( 'wp_default_scripts', 'mygun_perf_drop_migrate' );

/**
 * Move jQuery to the footer and defer it, so it never blocks the first paint.
 */
function mygun_perf_defer_jquery() {
	if ( is_admin() || mygun_needs_wc_assets() ) {
		return;
	}
	foreach ( array( 'jquery', 'jquery-core' ) as $h ) {
		wp_script_add_data( $h, 'group', 1 );
		wp_script_add_data( $h, 'strategy', 'defer' );
	}
}
add_action( 'wp_enqueue_scripts', 'mygun_perf_defer_jquery', 101 );

/**
 * Emoji detection script and styles: modern systems render emoji natively.
 */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
add_filter( 'emoji_svg_url', '__return_false' );

/**
 * Preload the fonts and the hero image as early as possible.
 */
function mygun_perf_head_hints() {
	echo "<script>document.documentElement.classList.add('mg-js')</script>\n";
	$fonts = array( 'noto-georgian' );
	$lang  = mygun_get_lang();
	if ( 'ru' === $lang ) {
		$fonts[] = 'noto-cyrillic';
	} elseif ( 'en' === $lang ) {
		$fonts[] = 'noto-latin';
	}
	foreach ( $fonts as $f ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_template_directory_uri() . '/assets/fonts/mg/' . $f . '.woff2' )
		);
	}

	$hero = apply_filters( 'mygun_preload_image', null );
	if ( is_array( $hero ) && ! empty( $hero['src'] ) ) {
		printf(
			'<link rel="preload" as="image" href="%s"%s%s fetchpriority="high">' . "\n",
			esc_url( $hero['src'] ),
			! empty( $hero['srcset'] ) ? ' imagesrcset="' . esc_attr( $hero['srcset'] ) . '"' : '',
			! empty( $hero['sizes'] ) ? ' imagesizes="' . esc_attr( $hero['sizes'] ) . '"' : ''
		);
	}
}
add_action( 'wp_head', 'mygun_perf_head_hints', 1 );

/* ------------------------------------------------------------------ *
 * Images
 * ------------------------------------------------------------------ */

/**
 * Local filesystem path for a URL on this site, or '' when it isn't local.
 *
 * @param string $url URL.
 * @return string
 */
function mygun_local_path_for_url( $url ) {
	$url = strtok( (string) $url, '?' );
	foreach ( array( content_url() => WP_CONTENT_DIR, home_url() => ABSPATH ) as $base => $dir ) {
		$base = set_url_scheme( $base );
		$test = set_url_scheme( $url );
		if ( 0 === strpos( $test, $base ) ) {
			$path = wp_normalize_path( untrailingslashit( $dir ) . '/' . ltrim( rawurldecode( substr( $test, strlen( $base ) ) ), '/' ) );
			return ( false === strpos( $path, '..' ) && is_file( $path ) ) ? $path : '';
		}
	}
	return '';
}

/**
 * WebP sibling (same name, .webp) of a local JPEG/PNG, when one exists.
 * The theme ships WebP copies of its bundled photos; uploads get them
 * from WordPress itself (see mygun_perf_webp_uploads()).
 *
 * @param string $url Image URL.
 * @return string WebP URL or the original.
 */
function mygun_webp_url( $url ) {
	if ( ! preg_match( '/\.(jpe?g|png)(\?.*)?$/i', (string) $url ) ) {
		return $url;
	}
	$path = mygun_local_path_for_url( $url );
	if ( '' === $path ) {
		return $url;
	}
	$webp = preg_replace( '/\.(jpe?g|png)$/i', '.webp', $path );
	if ( ! is_file( $webp ) ) {
		return $url;
	}
	return preg_replace( '/\.(jpe?g|png)(\?.*)?$/i', '.webp', strtok( $url, '?' ) );
}

/**
 * Pixel size of a local image, cached per request.
 *
 * @param string $url Image URL.
 * @return array{0:int,1:int}|null
 */
function mygun_image_size_for_url( $url ) {
	static $cache = array();
	if ( isset( $cache[ $url ] ) ) {
		return $cache[ $url ];
	}
	$size = null;
	$path = mygun_local_path_for_url( $url );
	if ( '' !== $path ) {
		$info = @getimagesize( $path ); // phpcs:ignore WordPress.PHP.NoSilencedErrors -- unreadable files just get no size.
		if ( $info && $info[0] > 0 ) {
			$size = array( (int) $info[0], (int) $info[1] );
		}
	}
	$cache[ $url ] = $size;
	return $size;
}

/**
 * Add width/height, lazy loading and async decoding to every <img> the
 * templates print, and swap bundled JPEGs for their WebP copies.
 *
 * Images marked fetchpriority="high" or loading="eager" are left eager.
 *
 * @param string $html Page HTML.
 * @return string
 */
function mygun_perf_filter_images( $html ) {
	return preg_replace_callback(
		'/<img\b[^>]*>/i',
		static function ( $m ) {
			$tag = $m[0];
			if ( preg_match( '/\ssrc=("|\')([^"\']+)\1/i', $tag, $src ) ) {
				$url  = html_entity_decode( $src[2] );
				$webp = mygun_webp_url( $url );
				if ( $webp !== $url ) {
					$tag = str_replace( $src[0], ' src=' . $src[1] . esc_url( $webp ) . $src[1], $tag );
				}
				if ( preg_match( '/\ssrcset=("|\')([^"\']+)\1/i', $tag, $ss ) ) {
					$parts = array_map( 'trim', explode( ',', html_entity_decode( $ss[2] ) ) );
					foreach ( $parts as &$part ) {
						$bits    = preg_split( '/\s+/', $part, 2 );
						$bits[0] = mygun_webp_url( $bits[0] );
						$part    = implode( ' ', $bits );
					}
					unset( $part );
					$tag = str_replace( $ss[0], ' srcset=' . $ss[1] . esc_attr( implode( ', ', $parts ) ) . $ss[1], $tag );
				}
				if ( ! preg_match( '/\swidth=/i', $tag ) && ! preg_match( '/\sheight=/i', $tag ) ) {
					$size = mygun_image_size_for_url( $url );
					if ( $size ) {
						$tag = preg_replace( '/^<img\b/i', '<img width="' . $size[0] . '" height="' . $size[1] . '"', $tag );
					}
				}
			}
			if ( ! preg_match( '/\sloading=/i', $tag ) && ! preg_match( '/fetchpriority=("|\')high/i', $tag ) ) {
				$tag = preg_replace( '/^<img\b/i', '<img loading="lazy"', $tag );
			}
			if ( ! preg_match( '/\sdecoding=/i', $tag ) ) {
				$tag = preg_replace( '/^<img\b/i', '<img decoding="async"', $tag );
			}
			return $tag;
		},
		$html
	);
}

/**
 * Run the image filter over the whole front-end page.
 */
function mygun_perf_buffer_start() {
	if ( is_admin() || wp_doing_ajax() || is_feed() || is_embed() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || is_customize_preview() ) {
		return;
	}
	ob_start( 'mygun_perf_filter_images' );
}
add_action( 'template_redirect', 'mygun_perf_buffer_start', 1 );

/**
 * Write a .webp copy next to every size of an attachment (original
 * included). The image filter above serves the copy whenever it exists, so
 * the stored URLs, metadata and the media library stay untouched.
 *
 * @param int $att_id Attachment id.
 * @return int Number of files written.
 */
function mygun_webp_make_siblings( $att_id ) {
	$file = get_attached_file( $att_id );
	if ( ! $file || ! is_file( $file ) || ! preg_match( '/\.(jpe?g|png)$/i', $file ) ) {
		return 0;
	}
	$meta  = wp_get_attachment_metadata( $att_id );
	$dir   = dirname( $file );
	$files = array( $file );
	if ( ! empty( $meta['original_image'] ) ) {
		$files[] = $dir . '/' . $meta['original_image'];
	}
	if ( ! empty( $meta['sizes'] ) && is_array( $meta['sizes'] ) ) {
		foreach ( $meta['sizes'] as $size ) {
			if ( ! empty( $size['file'] ) ) {
				$files[] = $dir . '/' . $size['file'];
			}
		}
	}
	$made = 0;
	foreach ( array_unique( $files ) as $src ) {
		$dst = preg_replace( '/\.(jpe?g|png)$/i', '.webp', $src );
		if ( ! is_file( $src ) || is_file( $dst ) ) {
			continue;
		}
		$editor = wp_get_image_editor( $src );
		if ( is_wp_error( $editor ) ) {
			continue;
		}
		$editor->set_quality( 80 );
		$saved = $editor->save( $dst, 'image/webp' );
		if ( ! is_wp_error( $saved ) ) {
			// Keep the copy only when it is actually smaller.
			if ( filesize( $dst ) >= filesize( $src ) ) {
				wp_delete_file( $dst );
			} else {
				++$made;
			}
		}
	}
	return $made;
}

/**
 * New uploads get their WebP copies right away.
 *
 * @param array $meta   Attachment metadata.
 * @param int   $att_id Attachment id.
 * @return array
 */
function mygun_webp_on_upload( $meta, $att_id ) {
	if ( wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) ) ) {
		update_post_meta( $att_id, '_mygun_webp', 1 );
		add_action(
			'shutdown',
			static function () use ( $att_id ) {
				mygun_webp_make_siblings( $att_id );
			}
		);
	}
	return $meta;
}
add_filter( 'wp_generate_attachment_metadata', 'mygun_webp_on_upload', 20, 2 );

/**
 * Existing uploads are converted in the background, 20 per cron run,
 * until none are left.
 */
function mygun_webp_backfill() {
	if ( ! wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) ) ) {
		return;
	}
	$ids = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'post_mime_type' => array( 'image/jpeg', 'image/png' ),
			'posts_per_page' => 20,
			'fields'         => 'ids',
			'meta_query'     => array( array( 'key' => '_mygun_webp', 'compare' => 'NOT EXISTS' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	foreach ( $ids as $id ) {
		mygun_webp_make_siblings( $id );
		update_post_meta( $id, '_mygun_webp', 1 );
	}
	if ( count( $ids ) === 20 ) {
		wp_schedule_single_event( time() + 60, 'mygun_webp_backfill' );
	}
}
add_action( 'mygun_webp_backfill', 'mygun_webp_backfill' );

/**
 * Start the backfill once per theme version.
 */
function mygun_webp_schedule() {
	if ( get_option( 'mygun_webp_backfill_v' ) === '1' ) {
		return;
	}
	update_option( 'mygun_webp_backfill_v', '1', false );
	if ( ! wp_next_scheduled( 'mygun_webp_backfill' ) ) {
		wp_schedule_single_event( time() + 30, 'mygun_webp_backfill' );
	}
}
add_action( 'init', 'mygun_webp_schedule' );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	/**
	 * Create WebP copies for every uploaded image now: `wp mygun-webp`.
	 */
	WP_CLI::add_command(
		'mygun-webp',
		static function () {
			$ids  = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'post_mime_type' => array( 'image/jpeg', 'image/png' ), 'posts_per_page' => -1, 'fields' => 'ids' ) );
			$made = 0;
			foreach ( $ids as $id ) {
				$made += mygun_webp_make_siblings( $id );
				update_post_meta( $id, '_mygun_webp', 1 );
			}
			WP_CLI::success( sprintf( '%d WebP files written for %d images.', $made, count( $ids ) ) );
		}
	);
}

/* ------------------------------------------------------------------ *
 * Third parties
 * ------------------------------------------------------------------ */

/**
 * Load Google Analytics after the page has loaded (or on the first
 * interaction), so it never competes with the content for bandwidth.
 * Events pushed before that are queued in dataLayer and sent on load.
 *
 * @param string $ga Measurement id.
 */
function mygun_perf_print_ga( $ga ) {
	?>
	<script>
	window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config',<?php echo wp_json_encode( $ga ); ?>);
	(function(){var done=false,ev=['pointerdown','keydown','touchstart','scroll'];function go(){if(done)return;done=true;ev.forEach(function(e){removeEventListener(e,go,{passive:true})});var s=document.createElement('script');s.async=true;s.src='https://www.googletagmanager.com/gtag/js?id=<?php echo rawurlencode( $ga ); ?>';document.head.appendChild(s);}
	ev.forEach(function(e){addEventListener(e,go,{passive:true,once:true})});addEventListener('load',function(){setTimeout(go,3500)});})();
	</script>
	<?php
}

/**
 * src / srcset for an image URL that may be an upload (WordPress sizes) or
 * a bundled theme photo (WebP copies named name-480.webp, name-800.webp,
 * name.webp next to the original).
 *
 * @param string $url Image URL.
 * @return array{src:string,srcset:string}
 */
function mygun_responsive_image( $url ) {
	$out = array(
		'src'    => mygun_webp_url( $url ),
		'srcset' => '',
		'depth'  => '',
	);
	if ( '' === (string) $url ) {
		return $out;
	}

	$att_id = attachment_url_to_postid( $url );
	if ( $att_id ) {
		$meta = wp_get_attachment_metadata( $att_id );
		if ( is_array( $meta ) && ! empty( $meta['width'] ) ) {
			$srcset = wp_calculate_image_srcset( array( (int) $meta['width'], (int) $meta['height'] ), $url, $meta, $att_id );
			if ( $srcset ) {
				$out['srcset'] = $srcset;
			}
		}
		return $out;
	}

	$path = mygun_local_path_for_url( $url );
	if ( '' === $path ) {
		return $out;
	}
	$base_path = preg_replace( '/\.(jpe?g|png|webp)$/i', '', $path );
	$base_url  = preg_replace( '/\.(jpe?g|png|webp)(\?.*)?$/i', '', $url );
	// Optional depth map next to the photo: the home page hero uses it for its 3D view.
	if ( is_file( $base_path . '-depth.webp' ) ) {
		$out['depth'] = $base_url . '-depth.webp?v=' . filemtime( $base_path . '-depth.webp' );
	}
	$set       = array();
	foreach ( array( 480, 800, 1200 ) as $w ) {
		if ( is_file( "{$base_path}-{$w}.webp" ) ) {
			$set[] = esc_url( "{$base_url}-{$w}.webp" ) . " {$w}w";
		}
	}
	$size = mygun_image_size_for_url( $url );
	if ( $set && $size && is_file( $base_path . '.webp' ) ) {
		$set[] = esc_url( $base_url . '.webp' ) . ' ' . $size[0] . 'w';
	}
	$out['srcset'] = implode( ', ', $set );
	return $out;
}
