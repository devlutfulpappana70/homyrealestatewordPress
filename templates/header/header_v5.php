<?php
$options = homy_WSH()->option();
$allowed_html = wp_kses_allowed_html( 'post' );

//Home Logo Settings
$logo_v5 = $options->get( 'logo_v5' );
$logo_dimension_v5 = $options->get( 'logo_dimension_v5' );

$logo_type = '';
$logo_text = '';
$logo_typography = ''; ?>

    
    <?php get_template_part('templates/header/sidebar_settings'); ?>
    
    <!-- 
    =============================================
        Theme Main Menu
    ============================================== 
    -->
    <header class="theme-main-menu menu-overlay menu-style-five sticky-menu">
        <div class="inner-content gap-one">
            <div class="top-header position-relative">
                <div class="d-flex align-items-center">
                    <div class="logo order-lg-0">
                        <div class="d-flex align-items-center">
                            <?php echo homy_logo( $logo_type, $logo_v5, $logo_dimension_v5, $logo_text, $logo_typography ); ?>
                        </div>
                    </div>
                    <!-- logo -->
                    <div class="right-widget ms-auto me-3 me-lg-0 order-lg-4">
                        <ul class="d-flex align-items-center style-none">
                            <?php if( $options->get('show_login_icon_v5') ){
								$login_title_v5 = $options->get(  'login_title_v5' );
								$mlogin_title_v5 = $login_title_v5  ? $login_title_v5  : esc_html__('Login', 'homy');
							?>
                            <li class="d-flex align-items-center login-btn-one">
                                <i class="far fa-lock"></i> 
                                <a href="<?php echo esc_url( $options->get(  'link_v5' ) );?>" class="fw-500 tran3s"><?php echo wp_kses( $mlogin_title_v5, true );?> </a>
                            </li>
                            <?php } ?>
                            <?php if( $options->get('show_button_v5') ){?>
                            <li class="d-none d-md-inline-block ms-3 ms-xl-4 me-xl-4">
                                <a href="<?php echo esc_url($options->get('btn_link_v5')); ?>" class="btn-five md rounded-0" target="_blank"><span><?php echo wp_kses($options->get('btn_title_v5'), true); ?></span> <i class="bi bi-arrow-up-right"></i></a>
                            </li>
                            <?php } ?>
                            <?php if($options->get('show_sidebar_icon_v5')){ ?>
                            <li class="d-none d-xl-block"><button class="sidenavbtn rounded-circle tran3s" type="button" data-bs-toggle="offcanvas" data-bs-target="#sideNav" aria-controls="sideNav"><i class="far fa-bars"></i></button></li>
                        	<?php } ?>
                        </ul>
                    </div>
                    <?php if( $options->get('show_email_address_v5') ){?>
                    <div class="order-lg-2 d-none d-xxl-block">
                        <p class="m0 email-text ps-5 pe-5"><?php echo wp_kses($options->get('email_title_v5'), true); ?> <a href="<?php echo esc_attr($options->get('email_address_v5')); ?>" class="tran3s fw-500 ms-2"><?php echo wp_kses($options->get('email_address_v5'), true); ?></a></p>
                    </div>
                    <?php } ?>
                    
                    <nav class="navbar navbar-expand-lg p0 ms-lg-5 order-lg-3">
                        <button class="navbar-toggler d-block d-lg-none" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                            aria-label="Toggle navigation">
                            <span></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarNav">
                            <ul class="navbar-nav align-items-lg-center">
                                <li class="d-block d-lg-none">
                                    <div class="logo">
                                    	<div class="d-block"><?php echo homy_logo( $logo_type, $logo_v5, $logo_dimension_v5, $logo_text, $logo_typography ); ?></div>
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
                                
                                <?php if( $options->get('show_button_v5') ){?>
                                <li class="d-md-none ps-2 pe-2 mt-20">
                                    <a href="<?php echo esc_url($options->get('btn_link_v5')); ?>" class="btn-five md w-100 rounded-0" target="_blank"><span><?php echo wp_kses($options->get('btn_title_v5'), true); ?></span> <i class="fa-thin fa-arrow-up-right"></i></a>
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
    
    