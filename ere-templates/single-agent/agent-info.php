<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
global $post;
$agent_id = get_the_ID();
$agent_post_meta_data = get_post_custom($agent_id);
$custom_agent_image_size_single = ere_get_option('custom_agent_image_size_single', '270x340');
$agent_name = get_the_title();
$agent_position = isset($agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_position']) ? $agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_position'][0] : '';

$agent_description = apply_filters('ere_description',isset($agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_description']) ? $agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_description'][0] : '') ;
$agent_company = isset($agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_company']) ? $agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_company'][0] : '';
$agent_licenses = isset($agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_licenses']) ? $agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_licenses'][0] : '';
$agent_office_address = isset($agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_office_address']) ? $agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_office_address'][0] : '';
$agent_mobile_number = isset($agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_mobile_number']) ? $agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_mobile_number'][0] : '';
$agent_fax_number = isset($agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_fax_number']) ? $agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_fax_number'][0] : '';
$agent_office_number = isset($agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_office_number']) ? $agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_office_number'][0] : '';
$email = isset($agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_email']) ? $agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_email'][0] : '';
$agent_website_url = isset($agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_website_url']) ? $agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_website_url'][0] : '';

$agent_facebook_url = isset($agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_facebook_url']) ? $agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_facebook_url'][0] : '';
$agent_twitter_url = isset($agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_twitter_url']) ? $agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_twitter_url'][0] : '';
$agent_linkedin_url = isset($agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_linkedin_url']) ? $agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_linkedin_url'][0] : '';
$agent_pinterest_url = isset($agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_pinterest_url']) ? $agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_pinterest_url'][0] : '';
$agent_instagram_url = isset($agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_instagram_url']) ? $agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_instagram_url'][0] : '';
$agent_skype = isset($agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_skype']) ? $agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_skype'][0] : '';
$agent_youtube_url = isset($agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_youtube_url']) ? $agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_youtube_url'][0] : '';
$agent_vimeo_url = isset($agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_vimeo_url']) ? $agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_vimeo_url'][0] : '';

