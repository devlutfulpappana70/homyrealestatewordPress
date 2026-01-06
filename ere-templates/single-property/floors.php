<?php
/**
 * @var $property_floors
 */
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
if (is_array($property_floors) && count($property_floors) > 0):
    wp_enqueue_script('bootstrap-tabcollapse'); ?>
    <div class="single-property-element property-floors-tab property-tab">
        <?php $index = 0; ?>
        <div class="ere-property-element">
            <ul id="ere-floors-tabs" class="nav nav-tabs border-0">
                <?php foreach ($property_floors as $floor): ?>
                    <?php
	                    $nav_link_classes = array('nav-link');
	                    if ($index === 0) {
	                    	$nav_link_classes[] = 'active';
	                    }
	                 ?>
                    <li>
	                    <a class="<?php echo esc_attr(join(' ',$nav_link_classes)) ?>" data-toggle="tab" href="#ere-floor-<?php echo esc_attr($index); ?>">
                            <?php echo !empty($floor[ERE_METABOX_PREFIX . 'floor_name']) ? esc_html($floor[ERE_METABOX_PREFIX . 'floor_name']) : (esc_html__('Floor', 'homy') . ' ' . ($index + 1)) ?></a>
                    </li>
                    <?php $index++; ?>
                <?php endforeach; ?>
            </ul>
            <div class="bg-wrapper bg-white shadow4 border-20 p-40">
                <div class="tab-content">
                    <?php $index = 0; ?>
                    <?php foreach ($property_floors as $floor):
                        $image_id = $floor[ERE_METABOX_PREFIX . 'floor_image']['id'];
                        $image_src = '';
                        $get_image_src = wp_get_attachment_image_src($image_id, 'full');
                        if (is_array($get_image_src) && count($get_image_src) > 0) {
                            $image_src = $get_image_src[0];
                        }
                        $floor_size = $floor[ERE_METABOX_PREFIX . 'floor_size'];
                        $floor_size_postfix = $floor[ERE_METABOX_PREFIX . 'floor_size_postfix'];
                        $floor_bathrooms = $floor[ERE_METABOX_PREFIX . 'floor_bathrooms'];
                        $floor_price = $floor[ERE_METABOX_PREFIX . 'floor_price'];
                        $floor_price_postfix = $floor[ERE_METABOX_PREFIX . 'floor_price_postfix'];
                        $floor_bedrooms = $floor[ERE_METABOX_PREFIX . 'floor_bedrooms'];
                        $floor_description = $floor[ERE_METABOX_PREFIX . 'floor_description'];
                        $gallery_id = 'ere_floor-' . rand();
                        ?>
                        <div id="ere-floor-<?php echo esc_attr($index) ?>"
                             class="tab-pane fade<?php if ($index === 0): ?> show active<?php endif; ?>">
                            <?php if (!empty($image_src)): ?>
                                <div class="floor-image ere-light-gallery mg-bottom-20 border-20 overflow-hidden">
                                    <img class="border-20" src="<?php echo esc_url($image_src); ?>" alt="<?php the_title_attribute(); ?>">
                                    <a data-thumb-src="<?php echo esc_url($image_src); ?>"
                                       data-gallery-id="<?php echo esc_attr($gallery_id); ?>"
                                       data-rel="ere_light_gallery" href="<?php echo esc_url($image_src); ?>"
                                       class="zoomGallery"><i
                                            class="fa fa-expand"></i></a>
                                </div>
                            <?php endif; ?>
                            <?php if (isset($floor_description) && !empty($floor_description)): ?>
                                <div class="floor-description">
                                    <p class="fs-20 lh-lg mb-30 mt-30"><?php echo wp_kses_post($floor_description); ?></p>
                                </div>
                            <?php endif; ?>
                            <div class="feature-list-two">
                                <ul class="style-none d-flex flex-wrap justify-content-between">
                                    <?php if (isset($floor_size) && !empty($floor_size)): ?>
                                        <li>
                                            <span><?php esc_html_e('Size', 'homy'); ?></span>
                                        <span class="fw-500 color-dark">
                                            <?php echo esc_html($floor_size); ?>
                                            <?php if (isset($floor_size_postfix) && !empty($floor_size_postfix)): ?>
                                                <?php echo esc_html($floor_size_postfix) ?>
                                            <?php endif; ?>
                                        </span>
                                        </li>
                                    <?php endif; ?>
                                    <?php if (isset($floor_bedrooms) && !empty($floor_bedrooms)): ?>
                                        <li>
                                            <span><?php esc_html_e('Bedrooms', 'homy'); ?></span>
                                            <span class="fw-500 color-dark"><?php echo esc_html($floor_bedrooms); ?></span>
                                        </li>
                                    <?php endif; ?>
                                    <?php if (isset($floor_bathrooms) && !empty($floor_bathrooms)): ?>
                                        <li class="pb-0">
                                            <span><?php esc_html_e('Bathrooms', 'homy'); ?></span>
                                            <span class="fw-500 color-dark"><?php echo esc_html($floor_bathrooms); ?></span>
                                        </li>
                                    <?php endif; ?>
        
                                    <?php if (isset($floor_price) && !empty($floor_price)): ?>
                                        <li class="pb-0">
                                            <span><?php esc_html_e('Price', 'homy'); ?></span>
                                            <span class="fw-500 color-dark">
                                                <?php echo wp_kses_post(ere_get_format_money($floor_price)) ; ?>
                                                <?php if (isset($floor_price_postfix) && !empty($floor_price_postfix)): ?>
                                                    <?php echo esc_html(' / ' . $floor_price_postfix) ?>
                                                <?php endif; ?>
                                            </span>
                                        </li>
                                    <?php endif; ?>
        
                                </ul>
                            </div>
                        </div>
                        <?php $index++; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <script type="text/javascript">
            jQuery(document).ready(function ($) {
                $('#ere-floors-tabs').tabCollapse();
            });
        </script>
    </div>
<?php endif; ?>