<?php
/**
 * @var $total_post
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}
?>
<div class="te-ere-heading">
    <div class="sec-title m-0">
        <h2><?php esc_html_e('Agents', 'homy') ?>
        <sub>(<?php echo esc_html(ere_get_format_number($total_post)) ; ?>)</sub></h2>
        <div class="separator"></div>
    </div>
</div>