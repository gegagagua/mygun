<?php
/* Template Name: Shop */

/*
 * Also included by taxonomy.php, so /product-category/<slug>/ and the caliber /
 * firearm type archives show the same listing with that term preselected.
 */
$shop_term = is_tax() ? get_queried_object() : null;
$shop_term = $shop_term instanceof WP_Term ? $shop_term : null;

get_header();
?>

<!--Products area start here-->
<section class="shop-page section mt-5">
    <div class="container">
        <div class="row">
            <div class="col-sm-3">
                <div class="sibebar mygun-shop-sidebar">
                    <?php
                    $shop_lang         = function_exists( 'pll_current_language' ) ? pll_current_language() : 'ka';
                    $active_shop_cat   = isset( $_GET['product_cat'] ) ? sanitize_title( wp_unslash( $_GET['product_cat'] ) ) : '';
                    if ( $shop_term && 'product_cat' === $shop_term->taxonomy ) {
                        $active_shop_cat = $shop_term->slug;
                    }
                    $shop_order_val    = isset( $_GET['shop_order'] ) ? sanitize_key( wp_unslash( $_GET['shop_order'] ) ) : 'newest';
                    if ( ! in_array( $shop_order_val, array( 'newest', 'price_asc', 'price_desc' ), true ) ) {
                        $shop_order_val = 'newest';
                    }
                    $shop_base_url     = $shop_term ? mygun_get_shop_page_url() : get_permalink();
                    $shop_optics_get        = isset( $_GET['mygun_optics'] ) ? sanitize_text_field( wp_unslash( $_GET['mygun_optics'] ) ) : '';
                    $shop_stock_included_get = isset( $_GET['mygun_stock_included'] ) ? sanitize_text_field( wp_unslash( $_GET['mygun_stock_included'] ) ) : '';
                    $shop_categories   = get_terms( array(
                        'taxonomy'   => 'product_cat',
                        'hide_empty' => false,
                        'orderby'    => 'name',
                        'order'      => 'ASC',
                    ) );
                    $mygun_tax_labels = function_exists( 'mygun_product_spec_public_tax_labels' ) ? mygun_product_spec_public_tax_labels() : array();
                    $mygun_shop_tax_order = array(
                        'mygun_charging',
                        'mygun_caliber',
                        'mygun_firearm_type',
                        'mygun_double_barrel',
                        'mygun_location',
                        'mygun_delivery',
                        'mygun_installment',
                        'mygun_item_state',
                        'mygun_seller',
                    );
                    ?>
                    <form class="mygun-shop-filters" method="get" action="<?php echo esc_url( $shop_base_url ); ?>">
                        <?php if ( $active_shop_cat !== '' ) : ?>
                            <input type="hidden" name="product_cat" value="<?php echo esc_attr( $active_shop_cat ); ?>" />
                        <?php endif; ?>

                        <div class="wighet categories">
                            <h3><?= mygun_s( 'shop.categories' ); ?></h3>
                            <ul>
                                <li>
                                    <a href="<?php echo esc_url( ! $shop_term && function_exists( 'mygun_shop_all_products_url' ) ? mygun_shop_all_products_url() : $shop_base_url ); ?>">
                                        <i class="fa fa-angle-double-right"></i><?= mygun_s( 'shop.all_products' ); ?>
                                    </a>
                                </li>
                                <?php if ( ! empty( $shop_categories ) && ! is_wp_error( $shop_categories ) ) : ?>
                                    <?php foreach ( $shop_categories as $shop_cat ) : ?>
                                        <?php
                                        $shop_cat_filter_args = function_exists( 'mygun_shop_collect_filter_query_args' ) ? mygun_shop_collect_filter_query_args() : array();
                                        unset( $shop_cat_filter_args['product_cat'] );
                                        // Plain category links go to the category's own page; the query form only carries extra filters.
                                        $shop_cat_link = $shop_cat_filter_args
                                            ? add_query_arg( array_merge( $shop_cat_filter_args, array( 'product_cat' => $shop_cat->slug ) ), $shop_base_url )
                                            : mygun_product_term_url( $shop_cat );
                                        ?>
                                        <li>
                                            <a href="<?php echo esc_url( $shop_cat_link ); ?>"<?php echo $active_shop_cat === $shop_cat->slug ? ' class="active"' : ''; ?>>
                                                <i class="fa fa-angle-double-right"></i><?php echo esc_html( $shop_cat->name ); ?>
                                                <span><?php echo function_exists( 'mygun_count_products_in_product_cat' ) ? (int) mygun_count_products_in_product_cat( $shop_cat->term_id ) : (int) $shop_cat->count; ?></span>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </ul>
                        </div>

                        <div class="wighet filter mygun-filter-optics">
                            <label class="mygun-filter-select-label" for="mygun_shop_optics"><?= mygun_s( 'common.optics' ); ?></label>
                            <select id="mygun_shop_optics" name="mygun_optics" class="mygun-filter-select widefat">
                                <option value="" <?php selected( $shop_optics_get, '' ); ?>><?= mygun_s( 'common.all' ); ?></option>
                                <option value="yes" <?php selected( $shop_optics_get, 'yes' ); ?>><?= mygun_s( 'common.yes' ); ?></option>
                                <option value="no" <?php selected( $shop_optics_get, 'no' ); ?>><?= mygun_s( 'common.no' ); ?></option>
                            </select>
                        </div>

                        <div class="wighet filter mygun-filter-stock-included">
                            <label class="mygun-filter-select-label" for="mygun_shop_stock_included"><?= mygun_s( 'common.stock' ); ?></label>
                            <select id="mygun_shop_stock_included" name="mygun_stock_included" class="mygun-filter-select widefat">
                                <option value="" <?php selected( $shop_stock_included_get, '' ); ?>><?= mygun_s( 'common.all' ); ?></option>
                                <option value="yes" <?php selected( $shop_stock_included_get, 'yes' ); ?>><?= mygun_s( 'common.yes' ); ?></option>
                                <option value="no" <?php selected( $shop_stock_included_get, 'no' ); ?>><?= mygun_s( 'common.no' ); ?></option>
                            </select>
                        </div>

                        <?php
                        foreach ( $mygun_shop_tax_order as $tax ) :
                            if ( ! taxonomy_exists( $tax ) || ! isset( $mygun_tax_labels[ $tax ] ) ) {
                                continue;
                            }
                            $terms = get_terms( array( 'taxonomy' => $tax, 'hide_empty' => false ) );
                            if ( is_wp_error( $terms ) || empty( $terms ) ) {
                                continue;
                            }
                            $sel_slugs = function_exists( 'mygun_product_spec_tax_slugs_from_request' ) ? mygun_product_spec_tax_slugs_from_request( $tax ) : array();
                            $sel_one   = ! empty( $sel_slugs ) ? $sel_slugs[0] : '';
                            if ( '' === $sel_one && $shop_term && $tax === $shop_term->taxonomy ) {
                                $sel_one = $shop_term->slug;
                            }
                            $lab       = ( isset( $mygun_tax_labels[ $tax ][ $shop_lang ] ) ? $mygun_tax_labels[ $tax ][ $shop_lang ] : $mygun_tax_labels[ $tax ]['en'] );
                            ?>
                            <div class="wighet mygun-filter-select-wrap">
                                <label class="mygun-filter-select-label" for="mygun_shop_<?php echo esc_attr( $tax ); ?>"><?php echo esc_html( $lab ); ?></label>
                                <select id="mygun_shop_<?php echo esc_attr( $tax ); ?>" name="<?php echo esc_attr( $tax ); ?>" class="mygun-filter-select widefat">
                                    <option value=""><?php echo esc_html( mygun_s( 'common.all' ) ); ?></option>
                                    <?php foreach ( $terms as $term ) : ?>
                                        <?php
                                        $tl = function_exists( 'mygun_product_spec_term_label' ) ? mygun_product_spec_term_label( $term, $shop_lang ) : $term->name;
                                        ?>
                                        <option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $sel_one, $term->slug ); ?>><?php echo esc_html( $tl ); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endforeach; ?>

                        <details class="mygun-filter-block wighet">
                            <summary><?= mygun_s( 'common.magazine_capacity' ); ?></summary>
                            <div class="mygun-range-row">
                                <input type="number" name="mygun_mag_min" min="0" step="1" placeholder="<?php echo esc_attr( mygun_s( 'shop.from' ) ); ?>" value="<?php echo isset( $_GET['mygun_mag_min'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET['mygun_mag_min'] ) ) ) : ''; ?>" />
                                <input type="number" name="mygun_mag_max" min="0" step="1" placeholder="<?php echo esc_attr( mygun_s( 'shop.to' ) ); ?>" value="<?php echo isset( $_GET['mygun_mag_max'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET['mygun_mag_max'] ) ) ) : ''; ?>" />
                            </div>
                        </details>
                        <details class="mygun-filter-block wighet">
                            <summary><?= mygun_s( 'common.length_mm' ); ?></summary>
                            <div class="mygun-range-row">
                                <input type="number" name="mygun_len_min" min="0" step="1" placeholder="<?php echo esc_attr( mygun_s( 'shop.from' ) ); ?>" value="<?php echo isset( $_GET['mygun_len_min'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET['mygun_len_min'] ) ) ) : ''; ?>" />
                                <input type="number" name="mygun_len_max" min="0" step="1" placeholder="<?php echo esc_attr( mygun_s( 'shop.to' ) ); ?>" value="<?php echo isset( $_GET['mygun_len_max'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET['mygun_len_max'] ) ) ) : ''; ?>" />
                            </div>
                        </details>
                        <details class="mygun-filter-block wighet">
                            <summary><?= mygun_s( 'common.weight_g' ); ?></summary>
                            <div class="mygun-range-row">
                                <input type="number" name="mygun_w_min" min="0" step="1" placeholder="<?php echo esc_attr( mygun_s( 'shop.from' ) ); ?>" value="<?php echo isset( $_GET['mygun_w_min'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET['mygun_w_min'] ) ) ) : ''; ?>" />
                                <input type="number" name="mygun_w_max" min="0" step="1" placeholder="<?php echo esc_attr( mygun_s( 'shop.to' ) ); ?>" value="<?php echo isset( $_GET['mygun_w_max'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET['mygun_w_max'] ) ) ) : ''; ?>" />
                            </div>
                        </details>

                        <?php
                        $body_tax = 'mygun_body';
                        if ( taxonomy_exists( $body_tax ) && isset( $mygun_tax_labels[ $body_tax ] ) ) :
                            $body_terms = get_terms( array( 'taxonomy' => $body_tax, 'hide_empty' => false ) );
                            if ( ! is_wp_error( $body_terms ) && ! empty( $body_terms ) ) :
                                $body_sel_slugs = function_exists( 'mygun_product_spec_tax_slugs_from_request' ) ? mygun_product_spec_tax_slugs_from_request( $body_tax ) : array();
                                $body_sel_one    = ! empty( $body_sel_slugs ) ? $body_sel_slugs[0] : '';
                                $body_lab        = ( isset( $mygun_tax_labels[ $body_tax ][ $shop_lang ] ) ? $mygun_tax_labels[ $body_tax ][ $shop_lang ] : $mygun_tax_labels[ $body_tax ]['en'] );
                                ?>
                            <div class="wighet mygun-filter-select-wrap mygun-filter-body-wrap">
                                <label class="mygun-filter-select-label" for="mygun_shop_body"><?php echo esc_html( $body_lab ); ?></label>
                                <select id="mygun_shop_body" name="<?php echo esc_attr( $body_tax ); ?>" class="mygun-filter-select widefat">
                                    <option value=""><?php echo esc_html( mygun_s( 'common.all' ) ); ?></option>
                                    <?php foreach ( $body_terms as $body_term ) : ?>
                                        <?php
                                        $btl = function_exists( 'mygun_product_spec_term_label' ) ? mygun_product_spec_term_label( $body_term, $shop_lang ) : $body_term->name;
                                        ?>
                                        <option value="<?php echo esc_attr( $body_term->slug ); ?>" <?php selected( $body_sel_one, $body_term->slug ); ?>><?php echo esc_html( $btl ); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                                <?php
                            endif;
                        endif;
                        ?>

                        <div class="wighet filter mygun-filter-price">
                            <h3><?= mygun_s( 'shop.filter_by_price' ); ?></h3>
                            <div class="mygun-range-row">
                                <input type="number" name="mygun_price_min" min="0" step="0.01" placeholder="<?php echo esc_attr( mygun_s( 'shop.min' ) ); ?>" value="<?php echo isset( $_GET['mygun_price_min'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET['mygun_price_min'] ) ) ) : ''; ?>" />
                                <input type="number" name="mygun_price_max" min="0" step="0.01" placeholder="<?php echo esc_attr( mygun_s( 'shop.max' ) ); ?>" value="<?php echo isset( $_GET['mygun_price_max'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET['mygun_price_max'] ) ) ) : ''; ?>" />
                            </div>
                        </div>

                        <div class="wighet filter mygun-filter-submit-wrap">
                            <button type="submit" class="btn1"><?= mygun_s( 'shop.filter' ); ?></button>
                            <?php
                            $clear_url = $shop_base_url;
                            if ( $active_shop_cat !== '' ) {
                                $clear_cat = get_term_by( 'slug', $active_shop_cat, 'product_cat' );
                                $clear_url = $clear_cat ? mygun_product_term_url( $clear_cat ) : $clear_url;
                            }
                            ?>
                            <a class="mygun-filter-clear" href="<?php echo esc_url( $clear_url ); ?>"><?= mygun_s( 'shop.clear_filters' ); ?></a>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-sm-9 pd-0">
                <?php
                $shop_paged      = max( 1, absint( get_query_var( 'paged' ) ), absint( get_query_var( 'page' ) ) );
                $shop_per_page   = 9;
                $shop_query_args = array(
                    'post_type'      => 'product',
                    'post_status'    => 'publish',
                    'posts_per_page' => $shop_per_page,
                    'orderby'        => 'date',
                    'order'          => 'DESC',
                    'paged'          => $shop_paged,
                );

                if ( ! empty( $active_shop_cat ) ) {
                    $shop_query_args['tax_query'] = array(
                        array(
                            'taxonomy'         => 'product_cat',
                            'field'            => 'slug',
                            'terms'            => $active_shop_cat,
                            'include_children' => true,
                        ),
                    );
                }

                if ( $shop_term && 'product_cat' !== $shop_term->taxonomy ) {
                    $shop_query_args['tax_query'] = array(
                        array(
                            'taxonomy' => $shop_term->taxonomy,
                            'field'    => 'term_id',
                            'terms'    => $shop_term->term_id,
                        ),
                    );
                }

                $shop_query_args = function_exists( 'mygun_shop_apply_filters_to_query' ) ? mygun_shop_apply_filters_to_query( $shop_query_args ) : $shop_query_args;
                $shop_products   = new WP_Query( $shop_query_args );
                $shop_total      = (int) $shop_products->found_posts;
                $shop_start      = $shop_total > 0 ? ( ( $shop_paged - 1 ) * $shop_per_page + 1 ) : 0;
                $shop_end        = min( $shop_paged * $shop_per_page, $shop_total );

                $shop_heading = mygun_s( 'shop.all_products_heading' );
                if ( $active_shop_cat ) {
                    $shop_heading_term = get_term_by( 'slug', $active_shop_cat, 'product_cat' );
                    if ( $shop_heading_term && ! is_wp_error( $shop_heading_term ) ) {
                        $shop_heading = $shop_heading_term->name;
                    }
                }
                ?>
                <?php
                if ( $shop_term && 'product_cat' !== $shop_term->taxonomy ) {
                    $shop_heading = mygun_product_term_heading( $shop_term );
                }
                $shop_intro_term = $shop_term;
                if ( ! $shop_intro_term && $active_shop_cat && ! empty( $shop_heading_term ) && ! is_wp_error( $shop_heading_term ) ) {
                    $shop_intro_term = $shop_heading_term;
                }
                $shop_intro = $shop_intro_term && 1 === $shop_paged ? mygun_product_term_intro( $shop_intro_term ) : '';
                ?>
                <?php if ( $shop_term ) : ?>
                    <?php mygun_product_breadcrumb( $shop_term ); ?>
                <?php endif; ?>
                <h1 class="mygun-shop-title"><?php echo esc_html( $shop_heading ); ?></h1>
                <?php if ( '' !== $shop_intro ) : ?>
                    <p class="mg-term-intro"><?php echo esc_html( $shop_intro ); ?></p>
                <?php endif; ?>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="filter-area mygun-shop-filter-bar">
                            <label class="visually-hidden" for="mygun-shop-order"><?= mygun_s( 'shop.sort_products' ); ?></label>
                            <select id="mygun-shop-order" class="mygun-shop-order-select" aria-label="<?php echo esc_attr( mygun_t( 'Sort by', 'დალაგება', 'Сортировка' ) ); ?>">
                                <option value="newest" <?php selected( $shop_order_val, 'newest' ); ?>><?= mygun_s( 'shop.newest' ); ?></option>
                                <option value="price_asc" <?php selected( $shop_order_val, 'price_asc' ); ?>><?= mygun_s( 'shop.price_low_to_high' ); ?></option>
                                <option value="price_desc" <?php selected( $shop_order_val, 'price_desc' ); ?>><?= mygun_s( 'shop.price_high_to_low' ); ?></option>
                            </select>
                            <div class="list-grid">
                                <ul class="list-inline">
                                    <li><a href="#" id="gridview" role="button" aria-label="<?php echo esc_attr( mygun_t( 'Grid view', 'ბადის ხედი', 'Сетка' ) ); ?>"><i class="fa fa-th" aria-hidden="true"></i></a></li>
                                    <li><a href="#" id="listview" role="button" aria-label="<?php echo esc_attr( mygun_t( 'List view', 'სიის ხედი', 'Список' ) ); ?>"><i class="fa fa-list" aria-hidden="true"></i></a></li>
                                </ul>
                            </div>
                            <div class="showpro">
                                <?php if ( $shop_total < 1 ) : ?>
                                    <p><span><?php echo esc_html( mygun_s( 'shop.no_products_to_show' ) ); ?></span></p>
                                <?php else : ?>
                                    <?php
                                    $shop_showing = strtr( mygun_s( 'shop.showing_start_end' ), array( '%start%' => $shop_start, '%end%' => $shop_end ) );
                                    $shop_of      = strtr( mygun_s( 'shop.of_total_results' ), array( '%total%' => $shop_total ) );
                                    ?>
                                    <p><span><?php echo esc_html( $shop_showing ); ?></span> <?php echo esc_html( $shop_of ); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 ">
                        <div class="row mygun-shop-grid">
                            <?php
                            if ( $shop_products->have_posts() ) :
                                while ( $shop_products->have_posts() ) :
                                    $shop_products->the_post();
                                    $shop_product_price = get_post_meta( get_the_ID(), '_product_price', true );
                                    if ( $shop_product_price === '' || $shop_product_price === false ) {
                                        $shop_product_price = get_post_meta( get_the_ID(), '_price', true );
                                    }
                                    $shop_product_desc = get_the_excerpt();
                                    if ( empty( $shop_product_desc ) ) {
                                        $shop_product_desc = wp_trim_words( wp_strip_all_tags( get_the_content() ), 22, '...' );
                                    }
                                    ?>
                                    <div class="col-sm-4 products">
                                        <?= mygun_product_card_overlay( get_the_ID() ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in helper. ?>
                                        <figure>
                                            <a href="<?php the_permalink(); ?>">
                                                <?php if ( has_post_thumbnail() ) : ?>
                                                    <?php the_post_thumbnail( 'medium_large', array( 'alt' => get_the_title() ) ); ?>
                                                <?php else : ?>
                                                    <img src="<?php echo esc_url( mygun_placeholder_product_image() ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" />
                                                <?php endif; ?>
                                            </a>
                                        </figure>
                                        <div class="contents">
                                            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                            <p><?php echo esc_html( $shop_product_desc ); ?></p>
                                            <span>
                                                <?php
                                                if ( $shop_product_price !== '' && $shop_product_price !== false ) {
                                                    echo esc_html( $shop_product_price ) . ' ₾';
                                                } else {
                                                    echo mygun_s( 'common.price_on_request' );
                                                }
                                                ?>
                                            </span>
                                            <a href="<?php the_permalink(); ?>" class="btn4"><?= mygun_s( 'common.view_product' ); ?></a>
                                        </div>
                                    </div>
                                    <?php
                                endwhile;
                                wp_reset_postdata();
                            else :
                                ?>
                                <div class="col-sm-12">
                                    <p class="text-center" style="padding: 20px 0; color:#aaa;">
                                        <?= mygun_s( 'shop.no_products_found' ); ?>
                                    </p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="paginations">
                            <?php
                            $shop_pagination_add_args = function_exists( 'mygun_shop_collect_filter_query_args' ) ? mygun_shop_collect_filter_query_args() : array();
                            if ( isset( $shop_products ) && $shop_products->max_num_pages > 1 ) :
                                $shop_pagination_links = paginate_links( array(
                                    'base'      => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
                                    'current'   => $shop_paged,
                                    'total'     => (int) $shop_products->max_num_pages,
                                    'type'      => 'array',
                                    'prev_text' => '<span>' . ( mygun_s( 'common.previous' ) ) . '</span>',
                                    'next_text' => '<span>' . ( mygun_s( 'common.next' ) ) . '</span>',
                                    'add_args'  => $shop_pagination_add_args,
                                ) );
                                if ( ! empty( $shop_pagination_links ) ) :
                                    ?>
                                    <ul>
                                        <?php foreach ( $shop_pagination_links as $shop_pagination_link ) : ?>
                                            <li><?php echo wp_kses_post( $shop_pagination_link ); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <?php
                                endif;
                            endif;
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--Products area end here-->

<?php get_footer(); ?>
