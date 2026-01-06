<?php
/**
 * Created by G5Theme.
 * User: trungpq
 * Date: 18/11/16
 * Time: 5:46 PM
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}
global $hide_property_fields;
?>
<div class="property-fields-wrap">
    <div class="te-ere-heading-style2 property-fields-title">
        <div class="sec-title sec-title-two">
            <h2><?php esc_html_e( 'Property Type', 'homy' ); ?></h2>
            <div class="separator"></div>
        </div>
        
    </div>
    <div class="property-fields property-type row">
        <?php if (!in_array("property_type", $hide_property_fields)) {?>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="property_type"><?php esc_html_e('Type', 'homy');
                        echo ere_required_field('property_type'); ?></label>
                    <select name="property_type[]" id="property_type" class="form-control" multiple>
                        <?php ere_get_taxonomy('property-type',false,false); ?>
                    </select>
                </div>
            </div>
        <?php } ?>
        <?php if (!in_array("property_status", $hide_property_fields)) {?>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="property_status"><?php esc_html_e('Status', 'homy');?><?php echo ere_required_field('property_status'); ?></label>
                    <select name="property_status[]" id="property_status" class="form-control" multiple>
                        <?php ere_get_taxonomy('property-status',false,false); ?>
                    </select>
                </div>
            </div>
        <?php } ?>

        <?php if (!in_array("property_label", $hide_property_fields)) {?>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="property_label"><?php esc_html_e('Label', 'homy');
                        echo ere_required_field('property_label'); ?></label>
                    <select name="property_label[]" id="property_label" class="form-control" multiple>
                        <?php ere_get_taxonomy('property-label',false,false); ?>
                    </select>
                </div>
            </div>
        <?php } ?>
    </div>
</div>
