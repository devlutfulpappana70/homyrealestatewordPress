<?php
/**
 * @var $custom_property_image_size
 * @var $property_item_class
 * @var $property_image_class
 * @var $property_item_content_class
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
$property_id   = get_the_ID();
$attach_id     = get_post_thumbnail_id();
$no_image_src  = ERE_PLUGIN_URL . 'public/assets/images/no-image.jpg';
$default_image = ere_get_option( 'default_property_image', '' );
$width         = 330;
$height        = 250;
if ( preg_match( '/\d+x\d+/', $custom_property_image_size ) ) {
	$image_sizes = explode( 'x', $custom_property_image_size );
	$width       = $image_sizes[0];
	$height      = $image_sizes[1];
	$image_src   = ere_image_resize_id( $attach_id, $width, $height, true );
	if ( $default_image != '' ) {
		if ( is_array( $default_image ) && $default_image['url'] != '' ) {
			$resize = ere_image_resize_url( $default_image['url'], $width, $height, true );
			if ( $resize != null && is_array( $resize ) ) {
				$no_image_src = $resize['url'];
			}
		}
	}
} else {
	if ( ! in_array( $custom_property_image_size, array( 'full', 'thumbnail' ) ) ) {
		$custom_property_image_size = 'full';
	}
	$image_src = wp_get_attachment_image_src( $attach_id, $custom_property_image_size );
	if ( $image_src && ! empty( $image_src[0] ) ) {
		$image_src = $image_src[0];
	}
	if ( ! empty( $image_src ) ) {
		list( $width, $height ) = getimagesize( $image_src );
	}
	if ( $default_image != '' ) {
		if ( is_array( $default_image ) && $default_image['url'] != '' ) {
			$no_image_src = $default_image['url'];
		}
	}
}
$property_meta_data = get_post_custom( $property_id );
$excerpt            = get_the_excerpt();
$price              = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'property_price' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'property_price' ][0] : '';
$price_short        = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'property_price_short' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'property_price_short' ][0] : '';
$price_unit         = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'property_price_unit' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'property_price_unit' ][0] : '';
$price_prefix       = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'property_price_prefix' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'property_price_prefix' ][0] : '';
$price_postfix      = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'property_price_postfix' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'property_price_postfix' ][0] : '';
$property_address   = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'property_address' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'property_address' ][0] : '';
$property_size      = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'property_size' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'property_size' ][0] : '';
$property_bedrooms  = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'property_bedrooms' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'property_bedrooms' ][0] : '0';
$property_bathrooms = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'property_bathrooms' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'property_bathrooms' ][0] : '0';
$property_featured  = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'property_featured' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'property_featured' ][0] : '0';

// Get Agent name
$agent_display_option = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'agent_display_option' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'agent_display_option' ][0] : '';
$property_agent       = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'property_agent' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'property_agent' ][0] : '';
$agent_name           = $agent_link = '';
if ( $agent_display_option == 'author_info' ) {
	global $post;
	$user_id   = $post->post_author;
	$user_info = get_userdata( $user_id );

	if ( empty( $user_info->first_name ) && empty( $user_info->last_name ) ) {
		$agent_name = $user_info->user_login;
	} else {
		$agent_name = $user_info->first_name . ' ' . $user_info->last_name;
	}

	$author_agent_id = get_the_author_meta( ERE_METABOX_PREFIX . 'author_agent_id', $user_id );
	$agent_status    = get_post_status( $author_agent_id );
	if ( $agent_status == 'publish' ) {
		$agent_link = get_the_permalink( $author_agent_id );
	} else {
		$agent_link = get_author_posts_url( $user_id );
	}

} elseif ( $agent_display_option == 'other_info' ) {
	$agent_name = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'property_other_contact_name' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'property_other_contact_name' ][0] : '';
} elseif ( $agent_display_option == 'agent_info' && ! empty( $property_agent ) ) {
	$agent_name = get_the_title( $property_agent );
	$agent_link = get_the_permalink( $property_agent );
}

$property_item_type   = get_the_terms( $property_id, 'property-type' );
$property_item_label  = get_the_terms( $property_id, 'property-label' );
$property_item_status = get_the_terms( $property_id, 'property-status' );

$property_link = get_the_permalink();
if ( $property_featured ) {
	$property_item_class[] = 'ere-property-featured';
}
if ( ! isset( $property_image_class ) ) {
	$property_image_class = array();
}
$property_image_class[] = 'property-image';


if ( ! isset( $property_item_content_class ) ) {
	$property_item_content_class = array();
}

$property_item_content_class[] = 'property-item-content';


?>
<div class="<?php echo esc_attr( join( ' ', $property_item_class ) ); ?>">
	<div class="property-item ere-property-featured">
        
        <div class="listing-card-seven border-20 p-20 mb-35 wow fadeInUp">
            <div class="d-flex flex-wrap layout-one">
                <div class="img-gallery position-relative z-1 border-20 overflow-hidden" style="background-image: url(<?php echo esc_url( $image_src ) ?>);">
                    <div class="fav-btn te-fav__wrap list-one-fav__wrap tran3s">
						<?php
                            /**
                             * ere_property_action hook.
                             *
                             * @hooked property_social_share - 5
                             * @hooked property_favorite - 10
                             * @hooked property_compare - 15
                             */
                            do_action( 'ere_property_action' ); ?>
                    </div>
                </div>
                <!-- /.img-gallery -->
                <div class="property-info list-one__info">
                    
                    <?php if ( $property_item_label || $property_featured ): ?>
                    <div class="te-tag sale fw-500 border-20">
                        <?php if ( $property_featured ): ?>
                            <span class="te-featured border-20"><?php esc_html_e( 'Featured', 'homy' ); ?></span>
                        <?php endif; ?>
                        
                        <?php if ( $property_item_label ): ?>
                            <?php foreach ( $property_item_label as $label_item ): ?>
                                <span class="te-offer border-20"><?php echo esc_html( $label_item->name ) ?></span>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ( $property_item_status ): ?>
                        <div class="tag border-20">
                            <?php foreach ( $property_item_status as $status ): ?>
                                <?php echo esc_html( $status->name ) ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ( ! empty( $property_address ) ):
						$property_location = get_post_meta( $property_id, ERE_METABOX_PREFIX . 'property_location', true );
						if ( $property_location ) {
							$google_map_address_url = "http://maps.google.com/?q=" . $property_location['address'];
						} else {
							$google_map_address_url = "http://maps.google.com/?q=" . $property_address;
						}
					?>
					<div class="address te-location fs-16 mt-20" title="<?php echo esc_attr( $property_address ) ?>">
						<a target="_blank" href="<?php echo esc_url( $google_map_address_url ); ?>">
							<?php echo esc_attr( $property_address ) ?>
						</a>
					</div>
					<?php endif; ?>
                    
                    <div class="feature2 fs-16 color-dark mt-20 mb-30 pb-5">
                        <ul class="style-none d-flex flex-wrap align-items-center justify-content-between">
                            
                            <?php if ( ! empty( $property_size ) ): ?>
                            <li class="d-flex align-items-center">
                                <img src="<?php echo esc_url( get_template_directory_uri() );?>/assets/images/icon/icon_04.svg" data-src="<?php echo esc_url( get_template_directory_uri() );?>/assets/images/icon/icon_04.svg" alt="<?php esc_attr_e( 'Icon', 'homy' );?>" class="lazy-img icon me-2">
                                <span class="fs-16">
                                    <?php 
                                        $measurement_units = ere_get_measurement_units();
                                        echo wp_kses_post( sprintf( '%s %s', ere_get_format_number( $property_size ), $measurement_units ) ); 
                                    ?>
                                </span>
                            </li>
                            <?php endif; ?>
                            
                            <?php if ( ! empty( $property_bedrooms ) ): ?>
                            <li class="d-flex align-items-center">
                                <img src="<?php echo esc_url( get_template_directory_uri() );?>/assets/images/icon/icon_05.svg" data-src="<?php echo esc_url( get_template_directory_uri() );?>/assets/images/icon/icon_05.svg" alt="<?php esc_attr_e( 'Icon', 'homy' );?>" class="lazy-img icon me-2">
                                <span class="fs-16">
                                    <?php printf( _n( '%s Bed', '%s Beds', $property_bedrooms, 'homy' ), $property_bedrooms ); ?>
                                </span>
                            </li>
                            <?php endif; ?>
                            
                            <?php if ( ! empty( $property_bathrooms ) ): ?>
                            <li class="d-flex align-items-center">
                                <img src="<?php echo esc_url( get_template_directory_uri() );?>/assets/images/icon/icon_06.svg" data-src="<?php echo esc_url( get_template_directory_uri() );?>/assets/images/icon/icon_06.svg" alt="<?php esc_attr_e( 'Icon', 'homy' );?>" class="lazy-img icon me-2">
                                <span class="fs-16">
                                    <?php printf( _n( '%s Bath', '%s Baths', $property_bathrooms, 'homy' ), $property_bathrooms ); ?>
                                </span>
                            </li>
                            <?php endif; ?>
                            
                        </ul>
                    </div>
                    <div class="pl-footer d-flex align-items-center justify-content-between">
                        
                        <?php if ( ! empty( $price ) ): ?>
                        <strong class="price fw-500 color-dark sm w-auto m0">
                            <?php if ( ! empty( $price_prefix ) ) {
                                echo '<sub>' . esc_html($price_prefix)  . ' </sub>';
                            } ?>
                            <?php echo wp_kses_post(ere_get_format_money( $price_short, $price_unit ))  ?>
                            <?php if ( ! empty( $price_postfix ) ) {
                                echo '<sub> / ' . esc_html($price_postfix)  . '</sub>';
                            } ?>
                        </strong>
                        <?php elseif ( ere_get_option( 'empty_price_text', '' ) != '' ): ?>
                            <strong class="price fw-500 color-dark sm w-auto m0">
                                <?php echo esc_html(ere_get_option( 'empty_price_text', '' ))  ?>
                            </strong>
                        <?php endif; ?>
                        
                        <a href="<?php echo esc_url( $property_link ); ?>" class="btn-four rounded-circle"><i class="bi bi-arrow-up-right"></i></a>
                    </div>
                </div>
                <!-- /.property-info -->
            </div>
        </div>
        <!-- /.listing-card-seven -->
    </div>
</div>