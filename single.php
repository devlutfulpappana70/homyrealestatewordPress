<?php
/**
 * Blog Post Main File.
 *
 * @package HOMY
 * @author  TemplatePath
 * @version 1.0
 */

get_header();
$data    = \HOMY\Includes\Classes\Common::instance()->data( 'single' )->get();
$layout = $data->get( 'layout' );
$sidebar = $data->get( 'sidebar' );
$layout = ( $layout ) ? $layout : 'full';
$sidebar = ( $sidebar ) ? $sidebar : '';
if (is_active_sidebar( $sidebar )) {$layout = 'right';} else{$layout = 'full';}
$class = ( !$layout || $layout == 'full' ) ? 'col-lg-12 col-md-12 col-sm-12 col-xs-12' : 'col-lg-8 col-md-12 col-sm-12 col-xs-12';
$options = homy_WSH()->option();

if ( class_exists( '\Elementor\Plugin' ) && $data->get( 'tpl-type' ) == 'e') {
	
	while(have_posts()) {
	   the_post();
	   the_content();
    }

} else {
?>

<?php if ( class_exists( '\Elementor\Plugin' )):?>
	<?php do_action( 'homy_banner', $data );?>
<?php else:?>
<?php endif;?>

<!--
=====================================================
    Blog Details
=====================================================
-->
<div class="blog-details border-top mt-130 xl-mt-100 pt-100 xl-pt-80 mb-100 xl-mb-80">
    <div class="container">
        <div class="row gx-xl-5">
        	<?php
				if ( $data->get( 'layout' ) == 'left' ) {
					do_action( 'homy_sidebar', $data );
				}
			?>
            <div class="content-side <?php echo esc_attr( $class ); ?>">
				<?php 
					while ( have_posts() ) : the_post(); 
					$post_thumbnail_id = get_post_thumbnail_id($post->ID);
					$post_thumbnail_url = wp_get_attachment_url( $post_thumbnail_id ); 
				?>
				<div class="thm-unit-test">
                	<div class="blog-post-meta mb-30 lg-mb-30">
                        <div class="post-info"><?php the_category(', '); ?> . <span class="te-color_light"><?php the_time( 'g:i a' ); ?></span></div>
                        <h3 class="blog-title detail-blog__title"><?php the_title();?></h3>
                    </div>
                    <article class="blog-post-meta">
                        <?php if( $post_thumbnail_url ){?>
                        <figure class="post-img position-relative mb-40" style="background-image: url(<?php echo esc_url( $post_thumbnail_url );?>);">
                            <?php if( $options->get( 'single_post_date' ) ){ ?><div class="fw-500 date d-inline-block"><?php echo get_the_date('d'); ?> <?php echo get_the_date('M'); ?></div><?php } ?>
                        </figure>
                        <?php };?>
                        <div class="post-data">
                            <div class="text"><?php the_content(); ?></div>
                            <div class="clearfix"></div>
                            <?php wp_link_pages(array('before'=>'<div class="paginate-links mt-40">'.esc_html__('Pages: ', 'homy'), 'after' => '</div>', 'link_before'=>'<span>', 'link_after'=>'</span>')); ?>
                        </div>
                        <?php if(function_exists('bunch_share_us_two') || has_tag()){ ?>
                        <div class="bottom-widget d-sm-flex align-items-center justify-content-between flex-wrap">
                            <?php if(has_tag()){ ?>
                            <ul class="d-flex align-items-center tags style-none">
                                <li><?php esc_html_e('Tag:', 'homy'); ?></li>
                                <?php the_tags('<li>', '</li><li>', '</li>'); ?>
                            </ul>
                            <?php } ?>
                            
                            <?php if(function_exists('bunch_share_us_two')){ ?>
                            <?php echo bunch_share_us_two(get_the_id(),$post->post_name );?>
                            <?php } ?>
                        </div>
                        <?php } ?>
                    </article>
                    <?php comments_template(); ?>
                </div>
				<?php endwhile; ?>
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

<?php }
get_footer();
