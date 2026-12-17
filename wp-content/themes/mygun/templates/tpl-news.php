<?php
/* Template Name: News */

get_header();

$paged = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;

// Category filter (?news_cat=slug), validated against the core `category` taxonomy.
$active_cat = isset( $_GET['news_cat'] ) ? sanitize_title( wp_unslash( $_GET['news_cat'] ) ) : '';
$active_term = $active_cat ? get_term_by( 'slug', $active_cat, 'category' ) : false;
if ( ! $active_term || is_wp_error( $active_term ) ) {
	$active_cat = '';
}

$per_page = 9;

$args = array(
	'post_type'      => 'post',
	'posts_per_page' => $per_page,
	'paged'          => $paged,
	'post_status'    => 'publish',
	'orderby'        => 'date',
	'order'          => 'DESC',
	'ignore_sticky_posts' => true,
);
if ( $active_cat ) {
	$args['category_name'] = $active_cat;
}

$news_query = new WP_Query( $args );

// The newest article leads the page as a wide feature — but only on page 1 of
// the unfiltered list, so filtered views stay a plain, predictable grid.
$has_feature = ( 1 === (int) $paged && ! $active_cat && $news_query->post_count > 3 );

/** Categories that actually hold published posts, for the filter bar. */
$news_cats = get_categories( array(
	'hide_empty' => true,
	'orderby'    => 'name',
) );

$news_page_url = get_permalink();

?>

<!--Breadcrumb area start here-->
<section class="mygun-page-hero">
	<div class="container">
		<h1><?php echo esc_html( mygun_s( 'common.news' ) ); ?></h1>
		<p class="mygun-page-hero-sub"><?php echo esc_html( mygun_s( 'news.latest_news_and_updates' ) ); ?></p>
		<p class="mygun-breadcrumb">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( mygun_s( 'common.home' ) ); ?></a>
			<span>/</span> <?php echo esc_html( mygun_s( 'common.news' ) ); ?>
		</p>
	</div>
</section>
<!--Breadcrumb area end here-->

<!-- News Listing area -->
<section class="news-area section">
	<div class="container">

		<?php if ( $news_cats ) : ?>
			<nav class="news-filter" aria-label="<?php echo esc_attr( mygun_s( 'common.category' ) ); ?>">
				<a class="news-filter-chip<?php echo $active_cat ? '' : ' is-active'; ?>" href="<?php echo esc_url( $news_page_url ); ?>">
					<?php echo esc_html( mygun_s( 'news.all_news' ) ); ?>
				</a>
				<?php foreach ( $news_cats as $cat ) : ?>
					<a class="news-filter-chip<?php echo ( $active_cat === $cat->slug ) ? ' is-active' : ''; ?>"
					   href="<?php echo esc_url( add_query_arg( 'news_cat', $cat->slug, $news_page_url ) ); ?>">
						<?php echo esc_html( $cat->name ); ?>
						<span class="news-filter-count"><?php echo (int) $cat->count; ?></span>
					</a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<?php if ( $news_query->have_posts() ) : ?>
			<div class="row news-grid">
				<?php
				$i = 0;
				while ( $news_query->have_posts() ) :
					$news_query->the_post();
					$is_feature = ( $has_feature && 0 === $i );
					?>
					<div class="<?php echo $is_feature ? 'col-12' : 'col-md-4 col-sm-6'; ?>">
						<?php mygun_news_card( get_the_ID(), $is_feature ); ?>
					</div>
					<?php
					$i++;
				endwhile;
				?>
			</div>

			<?php if ( $news_query->max_num_pages > 1 ) : ?>
				<div class="news-pagination">
					<?php
					echo paginate_links( array(
						'total'     => $news_query->max_num_pages,
						'current'   => $paged,
						'prev_text' => '<i class="fas fa-chevron-left"></i>',
						'next_text' => '<i class="fas fa-chevron-right"></i>',
						'add_args'  => $active_cat ? array( 'news_cat' => $active_cat ) : false,
					));
					?>
				</div>
			<?php endif; ?>

			<?php wp_reset_postdata(); ?>

		<?php else : ?>
			<div class="no-news-msg">
				<i class="fas fa-newspaper"></i>
				<p><?php echo esc_html( mygun_s( 'news.no_news_articles_found' ) ); ?></p>
				<span class="no-news-hint"><?php echo esc_html( mygun_s( 'news.no_news_hint' ) ); ?></span>
				<?php if ( $active_cat ) : ?>
					<a class="btn3 no-news-back" href="<?php echo esc_url( $news_page_url ); ?>">
						<?php echo esc_html( mygun_s( 'news.all_news' ) ); ?> <i class="fas fa-arrow-right"></i>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>

	</div>
</section>

<?php get_footer(); ?>
