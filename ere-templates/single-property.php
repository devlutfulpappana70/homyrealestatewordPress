<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}
get_header('ere');
/**
 * ere_before_main_content hook.
 *
 * @hooked ere_output_content_wrapper_start - 10 (outputs opening divs for the content)
 */
 
$data  = \HOMY\Includes\Classes\Common::instance()->data( 'single' )->get();
do_action( 'homy_banner', $data );
?>

<div class="listing-details-one theme-details-one bg-pink pt-180 lg-pt-150 pb-150 xl-pb-120">
    <div class="container">
		<?php
            do_action('ere_single_property_before_main_content');
            if (have_posts()):
                while (have_posts()): the_post(); ?>
                    <?php ere_get_template_part('content', 'single-property'); ?>
                <?php endwhile;
            endif;
            do_action('ere_single_property_after_main_content');
        ?>
    </div>   
</div>
<?php
/**
 * ere_after_main_content hook.
 *
 * @hooked ere_output_content_wrapper_end - 10 (outputs closing divs for the content)
 */

/**
 * ere_sidebar_property hook.
 *
 * @hooked ere_sidebar_property - 10
 */

get_footer('ere');
