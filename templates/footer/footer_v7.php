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

$footer_bg_img7 = $options->get( 'footer_bg_img7');
$footer_bg_img7 = homy_set( $footer_bg_img7, 'url', HOMY_URI . 'assets/images/assets/ils_06.svg' );

?>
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
                <p class="m0 text-center fs-16"><?php echo wp_kses($options->get('copyright_text_v7', 'Copyright © 2024. All Rights Reserved.'), true); ?></p>
            </div>
        </div>
        <?php if( $footer_bg_img7 ){ ?><img src="<?php echo esc_url( $footer_bg_img7 );?>" alt="<?php esc_attr_e('Awesome Image', 'homy'); ?>" class="lazy-img shapes shape_01"><?php } ?>
    </div> <!-- /.footer-four -->
   