$agent_user_id = isset($agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_user_id']) ? $agent_post_meta_data[ERE_METABOX_PREFIX . 'agent_user_id'][0] : '';
$user = get_user_by('id', $agent_user_id);
if (empty($user)) {
    $agent_user_id = 0;
}
$ere_property = new ERE_Property();
$total_property = $ere_property->get_total_properties_by_user($agent_id, $agent_user_id);

?>

<div class="row">
	<div class="col-lg-8">
    	<?php
			$avatar_id = get_post_thumbnail_id($agent_id);
			$avatar_src = '';
			$width = 1170;
			$height = 500;
			$no_avatar_src = ERE_PLUGIN_URL . 'public/assets/images/profile-avatar.png';
			$default_avatar = ere_get_option('default_user_avatar', '');
			if (preg_match('/\d+x\d+/', $custom_agent_image_size_single)) {
				$image_size = explode('x', $custom_agent_image_size_single);
				$width = $image_size[0];
				$height = $image_size[1];
				$avatar_src = ere_image_resize_id($avatar_id, $width, $height, true);
				if ($default_avatar != '') {
					if (is_array($default_avatar) && $default_avatar['url'] != '') {
						$resize = ere_image_resize_url($default_avatar['url'], $width, $height, true);
						if ($resize != null && is_array($resize)) {
							$no_avatar_src = $resize['url'];
						}
					}
				}
			} else {
				if (!in_array($custom_agent_image_size_single, array('full', 'thumbnail'))) {
					$custom_agent_image_size_single = 'full';
				}
				$avatar_src = wp_get_attachment_image_src($avatar_id, $custom_agent_image_size_single);
				if ($avatar_src && !empty($avatar_src[0])) {
					$avatar_src = $avatar_src[0];
				}
				if (!empty($avatar_src)) {
					list($width, $height) = getimagesize($avatar_src);
				}
				if ($default_avatar != '') {
					if (is_array($default_avatar) && $default_avatar['url'] != '') {
						$no_avatar_src = $default_avatar['url'];
					}
				}
			}
		?>
    	<div class="info-pack-one mb-50 xl-mb-50">
            <div class="row">
                <div class="col-xl-6 d-flex">
                    <div class="media position-relative z-1 w-100 me-xl-4" style="background-image: url(<?php echo esc_url($avatar_src) ?>);">
                        <?php if ($total_property > 0): ?>
                            <a class="btn-nine position-absolute text-uppercase te-prp__bottom"
                               href="<?php echo get_post_type_archive_link('property'); ?>?agent_id=<?php echo esc_attr($agent_id); ?>"
                               title="<?php echo esc_attr($agent_name) ?>">
                               <?php esc_html_e('View All Properties', 'homy'); ?></i>
                            </a>
                        <?php endif; ?>
                        <div class="tag bg-white position-absolute text-uppercase">
                        	<?php printf(_n('%s Listing', '%s Listings', $total_property, 'homy'), ere_get_format_number($total_property)); ?>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="ps-xxl-3 pe-xxl-3 pe-xl-0 ps-xl-0 pe-3 ps-3 pt-40 lg-pt-30 pb-45 lg-pb-30">
                        <?php if (!empty($agent_name)): ?>
                        <h4><?php echo esc_html($agent_name) ?></h4>
                        <?php endif;?>
                        
                        <?php if (!empty($agent_position)): ?>
                        <div class="designation fs-16"><?php echo esc_html($agent_position) ?></div>
                        <?php endif; ?>
                        <div class="table-responsive">
                            <table class="table">
                                <tbody>
                                    <?php if (!empty( $agent_office_address )): ?>
                                    <tr>
                                        <td><?php esc_html_e( 'Location: ', 'homy' );?> </td>
                                        <td><?php echo esc_html( $agent_office_address ); ?> </td>
                                    </tr>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($agent_mobile_number)): ?>
                                    <tr>
                                        <td><?php esc_html_e( 'Phone: ', 'homy' );?> </td>
                                        <td><?php echo esc_html( $agent_mobile_number ); ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    
									<?php if (!empty($email)): ?>
                                    <tr>
                                        <td><?php esc_html_e( 'Email: ', 'homy' );?></td>
                                        <td>
											<a  href="mailto:<?php echo esc_attr($email) ?>" title="<?php esc_attr_e('Website:', 'homy'); ?>">
												<?php echo esc_html( $email ); ?>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($agent_website_url)): ?>
                                    <tr>
                                        <td><?php esc_html_e( 'Website: ', 'homy' );?></td>
                                        <td>
                                        	<a href="<?php echo esc_url($agent_website_url) ?>" title="<?php esc_attr_e('Website:', 'homy'); ?>">
                                            	<?php echo esc_url( $agent_website_url ); ?>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                    
                                </tbody>
                            </table>
                        </div>
                        <ul class="style-none d-flex align-items-center social-icon">
                            
                            <?php if (!empty($agent_facebook_url)): ?>
                                <li>
                                    <a title="Facebook" href="<?php echo esc_url($agent_facebook_url); ?>">
                                        <i class="bi bi-facebook"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if (!empty($agent_twitter_url)): ?>
                                <li>
                                    <a title="Twitter" href="<?php echo esc_url($agent_twitter_url); ?>">
                                        <i class="bi bi-twitter"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if (!empty($email)): ?>
                                <li>
                                    <a title="Email" href="mailto:<?php echo esc_attr($email); ?>">
                                        <i class="bi bi-envelope"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if (!empty($agent_skype)): ?>
                                <li>
                                    <a title="Skype" href="skype:<?php echo esc_url($agent_skype); ?>?call">
                                        <i class="bi bi-skype"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if (!empty($agent_linkedin_url)): ?>
                                <li>
                                    <a title="Linkedin" href="<?php echo esc_url($agent_linkedin_url); ?>">
                                        <i class="bi bi-linkedin"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if (!empty($agent_pinterest_url)): ?>
                                <li>
                                    <a title="Pinterest" href="<?php echo esc_url($agent_pinterest_url); ?>">
                                        <i class="bi bi-pinterest"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if (!empty($agent_instagram_url)): ?>
                                <li>
                                    <a title="Instagram" href="<?php echo esc_url($agent_instagram_url); ?>">
                                        <i class="bi bi-instagram"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if (!empty($agent_youtube_url)): ?>
                                <li>
                                    <a title="Youtube" href="<?php echo esc_url($agent_youtube_url); ?>">
                                        <i class="bi bi-youtube-play"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if (!empty($agent_vimeo_url)): ?>
                                <li>
                                    <a title="Vimeo" href="<?php echo esc_url($agent_vimeo_url); ?>">
                                        <i class="bi bi-vimeo"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.info-pack-one -->
        
        <div class="agent-finder bg-pink p-30 mb-40">
			<div class="row gx-xxl-5">
				<?php
                    $agencies =  wp_get_post_terms( $agent_id, 'agency');
                    if(count($agencies)>0){
                ?>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center gap-3 mb-15 justify-content-between flex-wrap">
                        <strong class="fw-500"><?php esc_html_e('Agency:', 'homy'); ?></strong>
                        <?php
                            foreach ($agencies as $agency)
                            {
                                echo '<a href="' . esc_url( get_category_link( $agency->term_id ) ) . '">' . esc_html( $agency->name ) . '</a>';
                            }
                        ?>
                    </div>
                </div>
                <?php };?>
                
                <?php if (!empty($agent_company)): ?>
                    <div class="col-lg-6">
                        <div class="d-flex align-items-center gap-3 mb-15 justify-content-between flex-wrap">
                            <strong class="fw-500"><?php esc_html_e('Company:', 'homy'); ?></strong>
                            <span><?php echo esc_html($agent_company); ?></span>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if (!empty($agent_licenses)): ?>
                    <div class="col-lg-6">
                        <div class="d-flex align-items-center gap-3 mb-15 justify-content-between flex-wrap">
                            <strong class="fw-500"><?php esc_html_e('Licenses:', 'homy'); ?></strong>
                            <span><?php echo esc_html($agent_licenses); ?></span>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if (!empty($agent_office_number)): ?>
                    <div class="col-lg-6">
                        <div class="d-flex align-items-center gap-3 mb-15 justify-content-between flex-wrap">
                            <strong class="fw-500"><?php esc_html_e('Phone:', 'homy'); ?></strong>
                            <span><?php echo esc_html($agent_office_number); ?></span>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if (!empty($agent_office_address)): ?>
                    <div class="col-lg-6">
                        <div class="d-flex align-items-center gap-3 justify-content-between flex-wrap">
                            <strong class="fw-500"><?php esc_html_e('Location:', 'homy'); ?></strong>
                            <span><?php echo esc_html($agent_office_address); ?></span>
                        </div>
                    </div>
                <?php endif; ?>
                
            </div>
        </div>
        
        <?php if (!empty($agent_description)): ?>
        <div class="agent-overview bottom-line-dark pb-40 mb-80 xl-mb-50">
            <h4 class="mb-20"><?php esc_html_e( 'Overview', 'homy' );?></h4>
            <div class="fs-20 lh-lg"><?php echo wp_kses_post($agent_description) ?></div>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Sidebar Start -->
    <div class="col-lg-4">
    	<div class="theme-sidebar-one dot-bg p-30 ms-xxl-3 md-mt-60">
        	<div class="tour-schedule contact-agent  bg-white p-30 mb-40">
                <h5 class="mb-40"><?php esc_html_e('Contact', 'homy'); ?></h5>
                
                <form action="#" method="POST" id="contact-agent-form">
                	<input type="hidden" name="target_email" value="<?php echo esc_attr($email); ?>">
                    <div class="input-box-three mb-25">
                        <div class="label"><?php esc_html_e( ' Full Name *', 'homy' );?></div>
                        <input class="type-input rounded-0" name="sender_name" type="text" placeholder="<?php esc_attr_e('Full Name', 'homy'); ?> *">
						<div class="hidden name-error form-error fs-14 mt-10"><?php esc_html_e('Please enter your Name!', 'homy'); ?></div>
                    </div>
                    <!-- /.input-box-three -->
                    <div class="input-box-three mb-25">
                        <div class="label"><?php esc_html_e( ' Your Phone*', 'homy' );?></div>
                        <input class="type-input rounded-0" name="sender_phone" type="text" placeholder="<?php esc_attr_e('Phone Number', 'homy'); ?> *">
                        <div class="hidden phone-error form-error fs-14 mt-10"><?php esc_html_e('Please enter your Phone!', 'homy'); ?></div>
                    </div>
                    <!-- /.input-box-three -->
                    <div class="input-box-three mb-25">
                        <div class="label"><?php esc_html_e( ' Your Phone*', 'homy' );?></div>
                        <input class="type-input rounded-0" name="sender_email" type="email" placeholder="<?php esc_attr_e('Email Address', 'homy'); ?> *">
                        <div class="hidden email-error form-error fs-14 mt-10"
                             data-not-valid="<?php esc_attr_e('Your Email address is not Valid!', 'homy') ?>"
                             data-error="<?php esc_attr_e('Please enter your Email!', 'homy') ?>"><?php esc_html_e('Please enter your Email!', 'homy'); ?>
                        </div>
                    </div>
                    <!-- /.input-box-three -->
                    <div class="input-box-three mb-15">
                        <div class="label"><?php esc_html_e( 'Message*', 'homy' );?></div>
                        <textarea class="rounded-0" name="sender_msg" rows="5" placeholder="<?php esc_attr_e('Hello, I am interested in [Califronia Apartments]', 'homy'); ?> *"></textarea>
                        <div class="hidden message-error form-error fs-14 mt-10"><?php esc_html_e('Please enter your Message!', 'homy'); ?></div>
                    </div>
                    <?php wp_nonce_field('ere_contact_agent_ajax_nonce', 'ere_security_contact_agent'); ?>
                    <input type="hidden" name="action" id="contact_agent_action" value="ere_contact_agent_ajax">
                    <?php if (ere_enable_captcha('contact_agent')) {
                        do_action('ere_generate_form_recaptcha');
                    } ?>
                    <!-- /.input-box-three -->
                    <button type="submit" class="btn-nine agent-contact-btn text-uppercase w-100 mb-20"><?php esc_html_e('Inquiry', 'homy'); ?></button>
                    <div class="form-messages"></div>
                </form>
                <?php if (!empty($agent_mobile_number)): ?>
                <a href="tel:<?php echo esc_attr($agent_mobile_number) ?>" class="btn-eight sm text-uppercase w-100 rounded-0 tran3s"><?php echo esc_html($agent_mobile_number) ?></a>
                <?php endif; ?>
            </div>
            <!-- /.tour-schedule -->
            
        </div>
    </div>
</div>