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
        Footer Three
    =====================================================
    -->
    <div class="footer-three">
        <div class="container container-large">
            <?php if ( is_active_sidebar( 'footer-sidebar4' ) ) { ?>
            <div class="bg-wrapper position-relative z-1">
                <div class="row">
                    <?php dynamic_sidebar( 'footer-sidebar4' ); ?>
                </div>
            </div>
            <?php } ?>
            <!-- /.bg-wrapper -->
            <div class="bottom-footer">
                <div class="d-md-flex justify-content-center justify-content-md-between align-items-center">
                    <?php if($options->get('show_footer_menu_v4')){ ?>
                    <ul class="style-none bottom-nav d-flex justify-content-center">
                        <?php wp_nav_menu( array( 'theme_location' => 'footer_menu', 'container_id' => 'navbar-collapse-1',
							'container_class'=>'navbar-collapse collapse navbar-right',
							'menu_class'=>'nav navbar-nav',
							'fallback_cb'=>false,
							'items_wrap' => '%3$s',
							'container'=>false,
							'depth'=>'1',
							'walker'=> new Bootstrap_walker()
						)); ?>
                    </ul>
                    <?php } ?>
                    <p class="mb-15 text-center text-lg-start fs-16 order-md-first"><?php echo wp_kses($options->get('copyright_text_v4', 'Copyright © 2024. All Rights Reserved.'), true); ?></p>
                </div>
            </div>
        </div>
    </div> <!-- /.footer-three -->