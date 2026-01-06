<?php
/**
 * Footer Template  File
 *
 * @package HOMY
 * @author  TemplatePath
 * @version 1.0
 */

$options = homy_WSH()->option();
$allowed_html = wp_kses_allowed_html( 'post' );

$newsletter_bg_img = $options->get( 'newsletter_bg_img');
$newsletter_bg_img = homy_set( $newsletter_bg_img, 'url', HOMY_URI . 'assets/images/media/img_12.jpg' );

$footer_bg_img4 = $options->get( 'footer_bg_img4');
$footer_bg_img4 = homy_set( $footer_bg_img4, 'url', HOMY_URI . 'assets/images/assets/ils_06.svg' );

?>
	
    <?php if($options->get('show_newsletter_info_v5')){ ?>
    <!--
    =====================================================
        Fancy Banner Two
    =====================================================
    -->
    <div class="fancy-banner-two position-relative z-1 pt-90 lg-pt-50 pb-90 lg-pb-50 background" <?php if( $newsletter_bg_img ){ ?>style="background-image:url(<?php echo esc_url( $newsletter_bg_img );?>)"<?php } ?>>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <?php if($options->get( 'mailchimp_title_v5')){ ?>
                    <div class="title-one text-center text-lg-start md-mb-40 pe-xl-5">
                        <h3 class="text-white m0"><?php echo wp_kses($options->get('mailchimp_title_v5'), true); ?></h3>
                    </div>
                    <!-- /.title-one -->
                    <?php } ?>
                </div>
                <div class="col-lg-6">
                    <?php if($options->get( 'mailchimp_form_url_v5')){ ?>
                    <div class="form-wrapper me-auto ms-auto me-lg-0">
                        <?php echo do_shortcode($options->get('mailchimp_form_url_v5')); ?>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
    <!-- /.fancy-banner-two -->
	<?php } ?>

    <!--
    =====================================================
        Footer Four
    =====================================================
    -->
    <div class="footer-four position-relative z-1">
        <div class="container container-large">
            <?php if ( is_active_sidebar( 'footer-sidebar5' ) ) { ?>
            <div class="bg-wrapper position-relative z-1">
                <div class="d-flex justify-content-between te-footer__one flex-wrap style-two">
                    <?php dynamic_sidebar( 'footer-sidebar5' ); ?>
                </div>
            </div>
            <?php } ?>
            <!-- /.bg-wrapper -->
            <div class="bottom-footer">
                <p class="m0 text-center fs-16"><?php echo wp_kses($options->get('copyright_text_v5', 'Copyright © 2024. All Rights Reserved.'), true); ?></p>
            </div>
        </div>
        <?php if( $footer_bg_img4 ){ ?><img src="<?php echo esc_url( $footer_bg_img4 );?>" alt="<?php esc_attr_e('Awesome Image', 'homy'); ?>" class="lazy-img shapes shape_01"><?php } ?>
    </div> <!-- /.footer-four -->
   