<?php
/**
 * Search Form template
 *
 * @package HOMY
 * @author TemplatePath
 * @version 1.0
 */
if ( ! defined( 'ABSPATH' ) ) {
	die( 'Restricted' );
}
?>

<form method="post" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <input type="text" name="s" value="<?php echo get_search_query(); ?>" placeholder="<?php echo esc_attr__( 'Buy Apartments, Rent Condos, Sell Houses', 'homy' ); ?>" required="">
    <button><i class="fal fa-long-arrow-right"></i></button>
</form>