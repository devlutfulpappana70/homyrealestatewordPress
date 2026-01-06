<?php
/**
 * Created by G5Theme.
 * User: trungpq
 * Date: 15/08/2017
 * Time: 08:14 AM
 */
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
global $post;
$property_id=get_the_ID();
$property_meta_data = get_post_custom($property_id);
$property_neighborhood = get_the_terms($property_id, 'property-neighborhood');
$property_neighborhood_arr = array();
if ($property_neighborhood) {
    foreach ($property_neighborhood as $neighborhood_item) {
        $property_neighborhood_arr[] = $neighborhood_item->name;
    }
}

$property_city = get_the_terms($property_id, 'property-city');
$property_city_arr = array();
if ($property_city) {
    foreach ($property_city as $city_item) {
        $property_city_arr[] = $city_item->name;
    }
}

$property_state = get_the_terms($property_id, 'property-state');
$property_state_arr = array();
if ($property_state) {
    foreach ($property_state as $state_item) {
        $property_state_arr[] = $state_item->name;
    }
}

$property_location = get_post_meta($property_id, ERE_METABOX_PREFIX . 'property_location', true);
$property_address = isset($property_meta_data[ERE_METABOX_PREFIX . 'property_address']) ? $property_meta_data[ERE_METABOX_PREFIX . 'property_address'][0] : '';
$property_country = isset($property_meta_data[ERE_METABOX_PREFIX . 'property_country']) ? $property_meta_data[ERE_METABOX_PREFIX . 'property_country'][0] : '';
$property_zip = isset($property_meta_data[ERE_METABOX_PREFIX . 'property_zip']) ? $property_meta_data[ERE_METABOX_PREFIX . 'property_zip'][0] : '';
?>

<div class="property-location__wrap bg-white shadow4 border-20 p-40 mb-50">
    <div class="d-flex align-items-center justify-content-between mb-20">
        <h4 class="mb-0 sub-title-one"><?php esc_html_e('Address', 'homy'); ?></h4>
        <?php if ($property_location):
            $google_map_address_url = "http://maps.google.com/?q=" . $property_location['address'];
            ?>
            <a class="open-on-google-maps fs-16" target="_blank" href="<?php echo esc_url($google_map_address_url); ?>">
                <i class="far fa-map-marker-alt"></i>
                <?php esc_html_e('Open on Google Maps', 'homy'); ?>
            </a>
        <?php endif; ?>
    </div>
	
    <?php if (!empty($property_address)): ?>
        <div class="property-address mb-20">
            <div class="fw-500 color-dark"><?php echo esc_html($property_address) ?></div>
        </div>
    <?php endif; ?>
    
    <ul class="style-none d-flex flex-wrap justify-content-between te-list-style__three">
    	<?php if (!empty($property_country)):
			$property_country = ere_get_country_by_code($property_country); ?>
			<li>
				<strong><?php esc_html_e('Country:', 'homy'); ?></strong>
				<?php echo esc_html($property_country); ?>
			</li>
		<?php endif;
		if (count($property_state_arr) > 0): ?>
			<li>
				<strong><?php esc_html_e('Province / State:', 'homy'); ?></strong>
				<?php echo esc_html(join(', ', $property_state_arr)) ; ?>
			</li>
		<?php endif;
		if (count($property_city_arr) > 0): ?>
			<li>
				<strong><?php esc_html_e('City / Town:', 'homy'); ?></strong>
				<?php echo esc_html(join(', ', $property_city_arr)); ?>
			</li>
		<?php endif;
		if (count($property_neighborhood_arr) > 0): ?>
			<li>
				<strong><?php esc_html_e('Neighborhood:', 'homy'); ?></strong>
				<?php echo esc_html(join(', ', $property_neighborhood_arr)); ?>
			</li>
		<?php endif;
		if (!empty($property_zip)): ?>
			<li>
				<strong><?php esc_html_e('Postal code / ZIP:', 'homy'); ?></strong>
				<?php echo esc_html($property_zip) ?>
			</li>
		<?php endif; ?>
    </ul>
    
</div>