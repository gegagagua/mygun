<?php
/**
 * The template for displaying archive pages.
 *
 * Post archives (category / tag / date / author) reuse the News listing design
 * so every route into an article looks the same. Anything else falls back to
 * the plain loop.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package mygun
 */

get_header();

$mygun_news_page     = get_pages( array( 'meta_key' => '_wp_page_template', 'meta_value' => 'templates/tpl-news.php', 'number' => 1 ) );
$mygun_news_page_url = ! empty( $mygun_news_page ) ? get_permalink( $mygun_news_page[0]->ID ) : home_url( '/' );

?>

<!--Breadcrumb area start here-->
<section class="mygun-page-hero">
	<div class="container">
		<h1><?php echo wp_kses_post( get_the_archive_title() ); ?></h1>
		<?php the_archive_description( '<p class="mygun-page-hero-sub">', '</p>' ); ?>
		<p class="mygun-breadcrumb">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( mygun_s( 'common.home' ) ); ?></a>
			<span>/</span>
			<a href="<?php echo esc_url( $mygun_news_page_url ); ?>"><?php echo esc_html( mygun_s( 'common.news' ) ); ?></a>
		</p>
	</div>
</section>
<!--Breadcrumb area end here-->

<section class="news-area section">
	<div class="container">

		<?php if ( have_posts() ) : ?>
			<div class="row news-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<div class="col-md-4 col-sm-6">
						<?php mygun_news_card( get_the_ID() ); ?>
					</div>
				<?php endwhile; ?>
			</div>

			<?php
			$mygun_pages = (int) $GLOBALS['wp_query']->max_num_pages;
			if ( $mygun_pages > 1 ) :
				?>
				<div class="news-pagination">
					<?php
					echo paginate_links( array(
						'prev_text' => '<i class="fas fa-chevron-left"></i>',
						'next_text' => '<i class="fas fa-chevron-right"></i>',
					));
					?>
				</div>
			<?php endif; ?>

		<?php else : ?>
			<div class="no-news-msg">
				<i class="fas fa-newspaper"></i>
				<p><?php echo esc_html( mygun_s( 'news.no_news_articles_found' ) ); ?></p>
				<span class="no-news-hint"><?php echo esc_html( mygun_s( 'news.no_news_hint' ) ); ?></span>
				<a class="btn3 no-news-back" href="<?php echo esc_url( $mygun_news_page_url ); ?>">
					<?php echo esc_html( mygun_s( 'news.all_news' ) ); ?> <i class="fas fa-arrow-right"></i>
				</a>
			</div>
		<?php endif; ?>

	</div>
</section>

<?php
get_footer();
