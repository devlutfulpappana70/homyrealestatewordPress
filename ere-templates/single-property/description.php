<?php
/**
 * Created by G5Theme.
 * User: trungpq
 * Date: 15/08/2017
 * Time: 08:14 AM
 */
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
$property_item_type   = get_the_terms( $property_id, 'property-type' );

$content = get_the_content();
?>
<?php if ( (! empty( $property_size ) ) || ( ! empty( $property_bedrooms ) ) || ( ! empty( $property_bathrooms ) ) || $property_item_type  ): ?>
<div class="property-feature-list bg-white shadow4 border-20 p-40 mt-50 mb-60">
    <h4 class="sub-title-one mb-40 lg-mb-20"><?php esc_html_e( 'Property Overview', 'homy' );?></h4>
    <ul class="style-none d-flex flex-wrap align-items-center justify-content-between">
        
        <?php if ( ! empty( $property_size ) ): ?>
        <li>
            <img src="<?php echo esc_url( get_template_directory_uri() );?>/assets/images/lazy.svg" data-src="<?php echo esc_url( get_template_directory_uri() );?>/assets/images/icon/icon_47.svg" alt="" class="lazy-img icon">
            <span class="fs-20 color-dark"><?php $measurement_units = ere_get_measurement_units(); echo wp_kses_post($measurement_units); ?> . <?php echo ere_get_format_number( $property_size ); ?></span>
        </li>
        <?php endif;?>
        
        <?php if ( ! empty( $property_bedrooms ) ): ?>
        <li>
            <img src="<?php echo esc_url( get_template_directory_uri() );?>/assets/images/lazy.svg" data-src="<?php echo esc_url( get_template_directory_uri() );?>/assets/images/icon/icon_48.svg" alt="" class="lazy-img icon">
            <span class="fs-20 color-dark"><?php echo ere_get_number_text($property_bedrooms, esc_html__( 'Bedrooms', 'homy' ), esc_html__( 'Bedroom', 'homy' ));?> . <?php echo esc_html( $property_bedrooms ); ?></span>
        </li>
        <?php endif;?>
        
        <?php if ( ! empty( $property_bathrooms ) ): ?>
        <li>
            <img src="<?php echo esc_url( get_template_directory_uri() );?>/assets/images/lazy.svg" data-src="<?php echo esc_url( get_template_directory_uri() );?>/assets/images/icon/icon_49.svg" alt="" class="lazy-img icon">
            <span class="fs-20 color-dark"><?php echo ere_get_number_text($property_bathrooms, esc_html__( 'Bathrooms', 'homy' ), esc_html__( 'Bathroom', 'homy' ));?> . <?php echo esc_html( $property_bathrooms ) ?></span>
        </li>
        <?php endif; ?>
        
        <?php if ( $property_item_type ): ?>
        <li>
            <img src="<?php echo esc_url( get_template_directory_uri() );?>/assets/images/lazy.svg" data-src="<?php echo esc_url( get_template_directory_uri() );?>/assets/images/icon/icon_51.svg" alt="" class="lazy-img icon">
            <?php foreach ( $property_item_type as $type ): ?>
            <span class="fs-20 color-dark"><?php esc_html_e( 'Type', 'homy' );?> . <?php echo esc_html( $type->name ); ?></span>
            <?php endforeach; ?>
        </li>
        <?php endif; ?>
        
        <li>
            <img src="<?php echo esc_url( get_template_directory_uri() );?>/assets/images/lazy.svg" data-src="<?php echo esc_url( get_template_directory_uri() );?>/assets/images/icon/icon_50.svg" alt="" class="lazy-img icon">
            <span class="fs-20 color-dark">
            	<?php esc_html_e( 'Posted', 'homy' );?> .
				<?php
					$get_the_time    = get_the_time( 'U' );
					$current_time    = current_time( 'timestamp' );
					$human_time_diff = human_time_diff( $get_the_time, $current_time );
					printf( _x( ' %s ago', '%s = human-readable time difference', 'homy' ), $human_time_diff ); ?>
            </span>
        </li>
        
    </ul>
</div>
<?php endif;?>
<!-- /.property-feature-list -->

<?php if (isset($content) && !empty($content)): ?>

<div class="property-overview bg-white shadow4 border-20 p-40 mb-50">
    <h4 class="mb-20 sub-title-one"><?php esc_html_e( 'Overview', 'homy' ); ?></h4>
    <div class="fs-20 lh-lg"><?php the_content(); ?></div>
</div>

<?php endif; ?>