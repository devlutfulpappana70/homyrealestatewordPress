<?php
/**
 * @var $total_post
 * @var $taxonomy_title
 * @var $agent_id
 * @var $author_id
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
?>
<div class="homy-heading mt-70">
	<?php if ( is_tax() ): ?>
		
        <div class="title-one text-center text-lg-start mb-45 xl-mb-30 lg-mb-20 wow fadeInUp">
            <h4 class="te-arc__title"><?php echo esc_html( $taxonomy_title ); ?><sub>(<?php echo esc_html(ere_get_format_number( $total_post )) ; ?>)</sub></h4>
        </div>
        
    <?php elseif ( ! empty( $agent_id ) && $agent_id > 0 ):
		$agent_name = get_the_title( $agent_id );
	?>
		<div class="title-one text-center text-lg-start mb-45 xl-mb-30 lg-mb-20 wow fadeInUp">
            <h4 class="te-arc__title"><?php echo esc_html( $agent_name ); ?><sub>(<?php echo esc_html(ere_get_format_number( $total_post )) ; ?>)</sub></h4>
        </div>
    <?php elseif ( ! empty( $author_id ) && $author_id > 0 ):
		$user_info = get_userdata( $author_id );
		if ( empty( $user_info->first_name ) && empty( $user_info->last_name ) ) {
			$agent_name = $user_info->user_login;
		} else {
			$agent_name = $user_info->first_name . ' ' . $user_info->last_name;
		}
	?>
		<div class="title-one text-center text-lg-start mb-45 xl-mb-30 lg-mb-20 wow fadeInUp">
            <h4 class="te-arc__title"><?php echo esc_html( $agent_name ); ?><sub>(<?php echo esc_html(ere_get_format_number( $total_post )) ; ?>)</sub></h4>
        </div>
	<?php else: ?>
		<div class="title-one text-center text-lg-start mb-45 xl-mb-30 lg-mb-20 wow fadeInUp">
            <h4 class="te-arc__title"><?php esc_html_e( 'Properties', 'homy' ); ?><sub>(<?php echo esc_html(ere_get_format_number( $total_post )) ; ?>)</sub></h4>
        </div>
	<?php endif; ?>
</div>