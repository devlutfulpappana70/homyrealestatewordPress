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
$dec_point = ere_get_price_decimal_separator();
$property_price_short_format = '^[0-9]+([' . $dec_point . '][0-9]+)?$';
?>
<div class="property-fields-wrap">
    <div class="te-ere-heading-style2 property-fields-title">
        <div class="sec-title sec-title-two">
            <h2><?php esc_html_e( 'Property Price', 'homy' ); ?></h2>
            <div class="separator"></div>
        </div>
        
    </div>
    <div class="property-fields property-price row">
        <?php
        if (!in_array("property_price", $hide_property_fields)) {
            $enable_price_unit=ere_get_option('enable_price_unit', '1');
            $price_short_class='col-lg-6 col-md-6 col-sm-12';
            if($enable_price_unit=='1')
            {
                $price_short_class='col-lg-3 col-md-6 col-sm-12';
            }
        ?>
            <div class="<?php echo esc_attr($price_short_class); ?>">
                <div class="form-group">
                    <label for="property_price_short"> <?php esc_html_e( 'Price', 'homy' ); echo ere_required_field( 'property_price' );
                        echo esc_html(ere_get_option('currency_sign', '')) . ' ';?>  </label>
	                <input pattern="<?php echo esc_attr($property_price_short_format)?>" type="text" id="property_price_short" class="form-control"
	                       name="property_price_short" value="">
	                <small class="form-text text-muted"><?php echo sprintf(esc_html__('Example Value: 12345%s05','homy'),$dec_point)  ?></small>
                </div>
            </div>
            <?php if($enable_price_unit=='1'){?>
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="property_price_unit"><?php esc_html_e('Unit', 'homy');
                            echo ere_required_field('property_price_unit'); ?></label>
                        <select name="property_price_unit" id="property_price_unit" class="form-control">
                            <option value="1"><?php esc_html_e('None', 'homy');?></option>
                            <option value="1000"><?php esc_html_e('Thousand', 'homy');?></option>
                            <option value="1000000"><?php esc_html_e('Million', 'homy');?></option>
                            <option value="1000000000"><?php esc_html_e('Billion', 'homy');?></option>
                        </select>
                    </div>
                </div>
            <?php } ?>
        <?php } ?>
        <?php
        if (!in_array("property_price_prefix", $hide_property_fields)) {
            ?>
            <div class="col-lg-6 col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="property_price_prefix"><?php esc_html_e( 'Before Price Label (ex: Start From)', 'homy' ); echo ere_required_field( 'property_price_prefix' ); ?></label>
                    <input type="text" id="property_price_prefix" class="form-control" name="property_price_prefix">
                </div>
            </div>
        <?php } ?>
        <?php
        if (!in_array("property_price_postfix", $hide_property_fields)) {
         ?>
            <div class="col-lg-6 col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="property_price_postfix"><?php esc_html_e( 'After Price Label (ex: Per Month)', 'homy' ); echo ere_required_field( 'property_price_postfix' ); ?></label>
                    <input type="text" id="property_price_postfix" class="form-control" name="property_price_postfix">
                </div>
            </div>
        <?php } ?>
        <?php
        if (!in_array("property_price_on_call", $hide_property_fields)) {?>
            <div class="col-sm-12">
                <div class="form-group">
                     <div class="checkbox">
                         <label>
                             <input type="checkbox" id="property_price_on_call" name="property_price_on_call"><?php esc_html_e( 'Price on Call', 'homy' ); echo ere_required_field( 'property_price_on_call' ); ?>
                         </label>
                     </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>
