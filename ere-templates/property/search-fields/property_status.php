<?php
/**
 * Created by G5Theme.
 * User: trungpq
 * Date: 7/15/2017
 * Time: 11:20 PM
 * @var $css_class_field
 * @var $request_status
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}
?>

<div class="col-xxl-2 col-xl-3 col-sm-6">
    <div class="input-box-one border-left">
        <div class="label">I’m looking to...</div>
        <select class="nice-select fw-normal" name="status" title="<?php esc_attr_e('Property Status', 'homy') ?>" data-default-value="">
            <?php ere_get_property_status_search_slug($request_status); ?>
            <option value="" <?php selected('',$request_status) ?>>
                <?php esc_html_e('All Status', 'homy') ?>
            </option>
        </select>
    </div>
    <!-- /.input-box-one -->
</div>