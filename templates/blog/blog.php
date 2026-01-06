<?php

/**
 * Blog Content Template
 *
 * @package    WordPress
 * @subpackage HOMY
 * @author     TemplatePath
 * @version    1.0
 */

if ( class_exists( 'Homy_Resizer' ) ) {
	$img_obj = new Homy_Resizer();
} else {
	$img_obj = array();
}

$options = homy_WSH()->option();
$allowed_tags = wp_kses_allowed_html('post');
global $post;
$post_thumbnail_id = get_post_thumbnail_id($post->ID);
$post_thumbnail_url = wp_get_attachment_url( $post_thumbnail_id ); 
?>

<div <?php post_class(); ?>>
	
	
    <article class="blog-meta-three mb-70 lg-mb-40">
        <?php if(has_post_thumbnail()){ ?>
        <figure class="post-img position-relative mb-35" style="background-image: url(<?php echo esc_url( $post_thumbnail_url );?>);">
            <?php if(! $options->get( 'blog_post_date' ) ){ ?><a href="<?php echo esc_url( get_the_permalink( get_the_id() ) );?>" class="stretched-link fw-500 date tran3s"><?php echo get_the_date('d'); ?> <?php echo get_the_date('M'); ?></a><?php } ?>
        </figure>
        <?php } ?>
        <div class="post-data">
            <div class="post-info"><?php if( has_category() ){?><?php the_category(', '); ?> . <?php };?><?php the_time( 'g:i a' ); ?></div>
            <a href="<?php echo esc_url( get_the_permalink( get_the_id() ) );?>" class="blog-title d-block"><h4><?php the_title(); ?></h4></a>
            <?php the_excerpt(); ?>
            <a href="<?php echo esc_url( get_the_permalink( get_the_id() ) );?>" class="btn-eight"><span><?php esc_html_e('Read More', 'homy'); ?></span> <i class="bi bi-arrow-up-right"></i></a>
        </div>
    </article>
    <!-- /.blog-meta-three -->
    
            
</div>