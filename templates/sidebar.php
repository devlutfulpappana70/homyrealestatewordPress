<?php

/**
 * Sidebar Template
 *
 * @package    WordPress
 * @subpackage HOMY
 * @author     TemplatePath
 * @version    1.0
 */

if ( class_exists( '\Elementor\Plugin' ) AND $data->get( 'sidebar_type' ) == 'e' AND $data->get( 'sidebar_elementor' ) ) {
	?>

	<!--Sidebar Side-->
    <div class="sidebar-side col-lg-4 col-md-4 col-sm-12 col-xs-12">
        <aside class="sidebar blog-sidebar dot-bg md-mt-60">
			<?php
			echo Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $data->get( 'sidebar_elementor' ) );
			?>
		</aside>
	</div>
	<?php
	return false;
} else {
	$options = $data->get( 'sidebar' );
}
?>

<?php if ( is_active_sidebar( $options ) ) : ?>
	<!--Sidebar Side-->
    <div class="sidebar-side col-lg-4 col-md-12 col-sm-12 col-xs-12">
        <aside class="sidebar blog-sidebar dot-bg md-mt-60">
			<?php dynamic_sidebar( $options ); ?>
		</aside>
	</div>
<?php endif; ?>

