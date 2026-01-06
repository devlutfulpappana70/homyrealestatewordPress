<?php
/**
 * Banner Template
 *
 * @package    WordPress
 * @subpackage TemplatePath
 * @author     TemplatePath
 * @version    1.0
 */
if ( $data->get( 'enable_banner' ) AND $data->get( 'banner_type' ) == 'e' AND ! empty( $data->get( 'banner_elementor' ) ) ) {
	echo Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $data->get( 'banner_elementor' ) );
	return false;
}
?>
<?php if ( $data->get( 'enable_banner' ) ) : ?>
	
    <?php if( $data->get( 'banner_style' ) == 'banner_v3' ):?>
    
    <!-- 
    =============================================
        Inner Banner
    ============================================== 
    -->
    <div class="inner-banner-three inner-banner text-center z-1 position-relative">
        <div class="bg-wrapper overflow-hidden position-relative z-1" <?php if($data->get( 'banner' )){ ?> style="background-image: url(<?php echo esc_url( $data->get( 'banner' ) ); ?>);"<?php } ?>>
            <div class="container position-relative z-2">
                <h2 class="mb-35 xl-mb-20 md-mb-10 pt-15 font-garamond text-white"><?php if( $data->get( 'title' ) ) echo wp_kses( $data->get( 'title' ), true ); else( the_title( ) ); ?></h2>
                <?php if(homy_the_breadcrumb()){ ?>
                <ul class="theme-breadcrumb style-none d-inline-flex align-items-center justify-content-center position-relative z-1 bottom-line">
                    <?php echo homy_the_breadcrumb(); ?>
                </ul>
                <?php } ?>
            </div>
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/shape/shape_35.svg" data-src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/shape/shape_35.svg" alt="<?php esc_attr_e('Awesome Image', 'homy'); ?>" class="lazy-img shapes shape_01">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/shape/shape_36.svg" data-src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/shape/shape_36.svg" alt="<?php esc_attr_e('Awesome Image', 'homy'); ?>" class="lazy-img shapes shape_02">
        </div>    
    </div>
    <!-- /.inner-banner-three -->
    
	  <?php elseif( $data->get( 'banner_style' ) == 'banner_v2' ):?>
    
    <!-- 
    =============================================
        Inner Banner
    ============================================== 
    -->
    <div class="inner-banner-two inner-banner z-1 pt-170 xl-pt-150 md-pt-130 pb-140 xl-pb-100 md-pb-80 position-relative" <?php if($data->get( 'banner' )){ ?>style="background-image: url(<?php echo esc_url( $data->get( 'banner' ) ); ?>);"<?php } ?>>
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <h3 class="mb-45 xl-mb-30 md-mb-20"><?php if( $data->get( 'title' ) ) echo wp_kses( $data->get( 'title' ), true ); else( the_title( ) ); ?></h3>
                    <?php if(homy_the_breadcrumb()){ ?>
                    <ul class="theme-breadcrumb style-none d-inline-flex align-items-center justify-content-center position-relative z-1 bottom-line">
                        <?php echo homy_the_breadcrumb(); ?>
                    </ul>
                     <?php } ?>
                </div>
                <div class="col-lg-6">
                    <p class="sub-heading"><?php echo wp_kses( $data->get( 'text' ), true ); ?></p>
                </div>
            </div>
        </div>
    </div>
    <!-- /.inner-banner-two -->
    
    <?php else: ?> 
    
    <!-- 
    =============================================
        Inner Banner
    ============================================== 
    -->
    <div class="inner-banner-one inner-banner bg-pink text-center z-1 pt-160 lg-pt-130 pb-160 xl-pb-120 md-pb-80 position-relative">
        <div class="container">
            <h3 class="mb-35 xl-mb-20 pt-15"><?php if( $data->get( 'title' ) ) echo wp_kses( $data->get( 'title' ), true ); else( the_title( ) ); ?></h3>
            <?php if(homy_the_breadcrumb()){ ?>
            <ul class="theme-breadcrumb style-none d-inline-flex align-items-center justify-content-center position-relative z-1 bottom-line">
                <?php echo homy_the_breadcrumb(); ?>
            </ul>
             <?php } ?>
        </div>
        <?php if($data->get( 'banner' )){ ?><img src="<?php echo esc_url( $data->get( 'banner' ) ); ?>" data-src="<?php echo esc_url( $data->get( 'banner' ) ); ?>" alt="<?php esc_attr_e('Awesome Image', 'homy'); ?>" class="lazy-img shapes w-100 illustration"><?php } ?>
    </div>
    <!-- /.inner-banner-one -->	

<?php endif; endif; ?>
    