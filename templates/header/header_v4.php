<?php
$options = homy_WSH()->option();
$allowed_html = wp_kses_allowed_html( 'post' );

//Home Logo Settings
$logo_v4 = $options->get( 'logo_v4' );
$logo_dimension_v4 = $options->get( 'logo_dimension_v4' );

$logo_type = '';
$logo_text = '';
$logo_typography = ''; ?>

    
    <?php if($options->get('show_seach_form_v4')){ ?>
    <div class="modal fade" id="searchModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen modal-dialog-centered">
            <div class="modal-content d-flex justify-content-center">
                <?php get_template_part('searchform1')?>
            </div>
        </div>
    </div>
    <?php } ?>
    
    <!-- 
    =============================================
        Theme Main Menu
    ============================================== 
    -->
    <header class="theme-main-menu menu-overlay menu-style-four sticky-menu">
        <div class="inner-content gap-two">
            <div class="top-header position-relative">
                <div class="d-flex align-items-center">
                    
                    <div class="logo order-lg-0">
                        <div class="d-flex align-items-center">
                            <?php echo homy_logo( $logo_type, $logo_v4, $logo_dimension_v4, $logo_text, $logo_typography ); ?>
                        </div>
                    </div>
                    
                    <!-- logo -->
                    <div class="right-widget ms-auto me-3 me-lg-0 order-lg-3">
                        <ul class="d-flex align-items-center style-none">
                            <?php if( $options->get('show_phone_no_v4') ){?>
                            <li class="d-none d-md-flex align-items-center login-btn-one me-4 me-xxl-5">
                                <i class="far fa-phone-volume"></i>
                                <a href="tel:<?php echo esc_attr($options->get('phone_no_v4')); ?>" class="tran3s"><?php echo wp_kses($options->get('phone_no_v4'), true); ?></a>
                            </li>
                            <?php } ?>
							<?php if($options->get('show_login_icon_v4')){ ?>
                            <li>
                                <a href="<?php echo esc_url( $options->get(  'link_v4' ) );?>" class="login-btn-two rounded-circle tran3s d-flex align-items-center justify-content-center"><i class="far fa-lock"></i></a>
                            </li>
                            <?php } ?>
                            <?php if($options->get('show_seach_form_v4')){ ?>
                            <li>
                                <a href="#" data-bs-toggle="modal" data-bs-target="#searchModal" class="search-btn-one rounded-circle tran3s d-flex align-items-center justify-content-center"><i class="bi bi-search"></i></a>
                            </li>
                            <?php } ?>
                        </ul>
                    </div>
                    <nav class="navbar navbar-expand-lg p0 ms-lg-5 order-lg-2">
                        <button class="navbar-toggler d-block d-lg-none" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                            aria-label="Toggle navigation">
                            <span></span>
                        </button>
                        <div class="collapse navbar-collapse ms-xl-5" id="navbarNav">
                            <ul class="navbar-nav align-items-lg-center">
                                <li class="d-block d-lg-none">
                                    <div class="logo">
                                    	<div class="d-block"><?php echo homy_logo( $logo_type, $logo_v4, $logo_dimension_v4, $logo_text, $logo_typography ); ?></div>
                                    </div>
                                </li>
                                
								<?php wp_nav_menu( array( 'theme_location' => 'main_menu', 'container_id' => 'navbar-collapse-1',
									'container_class'=>'navbar-collapse collapse navbar-right',
									'menu_class'=>'nav navbar-nav',
									'fallback_cb'=>false,
									'items_wrap' => '%3$s',
									'container'=>false,
									'depth'=>'3',
									'walker'=> new Bootstrap_walker()
								) ); ?>
                                
                                <?php if( $options->get('show_phone_no_v4') ){?>
                                <li class="d-md-none d-flex align-items-center justify-content-center login-btn-one ps-2 pe-2 mt-40">
                                    <span class="pe-3 fw-500"><?php echo wp_kses($options->get('phone_title_v4'), true); ?></span>
                                    <a href="tel:<?php echo esc_attr($options->get('phone_no_v4')); ?>" class="tran3s"><?php echo wp_kses($options->get('phone_no_v4'), true); ?></a>
                                </li>
                                <?php } ?>
                            </ul>
                        </div>
                    </nav>
                </div>
            </div> <!--/.top-header-->
        </div> <!-- /.inner-content -->
    </header> 
    <!-- /.theme-main-menu -->
    