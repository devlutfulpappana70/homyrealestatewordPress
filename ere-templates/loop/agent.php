<?php
/**
 * @var $gf_item_wrap
 * @var $agent_layout_style
 * @var $custom_agent_image_size
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
$agent_id   = get_the_ID();
$agent_name = get_the_title();
$agent_link = get_the_permalink();

$agent_post_meta_data = get_post_custom( $agent_id );

$agent_description = isset( $agent_post_meta_data[ ERE_METABOX_PREFIX . 'agent_description' ] ) ? $agent_post_meta_data[ ERE_METABOX_PREFIX . 'agent_description' ][0] : '';
$email             = isset( $agent_post_meta_data[ ERE_METABOX_PREFIX . 'agent_email' ] ) ? $agent_post_meta_data[ ERE_METABOX_PREFIX . 'agent_email' ][0] : '';
$agent_position      = isset( $agent_post_meta_data[ ERE_METABOX_PREFIX . 'agent_position' ] ) ? $agent_post_meta_data[ ERE_METABOX_PREFIX . 'agent_position' ][0] : '';

$agent_facebook_url  = isset( $agent_post_meta_data[ ERE_METABOX_PREFIX . 'agent_facebook_url' ] ) ? $agent_post_meta_data[ ERE_METABOX_PREFIX . 'agent_facebook_url' ][0] : '';
$agent_twitter_url   = isset( $agent_post_meta_data[ ERE_METABOX_PREFIX . 'agent_twitter_url' ] ) ? $agent_post_meta_data[ ERE_METABOX_PREFIX . 'agent_twitter_url' ][0] : '';
$agent_linkedin_url  = isset( $agent_post_meta_data[ ERE_METABOX_PREFIX . 'agent_linkedin_url' ] ) ? $agent_post_meta_data[ ERE_METABOX_PREFIX . 'agent_linkedin_url' ][0] : '';
$agent_pinterest_url = isset( $agent_post_meta_data[ ERE_METABOX_PREFIX . 'agent_pinterest_url' ] ) ? $agent_post_meta_data[ ERE_METABOX_PREFIX . 'agent_pinterest_url' ][0] : '';
$agent_instagram_url = isset( $agent_post_meta_data[ ERE_METABOX_PREFIX . 'agent_instagram_url' ] ) ? $agent_post_meta_data[ ERE_METABOX_PREFIX . 'agent_instagram_url' ][0] : '';
$agent_skype         = isset( $agent_post_meta_data[ ERE_METABOX_PREFIX . 'agent_skype' ] ) ? $agent_post_meta_data[ ERE_METABOX_PREFIX . 'agent_skype' ][0] : '';
$agent_youtube_url   = isset( $agent_post_meta_data[ ERE_METABOX_PREFIX . 'agent_youtube_url' ] ) ? $agent_post_meta_data[ ERE_METABOX_PREFIX . 'agent_youtube_url' ][0] : '';
$agent_vimeo_url     = isset( $agent_post_meta_data[ ERE_METABOX_PREFIX . 'agent_vimeo_url' ] ) ? $agent_post_meta_data[ ERE_METABOX_PREFIX . 'agent_vimeo_url' ][0] : '';
$agent_user_id       = isset( $agent_post_meta_data[ ERE_METABOX_PREFIX . 'agent_user_id' ] ) ? $agent_post_meta_data[ ERE_METABOX_PREFIX . 'agent_user_id' ][0] : '';
$user                = get_user_by( 'id', $agent_user_id );
if ( empty( $user ) ) {
	$agent_user_id = 0;
}
$ere_property   = new ERE_Property();
$avatar_id      = get_post_thumbnail_id( $agent_id );
$width          = 337;
$height         = 400;
$no_avatar_src  = ERE_PLUGIN_URL . 'public/assets/images/profile-avatar.png';
$default_avatar = ere_get_option( 'default_user_avatar', '' );

if ( preg_match( '/\d+x\d+/', $custom_agent_image_size ) ) {
	$image_sizes = explode( 'x', $custom_agent_image_size );
	$width       = $image_sizes[0];
	$height      = $image_sizes[1];
	$avatar_src  = ere_image_resize_id( $avatar_id, $width, $height, true );
	if ( $default_avatar != '' ) {
		if ( is_array( $default_avatar ) && $default_avatar['url'] != '' ) {
			$resize = ere_image_resize_url( $default_avatar['url'], $width, $height, true );
			if ( $resize != null && is_array( $resize ) ) {
				$no_avatar_src = $resize['url'];
			}
		}
	}
} else {
	if ( ! in_array( $custom_agent_image_size, array( 'full', 'thumbnail' ) ) ) {
		$custom_agent_image_size = 'full';
	}
	$avatar_src = wp_get_attachment_image_src( $avatar_id, $custom_agent_image_size );
	if ( $avatar_src && ! empty( $avatar_src[0] ) ) {
		$avatar_src = $avatar_src[0];
	}
	if ( ! empty( $avatar_src ) ) {
		list( $width, $height ) = getimagesize( $avatar_src );
	}
	if ( $default_avatar != '' ) {
		if ( is_array( $default_avatar ) && $default_avatar['url'] != '' ) {
			$no_avatar_src = $default_avatar['url'];
		}
	}
}
?>

<div class="agent-card-two position-relative z-1 mb-50 wow fadeInUp <?php echo esc_attr( $gf_item_wrap ) ?>">
    <div class="media bg-dark position-relative overflow-hidden">
        <div class="tag bg-white position-absolute text-uppercase">
        	<?php
				$total_property = $ere_property->get_total_properties_by_user( $agent_id, $agent_user_id );
				printf( _n( '%s Listing', '%s Listings', $total_property, 'homy' ), ere_get_format_number( $total_property ) );
			?>
        </div>
        <a class="d-block" title="<?php echo esc_attr( $agent_name ) ?>" href="<?php echo esc_url( $agent_link ) ?>">
            <img 
                width="<?php echo esc_attr( $width ) ?>" 
                height="<?php echo esc_attr( $height ) ?>" 
                src="<?php echo esc_url( $avatar_src ) ?>" 
                onerror="this.src = '<?php echo esc_url( $no_avatar_src ) ?>';"
                alt="<?php echo esc_attr( $agent_name ) ?>"
                title="<?php echo esc_attr( $agent_name ) ?>"
                class="lazy-img agent-img w-100 tran5s"
             >
         </a>
    </div>
    <div class="text-center pt-30">
        <?php if ( ! empty( $agent_name ) ): ?>
        <h6 class="name"><a href="<?php echo esc_url( $agent_link ) ?>" title="<?php echo esc_attr( $agent_name ) ?>"><?php echo wp_kses_post( $agent_name ) ?></a></h6>
        <?php endif;?>
        <div class="designation"><?php echo wp_kses( $agent_position, true );?></div>
        <div class="te-agent__social d-flex justify-content-center align-items-center gap-3 mt-15">
			<?php if ( ! empty( $agent_facebook_url ) ): ?>
                <a title="Facebook" href="<?php echo esc_url( $agent_facebook_url ); ?>">
                    <i class="bi bi-facebook"></i>
                </a>
            <?php endif; ?>
            <?php if ( ! empty( $agent_twitter_url ) ): ?>
                <a title="Twitter" href="<?php echo esc_url( $agent_twitter_url ); ?>">
                    <i class="bi bi-twitter"></i>
                </a>
            <?php endif; ?>
            <?php if ( ! empty( $email ) ): ?>
                <a title="Email" href="mailto:<?php echo esc_attr( $email ); ?>">
                    <i class="bi bi-envelope"></i>
                </a>
            <?php endif; ?>
            <?php if ( ! empty( $agent_skype ) ): ?>
                <a title="Skype" href="skype:<?php echo esc_url( $agent_skype ); ?>?call">
                    <i class="bi bi-skype"></i>
                </a>
            <?php endif; ?>
            <?php if ( ! empty( $agent_linkedin_url ) ): ?>
                <a title="Linkedin" href="<?php echo esc_url( $agent_linkedin_url ); ?>">
                    <i class="bi bi-linkedin"></i>
                </a>
            <?php endif; ?>
            <?php if ( ! empty( $agent_pinterest_url ) ): ?>
                <a title="Pinterest" href="<?php echo esc_url( $agent_pinterest_url ); ?>">
                    <i class="bi bi-pinterest"></i>
                </a>
            <?php endif; ?>
            <?php if ( ! empty( $agent_instagram_url ) ): ?>
                <a title="Instagram" href="<?php echo esc_url( $agent_instagram_url ); ?>">
                    <i class="bi bi-instagram"></i>
                </a>
            <?php endif; ?>
            <?php if ( ! empty( $agent_youtube_url ) ): ?>
                <a title="Youtube" href="<?php echo esc_url( $agent_youtube_url ); ?>">
                    <i class="bi bi-youtube-play"></i>
                </a>
            <?php endif; ?>
            <?php if ( ! empty( $agent_vimeo_url ) ): ?>
                <a title="Vimeo" href="<?php echo esc_url( $agent_vimeo_url ); ?>">
                    <i class="bi bi-vimeo"></i>
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>