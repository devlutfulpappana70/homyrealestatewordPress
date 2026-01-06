<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
global $post;
$property_gallery = get_post_meta(get_the_ID(), ERE_METABOX_PREFIX . 'property_images', true);

if ($property_gallery):
    $property_gallery = explode('|', $property_gallery); ?>
    
	<div class="media-gallery mt-100 xl-mt-80 lg-mt-60">
        <div id="media_slider" class="carousel slide row">
            <div class="col-lg-10">
                <div class="bg-white shadow4 border-20 p-30 md-mb-20">
                    <div class="position-relative z-1 overflow-hidden border-20">
                        <div class="carousel-inner">
                            <?php
                                $gallery_id = 'ere_gallery-' . rand();
                                foreach ($property_gallery as $key => $image):
                                $image_src = ere_image_resize_id($image, 1120, 700, true);
                                $image_full_src = wp_get_attachment_image_src($image, 'full');
                                if (!empty($image_src)) {
                            ?>
                            <div class="carousel-item <?php if( $key == 0 ) echo 'active';?>">
                                <img src="<?php echo esc_url($image_src) ?>" alt="<?php the_title(); ?>" title="<?php the_title(); ?>" class="border-20 w-100">
                                <a data-thumb-src="<?php echo esc_url($image_full_src[0]); ?>" data-gallery-id="<?php echo esc_attr($gallery_id); ?>" data-rel="ere_light_gallery" href="<?php echo esc_url($image_full_src[0]); ?>" class="zoomGallery img-fancy-btn border-10 fw-500 fs-16 color-dark"><i class="far fa-expand"></i></a>
                            </div>
                            <?php }; endforeach; ?>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#media_slider" data-bs-slide="prev">
                            <i class="bi bi-chevron-left"></i>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#media_slider" data-bs-slide="next">
                            <i class="bi bi-chevron-right"></i>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-lg-2">
                <div class="carousel-indicators position-relative border-15 bg-white shadow4 p-15 w-100 h-100">
                    <?php
                        foreach ($property_gallery as $key => $image):
                        $image_src = ere_image_resize_id($image, 187, 160, true);
                        if (!empty($image_src)) { 
                    ?>
                    <button type="button" data-bs-target="#media_slider" data-bs-slide-to="<?php echo esc_attr( $key );?>" class="<?php if( $key == 0 ) echo 'active';?>" aria-current="true" aria-label="Slide <?php echo esc_attr( $key );?>">
                        <img src="<?php echo esc_url($image_src) ?>" alt="<?php the_title(); ?>" title="<?php the_title(); ?>" class="border-10 w-100">
                    </button>
                    <?php }; endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    <!-- /.media-gallery -->
    
<?php endif; ?>