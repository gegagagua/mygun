<?php
/* Template Name: Profile */

if ( ! is_user_logged_in() ) {
	wp_redirect( home_url() );
	exit;
}

get_header();

$lang = function_exists( 'pll_current_language' ) ? pll_current_language() : 'ka';
$user = wp_get_current_user();

$phone = get_user_meta( $user->ID, '_user_phone', true );
$bio   = get_user_meta( $user->ID, 'description', true );

// Get user's products
$user_products = get_posts( array(
	'post_type'   => 'product',
	'author'      => $user->ID,
	'post_status' => array( 'publish', 'pending', 'draft' ),
	'numberposts' => -1,
) );

$add_product_url = mygun_page_url_by_template( 'templates/tpl-add-product.php' );
?>

<!-- Page Title area -->
<section class="page-title-area" style="background:#111; padding:60px 0 40px;">
	<div class="container">
		<div class="row">
			<div class="col-sm-12 text-center">
				<h2 class="page-title-heading"><?= mygun_s( 'profile.my_profile' ); ?></h2>
				<p class="page-title-sub"><?= mygun_s( 'profile.manage_your_account_settings_and_products' ); ?></p>
			</div>
		</div>
	</div>
</section>

<!-- Profile area -->
<section class="add-product-area section">
	<div class="container">
		<div class="row">
			<div class="col-md-8 offset-md-2">

				<!-- Profile Info Card -->
				<div class="add-product-form-wrapper profile-card">
					<div class="profile-header">
						<div class="profile-avatar">
							<?php echo get_avatar( $user->ID, 100 ); ?>
						</div>
						<div class="profile-meta">
							<h3 class="profile-name"><?php echo esc_html( $user->display_name ); ?></h3>
							<p class="profile-email"><i class="fas fa-envelope"></i> <?php echo esc_html( $user->user_email ); ?></p>
							<p class="profile-date"><i class="fas fa-calendar-alt"></i> <?= mygun_s( 'profile.member_since' ); ?>: <?php echo date_i18n( 'd.m.Y', strtotime( $user->user_registered ) ); ?></p>
						</div>
					</div>
				</div>

				<!-- Edit Profile Form -->
				<div class="add-product-form-wrapper" style="margin-top:30px;">
					<h3 class="profile-section-title"><i class="fas fa-user-edit"></i> <?= mygun_s( 'profile.edit_profile' ); ?></h3>

					<div class="ap-alert" id="profileAlert"></div>

					<form id="profileForm" novalidate>
						<?php wp_nonce_field( 'mygun_update_profile_nonce', 'profile_nonce' ); ?>

						<div class="row">
							<div class="col-sm-6">
								<div class="ap-form-group">
									<label for="profile_display_name">
										<i class="fas fa-user"></i>
										<?= mygun_s( 'profile.display_name' ); ?> <span class="required">*</span>
									</label>
									<input type="text" class="ap-form-control" id="profile_display_name" name="display_name"
										value="<?= esc_attr( $user->display_name ); ?>"
										placeholder="<?= mygun_s( 'profile.your_display_name' ); ?>">
								</div>
							</div>
							<div class="col-sm-6">
								<div class="ap-form-group">
									<label for="profile_email">
										<i class="fas fa-envelope"></i>
										<?= mygun_s( 'common.email' ); ?>
									</label>
									<input type="email" class="ap-form-control" id="profile_email" name="email"
										value="<?= esc_attr( $user->user_email ); ?>" disabled
										style="opacity:0.6; cursor:not-allowed;">
									<small style="color:#666; font-size:12px;"><?= mygun_s( 'profile.contact_admin_to_change_email' ); ?></small>
								</div>
							</div>
						</div>

						<div class="ap-form-group">
							<label for="profile_phone">
								<i class="fas fa-phone"></i>
								<?= mygun_s( 'common.phone_number' ); ?>
							</label>
							<input type="tel" class="ap-form-control" id="profile_phone" name="phone"
								value="<?= esc_attr( $phone ); ?>"
								placeholder="<?= mygun_s( 'common.enter_phone_number' ); ?>">
						</div>

						<div class="ap-form-group">
							<label for="profile_bio">
								<i class="fas fa-align-left"></i>
								<?= mygun_s( 'profile.about_me' ); ?>
							</label>
							<textarea class="ap-form-control" id="profile_bio" name="bio" rows="4"
								placeholder="<?= mygun_s( 'profile.tell_something_about_yourself' ); ?>"><?= esc_textarea( $bio ); ?></textarea>
						</div>

						<button type="submit" class="ap-submit-btn" id="profileSubmit">
							<span class="btn-text"><i class="fas fa-save"></i> <?= mygun_s( 'profile.save_changes' ); ?></span>
							<span class="btn-loader" style="display:none;"><i class="fas fa-spinner fa-spin"></i> <?= mygun_s( 'profile.saving' ); ?></span>
						</button>
					</form>
				</div>

				<!-- Change Password -->
				<div class="add-product-form-wrapper" style="margin-top:30px;">
					<h3 class="profile-section-title"><i class="fas fa-lock"></i> <?= mygun_s( 'profile.change_password' ); ?></h3>

					<div class="ap-alert" id="passwordAlert"></div>

					<form id="passwordForm" novalidate>
						<?php wp_nonce_field( 'mygun_change_password_nonce', 'password_nonce' ); ?>

						<div class="ap-form-group">
							<label for="current_password">
								<i class="fas fa-key"></i>
								<?= mygun_s( 'profile.current_password' ); ?> <span class="required">*</span>
							</label>
							<div class="password-field">
								<input type="password" class="ap-form-control" id="current_password" name="current_password"
									placeholder="<?= mygun_s( 'profile.enter_current_password' ); ?>">
								<button type="button" class="toggle-password" data-target="#current_password">
									<i class="fas fa-eye"></i>
								</button>
							</div>
						</div>

						<div class="row">
							<div class="col-sm-6">
								<div class="ap-form-group">
									<label for="new_password">
										<i class="fas fa-lock"></i>
										<?= mygun_s( 'profile.new_password' ); ?> <span class="required">*</span>
									</label>
									<div class="password-field">
										<input type="password" class="ap-form-control" id="new_password" name="new_password"
											placeholder="<?= mygun_s( 'profile.enter_new_password' ); ?>">
										<button type="button" class="toggle-password" data-target="#new_password">
											<i class="fas fa-eye"></i>
										</button>
									</div>
									<div class="password-strength" id="newPasswordStrength"></div>
								</div>
							</div>
							<div class="col-sm-6">
								<div class="ap-form-group">
									<label for="confirm_new_password">
										<i class="fas fa-lock"></i>
										<?= mygun_s( 'common.confirm_password' ); ?> <span class="required">*</span>
									</label>
									<div class="password-field">
										<input type="password" class="ap-form-control" id="confirm_new_password" name="confirm_new_password"
											placeholder="<?= mygun_s( 'profile.confirm_new_password' ); ?>">
										<button type="button" class="toggle-password" data-target="#confirm_new_password">
											<i class="fas fa-eye"></i>
										</button>
									</div>
								</div>
							</div>
						</div>

						<button type="submit" class="ap-submit-btn" id="passwordSubmit">
							<span class="btn-text"><i class="fas fa-key"></i> <?= mygun_s( 'profile.change_password' ); ?></span>
							<span class="btn-loader" style="display:none;"><i class="fas fa-spinner fa-spin"></i> <?= mygun_s( 'profile.changing' ); ?></span>
						</button>
					</form>
				</div>

				<!-- My listings (full list lives on its own page) -->
				<?php $my_listings_url = mygun_page_url_by_template( 'templates/tpl-my-products.php' ); ?>
				<div class="add-product-form-wrapper profile-listings-card" id="my-products" style="margin-top:30px;">
					<div>
						<h3 class="profile-section-title"><i class="fas fa-box-open"></i> <?= esc_html( mygun_s( 'my_products.title' ) ); ?>
							<span class="product-count">(<?= count( $user_products ); ?>)</span>
						</h3>
						<p class="profile-listings-text"><?= esc_html( mygun_s( 'my_products.profile_hint' ) ); ?></p>
					</div>
					<div class="profile-listings-actions">
						<?php if ( $my_listings_url ) : ?>
							<a href="<?= esc_url( $my_listings_url ); ?>" class="ml-btn ml-btn-primary"><i class="fas fa-list" aria-hidden="true"></i> <span><?= esc_html( mygun_s( 'my_products.open' ) ); ?></span></a>
						<?php endif; ?>
						<?php if ( $add_product_url ) : ?>
							<a href="<?= esc_url( $add_product_url ); ?>" class="ml-btn"><i class="fas fa-plus" aria-hidden="true"></i> <span><?= esc_html( mygun_s( 'common.add_product' ) ); ?></span></a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
