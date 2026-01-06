<?php
/**
 * Footer Main File.
 *
 * @package HOMY
 * @author  TemplatePath
 * @version 1.0
 */
global $wp_query;
$options = homy_WSH()->option();
$allowed_html = wp_kses_allowed_html( 'post' );
$page_id = ( $wp_query->is_posts_page ) ? $wp_query->queried_object->ID : get_the_ID();
?>
	<div class="clearfix"></div>
	<?php homy_template_load( 'templates/footer/footer.php', compact( 'page_id' ) );?>
</div>
<!--End pagewrapper-->

<?php if( $options->get( 'show_scroll_top_btn' ) ):?>
<!--Scroll to top-->
<button class="scroll-top"><i class="bi bi-arrow-up-short"></i></button>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
