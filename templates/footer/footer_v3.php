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

$footer_logo_img3 = $options->get( 'footer_logo_img3');
$footer_logo_img3 = homy_set( $footer_logo_img3, 'url', HOMY_URI . 'assets/images/logo/logo_05.svg' );

?>

    <!--
    =====================================================
        Footer Two
    =====================================================
    -->
    <div class="footer-two">
        <div class="container container-large">
            <div class="bg-wrapper position-relative z-1">
                <?php if($options->get('show_newsletter_info_v3')){ ?>
                <div class="news-letter-area">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <div class="text-center text-lg-start md-mb-20">
                                <?php if($options->get('mailchimp_title_v3')){ ?><h2><?php echo wp_kses($options->get('mailchimp_title_v3'), true); ?></h2><?php } ?>
                                <?php if($options->get('mailchimp_text_v3')){ ?><p class="fs-20 m0"><?php echo wp_kses($options->get('mailchimp_text_v3'), true); ?></p><?php } ?>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <?php if($options->get( 'mailchimp_form_url_v3')){ ?>
                            <div class="form-wrapper me-auto ms-auto me-lg-0">
                                <?php echo do_shortcode($options->get('mailchimp_form_url_v3')); ?>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <?php } ?>
                <!-- /.news-letter-area -->
                <div class="row justify-content-between">
                    <div class="col-xl-3">
                        <?php if($options->get('show_company_info_v3')){ ?>
                        <div class="footer-intro position-relative z-1 pt-70 pb-150 lg-pb-20">
                            <?php if($footer_logo_img3){ ?>
                            <div class="logo mb-15">
                                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                                    <img src="<?php echo esc_url( $footer_logo_img3 );?>" alt="<?php esc_attr_e('Awesome Image', 'homy'); ?>">
                                </a>
                            </div> 
                            <?php } ?>
                            <!-- logo -->
                            <?php if($options->get( 'address_v3')){ ?><p class="mb-45 lg-mb-30 pe-2 pe-lg-5"><?php echo wp_kses($options->get('address_v3'), true); ?></p><?php } ?>
                            <ul class="style-none contact-info">
                                <?php if($options->get( 'email_v3')){ ?>
                                <li class="d-flex align-items-center">
                                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/icon/icon_30.svg" alt="<?php esc_attr_e('Awesome Image', 'homy'); ?>" width="20">
                                    <a href="mailto:<?php echo esc_attr($options->get('email_v3'), true); ?>"><?php echo wp_kses($options->get('email_v3'), true); ?></a>
                                </li>
                                <?php } ?>
                                <?php if($options->get( 'phone_no_v3')){ ?>
                                <li class="d-flex align-items-center">
                                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/icon/icon_31.svg" alt="<?php esc_attr_e('Awesome Image', 'homy'); ?>" width="20">
                                    <a href="tell:<?php echo esc_attr($options->get('phone_no_v3'), true); ?>"><?php echo wp_kses($options->get('phone_no_v3'), true); ?></a>
                                </li>
                                <?php } ?>
                            </ul>
                            <?php if( $options->get('show_social_icon_v3') ){ ?>
                            <ul class="style-none d-flex align-items-center social-icon">
                                <?php echo homy_get_social_icon() ?>
                            </ul>
                            <?php } ?>
                            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/shape/shape_46.svg" alt="<?php esc_attr_e('Awesome Logo', 'homy');?>" class="lazy-img shapes shape_01 d-none d-xl-block">
                        </div>
                        <?php } ?>
                    </div>
                    <div class="col-xl-9">
                        <div class="ms-xxl-5 ps-xl-5 mt-200 lg-mt-20">
                            <?php if ( is_active_sidebar( 'footer-sidebar3' ) ) { ?>
                            <div class="row justify-content-between">
                                <?php dynamic_sidebar( 'footer-sidebar3' ); ?>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.bg-wrapper -->
            <div class="bottom-footer">
                <div class="d-md-flex justify-content-center justify-content-md-between align-items-center">
                    <?php if($options->get('show_footer_menu_v3')){ ?>
                    <ul class="style-none bottom-nav d-flex flex-wrap justify-content-center">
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
                    <p class="mb-15 text-center text-lg-start order-md-first"><?php echo wp_kses($options->get('copyright_text_v3', 'Copyright © 2024. All Rights Reserved.'), true); ?></p>
                </div>
            </div>
        </div>
    </div> <!-- /.footer-two -->