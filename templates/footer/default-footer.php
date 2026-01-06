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
?>

	
    <!--
    =====================================================
        Footer One
    =====================================================
    -->
    <div class="footer-one">
        <div class="position-relative z-1">
            <div class="container">
                <?php if ( is_active_sidebar( 'footer-sidebar' ) ) { ?>
                <div class="d-flex justify-content-between te-footer__one flex-wrap">
                    <?php dynamic_sidebar( 'footer-sidebar' ); ?> 
                </div>
                <?php } ?>
            </div>
        </div>
    </div> <!-- /.footer-one -->
