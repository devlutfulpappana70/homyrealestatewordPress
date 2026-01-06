<?php get_header();
$data    = \HOMY\Includes\Classes\Common::instance()->data('single-project')->get();
	do_action('homy_banner', $data);
    $allowed_tags = wp_kses_allowed_html('post');
?>

<?php while (have_posts()) : the_post();
	$show_project_info = get_post_meta(get_the_id(), 'show_project_info', true);
	$term_list = wp_get_post_terms(get_the_id(), 'project_cat', array("fields" => "names"));
	$info_image = get_post_meta( get_the_id(), 'info_image', true );
?>

<!--
=====================================================
    Project Details One
=====================================================
-->
<div class="project-details-one mt-150 xl-mt-100 mb-170 xl-mb-100">
    <div class="container">
        <div class="row gx-xxl-5">
            <div class="col-lg-6 order-lg-first">
                <?php $gall_images = (get_post_meta(get_the_id(), 'gallery_imgs', true));
					$gall_images = explode(',', $gall_images);
					if ($gall_images) :
					foreach ($gall_images as $gall) :
				?>
                <figure class="image-wrapper">
                    <div class="lazy-img w-100"><?php echo wp_get_attachment_image($gall, 'homy_670x695');  ?></div>
                </figure>
                <?php endforeach; endif; ?>
            </div>
            <div class="col-lg-6">
                <div class="details-text ps-xxl-5 md-mt-40">
                    <div class="tag fw-500 text-uppercase"><?php echo implode( ', ', (array)$term_list );?></div>
                    <div class="fs-24 pt-45 xl-pt-30 pb-45 xl-pb-30"><?php the_content(); ?></div>
                    <?php if(get_post_meta( get_the_id(), 'project_info_title', true )){ ?>
                    <h4 class="mb-40"><?php echo (get_post_meta( get_the_id(), 'project_info_title', true ));?></h4>
					<?php } ?>
                    <div class="project-info-outline">
                        <div class="main-bg">
                             <?php
								$p_feature_repeater = get_post_meta( get_the_id(), 'p_feature', true ); if ($p_feature_repeater) : 
							?>
                            <ul class="style-none">
                            	<?php 
									for ( $i=0; $i < count( $p_feature_repeater['p_title'] ); $i++ ) {
										$rep_title = ( isset( $p_feature_repeater['p_title'][$i] ) && !empty( $p_feature_repeater['p_title'][$i] ) ) ? $p_feature_repeater['p_title'][$i] : '';
										$rep_text = ( isset( $p_feature_repeater['p_text'][$i] ) && !empty( $p_feature_repeater['p_text'][$i] ) ) ? $p_feature_repeater['p_text'][$i] : '';
										$rep_img = ( isset( $p_feature_repeater['p_img'][$i] ) && !empty( $p_feature_repeater['p_img'][$i] ) ) ? $p_feature_repeater['p_img'][$i] : '';
								?>
                                <li class="position-relative z-1">
                                    <div class="num fw-light"><?php $i = sprintf('%02d', $i); echo wp_kses_post( $i ); ?></div>
                                    <img src="<?php echo wp_get_attachment_url($rep_img['id']);?>" alt="<?php esc_attr_e( 'Awesome Image', 'homy' );?>" class="lazy-img icon">
                                    <strong><?php echo wp_kses( $rep_title, true );?></strong>
                                    <span><?php echo wp_kses( $rep_text, true );?></span>
                                </li>
                                <?php } ?>
                            </ul>
                            <?php endif; ?>
                        </div>
                        <!-- /.main-bg -->
                    </div>
                    <!-- /.project-info-outline -->
                    <?php if(get_post_meta( get_the_id(), 'project_info_text', true )){ ?>
                    <p class="fs-20 pt-50 pb-35"><?php echo (get_post_meta( get_the_id(), 'project_info_text', true ));?></p>
                    <?php } ?>
					
                    <?php
						$icons = get_post_meta(get_the_id(), 'project_social_media_tabs', true); if ($icons) : 
					?>
					<ul class="style-none d-flex align-items-center social-icon">
                    	 <?php if(get_post_meta( get_the_id(), 'project_social_title', true )){ ?><li><?php echo (get_post_meta( get_the_id(), 'project_social_title', true ));?></li><?php } ?>
						<?php
							for ( $i=0; $i < count( $icons['select_social_media'] ); $i++ ) {
							$social_icon = ( isset( $icons['select_social_media'][$i] ) && !empty( $icons['select_social_media'][$i] ) ) ? $icons['select_social_media'][$i] : '';
							$social_link = ( isset( $icons['link_social_media'][$i] ) && !empty( $icons['link_social_media'][$i] ) ) ? $icons['link_social_media'][$i] : '';
						?>
						<li><a target="_blank" href="<?php echo esc_url($social_link); ?>" class="fab <?php echo esc_attr(str_replace("fa ", " ", $social_icon)); ?>"></a></li>
						<?php } ?>
					 </ul>
					<?php endif; ?>
                    
                    
					
                    
                    <?php global 
						$post; $next_post = get_next_post();
						$post_thumbnail_id2 = get_post_thumbnail_id(get_the_id( $next_post ));
						$post_thumbnail_url2 = wp_get_attachment_url( $post_thumbnail_id2 );
						if (!empty($next_post)):
					?>		
                    <div class="page-pagination mt-45 pt-50">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center page-title position-relative">
                                <div class="lazy-img img"><?php echo get_the_post_thumbnail($next_post->ID, 'homy_80x80'); ?></div>
                                <div class="ps-4">
                                    <span><?php esc_html_e('Next PROJECT', 'homy'); ?></span>
                                    <h5 class="m0"><?php echo wp_kses_post($next_post->post_title); ?></h5>
                                </div>
                            </div>
                            <a href="<?php echo esc_url(get_permalink($next_post->ID)); ?>" class="btn-four rounded-circle inverse"><i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                    <!-- /.page-pagination -->
                    <?php endif; ?>
                </div>
                <!-- /.details-text -->
            </div>
        </div>
    </div>
</div>
<!-- /.project-details-one -->

<?php endwhile; ?>
<?php get_footer(); ?>
