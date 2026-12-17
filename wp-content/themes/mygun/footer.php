<?php

/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package mygun
 */

?>
<?php
$footer_shop_url = mygun_get_shop_page_url();
$footer_logo     = mygun_opt_img( 'site_logo_light', 'full', mygun_opt_img( 'site_logo', 'full', get_template_directory_uri() . '/assets/images/logo/logo.png' ) );

// Social links — MyGun Content → General & Contact. Rows with no URL are skipped.
$footer_socials = mygun_opt_rows( 'social_links' );

// Latest products with a thumbnail for the footer shop teaser.
$footer_products = get_posts( array(
	'post_type'      => 'product',
	'post_status'    => 'publish',
	'numberposts'    => 3,
	'meta_key'       => '_thumbnail_id',
	'orderby'        => 'date',
	'order'          => 'DESC',
) );

$footer_copy = mygun_opt( 'footer_copyright', '' );
$footer_copy = str_replace( '%year%', gmdate( 'Y' ), $footer_copy );

$footer_bottom_links = mygun_opt_rows( 'footer_links' );

$footer_about_url = mygun_opt_raw( 'footer_about_btn_url', '' );
if ( '' === trim( (string) $footer_about_url ) ) {
	$footer_about_url = $footer_shop_url;
}
?>

<!--Footer area start here-->
<footer>
	<div class="footer-top section">
		<div class="container">
			<div class="row">
				<div class="col-md-5 col-sm-6">
					<div class="foo-about">
						<figure><img src="<?php echo esc_url( $footer_logo ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" /></figure>
						<div class="contents">
							<p><?php echo esc_html( mygun_opt( 'footer_about', mygun_s( 'footer.all_modern_weapon_enthusiasts_can_appreciate' ) ) ); ?></p>
							<a href="<?php echo esc_url( $footer_about_url ); ?>" class="btn3"><?php echo esc_html( mygun_opt( 'footer_about_btn', mygun_s( 'common.read_more' ) ) ); ?> <i class="fas fa-arrow-right"></i></a>
						</div>
						<ul class="foo-social">
							<?php
							foreach ( $footer_socials as $social ) :
								$url = mygun_row( $social, 'url' );
								if ( ! $url ) {
									continue;
								}
								$icon  = mygun_row( $social, 'icon', 'fas fa-link' );
								$title = mygun_row( $social, 'title' );
								?>
								<li><a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener" title="<?php echo esc_attr( $title ); ?>"><i class="<?php echo esc_attr( $icon ); ?>"></i><span class="screen-reader-text"><?php echo esc_html( $title ); ?></span></a></li>
							<?php endforeach; ?>
						</ul>
					</div>
				</div>
				<div class="col-md-3 col-sm-6">
				</div>
				<div class="col-md-4 col-sm-6">
					<h2><a href="<?php echo esc_url( $footer_shop_url ); ?>"><?php echo esc_html( mygun_opt( 'footer_shop_heading', mygun_s( 'footer.product_shop' ) ) ); ?></a></h2>
					<div class="products-foo">
						<?php if ( ! empty( $footer_products ) ) : ?>
						<ul>
							<?php foreach ( $footer_products as $fp ) :
								$fp_thumb = get_the_post_thumbnail_url( $fp->ID, 'thumbnail' );
								if ( ! $fp_thumb ) { continue; }
								?>
								<li>
									<a href="<?php echo esc_url( get_permalink( $fp->ID ) ); ?>"><img src="<?php echo esc_url( $fp_thumb ); ?>" alt="<?php echo esc_attr( get_the_title( $fp->ID ) ); ?>" /></a>
								</li>
							<?php endforeach; ?>
						</ul>
						<?php endif; ?>
						<p><?php echo esc_html( mygun_opt( 'footer_shop_text', mygun_s( 'footer.for_more_products_and_offers_click_here' ) ) ); ?></p>
						<a href="<?php echo esc_url( $footer_shop_url ); ?>" class="btn1"><?php echo esc_html( mygun_opt( 'footer_shop_btn', mygun_s( 'common.shop' ) ) ); ?></a>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="footer-bottom">
		<div class="container">
			<div class="row">
				<div class="col-md-6 col-sm-12">
					<div class="copyright sm-t-center">
						<p><?php echo esc_html( $footer_copy ); ?></p>
					</div>
				</div>
				<div class="col-md-6 col-sm-12">
					<div class="foo-links sm-t-center">
						<ul>
							<?php foreach ( $footer_bottom_links as $fl ) : ?>
								<li><a href="<?php echo esc_url( mygun_row( $fl, 'url', '#' ) ); ?>"><?php echo esc_html( mygun_row( $fl, 'text' ) ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
</footer>
<!--Footer area end here-->

<?php wp_footer(); ?>

<!-- All JavaScript Here -->

<!-- jQuery latest version -->
<script src="<?php echo esc_url( mygun_asset_uri( 'assets/js/jquery-3.6.0.js' ) ); ?>"></script>
<!-- tether JavaScript -->
<script src="<?php echo esc_url( mygun_asset_uri( 'assets/js/tether.min.js' ) ); ?>"></script>
<!-- Bootstrap Core JavaScript -->
<script src="<?php echo esc_url( mygun_asset_uri( 'assets/js/bootstrap.min.js' ) ); ?>"></script>
<!-- Owl.carousel JavaScript -->
<script src="<?php echo esc_url( mygun_asset_uri( 'assets/js/owl.carousel.min.js' ) ); ?>"></script>
<!-- Bxslider JavaScript -->
<script src="<?php echo esc_url( mygun_asset_uri( 'assets/js/jquery.bxslider.min.js' ) ); ?>"></script>
<!-- isotope JavaScript -->
<script src="<?php echo esc_url( mygun_asset_uri( 'assets/js/isotope.pkgd.min.js' ) ); ?>"></script>
<!-- Magnific Popup JavaScript -->
<script src="<?php echo esc_url( mygun_asset_uri( 'assets/js/jquery.magnific-popup.min.js' ) ); ?>"></script>
<!-- meanmenu JavaScript -->
<script src="<?php echo esc_url( mygun_asset_uri( 'assets/js/jquery.meanmenu.js' ) ); ?>"></script>
<!-- jQuery-ui JavaScript -->
<script src="<?php echo esc_url( mygun_asset_uri( 'assets/js/jquery-ui.min.js' ) ); ?>"></script>
<!-- masonry JavaScript -->
<script src="<?php echo esc_url( mygun_asset_uri( 'assets/js/masonry.pkgd.min.js' ) ); ?>"></script>
<!-- bootstrap-touchspin JavaScript -->
<script src="<?php echo esc_url( mygun_asset_uri( 'assets/js/jquery.bootstrap-touchspin.min.js' ) ); ?>"></script>
<!-- slick JavaScript -->
<script src="<?php echo esc_url( mygun_asset_uri( 'assets/js/slick.min.js' ) ); ?>"></script>
<!-- Init JavaScript -->
<script src="<?php echo esc_url( mygun_asset_uri( 'assets/js/main.js' ) ); ?>"></script>
<!-- Auth JavaScript -->
<script src="<?php echo esc_url( mygun_asset_uri( 'assets/js/auth.js' ) ); ?>"></script>
<!-- Favorites JavaScript -->
<script src="<?php echo esc_url( mygun_asset_uri( 'assets/js/favorites.js' ) ); ?>"></script>
<?php if ( is_page_template( 'templates/tpl-contact.php' ) ) : ?>
<script src="<?php echo esc_url( mygun_asset_uri( 'assets/js/contact_form.js' ) ); ?>"></script>
<?php endif; ?>
<?php if ( is_page_template( 'templates/tpl-add-product.php' ) ) : ?>
<script src="<?php echo esc_url( mygun_asset_uri( 'assets/js/add-product.js' ) ); ?>"></script>
<?php endif; ?>
<?php if ( is_page_template( 'templates/tpl-my-products.php' ) ) : ?>
<script src="<?php echo esc_url( mygun_asset_uri( 'assets/js/my-products.js' ) ); ?>"></script>
<?php endif; ?>
<?php if ( is_page_template( 'templates/tpl-profile.php' ) ) : ?>
<script src="<?php echo esc_url( mygun_asset_uri( 'assets/js/profile.js' ) ); ?>"></script>
<?php endif; ?>
<?php if ( is_singular( 'product' ) ) : ?>
<script src="<?php echo esc_url( mygun_asset_uri( 'assets/js/single-product.js' ) ); ?>"></script>
<?php endif; ?>

<?php if ( ! is_user_logged_in() ) :
	$lang = function_exists( 'pll_current_language' ) ? pll_current_language() : 'ka';
?>
<!-- Login Modal -->
<div class="modal fade auth-modal" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="loginModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title" id="loginModalLabel"><i class="fas fa-sign-in-alt"></i> <?= mygun_s( 'footer.authorization' ); ?></h4>
				<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<div class="auth-alert" id="loginAlert"></div>
				<form id="loginForm" novalidate>
					<?php wp_nonce_field( 'mygun_login_nonce', 'login_nonce' ); ?>
					<div class="form-group">
						<label for="login_username"><i class="fas fa-user"></i> <?= mygun_s( 'footer.username_or_email' ); ?></label>
						<input type="text" class="form-control" id="login_username" name="login_username" required placeholder="<?= mygun_s( 'footer.enter_username_or_email' ); ?>">
					</div>
					<div class="form-group">
						<label for="login_password"><i class="fas fa-lock"></i> <?= mygun_s( 'footer.password' ); ?></label>
						<div class="password-field">
							<input type="password" class="form-control" id="login_password" name="login_password" required placeholder="<?= mygun_s( 'footer.enter_password' ); ?>">
							<button type="button" class="toggle-password" data-target="#login_password">
								<i class="fas fa-eye"></i>
							</button>
						</div>
					</div>
					<div class="form-group form-check-group">
						<label class="custom-checkbox">
							<input type="checkbox" name="remember_me" value="1">
							<span class="checkmark"></span>
							<?= mygun_s( 'footer.remember_me' ); ?>
						</label>
					</div>
					<button type="submit" class="auth-submit-btn" id="loginSubmit">
						<span class="btn-text"><?= mygun_s( 'common.login' ); ?></span>
						<span class="btn-loader" style="display:none;"><i class="fas fa-spinner fa-spin"></i></span>
					</button>
				</form>
				<div class="auth-footer">
					<p><?= mygun_s( 'footer.don_t_have_an_account' ); ?> <a href="#" class="switch-modal" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#registerModal"><?= mygun_s( 'common.register' ); ?></a></p>
					<p><a href="<?php echo esc_url( wp_lostpassword_url() ); ?>" class="forgot-password-link"><?= mygun_s( 'footer.forgot_password' ); ?></a></p>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Register Modal -->
<div class="modal fade auth-modal" id="registerModal" tabindex="-1" role="dialog" aria-labelledby="registerModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title" id="registerModalLabel"><i class="fas fa-user-plus"></i> <?= mygun_s( 'footer.registration' ); ?></h4>
				<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<div class="auth-alert" id="registerAlert"></div>
				<form id="registerForm" novalidate>
					<?php wp_nonce_field( 'mygun_register_nonce', 'register_nonce' ); ?>
					<div class="form-group">
						<label for="reg_username"><i class="fas fa-user"></i> <?= mygun_s( 'footer.username' ); ?></label>
						<input type="text" class="form-control" id="reg_username" name="reg_username" required placeholder="<?= mygun_s( 'footer.enter_username' ); ?>" minlength="3">
					</div>
					<div class="form-group">
						<label for="reg_email"><i class="fas fa-envelope"></i> <?= mygun_s( 'common.email' ); ?></label>
						<input type="email" class="form-control" id="reg_email" name="reg_email" required placeholder="<?= mygun_s( 'footer.enter_email' ); ?>">
					</div>
					<div class="form-group">
						<label for="reg_password"><i class="fas fa-lock"></i> <?= mygun_s( 'footer.password' ); ?></label>
						<div class="password-field">
							<input type="password" class="form-control" id="reg_password" name="reg_password" required placeholder="<?= mygun_s( 'footer.enter_password' ); ?>" minlength="6">
							<button type="button" class="toggle-password" data-target="#reg_password">
								<i class="fas fa-eye"></i>
							</button>
						</div>
						<div class="password-strength" id="passwordStrength"></div>
					</div>
					<div class="form-group">
						<label for="reg_password_confirm"><i class="fas fa-lock"></i> <?= mygun_s( 'common.confirm_password' ); ?></label>
						<div class="password-field">
							<input type="password" class="form-control" id="reg_password_confirm" name="reg_password_confirm" required placeholder="<?= mygun_s( 'footer.confirm_password' ); ?>">
							<button type="button" class="toggle-password" data-target="#reg_password_confirm">
								<i class="fas fa-eye"></i>
							</button>
						</div>
					</div>
					<button type="submit" class="auth-submit-btn" id="registerSubmit">
						<span class="btn-text"><?= mygun_s( 'common.register' ); ?></span>
						<span class="btn-loader" style="display:none;"><i class="fas fa-spinner fa-spin"></i></span>
					</button>
				</form>
				<div class="auth-footer">
					<p><?= mygun_s( 'footer.already_have_an_account' ); ?> <a href="#" class="switch-modal" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#loginModal"><?= mygun_s( 'common.login' ); ?></a></p>
				</div>
			</div>
		</div>
	</div>
</div>
<?php endif; ?>

<?php // Analytics and any extra scripts are emitted by the theme options (MyGun Content → Analytics & Scripts). ?>

</body>

</html>