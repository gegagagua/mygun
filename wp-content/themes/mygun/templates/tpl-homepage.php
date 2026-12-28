<?php
/* Template Name: Homepage */

$home_shop_url = function_exists( 'mygun_get_shop_page_url' ) ? mygun_get_shop_page_url() : home_url( '/shop/' );
$home_news_url = mygun_page_url_by_template( 'templates/tpl-news.php' ) ?: home_url( '/news/' );

/* ------------------------------------------------------------------ *
 * Hero slides — managed in MyGun Content → Homepage — Hero Slider.
 * ------------------------------------------------------------------ */
$hero_slides = array();
foreach ( mygun_opt_rows( 'hero_slides' ) as $row ) {
	$hero_image = mygun_row_img( $row, 'image', 'full' );
	$hero_slides[] = array(
		'image'     => $hero_image,
		'thumb'     => mygun_row_img( $row, 'image', 'medium', $hero_image ),
		'title'     => mygun_row( $row, 'title' ),
		'subtitle'  => mygun_row( $row, 'subtitle' ),
		'btn1_text' => mygun_row( $row, 'btn1_text' ),
		'btn1_url'  => mygun_row( $row, 'btn1_url', $home_shop_url ),
		'btn2_text' => mygun_row( $row, 'btn2_text' ),
		'btn2_url'  => mygun_row( $row, 'btn2_url', $home_news_url ),
		'align'     => mygun_row( $row, 'align', 'text-center' ),
		'img'       => mygun_responsive_image( $hero_image ),
	);
}

// The first slide is the LCP element: preload it before any CSS.
if ( ! empty( $hero_slides[0]['img']['src'] ) ) {
	$mygun_hero_preload = array(
		'src'    => $hero_slides[0]['img']['src'],
		'srcset' => $hero_slides[0]['img']['srcset'],
		'sizes'  => '100vw',
	);
	add_filter(
		'mygun_preload_image',
		static function () use ( $mygun_hero_preload ) {
			return $mygun_hero_preload;
		}
	);
}

get_header();
?>

<!--Slider area start here-->
<section class="slider-area mg-hero" aria-roledescription="carousel" aria-label="<?php echo esc_attr( mygun_t( 'Featured', 'გამორჩეული', 'Избранное' ) ); ?>">
    <div class="item-content mg-hero-track">
        <?php foreach ( $hero_slides as $idx => $s ) : ?>
        <div class="item-slider mg-hero-slide<?php echo 0 === $idx ? ' is-active' : ''; ?>" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr( ( $idx + 1 ) . ' / ' . count( $hero_slides ) ); ?>"<?php echo 0 === $idx ? '' : ' aria-hidden="true"'; ?>>
            <?php if ( $s['img']['src'] ) : ?>
            <img class="mg-hero-img" src="<?php echo esc_url( $s['img']['src'] ); ?>"<?php if ( $s['img']['srcset'] ) : ?> srcset="<?php echo esc_attr( $s['img']['srcset'] ); ?>" sizes="100vw"<?php endif; ?><?php if ( $s['img']['depth'] ) : ?> data-depth="<?php echo esc_url( $s['img']['depth'] ); ?>"<?php endif; ?> alt=""<?php echo 0 === $idx ? ' fetchpriority="high" loading="eager"' : ' loading="lazy"'; ?>>
            <?php endif; ?>
            <div class="slider_section_overlay"></div>
            <div class="container position-relative mg-hero-inner">
                <div class="contents mg-hero-content <?php echo esc_attr( $s['align'] ); ?>">
                    <h2 class="hero-title"><?php echo esc_html( $s['title'] ); ?></h2>
                    <p><?php echo esc_html( $s['subtitle'] ); ?></p>
                    <div class="buttons">
                        <?php if ( $s['btn1_text'] ) : ?><a href="<?php echo esc_url( $s['btn1_url'] ); ?>" class="btn1"><?php echo esc_html( $s['btn1_text'] ); ?></a><?php endif; ?>
                        <?php if ( $s['btn2_text'] ) : ?><a href="<?php echo esc_url( $s['btn2_url'] ); ?>" class="btn2"><?php echo esc_html( $s['btn2_text'] ); ?></a><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php if ( count( $hero_slides ) > 1 ) : ?>
    <div class="mg-hero-controls container">
        <div class="item-thumbnail mg-hero-tabs" role="tablist">
            <?php foreach ( $hero_slides as $idx => $s ) : ?>
            <button type="button" class="mg-hero-tab<?php echo 0 === $idx ? ' is-active' : ''; ?>" role="tab" aria-selected="<?php echo 0 === $idx ? 'true' : 'false'; ?>" data-slide-index="<?php echo (int) $idx; ?>">
                <span class="mg-hero-tab-num"><?php echo esc_html( sprintf( '%02d', $idx + 1 ) ); ?></span>
                <span class="mg-hero-tab-title"><?php echo esc_html( $s['title'] ); ?></span>
                <span class="mg-hero-tab-bar" aria-hidden="true"><i></i></span>
            </button>
            <?php endforeach; ?>
        </div>
        <div class="mg-hero-arrows">
            <button type="button" class="mg-hero-prev" aria-label="<?php echo esc_attr( mygun_t( 'Previous', 'წინა', 'Назад' ) ); ?>"><i class="fas fa-arrow-left" aria-hidden="true"></i></button>
            <button type="button" class="mg-hero-next" aria-label="<?php echo esc_attr( mygun_t( 'Next', 'შემდეგი', 'Далее' ) ); ?>"><i class="fas fa-arrow-right" aria-hidden="true"></i></button>
        </div>
    </div>
    <?php endif; ?>
    <div class="mg-hero-scroll" aria-hidden="true"><span></span></div>
