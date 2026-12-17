<?php
/* Template Name: Contact */

get_header();

$c_address = mygun_opt( 'contact_address', mygun_s( 'contact.tbilisi_georgia' ) );
$c_hours   = mygun_opt( 'contact_hours', mygun_s( 'contact.mon_sat_10_00_19_00' ) );
$c_phone   = mygun_opt_raw( 'contact_phone', '' );
$c_phone2  = mygun_opt_raw( 'contact_phone2', '' );
$c_email   = mygun_opt_raw( 'contact_email', '' );
$c_map     = mygun_opt_raw( 'contactp_map', '' );
?>

<!--Breadcrumb area start here-->
<section class="mygun-page-hero">
    <div class="container">
        <h1><?php echo esc_html( mygun_opt( 'contactp_heading', mygun_s( 'contact.contact_us' ) ) ); ?></h1>
        <p class="mygun-breadcrumb">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( mygun_s( 'common.home' ) ); ?></a>
            <span>/</span> <?php echo esc_html( mygun_s( 'contact.contact' ) ); ?>
        </p>
    </div>
</section>
<!--Breadcrumb area end here-->

<!--Contact area start here-->
<section class="contact-area section">
    <div class="container">
        <div class="row mygun-contact-grid">
            <div class="col-lg-5 col-md-12">
                <div class="mygun-contact-info-card">
                    <h2><?php echo esc_html( mygun_opt( 'contactp_info_heading', mygun_s( 'contact.contact_information' ) ) ); ?></h2>
                    <p class="mygun-contact-intro"><?php echo esc_html( mygun_opt( 'contactp_subheading', mygun_s( 'contact.reach_out_to_us_our_team_is_ready_to_help_wi' ) ) ); ?></p>

                    <ul class="mygun-contact-list">
                        <?php if ( $c_address ) : ?>
                        <li>
                            <span class="ico"><i class="fa fa-map-marker-alt"></i></span>
                            <div><strong><?php echo esc_html( mygun_s( 'contact.address' ) ); ?></strong><p><?php echo esc_html( $c_address ); ?></p></div>
                        </li>
                        <?php endif; ?>
                        <?php if ( $c_phone || $c_phone2 ) : ?>
                        <li>
                            <span class="ico"><i class="fa fa-phone"></i></span>
                            <div><strong><?php echo esc_html( mygun_s( 'contact.phone' ) ); ?></strong>
                                <p><?php if ( $c_phone ) : ?><a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $c_phone ) ); ?>"><?php echo esc_html( $c_phone ); ?></a><?php endif; ?>
                                <?php if ( $c_phone2 ) : ?><br><a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $c_phone2 ) ); ?>"><?php echo esc_html( $c_phone2 ); ?></a><?php endif; ?></p>
                            </div>
                        </li>
                        <?php endif; ?>
                        <?php if ( $c_email ) : ?>
                        <li>
                            <span class="ico"><i class="fa fa-envelope"></i></span>
                            <div><strong><?php echo esc_html( mygun_s( 'common.email' ) ); ?></strong><p><a href="mailto:<?php echo esc_attr( $c_email ); ?>"><?php echo esc_html( $c_email ); ?></a></p></div>
                        </li>
                        <?php endif; ?>
                        <?php if ( $c_hours ) : ?>
                        <li>
                            <span class="ico"><i class="fa fa-clock"></i></span>
                            <div><strong><?php echo esc_html( mygun_s( 'contact.working_hours' ) ); ?></strong><p><?php echo esc_html( $c_hours ); ?></p></div>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>

            <div class="col-lg-7 col-md-12">
                <div class="mygun-contact-form-card">
                    <div class="section-heading2">
                        <h2><?php echo esc_html( mygun_opt( 'contactp_form_heading', mygun_s( 'contact.get_in_touch' ) ) ); ?></h2>
                    </div>
                    <div class="form-area">
                        <form>
                            <?php wp_nonce_field( 'mygun_contact_nonce', 'contact_nonce' ); ?>
                            <fieldset>
                                <div class="row">
                                    <div class="col-sm-6 col-xs-12 feld">
                                        <input type="text" class="require" placeholder="<?php echo esc_attr( mygun_s( 'contact.full_name' ) ); ?>" name="full_name">
                                        <span><i class="fa fa-user"></i></span>
                                    </div>
                                    <div class="col-sm-6 col-xs-12 feld">
                                        <input type="text" class="require" placeholder="<?php echo esc_attr( mygun_s( 'contact.email' ) ); ?>" name="email">
                                        <span><i class="fa fa-envelope"></i></span>
                                    </div>
                                    <div class="col-sm-12 col-xs-12 feld">
                                        <input type="text" class="require" placeholder="<?php echo esc_attr( mygun_s( 'contact.subject' ) ); ?>" name="subject">
                                        <span><i class="fa fa-star"></i></span>
                                    </div>
                                </div>
                            </fieldset>
                            <fieldset>
                                <div class="feld">
                                    <textarea placeholder="<?php echo esc_attr( mygun_s( 'contact.message' ) ); ?>" class="require" name="message"></textarea>
                                    <span class="msg"><i class="fa fa-pencil-alt"></i></span>
                                </div>
                            </fieldset>
                            <div class="btn-area">
                                <div class="response"></div>
                                <input type="hidden" name="form_type" value="contact">
                                <button type="button" class="submitForm btn1"><span><?php echo esc_html( mygun_s( 'common.send_now' ) ); ?></span></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <?php if ( $c_map ) : ?>
        <div class="row">
            <div class="col-12">
                <div class="mygun-contact-map"><?php echo wp_kses( $c_map, mygun_options_allowed_html() ); ?></div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>
<!--Contact area end here-->

<?php get_footer(); ?>
