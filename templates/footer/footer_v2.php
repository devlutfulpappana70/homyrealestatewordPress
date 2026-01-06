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

$footer_logo_img2 = $options->get( 'footer_logo_image2');
$footer_logo_img2 = homy_set( $footer_logo_img2, 'url', HOMY_URI . 'assets/images/shape/shape_33.svg' );

?>

    
    <!--
    =====================================================
        Footer One
    =====================================================
    -->
    <div class="footer-one dark-bg pt-75 pb-35">
        <div class="position-relative z-1">
            <?php if ( is_active_sidebar( 'footer-sidebar' ) ) { ?>
            <div class="container">
                <div class="d-flex justify-content-between te-footer__one flex-wrap">
                    <?php dynamic_sidebar( 'footer-sidebar' ); ?>
                </div>
            </div>
            <?php } ?>
            <img src="<?php echo esc_url( $footer_logo_img2 );?>" data-src="<?php echo esc_url( $footer_logo_img2 );?>" alt="<?php esc_attr_e('Awesome Logo', 'homy');?>" class="lazy-img shapes shape_02">
        </div>
    </div> <!-- /.footer-one -->
