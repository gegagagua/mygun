<?php
/* Template Name: My Listings */

if ( ! is_user_logged_in() ) {
	wp_redirect( home_url() );
	exit;
}

get_header();

$ml_user     = wp_get_current_user();
$ml_add_url  = mygun_page_url_by_template( 'templates/tpl-add-product.php' );
$ml_products = get_posts( array(
	'post_type'      => 'product',
	'author'         => $ml_user->ID,
	'post_status'    => array( 'publish', 'pending', 'draft' ),
	'posts_per_page' => -1,
	'orderby'        => 'modified',
	'order'          => 'DESC',
) );

// Rows + counts per tab.
$ml_rows   = array();
$ml_counts = array( 'all' => 0, 'publish' => 0, 'hidden' => 0, 'other' => 0 );
foreach ( $ml_products as $p ) {
	$hidden = 'draft' === $p->post_status && get_post_meta( $p->ID, '_mygun_user_hidden', true );
	$state  = 'publish' === $p->post_status ? 'publish' : ( $hidden ? 'hidden' : 'other' );

	$price = get_post_meta( $p->ID, '_product_price', true );
	if ( '' === $price ) {
		$price = get_post_meta( $p->ID, '_price', true );
	}
	$cats = get_the_terms( $p->ID, 'product_cat' );

	$ml_rows[] = array(
		'post'      => $p,
		'state'     => $state,
		'status'    => $p->post_status,
		'price'     => $price,
		'category'  => ( $cats && ! is_wp_error( $cats ) ) ? $cats[0]->name : '',
		'condition' => get_post_meta( $p->ID, '_product_condition', true ),
		'thumb'     => get_the_post_thumbnail_url( $p->ID, 'medium_large' ),
		'edit_url'  => $ml_add_url ? add_query_arg( 'edit', $p->ID, $ml_add_url ) : '',
	);
	$ml_counts['all']++;
	$ml_counts[ $state ]++;
}

/**
 * Status label for a row.
 *
 * @param array $row Row.
 * @return string
 */
$ml_status_label = function ( $row ) {
	if ( 'publish' === $row['state'] ) {
		return mygun_s( 'profile.published' );
	}
	if ( 'hidden' === $row['state'] ) {
		return mygun_s( 'profile.hidden' );
	}
	return 'pending' === $row['status'] ? mygun_s( 'profile.pending' ) : mygun_s( 'profile.draft' );
};
?>

