<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
?>
<div id="compare-listings" class="compare-listing te-compare">
	<h4 class="fs-22 mb-20"> <?php esc_html_e( 'Compare', 'homy' ); ?></h4>
	<?php do_action('ere_show_compare');  ?>
</div>