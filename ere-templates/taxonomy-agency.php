<?php
/**
 * Created by G5Theme.
 * User: trungpq
 * Date: 07/02/2017
 * Time: 2:37 CH
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}
get_header('ere');
/**
 * ere_before_main_content hook.
 *
 * @hooked ere_output_content_wrapper_start - 10 (outputs opening divs for the content)
 */
$data  = \HOMY\Includes\Classes\Common::instance()->data( 'archive' )->get();
do_action( 'homy_banner', $data );
?>
<div class="agent-details theme-details-one mt-130 xl-mt-100 pb-100 xl-pb-50">
    <div class="container">
        <?php
        /**
         * ere_taxonomy_agency_before_summary hook.
         */
        do_action( 'ere_taxonomy_agency_before_summary' );
        ?>
        <?php
        /**
         * ere_taxonomy_agency_summary hook.
         *
         * @hooked taxonomy_agency_detail - 10
         */
        do_action( 'ere_taxonomy_agency_summary' ); ?>
        <?php
        /**
         * ere_taxonomy_agency_after_summary hook.
         */
        do_action( 'ere_taxonomy_agency_after_summary' );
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
 * ere_sidebar_agent hook.
 *
 * @hooked ere_sidebar_agent - 10
 */
get_footer('ere');