<section class="ml-page section">
	<div class="container">

		<header class="ml-head">
			<div>
				<h1 class="ml-title"><?= esc_html( mygun_s( 'my_products.title' ) ); ?></h1>
				<p class="ml-sub"><?= esc_html( mygun_s( 'my_products.subtitle' ) ); ?></p>
			</div>
			<?php if ( $ml_add_url ) : ?>
				<a href="<?= esc_url( $ml_add_url ); ?>" class="ml-add-btn"><i class="fas fa-plus" aria-hidden="true"></i> <?= esc_html( mygun_s( 'common.add_product' ) ); ?></a>
			<?php endif; ?>
		</header>

		<div class="ap-alert" id="myProductsAlert" role="status"></div>

		<?php if ( $ml_rows ) : ?>
			<div class="ml-tabs" role="tablist" aria-label="<?= esc_attr( mygun_s( 'my_products.title' ) ); ?>">
				<button type="button" class="ml-tab is-active" role="tab" aria-selected="true" data-filter="all">
					<?= esc_html( mygun_s( 'my_products.tab_all' ) ); ?> <span class="ml-tab-count" data-count="all"><?= (int) $ml_counts['all']; ?></span>
				</button>
				<button type="button" class="ml-tab" role="tab" aria-selected="false" data-filter="publish">
					<?= esc_html( mygun_s( 'my_products.tab_active' ) ); ?> <span class="ml-tab-count" data-count="publish"><?= (int) $ml_counts['publish']; ?></span>
				</button>
				<button type="button" class="ml-tab" role="tab" aria-selected="false" data-filter="hidden">
					<?= esc_html( mygun_s( 'my_products.tab_hidden' ) ); ?> <span class="ml-tab-count" data-count="hidden"><?= (int) $ml_counts['hidden']; ?></span>
				</button>
				<?php if ( $ml_counts['other'] ) : ?>
					<button type="button" class="ml-tab" role="tab" aria-selected="false" data-filter="other">
						<?= esc_html( mygun_s( 'my_products.tab_other' ) ); ?> <span class="ml-tab-count" data-count="other"><?= (int) $ml_counts['other']; ?></span>
					</button>
				<?php endif; ?>
			</div>

			<ul class="ml-list my-products-list" data-nonce="<?= esc_attr( wp_create_nonce( 'mygun_my_products_nonce' ) ); ?>">
				<?php foreach ( $ml_rows as $row ) :
					$p = $row['post'];
					?>
					<li class="ml-item my-product-item" data-id="<?= (int) $p->ID; ?>" data-state="<?= esc_attr( $row['state'] ); ?>">
						<a class="ml-thumb" href="<?= esc_url( $row['edit_url'] ? $row['edit_url'] : get_permalink( $p ) ); ?>" tabindex="-1" aria-hidden="true">
							<?php if ( $row['thumb'] ) : ?>
								<img src="<?= esc_url( $row['thumb'] ); ?>" alt="" loading="lazy">
							<?php else : ?>
								<span class="ml-no-thumb"><i class="fas fa-image"></i></span>
							<?php endif; ?>
						</a>

						<div class="ml-info">
							<h2 class="ml-item-title my-product-title">
								<?php if ( 'publish' === $row['state'] ) : ?>
									<a href="<?= esc_url( get_permalink( $p ) ); ?>"><?= esc_html( get_the_title( $p ) ); ?></a>
								<?php else : ?>
									<?= esc_html( get_the_title( $p ) ); ?>
								<?php endif; ?>
							</h2>
							<p class="ml-meta">
								<?php if ( $row['category'] ) : ?>
									<span><?= esc_html( $row['category'] ); ?></span>
								<?php endif; ?>
								<?php if ( $row['condition'] ) : ?>
									<span><?= esc_html( 'new' === $row['condition'] ? mygun_s( 'common.new' ) : mygun_s( 'common.used' ) ); ?></span>
								<?php endif; ?>
								<span><?= esc_html( mygun_s( 'my_products.updated' ) ); ?>: <?= esc_html( date_i18n( 'd.m.Y', strtotime( $p->post_modified ) ) ); ?></span>
							</p>
						</div>

						<div class="ml-price">
							<?php if ( '' !== $row['price'] && (float) $row['price'] > 0 ) : ?>
								<?= esc_html( number_format_i18n( (float) $row['price'] ) ); ?> ₾
							<?php else : ?>
								<span class="ml-price-missing"><?= esc_html( mygun_s( 'my_products.no_price' ) ); ?></span>
							<?php endif; ?>
						</div>

						<div class="ml-status">
							<span class="my-product-status status-<?= esc_attr( 'other' === $row['state'] ? $row['status'] : $row['state'] ); ?>"><?= esc_html( $ml_status_label( $row ) ); ?></span>
						</div>

						<div class="ml-actions my-product-actions">
							<a href="<?= esc_url( get_permalink( $p ) ); ?>" class="ml-btn js-view"<?= 'publish' === $row['state'] ? '' : ' hidden'; ?>>
								<i class="fas fa-external-link-alt" aria-hidden="true"></i> <span><?= esc_html( mygun_s( 'profile.view' ) ); ?></span>
							</a>
							<?php if ( $row['edit_url'] ) : ?>
								<a href="<?= esc_url( $row['edit_url'] ); ?>" class="ml-btn ml-btn-primary">
									<i class="fas fa-edit" aria-hidden="true"></i> <span><?= esc_html( mygun_s( 'profile.edit' ) ); ?></span>
								</a>
							<?php endif; ?>
							<?php if ( 'other' !== $row['state'] ) : ?>
								<button type="button" class="ml-btn js-product-action" data-task="<?= 'hidden' === $row['state'] ? 'show' : 'hide'; ?>">
									<i class="fas <?= 'hidden' === $row['state'] ? 'fa-eye' : 'fa-eye-slash'; ?>" aria-hidden="true"></i>
									<span><?= esc_html( 'hidden' === $row['state'] ? mygun_s( 'profile.show' ) : mygun_s( 'profile.hide' ) ); ?></span>
								</button>
							<?php endif; ?>
							<button type="button" class="ml-btn ml-btn-danger js-product-action" data-task="delete">
								<i class="fas fa-trash-alt" aria-hidden="true"></i> <span><?= esc_html( mygun_s( 'profile.delete' ) ); ?></span>
							</button>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>

			<p class="ml-empty-filter" hidden><?= esc_html( mygun_s( 'my_products.nothing_in_tab' ) ); ?></p>
		<?php else : ?>
			<div class="ml-empty">
				<i class="fas fa-box-open" aria-hidden="true"></i>
				<p><?= esc_html( mygun_s( 'profile.you_have_not_added_any_products_yet' ) ); ?></p>
				<?php if ( $ml_add_url ) : ?>
					<a href="<?= esc_url( $ml_add_url ); ?>" class="ml-add-btn"><i class="fas fa-plus" aria-hidden="true"></i> <?= esc_html( mygun_s( 'common.add_product' ) ); ?></a>
				<?php endif; ?>
			</div>
		<?php endif; ?>

	</div>
</section>

<?php get_footer(); ?>