</section>
<!--Slider area end here-->

<!--Products area start here-->
<section class="products-area section">
    <div class="container">
        <?php
        $home_latest_products = new WP_Query(
            array(
                'post_type'           => 'product',
                'post_status'         => 'publish',
                'posts_per_page'      => 12,
                'orderby'             => 'date',
                'order'               => 'DESC',
                'no_found_rows'       => true,
                'ignore_sticky_posts' => true,
            )
        );
        ?>
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="section-heading">
                    <h1 class="mg-home-h1"><?php echo esc_html( mygun_s( 'seo.home_h1' ) ); ?></h1>
                    <h2><?php echo esc_html( mygun_opt( 'products_heading', mygun_s( 'home.our_products' ) ) ); ?></h2>
                    <p><?php echo esc_html( mygun_opt( 'products_subheading', mygun_s( 'home.all_modern_weapon_enthusiasts_can_appreciate' ) ) ); ?></p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-sm-12 pro-ctg">
                <div class="row">
                    <?php
                    $home_product_terms = get_terms( array(
                        'taxonomy'   => 'product_cat',
                        'hide_empty' => false,
                        'number'     => 4,
                        'orderby'    => 'count',
                        'order'      => 'DESC',
                    ) );

                    if ( ! empty( $home_product_terms ) && ! is_wp_error( $home_product_terms ) ) :
                        foreach ( $home_product_terms as $cat_index => $home_term ) :
                            $cat_display_name = $home_term->name;
                            $term_icon_meta = get_term_meta( $home_term->term_id, 'icon', true );
                            if ( empty( $term_icon_meta ) ) { $term_icon_meta = get_term_meta( $home_term->term_id, 'thumbnail_id', true ); }

                            $cat_icon_url = '';
                            if ( is_numeric( $term_icon_meta ) ) {
                                $cat_icon_url = wp_get_attachment_image_url( (int) $term_icon_meta, 'medium' );
                            } elseif ( is_string( $term_icon_meta ) && filter_var( $term_icon_meta, FILTER_VALIDATE_URL ) ) {
                                $cat_icon_url = $term_icon_meta;
                            }
                            // No icon of its own: show the newest product photo from the category.
                            $cat_is_photo = false;
                            if ( empty( $cat_icon_url ) ) {
                                $cat_photo = get_posts( array(
                                    'post_type'      => 'product',
                                    'post_status'    => 'publish',
                                    'posts_per_page' => 1,
                                    'fields'         => 'ids',
                                    'no_found_rows'  => true,
                                    'lang'           => '',
                                    'meta_key'       => '_thumbnail_id',
                                    'tax_query'      => array( array( 'taxonomy' => 'product_cat', 'terms' => $home_term->term_id ) ),
                                ) );
                                $cat_icon_url = $cat_photo ? (string) get_the_post_thumbnail_url( $cat_photo[0], 'medium_large' ) : '';
                                $cat_is_photo = '' !== $cat_icon_url;
                            }
                            if ( empty( $cat_icon_url ) ) {
                                $cat_icon_url = mygun_placeholder_product_image();
                            }
                            $cat_link = mygun_product_term_url( $home_term );
                            $cat_cnt  = function_exists( 'mygun_count_products_in_product_cat' ) ? mygun_count_products_in_product_cat( $home_term->term_id ) : (int) $home_term->count;
                    ?>
                    <div class="col-md-3 col-sm-6">
                        <a href="<?php echo esc_url( $cat_link ); ?>" class="mygun-home-cat-card-link">
                            <div class="catagories-lists<?php echo $cat_is_photo ? ' is-photo' : ''; ?>">
                                <div class="contents">
                                    <span class="mygun-home-cat-count" aria-label="<?php echo esc_attr( mygun_s( 'home.products' ) ); ?>"><?php echo esc_html( (string) $cat_cnt ); ?></span>
                                    <figure><img src="<?php echo esc_url( $cat_icon_url ); ?>" alt="<?php echo esc_attr( $cat_display_name ); ?>" /></figure>
                                    <h3><?php echo esc_html( $cat_display_name ); ?></h3>
                                </div>
                            </div>
                        </a>
                    </div>
                    <?php
                        endforeach;
                    endif;
                    ?>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-sm-12 pd-0">
                <?php if ( $home_latest_products->have_posts() ) : ?>
                <div class="pro-sliders mygun-home-latest-products">
                    <?php
                    $home_pl_def = mygun_placeholder_product_image();
                    while ( $home_latest_products->have_posts() ) :
                        $home_latest_products->the_post();
                        $hp_id    = get_the_ID();
                        $hp_title = get_the_title();
                        $hp_link  = get_permalink( $hp_id );

                        $hp_price = get_post_meta( $hp_id, '_price', true );
                        if ( '' === $hp_price || null === $hp_price ) { $hp_price = get_post_meta( $hp_id, '_regular_price', true ); }
                        if ( '' === $hp_price || null === $hp_price ) { $hp_price = get_post_meta( $hp_id, '_product_price', true ); }
                        $hp_price_disp = ( '' !== $hp_price && null !== $hp_price && is_numeric( $hp_price ) )
                            ? number_format_i18n( (float) $hp_price, 0 ) . ' ₾'
                            : mygun_s( 'common.price_on_request' );

                        $hp_thumb = get_the_post_thumbnail_url( $hp_id, 'large' );
                        if ( ! $hp_thumb ) { $hp_thumb = $home_pl_def; }
                    ?>
                    <div class="col-sm-12">
                        <div class="products mygun-home-product-card">
                            <?= mygun_product_card_overlay( $hp_id ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in helper. ?>
                            <a href="<?php echo esc_url( $hp_link ); ?>" class="mygun-home-product-thumb-link">
                                <figure><?php
                                $hp_thumb_id = get_post_thumbnail_id( $hp_id );
                                if ( $hp_thumb_id ) {
                                    echo wp_get_attachment_image( $hp_thumb_id, 'medium_large', false, array( 'alt' => $hp_title, 'sizes' => '(max-width: 575px) 80vw, (max-width: 991px) 45vw, 300px' ) );
                                } else {
                                    echo '<img src="' . esc_url( $hp_thumb ) . '" alt="' . esc_attr( $hp_title ) . '" />';
                                }
                                ?></figure>
                            </a>
                            <div class="contents">
                                <h3><a href="<?php echo esc_url( $hp_link ); ?>"><?php echo esc_html( $hp_title ); ?></a></h3>
                                <span><?php echo esc_html( $hp_price_disp ); ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
                <?php else : ?>
                    <p class="mygun-home-no-products text-center"><?php echo esc_html( mygun_s( 'home.no_products_listed_yet' ) ); ?></p>
                <?php endif; ?>
            </div>
            <div class="col-md-12 col-sm-12">
                <div class="load-btn text-center">
                    <a href="<?php echo esc_url( $home_shop_url ); ?>" class="btn1"><?php echo esc_html( mygun_opt( 'products_btn', mygun_s( 'home.view_all' ) ) ); ?></a>
                </div>
            </div>
        </div>
    </div>
</section>
<!--Products area end here-->

<!--Optic scene start here: scrolling turns the scope and looks through it (assets/js/src/mygun-3d.js)-->
<?php
$optic_term = get_term_by( 'slug', 'optics', 'product_cat' );
$optic_url  = $optic_term ? mygun_product_term_url( $optic_term ) : $home_shop_url;
?>
<section class="mg-optic" aria-labelledby="mg-optic-title">
    <div class="mg-optic-stage">
        <canvas class="mg-optic-canvas" aria-hidden="true"></canvas>
        <svg class="mg-optic-reticle" viewBox="-200 -200 400 400" aria-hidden="true">
            <circle r="150"/><circle r="2.2" class="dot"/>
            <path d="M-198 0H-14M14 0H198M0-198V-14M0 14V198"/>
            <path class="mil" d="M-120-5v10M-100-5v10M-80-5v10M-60-5v10M-40-5v10M40-5v10M60-5v10M80-5v10M100-5v10M120-5v10M-5-120h10M-5-100h10M-5-80h10M-5-60h10M-5-40h10M-9 40h18M-5 60h10M-9 80h18M-5 100h10M-9 120h18"/>
        </svg>
        <div class="container mg-optic-copy mg-optic-intro">
            <h2 id="mg-optic-title"><?php echo esc_html( mygun_t( 'Look closer', 'შეხედე ახლოდან', 'Посмотрите ближе' ) ); ?></h2>
            <p><?php echo esc_html( mygun_t( 'Scroll down and look through the scope.', 'ჩამოსქროლე და გაიხედე ოპტიკურ სამიზნეში.', 'Прокрутите вниз и загляните в прицел.' ) ); ?></p>
        </div>
        <div class="container mg-optic-copy mg-optic-outro">
            <p class="mg-optic-line"><?php echo esc_html( mygun_t( 'Distance is no obstacle', 'მანძილი აღარ არის დაბრკოლება', 'Расстояние не помеха' ) ); ?></p>
            <p><?php echo esc_html( mygun_t( 'Scopes and sights from sellers across Georgia.', 'ოპტიკური სამიზნეები გამყიდველებისგან მთელი საქართველოდან.', 'Прицелы и оптика от продавцов по всей Грузии.' ) ); ?></p>
            <a href="<?php echo esc_url( $optic_url ); ?>" class="btn1"><?php echo esc_html( mygun_t( 'View optics', 'ოპტიკის ნახვა', 'Смотреть оптику' ) ); ?></a>
        </div>
    </div>
</section>
<!--Optic scene end here-->

<!--About area start here-->
<section class="about-area section">
    <div class="container">
        <div class="row">
            <div class="col-md-7 col-sm-12">
                <div class="section-heading2">
                    <h2><?php echo esc_html( mygun_opt( 'about_heading', mygun_s( 'home.who_we_are' ) ) ); ?></h2>
                </div>
                <div class="about-contents">
                    <p><?php echo esc_html( mygun_opt( 'about_text1', mygun_s( 'home.with_state_of_the_art_indoor_training_facili' ) ) ); ?></p>
                    <blockquote><?php echo esc_html( mygun_opt( 'about_quote', mygun_s( 'home.this_platform_modernizes_the_purchasing_proc' ) ) ); ?></blockquote>
                    <p><?php echo esc_html( mygun_opt( 'about_text2', mygun_s( 'home.our_experienced_team_provides_broad_services' ) ) ); ?></p>
                    <div class="buttons">
                        <a href="<?php echo esc_url( mygun_opt_raw( 'about_btn1_url', '' ) ?: $home_news_url ); ?>" class="btn1"><?php echo esc_html( mygun_opt( 'about_btn1_text', mygun_s( 'common.read_more' ) ) ); ?></a>
                        <a href="<?php echo esc_url( mygun_opt_raw( 'about_btn2_url', '' ) ?: $home_shop_url ); ?>" class="btn2"><?php echo esc_html( mygun_opt( 'about_btn2_text', mygun_s( 'common.shop' ) ) ); ?></a>
                    </div>
                </div>
            </div>
            <div class="col-md-5 col-sm-12">
                <div class="about-cata">
                    <?php
                    foreach ( mygun_opt_rows( 'about_services' ) as $service ) :
                        $s_title = mygun_row( $service, 'title' );
                        $s_url   = mygun_row( $service, 'url', '#' );
                        $s_icon  = mygun_row_img( $service, 'icon', 'medium' );
                    ?>
                    <div class="cata-list">
                        <div class="dbox">
                            <div class="dleft">
                                <div class="content">
                                    <h3 class="cata-title"><?php echo esc_html( $s_title ); ?></h3>
                                    <a href="<?php echo esc_url( $s_url ); ?>" class="btn3"><?php echo esc_html( mygun_s( 'common.read_more' ) ); ?> <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                            <div class="dright">
                                <div class="cate-ico"><img src="<?php echo esc_url( $s_icon ); ?>" alt="<?php echo esc_attr( $s_title ); ?>" /></div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<!--About area end here-->

<!--Gallery area start here-->
<section class="gallery-area section2 section position-relative">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="section-heading">
                    <h2><?php echo esc_html( mygun_opt( 'gallery_heading', mygun_s( 'home.video_gallery' ) ) ); ?></h2>
                    <p><?php echo esc_html( mygun_opt( 'gallery_subheading', mygun_s( 'home.watch_our_latest_weapon_showcases_and_video' ) ) ); ?></p>
                </div>
            </div>
        </div>
        <div class="gallery row">
            <?php
            // The first two images render wide, the rest three-up.
            foreach ( mygun_opt_rows( 'gallery_items' ) as $gi_index => $g_item ) :
                $g_img    = mygun_row_img( $g_item, 'image', 'large' );
                $g_full   = mygun_row_img( $g_item, 'image', 'full', $g_img );
                $g_title  = mygun_row( $g_item, 'title' );
                $g_desc   = mygun_row( $g_item, 'desc' );
                $g_col    = $gi_index < 2 ? 'col-md-6' : 'col-md-4';
                if ( '' === $g_img ) {
                    continue;
                }
            ?>
            <div class="<?php echo esc_attr( $g_col ); ?> col-sm-6 col-xs-12">
                <div class="gimg">
                    <figure>
                        <a href="<?php echo esc_url( $g_full ); ?>">
                            <img src="<?php echo esc_url( $g_img ); ?>" alt="<?php echo esc_attr( $g_title ); ?>" />
                            <div class="con-pop"><span><i class="fas fa-search"></i></span></div>
                        </a>
                        <div class="content">
                            <h3><?php echo esc_html( $g_title ); ?></h3>
                            <p><?php echo esc_html( $g_desc ); ?></p>
                        </div>
                    </figure>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<!--Gallery area end here-->

<!--Training area Start here-->
<?php
$training_enabled = mygun_opt_raw( 'training_enabled', '0' ) === '1';
$training_phone   = mygun_opt_raw( 'training_phone', '' );
if ( '' === trim( (string) $training_phone ) ) {
	$training_phone = mygun_opt_raw( 'contact_phone', '' );
}
?>
<section class="training-area section af">
    <div class="container">
        <?php if ( ! $training_enabled ) : ?>
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <p class="mygun-training-soon-banner" role="status"><?php echo esc_html( mygun_opt( 'training_badge', mygun_s( 'home.coming_soon' ) ) ); ?></p>
            </div>
        </div>
        <?php endif; ?>
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="training-forms">
                    <form action="#" method="post" onsubmit="return false;">
                        <fieldset <?php echo $training_enabled ? '' : 'disabled'; ?> class="<?php echo $training_enabled ? '' : 'mygun-training-form-disabled'; ?>" aria-disabled="<?php echo $training_enabled ? 'false' : 'true'; ?>">
                        <fieldset><input type="text" placeholder="<?php echo esc_attr( mygun_s( 'home.full_name' ) ); ?>" aria-label="<?php echo esc_attr( mygun_s( 'home.full_name' ) ); ?>"></fieldset>
                        <fieldset><input type="email" placeholder="<?php echo esc_attr( mygun_s( 'home.email_address' ) ); ?>" aria-label="<?php echo esc_attr( mygun_s( 'home.email_address' ) ); ?>"></fieldset>
                        <fieldset><input type="text" placeholder="<?php echo esc_attr( mygun_s( 'home.phone_no' ) ); ?>" aria-label="<?php echo esc_attr( mygun_s( 'home.phone_no' ) ); ?>"></fieldset>
                        <fieldset>
                            <select aria-label="<?php echo esc_attr( mygun_t( 'Training plan', 'სასწავლო გეგმა', 'План обучения' ) ); ?>">
                                <?php foreach ( mygun_opt_rows( 'training_plans' ) as $plan ) : ?>
                                    <option><?php echo esc_html( mygun_row( $plan, 'text' ) ); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </fieldset>
                        <fieldset class="arrows">
                            <div class="row">
                                <div class="col-md-5 col-sm-6 pd-0">
                                    <select aria-label="<?php echo esc_attr( mygun_t( 'Gender', 'სქესი', 'Пол' ) ); ?>">
                                        <?php foreach ( mygun_opt_rows( 'training_genders' ) as $gender ) : ?>
                                            <option><?php echo esc_html( mygun_row( $gender, 'text' ) ); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-7 col-sm-6 pd-r0">
                                    <input type="number" placeholder="<?php echo esc_attr( mygun_s( 'home.age' ) ); ?>" aria-label="<?php echo esc_attr( mygun_s( 'home.age' ) ); ?>">
                                </div>
                            </div>
                        </fieldset>
                        <fieldset><textarea placeholder="<?php echo esc_attr( mygun_s( 'home.message' ) ); ?>" aria-label="<?php echo esc_attr( mygun_s( 'home.message' ) ); ?>"></textarea></fieldset>
                        <button type="submit" class="btn1"><?php echo esc_html( mygun_s( 'common.send_now' ) ); ?></button>
                        </fieldset>
                    </form>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="training-con pd-t60">
                    <h2><?php echo esc_html( mygun_opt( 'training_heading', mygun_s( 'home.weapon_trainings' ) ) ); ?></h2>
                    <p><?php echo esc_html( mygun_opt( 'training_text1', mygun_s( 'home.with_state_of_the_art_indoor_training_facili_2' ) ) ); ?></p>
                    <?php if ( $training_phone ) : ?><p class="training-phone">P. <?php echo esc_html( $training_phone ); ?></p><?php endif; ?>
                    <p><?php echo esc_html( mygun_opt( 'training_text2', mygun_s( 'home.our_team_provides_practical_guidance_safe_tr' ) ) ); ?></p>
                    <ul>
                        <?php foreach ( mygun_opt_rows( 'training_features' ) as $tf ) : ?>
                            <li><i class="fas fa-long-arrow-alt-right"></i><?php echo esc_html( mygun_row( $tf, 'text' ) ); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!--Training area End here-->

<!--Blog area start here-->
<?php
$hp_news_posts = get_posts( array(
    'post_type'      => 'post',
    'numberposts'    => 10,
    'post_status'    => 'publish',
    'orderby'        => 'date',
    'order'          => 'DESC',
));

if ( ! empty( $hp_news_posts ) ) :
    $featured    = $hp_news_posts[0];
    $f_cats      = get_the_terms( $featured->ID, 'category' );
    if ( ! $f_cats || is_wp_error( $f_cats ) ) { $f_cats = get_the_terms( $featured->ID, 'category' ); }
    $f_cat_names = ( $f_cats && ! is_wp_error( $f_cats ) ) ? implode( ', ', wp_list_pluck( $f_cats, 'name' ) ) : '';
    $f_thumb     = get_the_post_thumbnail_url( $featured->ID, 'large' );

    $slider_posts = array_slice( $hp_news_posts, 1 );
    if ( empty( $slider_posts ) ) { $slider_posts = $hp_news_posts; }
    while ( count( $slider_posts ) < 3 ) { $slider_posts = array_merge( $slider_posts, $hp_news_posts ); }
    $slider_posts = array_slice( $slider_posts, 0, 7 );

    $read_more = mygun_s( 'common.read_more_2' );
?>
<section class="blog-area section">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="section-heading">
                    <h2><?php echo esc_html( mygun_opt( 'news_heading', mygun_s( 'home.latest_news' ) ) ); ?></h2>
                    <p><?php echo esc_html( mygun_opt( 'news_subheading', mygun_s( 'home.stay_up_to_date_with_our_latest_news_and_upd' ) ) ); ?></p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 col-sm-12 col-xs-12 pd-0">
                <div class="news_left_wrapper">
                    <?php if ( $f_thumb ) : ?><img class="news_left_bg" src="<?php echo esc_url( $f_thumb ); ?>" alt="" /><?php endif; ?>
                    <div class="news_left_img_overlay"></div>
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="news_left_cont position-relative">
                                <?php if ( $f_cat_names ) : ?><p><i><?php echo esc_html( $f_cat_names ); ?></i></p><?php endif; ?>
                                <p class="news-date"><i class="fa fa-calendar-alt" aria-hidden="true"></i><time datetime="<?php echo esc_attr( get_the_date( 'c', $featured->ID ) ); ?>"><?php echo esc_html( get_the_date( 'd M Y', $featured->ID ) ); ?></time></p>
                                <h3><?php echo esc_html( $featured->post_title ); ?></h3>
                                <p class="news-more"><a href="<?php echo esc_url( get_permalink( $featured->ID ) ); ?>"><?php echo esc_html( $read_more ); ?><span class="screen-reader-text">: <?php echo esc_html( $featured->post_title ); ?></span></a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-sm-12 col-xs-12 pd-0">
                <div class="ln-sliders">
                    <?php foreach ( $slider_posts as $sp ) :
                        $s_cats = get_the_terms( $sp->ID, 'category' );
                        if ( ! $s_cats || is_wp_error( $s_cats ) ) { $s_cats = get_the_terms( $sp->ID, 'category' ); }
                        $s_cat_names = ( $s_cats && ! is_wp_error( $s_cats ) ) ? implode( ', ', wp_list_pluck( $s_cats, 'name' ) ) : '';
                    ?>
                    <div class="col-sm-12">
                        <div class="main_news_right_box">
                            <div class="news_right_box1_wrapper">
                                <div class="news_right_box1">
                                    <?php if ( $s_cat_names ) : ?><p><?php echo esc_html( $s_cat_names ); ?></p><?php endif; ?>
                                    <h3><?php echo esc_html( $sp->post_title ); ?></h3>
                                    <p class="news-date"><i class="fa fa-calendar-alt" aria-hidden="true"></i><time datetime="<?php echo esc_attr( get_the_date( 'c', $sp->ID ) ); ?>"><?php echo esc_html( get_the_date( 'd M Y', $sp->ID ) ); ?></time></p>
                                    <div class="news_border_bottom"></div>
                                </div>
                            </div>
                            <div class="news_botton_cont">
                                <p><?php echo esc_html( wp_trim_words( $sp->post_excerpt ? $sp->post_excerpt : $sp->post_content, 12, '…' ) ); ?></p>
                                <p class="news-more"><a href="<?php echo esc_url( get_permalink( $sp->ID ) ); ?>"><?php echo esc_html( $read_more ); ?><span class="screen-reader-text">: <?php echo esc_html( $sp->post_title ); ?></span></a></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>
<!--Blog area end here-->

<!--Subscribe area start here-->
<section class="subscribe-area">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="subscribe">
                    <span class="ico"><i class="far fa-envelope"></i></span>
                    <div class="conts">
                        <h2><?php echo esc_html( mygun_opt( 'subscribe_heading', mygun_s( 'home.get_our_latest_news' ) ) ); ?></h2>
                        <p><?php echo esc_html( mygun_opt( 'subscribe_text', mygun_s( 'home.subscribe_to_our_newsletter_now' ) ) ); ?></p>
                    </div>
                    <form>
                        <input type="email" placeholder="<?php echo esc_attr( mygun_s( 'home.email_address' ) ); ?>" aria-label="<?php echo esc_attr( mygun_s( 'home.email_address' ) ); ?>">
                        <button type="submit" class="btn1"><?php echo esc_html( mygun_opt( 'subscribe_btn', mygun_s( 'home.subscribe' ) ) ); ?></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<!--Subscribe area End here-->

<?php get_footer(); ?>
