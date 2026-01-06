<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
get_header('ere');
$data  = \HOMY\Includes\Classes\Common::instance()->data( 'single' )->get();
do_action( 'homy_banner', $data );
?>

<div class="agent-details theme-details-one mt-130 xl-mt-100 pb-100 xl-pb-50">
    <div class="container">
    	<div class="row">
        	<div class="col-lg-12">

				<?php
                /**
                 * ere_before_main_content hook.
                 *
                 * @hooked ere_output_content_wrapper_start - 10 (outputs opening divs for the content)
                 */
                if (have_posts()):
                    while (have_posts()): the_post(); ?>
                
                        <?php ere_get_template_part( 'content', 'single-agent' ); ?>
                
                    <?php endwhile;
                endif;
                ?>
                
            </div>
		</div>
	</div>
</div>
<?php
get_footer('ere');