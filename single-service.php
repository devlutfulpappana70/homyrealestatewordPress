<?php get_header();
    $data    = \HOMY\Includes\Classes\Common::instance()->data('single-service')->get();

    $layout = $data->get('layout');
    $sidebar = $data->get('sidebar');
    $layout = ($layout) ? $layout : 'right';
    $sidebar = ($sidebar) ? $sidebar : 'default-sidebar';
    if (is_active_sidebar($sidebar)) {
        $layout = 'right';
    } else {
        $layout = 'full';
    }
    $class = (!$layout || $layout == 'full') ? 'col-lg-12 col-sm-12 col-md-12' : 'col-lg-8';
    $options = homy_WSH()->option();

    do_action('homy_banner', $data);
    $allowed_tags = wp_kses_allowed_html('post');
?>


<!--
=====================================================
    Service Details
=====================================================
-->
<div class="service-details mt-150 xl-mt-100 mb-150 xl-mb-100">
    <div class="container">
        <div class="row">

            <?php if( $data->get( 'layout' ) == 'left' ): ?>
			<div class="col-lg-4">
            	 <div class="ms-xl-5">
                    <div class="service-sidebar md-mt-80">
                    <?php dynamic_sidebar( $sidebar ); ?>
                    </div>
                </div>
            </div>
			<?php endif; ?>
            
            <?php 
				while (have_posts()) : the_post(); 
				$term_list = wp_get_post_terms(get_the_id(), 'service_cat', array("fields" => "names"));
			?>
            <div class="<?php echo esc_attr( $class ); ?> content-side">
            	<div class="service-post">
                   <div class="btn-line fw-500 text-uppercase"><?php echo implode( ', ', (array)$term_list );?></div>
                    <?php the_content(); ?>
                </div>
            </div>
			<?php endwhile; ?>
            
            <?php if( $data->get( 'layout' ) == 'right' ): ?>
			<div class="col-lg-4">
            	 <div class="ms-xl-5">
                    <div class="service-sidebar md-mt-80">
                    <?php dynamic_sidebar( $sidebar ); ?>
                    </div>
                </div>
            </div>
			<?php endif; ?>
            
        </div>
    </div>
</div>

<?php get_footer(); ?>
