<?php
/* Template Name: Favorites */

if ( ! is_user_logged_in() ) {
	wp_redirect( home_url() );
	exit;
}

get_header();

$fav_ids      = mygun_get_favorites();
$fav_products = $fav_ids ? get_posts( array(
	'post_type'      => 'product',
	'post_status'    => 'publish',
	'post__in'       => $fav_ids,
	'orderby'        => 'post__in', // newest favorite first
	'posts_per_page' => -1,
	'lang'           => '',
) ) : array();
$fav_shop_url = mygun_page_url_by_template( 'templates/tpl-shop.php' );
?>

<section class="ml-page mg-fav-page section">
	<div class="container">

		<header class="ml-head">
			<div>
				<h1 class="ml-title">
					<i class="fas fa-heart mg-fav-title-icon" aria-hidden="true"></i>
					<?= esc_html( mygun_s( 'favorites.title' ) ); ?>
					<span class="mg-fav-count"><?= count( $fav_products ); ?></span>
				</h1>
				<p class="ml-sub"><?= esc_html( mygun_s( 'favorites.subtitle' ) ); ?></p>
			</div>
		</header>

		<div class="row mg-fav-grid"<?= $fav_products ? '' : ' style="display:none"'; ?>>
			<?php foreach ( $fav_products as $p ) :
				$price = get_post_meta( $p->ID, '_product_price', true );
				if ( '' === $price ) {
					$price = get_post_meta( $p->ID, '_price', true );
				}
				$thumb = get_the_post_thumbnail_url( $p->ID, 'medium_large' );
				$link  = get_permalink( $p );
				?>
				<div class="col-lg-3 col-md-4 col-sm-6 mg-fav-item">
					<div class="products">
						<?= mygun_product_card_overlay( $p->ID ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in helper. ?>
						<figure>
							<a href="<?= esc_url( $link ); ?>">
								<img src="<?= esc_url( $thumb ? $thumb : mygun_placeholder_product_image() ); ?>" alt="<?= esc_attr( get_the_title( $p ) ); ?>" loading="lazy">
							</a>
						</figure>
						<div class="contents">
							<h3><a href="<?= esc_url( $link ); ?>"><?= esc_html( get_the_title( $p ) ); ?></a></h3>
							<span><?= '' !== $price ? esc_html( $price ) . ' ₾' : esc_html( mygun_s( 'common.price_on_request' ) ); ?></span>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="mg-fav-empty"<?= $fav_products ? ' hidden' : ''; ?>>
			<i class="far fa-heart" aria-hidden="true"></i>
			<p><?= esc_html( mygun_s( 'favorites.empty' ) ); ?></p>
			<?php if ( $fav_shop_url ) : ?>
				<a href="<?= esc_url( $fav_shop_url ); ?>" class="ml-add-btn"><?= esc_html( mygun_s( 'favorites.browse' ) ); ?></a>
			<?php endif; ?>
		</div>

	</div>
</section>

<?php get_footer(); ?>
