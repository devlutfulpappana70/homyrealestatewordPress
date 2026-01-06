<?php
$options = homy_WSH()->option();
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

<!-- Search -->
<div class="search-form">
    <form action="<?php echo esc_url( home_url( '/' ) ); ?>" class="position-relative">
        <input type="search" name="s" value="<?php echo get_search_query(); ?>" placeholder="<?php echo esc_attr__( 'Search...', 'homy' ); ?>">
        <button><i class="far fa-search"></i></button>
    </form>
</div>
<!-- /.search-form -->