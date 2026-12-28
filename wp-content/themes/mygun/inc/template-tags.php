<?php
/**
 * Custom template tags for this theme
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package mygun
 */

if ( ! function_exists( 'mygun_posted_on' ) ) :
	/**
	 * Prints HTML with meta information for the current post-date/time.
	 */
	function mygun_posted_on() {
		$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
		if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
			$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
		}

		$time_string = sprintf(
			$time_string,
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() ),
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( get_the_modified_date() )
		);

		$posted_on = sprintf(
			/* translators: %s: post date. */
			esc_html( mygun_s( 'misc.posted_on' ) ),
			'<a href="' . esc_url( get_permalink() ) . '" rel="bookmark">' . $time_string . '</a>'
		);

		echo '<span class="posted-on">' . $posted_on . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	}
endif;

if ( ! function_exists( 'mygun_posted_by' ) ) :
	/**
	 * Prints HTML with meta information for the current author.
	 */
	function mygun_posted_by() {
		$byline = sprintf(
			/* translators: %s: post author. */
			esc_html( mygun_s( 'misc.by_author' ) ),
			'<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>'
		);

		echo '<span class="byline"> ' . $byline . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	}
endif;

if ( ! function_exists( 'mygun_entry_footer' ) ) :
	/**
	 * Prints HTML with meta information for the categories, tags and comments.
	 */
	function mygun_entry_footer() {
		// Hide category and tag text for pages.
		if ( 'post' === get_post_type() ) {
			/* translators: used between list items, there is a space after the comma */
			$categories_list = get_the_category_list( ', ' );
			if ( $categories_list ) {
				/* translators: 1: list of categories. */
				printf( '<span class="cat-links">' . esc_html( mygun_s( 'misc.posted_in' ) ) . '</span>', $categories_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}

			/* translators: used between list items, there is a space after the comma */
			$tags_list = get_the_tag_list( '', ', ' );
			if ( $tags_list ) {
				/* translators: 1: list of tags. */
				printf( '<span class="tags-links">' . esc_html( mygun_s( 'misc.tagged' ) ) . '</span>', $tags_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
		}

		if ( ! is_single() && ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
			echo '<span class="comments-link">';
			comments_popup_link(
				sprintf(
					wp_kses(
						/* translators: %s: post title */
						wp_kses( mygun_s( 'misc.leave_a_comment' ), mygun_strings_allowed_html() ),
						array(
							'span' => array(
								'class' => array(),
							),
						)
					),
					wp_kses_post( get_the_title() )
				)
			);
			echo '</span>';
		}

		edit_post_link(
			sprintf(
				wp_kses(
					/* translators: %s: Name of current post. Only visible to screen readers */
					wp_kses( mygun_s( 'misc.edit_item' ), mygun_strings_allowed_html() ),
					array(
						'span' => array(
							'class' => array(),
						),
					)
				),
				wp_kses_post( get_the_title() )
			),
			'<span class="edit-link">',
			'</span>'
		);
	}
endif;

if ( ! function_exists( 'mygun_post_thumbnail' ) ) :
	/**
	 * Displays an optional post thumbnail.
	 *
	 * Wraps the post thumbnail in an anchor element on index views, or a div
	 * element when on single views.
	 */
	function mygun_post_thumbnail() {
		if ( post_password_required() || is_attachment() || ! has_post_thumbnail() ) {
			return;
		}

		if ( is_singular() ) :
			?>

			<div class="post-thumbnail">
				<?php the_post_thumbnail(); ?>
			</div><!-- .post-thumbnail -->

		<?php else : ?>

			<a class="post-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
				<?php
					the_post_thumbnail(
						'post-thumbnail',
						array(
							'alt' => the_title_attribute(
								array(
									'echo' => false,
								)
							),
						)
					);
				?>
			</a>

			<?php
		endif; // End is_singular().
	}
endif;

if ( ! function_exists( 'wp_body_open' ) ) :
	/**
	 * Shim for sites older than 5.2.
	 *
	 * @link https://core.trac.wordpress.org/ticket/12563
	 */
	function wp_body_open() {
		do_action( 'wp_body_open' );
	}
endif;

/**
 * Byline for news: articles posted from the default admin account are signed by the site.
 *
 * @param string $name Author display name.
 * @return string
 */
function mygun_news_author_name( $name ) {
	return in_array( strtolower( trim( (string) $name ) ), array( '', 'admin', 'administrator' ), true ) ? get_bloginfo( 'name' ) : $name;
}

if ( ! function_exists( 'mygun_news_card' ) ) :
/**
 * One news card.
 *
 * @param int  $post_id Post to render.
 * @param bool $wide    Render the wide feature variant.
 */
function mygun_news_card( $post_id, $wide = false ) {
	$cats     = get_the_terms( $post_id, 'category' );
	$cat_name = ( $cats && ! is_wp_error( $cats ) ) ? $cats[0]->name : '';
	$thumb    = $wide ? 'news-single' : 'news-thumb';
	?>
	<article class="news-card<?php echo $wide ? ' news-card--feature' : ''; ?>">
		<div class="news-card-thumb">
			<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>">
				<?php if ( has_post_thumbnail( $post_id ) ) : ?>
					<?php echo get_the_post_thumbnail( $post_id, $thumb ); ?>
				<?php else : ?>
					<div class="news-no-thumb"><i class="fas fa-newspaper"></i></div>
				<?php endif; ?>
			</a>
			<?php if ( $cat_name ) : ?>
				<span class="news-card-cat"><?php echo esc_html( $cat_name ); ?></span>
			<?php endif; ?>
			<?php if ( $wide ) : ?>
				<span class="news-card-flag"><?php echo esc_html( mygun_s( 'news.featured' ) ); ?></span>
			<?php endif; ?>
		</div>
		<div class="news-card-body">
			<div class="news-card-date">
				<i class="far fa-calendar-alt"></i> <?php echo esc_html( get_the_date( 'd.m.Y', $post_id ) ); ?>
				<span class="news-card-author"><i class="far fa-user"></i> <?php echo esc_html( mygun_news_author_name( get_the_author_meta( 'display_name', get_post_field( 'post_author', $post_id ) ) ) ); ?></span>
			</div>
			<h3 class="news-card-title">
				<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>"><?php echo esc_html( get_the_title( $post_id ) ); ?></a>
			</h3>
			<p class="news-card-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt( $post_id ), $wide ? 34 : 18, '…' ) ); ?></p>
			<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" class="news-card-link">
				<?php echo esc_html( mygun_s( 'common.read_more_2' ) ); ?> <i class="fas fa-arrow-right"></i>
			</a>
		</div>
	</article>
	<?php
}
endif;
