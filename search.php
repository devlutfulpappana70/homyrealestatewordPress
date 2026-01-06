<?php
/**
 * Tag Main File.
 *
 * @package HOMY
 * @author  TemplatePath
 * @version 1.0
 */
$options = homy_WSH()->option();
$allowed_html = wp_kses_allowed_html( 'post' );
get_header();
global $wp_query;
$data  = \HOMY\Includes\Classes\Common::instance()->data( 'search' )->get();
$layout = $data->get( 'layout' );
$sidebar = $data->get( 'sidebar' );
$layout = ( $layout ) ? $layout : 'right';
$sidebar = ( $sidebar ) ? $sidebar : 'default-sidebar';
if (is_active_sidebar( $sidebar )) {$layout = 'right';} else{$layout = 'full';}
$class = ( !$layout || $layout == 'full' ) ? 'col-lg-12 col-md-12 col-sm-12 col-xs-12' : 'col-lg-8 col-md-12 col-sm-12 col-xs-12';
if ( class_exists( '\Elementor\Plugin' ) AND $data->get( 'tpl-type' ) == 'e' AND $data->get( 'tpl-elementor' ) ) {
	echo Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $data->get( 'tpl-elementor' ) );
} else {
	?>
	
<?php if( $options->get( 'search_banner_style' ) == 'banner_v3' ):?>

    <!-- 
    =============================================
        Inner Banner
    ============================================== 
    -->
    <div class="inner-banner-three inner-banner text-center z-1 position-relative">
        <div class="bg-wrapper overflow-hidden position-relative z-1" <?php if($data->get( 'banner' )){ ?>style="background-image: url('<?php echo esc_url( $data->get( 'banner' ) ); ?>');"<?php } ?>>
            <div class="container position-relative z-2">
                <h2 class="mb-35 xl-mb-20 md-mb-10 pt-15 font-garamond text-white"><?php if( $data->get( 'title' ) ) echo wp_kses( $data->get( 'title' ), true ); else( the_title( ) ); ?></h2>
                <?php if(homy_the_breadcrumb()){ ?>
                <ul class="theme-breadcrumb style-none d-inline-flex align-items-center justify-content-center position-relative z-1 bottom-line">
                    <?php echo homy_the_breadcrumb(); ?>
                </ul>
                <?php } ?>
            </div>
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/shape/shape_35.svg" alt="<?php esc_attr_e('Awesome Image', 'homy'); ?>" class="lazy-img shapes shape_01">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/shape/shape_36.svg" alt="<?php esc_attr_e('Awesome Image', 'homy'); ?>" class="lazy-img shapes shape_02">
        </div>    
    </div>
    <!-- /.inner-banner-three -->
    
	  <?php elseif( $options->get( 'search_banner_style' ) == 'banner_v2' ):?>
    
    <!-- 
    =============================================
        Inner Banner
    ============================================== 
    -->
    <div class="inner-banner-two inner-banner z-1 pt-170 xl-pt-150 md-pt-130 pb-140 xl-pb-100 md-pb-80 position-relative" <?php if($data->get( 'banner' )){ ?>style="background-image: url('<?php echo esc_url( $data->get( 'banner' ) ); ?>');"<?php } ?>>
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
                    <p class="sub-heading"><?php echo wp_kses( $options->get( 'search_banner_text' ), true ); ?></p>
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
        <?php if($data->get( 'banner' )){ ?><img src="<?php echo esc_url( $data->get( 'banner' ) ); ?>" alt="<?php esc_attr_e('Awesome Image', 'homy'); ?>" class="lazy-img shapes w-100 illustration"><?php } ?>
    </div>
    <!-- /.inner-banner-one -->	

<?php endif; ?>
    
<!--
=====================================================
    Blog Section Three
=====================================================
-->
<div class="blog-section-three mt-130 xl-mt-100 mb-150 xl-mb-100">
    <div class="container">
        <div class="row gx-xl-5">
            
                <?php
					if ( $data->get( 'layout' ) == 'left' ) {
						do_action( 'homy_sidebar', $data );
					}
                ?>
                <div class="content-side <?php echo esc_attr( $class ); ?>">
                	
					<?php if( have_posts() ) : ?>
                        <div class="thm-unit-test">
                            <?php
                                while ( have_posts() ) :
                                    the_post();
                                    homy_template_load( 'templates/blog/blog.php', compact( 'data' ) );
                                endwhile;
                                wp_reset_postdata();
                            ?>
                        </div>
                    
                    <!--Pagination-->
                    <div class="styled-pagination">
						<?php homy_the_pagination( $wp_query->max_num_pages );?>
                    </div>
                        
					<?php else : ?>
                    <div class="search-notfound">
                        <p class="mb-30"><?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'homy' ); ?></p>
                        <div class="hl-blog-sidebar p-l0">
                        	<div class="hl-sidebar-widget">
                            	<?php get_search_form() ?>
                            </div>
                        </div>
                    </div>
                        
                    <?php endif; ?>
                    
                </div>
                <?php
                    if ( $data->get( 'layout' ) == 'right' ) {
                        do_action( 'homy_sidebar', $data );
                    }
                ?>
            </div>
        </div>
    </div>
    <!--End blog area--> 
<?php
}
get_footer();

