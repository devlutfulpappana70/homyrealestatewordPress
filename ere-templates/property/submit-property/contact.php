<?php
/**
 * Created by G5Theme.
 * User: trungpq
 * Date: 10/11/16
 * Time: 1:52 AM
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}
global $hide_property_fields;
?>
<div class="property-fields-wrap">
    <div class="te-ere-heading-style2 property-fields-title">
        <div class="sec-title sec-title-two">
            <h2><?php esc_html_e( 'Contact Information', 'homy' ); ?></h2>
            <div class="separator"></div>
        </div>
    </div>
    <div class="property-fields property-contact row">
        <div class="col-lg-12 col-md-12 col-sm-12">
            <p><?php esc_html_e('What to display in contact information box?', 'homy'); ?></p>
            <?php if (!in_array("author_info", $hide_property_fields)) : ?>
            <div class="radio">
                <label><input value="author_info" type="radio" name="agent_display_option"
                              checked="checked"><?php esc_html_e('My profile information', 'homy'); ?></label>
            </div>
            <?php endif;?>
            <?php if (!in_array("other_info", $hide_property_fields)) : ?>
            <div class="radio">
                <label><input value="other_info" type="radio"
                              name="agent_display_option"><?php esc_html_e('Other contact', 'homy'); ?>
                </label>
            </div>
            <div id="property_other_contact" style="display: none">
                <div class="form-group">
                    <label
                        for="property_other_contact_name"><?php esc_html_e('Other contact Name', 'homy'); ?></label>
                    <input type="text" id="property_other_contact_name" class="form-control" name="property_other_contact_name" value="">
                </div>
                <div class="form-group">
                    <label
                        for="property_other_contact_mail"><?php esc_html_e('Other contact Email', 'homy'); ?></label>
                    <input type="text" id="property_other_contact_mail" class="form-control" name="property_other_contact_mail" value="">
                </div>
                <div class="form-group">
                    <label
                        for="property_other_contact_phone"><?php esc_html_e('Other contact Phone', 'homy'); ?></label>
                    <input type="text" id="property_other_contact_phone" class="form-control" name="property_other_contact_phone" value="">
                </div>
                <div class="form-group">
                    <label
                        for="property_other_contact_description"><?php esc_html_e('Other contact more info', 'homy'); ?></label>
                    <textarea rows="3" id="property_other_contact_description" class="form-control" name="property_other_contact_description"></textarea>
                </div>
            </div>
            <?php endif;?>
        </div>
    </div>
</div>
