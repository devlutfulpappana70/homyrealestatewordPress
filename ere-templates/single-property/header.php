<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
global $post;
$property_id=get_the_ID();
$property_meta_data = get_post_custom( $property_id );
$property_identity         = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'property_identity' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'property_identity' ][0] : '';
$property_size         = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'property_size' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'property_size' ][0] : '';
$property_bedrooms    = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'property_bedrooms' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'property_bedrooms' ][0] : '0';
$property_bathrooms   = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'property_bathrooms' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'property_bathrooms' ][0] : '0';

$property_title = get_the_title();
$property_address     = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'property_address' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'property_address' ][0] : '';
$property_status = get_the_terms( $property_id, 'property-status' );
$property_price              = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'property_price' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'property_price' ][0] : '';
$property_price_short              = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'property_price_short' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'property_price_short' ][0] : '';
$property_price_unit             = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'property_price_unit' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'property_price_unit' ][0] : '';

$property_price_prefix      = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'property_price_prefix' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'property_price_prefix' ][0] : '';
$property_price_postfix      = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'property_price_postfix' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'property_price_postfix' ][0] : '';

?>

<div class="row property-info-action">
    <div class="col-lg-6">
        <?php if ( ! empty( $property_title ) ){ ?>
        <h3 class="property-titlee"><?php the_title(); ?></h3>
        <?php };?>
        <div class="d-flex flex-wrap mt-10">
            <?php if ( $property_status ) : ?>
            <div class="list-type text-uppercase border-20 mt-15 me-3">
            	<?php foreach ( $property_status as $status ) :?>
                	<?php echo esc_html( $status->name ); ?>
                <?php endforeach; ?>
            </div>
            <?php endif;?>
            
            <?php if ( ! empty( $property_address ) ):
				$property_location = get_post_meta($property_id, ERE_METABOX_PREFIX . 'property_location', true);
				if($property_location)
				{
					$google_map_address_url = "http://maps.google.com/?q=" . $property_location['address'];
				}
				else
				{
					$google_map_address_url = "http://maps.google.com/?q=" . $property_address;
				}
			?>
            <a target="_blank" href="<?php echo esc_url($google_map_address_url); ?>" class="address mt-15">
                <i class="bi bi-geo-alt"></i> 
                <?php echo esc_attr($property_address) ?>
            </a>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-lg-6 text-lg-end">
        <div class="d-inline-block md-mt-40">
            
			<?php if (!empty( $property_price ) ): ?>
            <div class="price color-dark fw-500">
            	<?php if(!empty( $property_price_prefix )){?>
                	<?php echo wp_kses_post( $property_price_prefix ); ?> : 
                <?php };?>
				<?php echo wp_kses_post(ere_get_format_money( $property_price_short,$property_price_unit )) ;?>
                <?php if(!empty( $property_price_postfix )) {?>
                	<span class="fs-20 fw-500 color-dark">/ <?php echo  wp_kses_post($property_price_postfix) ; ?></span>
                <?php };?>
            </div>
            <?php endif; ?>
            
            <div class="est-price fs-20 mt-25 mb-35 md-mb-30">
                <?php esc_html_e( 'Property ID', 'homy' ); ?> 
                <span class="fw-500 color-dark">
                	<?php if(!empty($property_identity))
						{
                            echo esc_html($property_identity);
                        }
                        else
                        {
                            echo esc_html($property_id);
                        }
                    ?>
                </span>
            </div>
            
            <div class="property-action">
                <div class="property-action-inner clearfix">
                    <?php
                    if (ere_get_option('enable_social_share', '1') == '1') {
                        ere_get_template('global/social-share.php');
                    }
                    if (ere_get_option('enable_favorite_property', '1') == '1') {
                        ere_get_template('property/favorite.php');
                    }
                    if (ere_get_option('enable_compare_properties', '1') == '1'):?>
                        <a class="compare-property" href="javascript:void(0)"
                           data-property-id="<?php the_ID() ?>" data-toggle="tooltip"
                           title="<?php esc_attr_e('Compare', 'homy') ?>">
                            <i class="far fa-plus"></i>
                        </a>
                    <?php endif;
                    if(ere_get_option('enable_print_property','1')=='1'):?>
                    <a href="javascript:void(0)" id="property-print"
                       data-ajax-url="<?php echo esc_url(ERE_AJAX_URL) ; ?>" data-toggle="tooltip"
                       data-original-title="<?php esc_attr_e( 'Print', 'homy' ); ?>"
                       data-property-id="<?php echo esc_attr( $property_id ); ?>"><i class="far fa-print"></i></a>
                    <?php endif;?>
                    <?php do_action('ere_single_property_action', $property_id, $post); ?>
                </div>
            </div>
            
        </div>
    </div>
</div>