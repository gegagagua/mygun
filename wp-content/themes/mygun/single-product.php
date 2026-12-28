<?php
/**
 * Single Product template.
 *
 * @package mygun
 */

get_header();

$lang = function_exists( 'pll_current_language' ) ? pll_current_language() : 'ka';
$t    = function( $en, $ka ) use ( $lang ) {
	return $lang === 'en' ? $en : $ka;
};
?>

<?php while ( have_posts() ) : the_post(); ?>
	<?php
	$product_id       = get_the_ID();
	$product_price = get_post_meta( $product_id, '_price', true );
	if ( '' === $product_price || null === $product_price ) {
		$product_price = get_post_meta( $product_id, '_regular_price', true );
	}
	if ( '' === $product_price || null === $product_price ) {
		$product_price = get_post_meta( $product_id, '_product_price', true );
	}
	$product_phone    = get_post_meta( $product_id, '_product_phone', true );
	$product_location = get_post_meta( $product_id, '_product_location', true );
	// Show the location in the page language when the product has a location term.
	$product_loc_terms = get_the_terms( $product_id, 'mygun_location' );
	if ( $product_loc_terms && ! is_wp_error( $product_loc_terms ) && function_exists( 'mygun_product_spec_term_label' ) ) {
		$product_location = mygun_product_spec_term_label( $product_loc_terms[0], mygun_get_lang() );
	}
	$product_condition = get_post_meta( $product_id, '_product_condition', true );
	$product_views    = (int) get_post_meta( $product_id, '_mygun_views', true );
	$product_terms    = get_the_terms( $product_id, 'product_cat' );
	$product_cats     = ( $product_terms && ! is_wp_error( $product_terms ) ) ? implode( ', ', wp_list_pluck( $product_terms, 'name' ) ) : '';
	$gallery_raw    = get_post_meta( $product_id, '_product_gallery', true );
	$gallery_ids    = array_filter( array_map( 'absint', explode( ',', (string) $gallery_raw ) ) );
	$featured_image = has_post_thumbnail( $product_id ) ? get_the_post_thumbnail_url( $product_id, 'full' ) : '';
	$gallery_images = array();

	if ( ! empty( $gallery_ids ) ) {
		foreach ( $gallery_ids as $gallery_id ) {
			$gallery_full = wp_get_attachment_image_url( $gallery_id, 'full' );
			if ( $gallery_full ) {
				$gallery_images[] = $gallery_full;
			}
		}
	}

	$gallery_images = array_values( array_unique( $gallery_images ) );

	if ( empty( $featured_image ) ) {
		$featured_image = ! empty( $gallery_images ) ? $gallery_images[0] : mygun_placeholder_product_image();
	}

	if ( empty( $gallery_images ) ) {
		$gallery_images[] = $featured_image;
	}

	// Slider: main photo first, then the gallery.
	$gallery_slides = array();
	$slide_ids      = $gallery_ids;
	if ( has_post_thumbnail( $product_id ) ) {
		array_unshift( $slide_ids, (int) get_post_thumbnail_id( $product_id ) );
	}
	$slide_ids = array_values( array_unique( $slide_ids ) );
	if ( ! empty( $slide_ids ) ) {
		foreach ( $slide_ids as $gid ) {
			$full = wp_get_attachment_image_url( $gid, 'full' );
			if ( ! $full ) {
				continue;
			}
			$disp = wp_get_attachment_image_url( $gid, 'large' );
			if ( ! $disp ) {
				$disp = $full;
			}
			$alt   = get_post_meta( $gid, '_wp_attachment_image_alt', true );
			$thumb = wp_get_attachment_image_url( $gid, 'thumbnail' );
			$gallery_slides[] = array(
				'full'   => $full,
				'disp'   => $disp,
				'thumb'  => $thumb ? $thumb : $disp,
				'alt'    => $alt ? $alt : get_the_title(),
				'credit' => get_post_meta( $gid, '_mygun_photo_credit', true ),
			);
		}
	}
	// if ( empty( $gallery_slides ) ) {
	// 	$gallery_slides[] = array(
	// 		'full' => $featured_image,
	// 		'disp' => $featured_image,
	// 		'alt'  => get_the_title(),
	// 	);
	// }

	ob_start();
	if ( function_exists( 'mygun_render_product_specifications' ) ) {
		mygun_render_product_specifications( $product_id, $lang );
	}
	$mygun_specs_html = trim( (string) ob_get_clean() );
	?>

	<section class="product-single-area section">
		<div class="container">
			<?php mygun_product_breadcrumb( ( $product_terms && ! is_wp_error( $product_terms ) ) ? $product_terms[0] : null, get_the_title() ); ?>
			<div class="product-single-wrap">
				<div class="row product-single-top-row g-4 align-items-start">
					<?php if ( ! empty( $gallery_slides ) ) : ?>
					<div class="col-12 col-md-6 product-single-gallery-col">
						<div class="product-single-media-wrap">
							<?php if ( ! empty( $gallery_slides ) ) : ?>
								<div class="product-single-media product-single-media-gallery">
									<?php if ( count( $gallery_slides ) > 1 ) : ?>
										<div class="product-single-slider owl-carousel">
											<?php foreach ( $gallery_slides as $slide_i => $slide ) : ?>
												<div class="product-single-slide">
													<a class="product-single-lightbox" href="<?= esc_url( $slide['full'] ); ?>" title="<?= esc_attr( $slide['alt'] ); ?>">
														<img src="<?= esc_url( $slide['disp'] ); ?>" alt="<?= esc_attr( $slide['alt'] ); ?>"<?= 0 === $slide_i ? ' fetchpriority="high" loading="eager"' : ''; ?>>
													</a>
												</div>
											<?php endforeach; ?>
										</div>
										<div class="product-single-counter" aria-live="polite">
											<span class="product-single-counter-current">1</span> / <?= count( $gallery_slides ); ?>
										</div>
									<?php else : ?>
										<?php $one = $gallery_slides[0]; ?>
										<div class="product-single-main-image">
											<a class="product-single-lightbox" href="<?= esc_url( $one['full'] ); ?>" title="<?= esc_attr( $one['alt'] ); ?>">
												<img src="<?= esc_url( $one['disp'] ); ?>" alt="<?= esc_attr( $one['alt'] ); ?>" fetchpriority="high" loading="eager">
											</a>
										</div>
									<?php endif; ?>
								</div>
								<?php if ( count( $gallery_slides ) > 1 ) : ?>
									<div class="product-single-thumbs" role="tablist">
										<?php foreach ( $gallery_slides as $i => $slide ) : ?>
											<button type="button" class="product-single-thumb<?= 0 === $i ? ' is-active' : ''; ?>" data-index="<?= (int) $i; ?>" aria-label="<?= esc_attr( ( $i + 1 ) . ' / ' . count( $gallery_slides ) ); ?>">
												<img src="<?= esc_url( $slide['thumb'] ); ?>" alt="" loading="lazy">
											</button>
										<?php endforeach; ?>
									</div>
								<?php endif; ?>
								<?php
								// Credit for freely licensed photos (e.g. Wikimedia Commons), as their licence requires.
								$photo_credits = array();
								foreach ( $gallery_slides as $slide ) {
									$c = is_array( $slide['credit'] ) ? $slide['credit'] : array();
									if ( empty( $c['source_url'] ) ) {
										continue;
									}
									// One entry per author + licence, linking to the first photo's page.
									$credit_key = $c['author'] . '|' . $c['license'];
									if ( ! isset( $photo_credits[ $credit_key ] ) ) {
										$photo_credits[ $credit_key ] = $c;
									}
								}
								?>
								<?php if ( $photo_credits ) : ?>
									<p class="product-single-photo-credit">
										<?= esc_html( mygun_s( 'product.photo_credit' ) ); ?>:
										<?php
										$credit_parts = array();
										foreach ( $photo_credits as $c ) {
											$license = ! empty( $c['license_url'] )
												? '<a href="' . esc_url( $c['license_url'] ) . '" target="_blank" rel="noopener nofollow">' . esc_html( $c['license'] ) . '</a>'
												: esc_html( $c['license'] );
											$credit_parts[] = '<a href="' . esc_url( $c['source_url'] ) . '" target="_blank" rel="noopener nofollow">' . esc_html( $c['author'] ? $c['author'] : 'Wikimedia Commons' ) . '</a>, ' . $license;
										}
										echo implode( '; ', $credit_parts ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
										?>
										(Wikimedia Commons)
									</p>
								<?php endif; ?>
							<?php endif; ?>

						</div>

						<div class="product-single-description">
							<?php the_content(); ?>
						</div>
					</div>
					<?php endif; ?>

					<div class="<?= ! empty( $gallery_slides ) ? 'col-12 col-md-6' : 'col-12'; ?> product-single-info-col">
						<header class="product-single-head">
							<h1 class="product-single-title"><?php the_title(); ?></h1>

							<?php if ( '' !== $product_price && null !== $product_price ) : ?>
								<div class="product-single-price"><?= esc_html( $product_price ); ?> ₾</div>
							<?php endif; ?>

							<?php if ( $product_cats ) : ?>
								<div class="product-single-category">
									<strong><?= esc_html( mygun_s( 'common.category' ) ); ?>:</strong>
									<span><?php
									foreach ( $product_terms as $cat_i => $cat_term ) {
										echo ( $cat_i ? ', ' : '' ) . '<a href="' . esc_url( mygun_product_term_url( $cat_term ) ) . '">' . esc_html( $cat_term->name ) . '</a>';
									}
									?></span>
								</div>
							<?php endif; ?>

							<div class="product-single-meta">
								<?php if ( $product_condition ) : ?>
									<span>
										<i class="fas fa-check-circle"></i>
										<?= esc_html( $product_condition === 'new' ? mygun_s( 'common.new' ) : mygun_s( 'common.used' ) ); ?>
									</span>
								<?php endif; ?>
								<?php if ( $product_location ) : ?>
									<span><i class="fas fa-map-marker-alt"></i> <?= esc_html( $product_location ); ?></span>
								<?php endif; ?>
								<?php if ( $product_phone ) : ?>
									<a class="product-single-phone" href="tel:<?= esc_attr( preg_replace( '/[^0-9+]/', '', $product_phone ) ); ?>"><i class="fas fa-phone"></i> <?= esc_html( $product_phone ); ?></a>
								<?php endif; ?>
							</div>
							<?php
							$share_url   = get_permalink();
							$share_title = wp_strip_all_tags( get_the_title() );
							$share_text  = $share_title . ( '' !== $product_price && null !== $product_price ? ' - ' . $product_price . ' ₾' : '' );
							$share_u     = rawurlencode( $share_url );
							$share_links = array(
								'facebook'  => array( 'fab fa-facebook-f', 'Facebook', 'https://www.facebook.com/sharer/sharer.php?u=' . $share_u ),
								'messenger' => array( 'fab fa-facebook-messenger', 'Messenger', 'fb-messenger://share/?link=' . $share_u ),
								'whatsapp'  => array( 'fab fa-whatsapp', 'WhatsApp', 'https://wa.me/?text=' . rawurlencode( $share_text . ' ' . $share_url ) ),
								'viber'     => array( 'fab fa-viber', 'Viber', 'viber://forward?text=' . rawurlencode( $share_text . ' ' . $share_url ) ),
								'telegram'  => array( 'fab fa-telegram-plane', 'Telegram', 'https://t.me/share/url?url=' . $share_u . '&text=' . rawurlencode( $share_text ) ),
								'x'         => array( 'fab fa-twitter', 'X', 'https://twitter.com/intent/tweet?url=' . $share_u . '&text=' . rawurlencode( $share_text ) ),
							);
							?>
							<div class="product-single-share" data-url="<?= esc_url( $share_url ); ?>" data-title="<?= esc_attr( $share_text ); ?>">
								<span class="product-single-share-label"><?= esc_html( mygun_s( 'product.share' ) ); ?>:</span>
								<button type="button" class="product-share-btn product-share-native" aria-label="<?= esc_attr( mygun_s( 'product.share' ) ); ?>" hidden><i class="fas fa-share-alt"></i></button>
								<?php foreach ( $share_links as $net => $l ) : ?>
									<a class="product-share-btn product-share-<?= esc_attr( $net ); ?>" href="<?= esc_url( $l[2], array( 'https', 'fb-messenger', 'viber' ) ); ?>" target="_blank" rel="noopener nofollow" aria-label="<?= esc_attr( $l[1] ); ?>" title="<?= esc_attr( $l[1] ); ?>"><i class="<?= esc_attr( $l[0] ); ?>"></i></a>
								<?php endforeach; ?>
								<button type="button" class="product-share-btn product-share-copy" aria-label="<?= esc_attr( mygun_s( 'product.copy_link' ) ); ?>" title="<?= esc_attr( mygun_s( 'product.copy_link' ) ); ?>" data-done="<?= esc_attr( mygun_s( 'product.link_copied' ) ); ?>"><i class="fas fa-link"></i></button>
								<span class="product-share-toast" role="status" aria-live="polite"></span>
							</div>
							<div class="product-single-actions">
								<span class="product-single-views" data-product-id="<?= esc_attr( $product_id ); ?>">
									<i class="far fa-eye" aria-hidden="true"></i>
									<span class="product-single-views-label"><?= esc_html( mygun_s( 'product.views' ) ); ?></span>
									<strong class="product-single-views-count"><?= esc_html( number_format_i18n( $product_views ) ); ?></strong>
								</span>
								<?= mygun_favorite_button( $product_id, 'mg-fav-btn--single', true ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in helper. ?>
							</div>
						</header>

						<?php if ( $mygun_specs_html ) : ?>
							<?php echo wp_kses_post( $mygun_specs_html ); ?>
						<?php endif; ?>

						<?php if ( empty( $gallery_slides ) ) : ?>
							<div class="product-single-description">
								<?php the_content(); ?>
							</div>
						<?php endif; ?>

						<div class="product-single-actions">
							<?php if ( $product_phone ) : ?>
								<a href="tel:<?= esc_attr( preg_replace( '/[^0-9+]/', '', $product_phone ) ); ?>" class="btn2"><?= esc_html( mygun_s( 'product.call_seller' ) ); ?></a>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>

			<?php
			$related_args = array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'posts_per_page' => 3,
				'post__not_in'   => array( $product_id ),
			);

			if ( $product_terms && ! is_wp_error( $product_terms ) ) {
				$related_args['tax_query'] = array(
					array(
						'taxonomy' => 'product_cat',
						'field'    => 'term_id',
						'terms'    => wp_list_pluck( $product_terms, 'term_id' ),
					),
				);
			}

			$related_products = new WP_Query( $related_args );
			if ( $related_products->have_posts() ) :
			?>
				<div class="row product-single-related-row">
					<div class="col-sm-12">
						<div class="section-heading">
							<h2><?= esc_html( mygun_s( 'product.related_products' ) ); ?></h2>
						</div>
					</div>
					<?php while ( $related_products->have_posts() ) : $related_products->the_post(); ?>
						<div class="col-md-4 col-sm-6">
							<div class="products product-related-card">
								<?= mygun_product_card_overlay( get_the_ID() ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in helper. ?>
								<figure>
									<a href="<?php the_permalink(); ?>">
										<?php if ( has_post_thumbnail() ) : ?>
											<?php the_post_thumbnail( 'large', array( 'alt' => get_the_title() ) ); ?>
										<?php else : ?>
											<img src="<?= esc_url( mygun_placeholder_product_image() ); ?>" alt="<?php the_title_attribute(); ?>">
										<?php endif; ?>
									</a>
								</figure>
								<div class="contents">
									<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
									<?php
									$rel_price = get_post_meta( get_the_ID(), '_price', true );
									if ( '' === $rel_price || null === $rel_price ) {
										$rel_price = get_post_meta( get_the_ID(), '_regular_price', true );
									}
									if ( '' === $rel_price || null === $rel_price ) {
										$rel_price = get_post_meta( get_the_ID(), '_product_price', true );
									}
									?>
									<span><?= $rel_price !== '' ? esc_html( $rel_price ) . ' ₾' : esc_html( mygun_s( 'common.price_on_request' ) ); ?></span>
									<a href="<?php the_permalink(); ?>" class="btn4"><?= esc_html( mygun_s( 'common.view_product' ) ); ?></a>
								</div>
							</div>
						</div>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

<?php endwhile; ?>

<script>
(function () {
	var el = document.querySelector('.product-single-views');
	if (!el || !window.fetch) { return; }
	var id = el.getAttribute('data-product-id');
	// Count one view per product per browser session (reloads don't add more).
	var key = 'mygun_viewed_' + id, seen = false;
	try { seen = sessionStorage.getItem(key) === '1'; } catch (e) {}
	var body = new URLSearchParams({ action: 'mygun_product_view', product_id: id, count: seen ? '0' : '1' });
	fetch(<?= wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>, { method: 'POST', body: body, credentials: 'same-origin' })
		.then(function (r) { return r.json(); })
		.then(function (res) {
			if (!res || !res.success) { return; }
			try { sessionStorage.setItem(key, '1'); } catch (e) {}
			el.querySelector('.product-single-views-count').textContent = res.data.views_formatted;
		})
		.catch(function () {});
})();
</script>

<script>
(function () {
	var box = document.querySelector('.product-single-share');
	if (!box) { return; }
	var url = box.getAttribute('data-url'), title = box.getAttribute('data-title');
	var isMobile = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);

	// Phones: offer the system share sheet; Messenger/Viber app links only work there.
	var nativeBtn = box.querySelector('.product-share-native');
	if (navigator.share && isMobile) {
		nativeBtn.hidden = false;
		nativeBtn.addEventListener('click', function () {
			navigator.share({ title: title, url: url }).catch(function () {});
		});
	}
	if (!isMobile) {
		['.product-share-messenger', '.product-share-viber'].forEach(function (sel) {
			var el = box.querySelector(sel);
			if (el) { el.hidden = true; }
		});
	}

	// Open web share pages in a small window on desktop.
	box.addEventListener('click', function (e) {
		var a = e.target.closest('a.product-share-btn');
		if (!a || isMobile || a.href.indexOf('http') !== 0) { return; }
		e.preventDefault();
		window.open(a.href, 'mygun-share', 'width=620,height=560,noopener');
	});

	var copyBtn = box.querySelector('.product-share-copy');
	var toast = box.querySelector('.product-share-toast');
	copyBtn.addEventListener('click', function () {
		var done = function () {
			toast.textContent = copyBtn.getAttribute('data-done');
			toast.classList.add('is-visible');
			setTimeout(function () { toast.classList.remove('is-visible'); }, 2000);
		};
		if (navigator.clipboard && window.isSecureContext) {
			navigator.clipboard.writeText(url).then(done, function () { window.prompt('', url); });
		} else {
			var ta = document.createElement('textarea');
			ta.value = url; ta.setAttribute('readonly', ''); ta.style.position = 'fixed'; ta.style.opacity = '0';
			document.body.appendChild(ta); ta.select();
			try { document.execCommand('copy'); done(); } catch (err) { window.prompt('', url); }
			document.body.removeChild(ta);
		}
	});
})();
</script>
<?php get_footer(); ?>
