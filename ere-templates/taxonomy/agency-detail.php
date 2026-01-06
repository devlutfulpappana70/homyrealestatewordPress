<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
$agency_term        = get_term_by( 'slug', get_query_var( 'term' ), get_query_var( 'taxonomy' ) );
$agency_content     = get_term_meta( $agency_term->term_id, 'agency_des', true );
$agency_content     = wpautop( $agency_content );
$agency_address     = get_term_meta( $agency_term->term_id, 'agency_address', true );
$agency_map_address = get_term_meta( $agency_term->term_id, 'agency_map_address', true );

$agency_email         = get_term_meta( $agency_term->term_id, 'agency_email', true );
$agency_mobile_number = get_term_meta( $agency_term->term_id, 'agency_mobile_number', true );
$agency_fax_number    = get_term_meta( $agency_term->term_id, 'agency_fax_number', true );

$agency_licenses = get_term_meta( $agency_term->term_id, 'agency_licenses', true );

$agency_office_number = get_term_meta( $agency_term->term_id, 'agency_office_number', true );
$agency_website_url   = get_term_meta( $agency_term->term_id, 'agency_website_url', true );
$agency_vimeo_url     = get_term_meta( $agency_term->term_id, 'agency_vimeo_url', true );
$agency_facebook_url  = get_term_meta( $agency_term->term_id, 'agency_facebook_url', true );
$agency_twitter_url   = get_term_meta( $agency_term->term_id, 'agency_twitter_url', true );
$agency_linkedin_url  = get_term_meta( $agency_term->term_id, 'agency_linkedin_url', true );
$agency_pinterest_url = get_term_meta( $agency_term->term_id, 'agency_pinterest_url', true );
$agency_instagram_url = get_term_meta( $agency_term->term_id, 'agency_instagram_url', true );
$agency_skype         = get_term_meta( $agency_term->term_id, 'agency_skype', true );
$agency_youtube_url   = get_term_meta( $agency_term->term_id, 'agency_youtube_url', true );

$enable_agents_of_agency = ere_get_option( 'enable_agents_of_agency', '1' );
// Query Property of Agency
$args         = array(
	'post_type'   => 'agent',
	'post_status' => 'publish',
	'tax_query'   => array(
		array(
			'taxonomy' => 'agency',
			'field'    => 'slug',
			'terms'    => array( $agency_term->slug ),
			'operator' => 'IN'
		)
	)
);
$agent_data   = new WP_Query( $args );
$agent_id_arr = $author_id_arr = '';

$agent_id_arr  = array();
$author_id_arr = array();

if ( $agent_data->have_posts() ) {
	while ( $agent_data->have_posts() ): $agent_data->the_post();
		$agent_id = get_the_ID();
		if ( ! empty( $agent_id ) ) {
			$agent_id_arr[] = $agent_id;

			$agent_user_id = get_post_meta( $agent_id, ERE_METABOX_PREFIX . 'agent_user_id', true );
			if ( ! empty( $agent_user_id ) ) {
				$author_id_arr[] = $agent_user_id;
			}
		}
	endwhile;
	wp_reset_postdata();
	$agent_id_arr  = join( ',', $agent_id_arr );
	$author_id_arr = join( ',', $author_id_arr );
}

if ( empty( $agent_id_arr ) ) {
	$agent_id_arr = '-1';
}

if ( empty( $author_id_arr ) ) {
	$author_id_arr = '-1';
}
$ere_property   = new ERE_Property();
$total_property = $ere_property->get_total_properties_by_user( $agent_id_arr, $author_id_arr );


$min_suffix_js = ere_get_option( 'enable_min_js', 0 ) == 1 ? '.min' : '';
wp_enqueue_script( ERE_PLUGIN_PREFIX . 'taxonomy-agency', ERE_PLUGIN_URL . 'public/assets/js/agent/ere-taxonomy-agency' . $min_suffix_js . '.js', array( 'jquery' ), ERE_PLUGIN_VER, true );

$min_suffix = ere_get_option( 'enable_min_css', 0 ) == 1 ? '.min' : '';
wp_enqueue_style( ERE_PLUGIN_PREFIX . 'taxonomy-agency', ERE_PLUGIN_URL . 'public/assets/css/taxonomy-agency' . $min_suffix . '.css' );
?>

<div class="row">
	<div class="col-lg-8">
    	
        
        <div class="info-pack-one p-20 mb-50 xl-mb-50">
            <div class="row">
                <?php
					$logo_src = '';
					$logo     = get_term_meta( $agency_term->term_id, 'agency_logo', true );
					if ( $logo && ! empty( $logo['url'] ) ) {
						$logo_src = $logo['url'];
					}
					if ( ! empty( $logo_src ) ) :
					list( $width, $height ) = getimagesize( $logo_src ); 
				?>
                <div class="col-xl-6 d-flex">
                    <div class="media p-20 d-flex align-items-center justify-content-center bg-white position-relative z-1 w-100 me-xl-4">
                    	<div class="tag bg-white position-absolute text-uppercase">
                        	<?php printf(_n('%s Listing', '%s Listings', $total_property, 'homy'), ere_get_format_number($total_property)); ?>
                        </div>
                        <img 
                            width="<?php echo esc_attr( $width ) ?>"
                            height="<?php echo esc_attr( $height ) ?>"
                            src="<?php echo esc_url( $logo_src ) ?>"
                            alt="<?php echo esc_attr( $agency_term->name ) ?>"
                            title="<?php echo esc_attr( $agency_term->name ) ?>"
                            class="lazy-img"
                         >
                    </div>
                </div>
                <?php endif;?>
                <div class="col-xl-6">
                    <div class="ps-xxl-3 pe-xxl-3 pe-xl-0 ps-xl-0 pe-3 ps-3 pt-40 lg-pt-30 pb-45 lg-pb-30">
                        <?php if ( ! empty( $agency_term->name ) ): ?>
                        <h4><?php echo esc_html( $agency_term->name ) ?></h4>
                        <?php endif;?>
                        
                        <?php if ( ! empty( $agency_address ) ): ?>
                        <div class="designation fs-16"><?php echo esc_html( $agency_address ) ?></div>
                        <?php endif; ?>
                        <div class="table-responsive">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td><?php esc_html_e( 'Agents: ', 'homy' );?> </td>
                                        <td><?php echo esc_html( $agency_term->count ) ?> </td>
                                    </tr>
                                    
                                    <?php if ( ! empty( $agency_licenses ) ): ?>
                                    <tr>
                                        <td><?php esc_html_e( 'Phone: ', 'homy' );?> </td>
                                        <td><?php echo esc_html( $agency_licenses ) ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    
                                    <?php if ( ! empty( $agency_email ) ): ?>
                                    <tr>
                                        <td><?php esc_html_e( 'Fax: ', 'homy' );?></td>
                                        <td><a href="mailto:<?php echo esc_attr( $agency_email ) ?>"><?php echo esc_html( $agency_email ) ?></a></td>
                                    </tr>
                                    <?php endif; ?>
                                    
									<?php if ( ! empty( $agency_office_number ) ): ?>
                                    <tr>
                                        <td><?php esc_html_e( 'Phone: ', 'homy' );?></td>
                                        <td><?php echo esc_html( $agency_office_number ) ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    
                                    <?php if ( ! empty( $agency_mobile_number ) ): ?>
                                    <tr>
                                        <td><?php esc_html_e( 'Mobile: ', 'homy' );?></td>
                                        <td><?php echo esc_html( $agency_mobile_number ) ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    
                                    <?php if ( ! empty( $agency_fax_number ) ): ?>
                                    <tr>
                                        <td><?php esc_html_e( 'Fax: ', 'homy' );?></td>
                                        <td><?php echo esc_html( $agency_fax_number ) ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    
                                    <?php if ( ! empty( $agency_website_url ) ): ?>
                                    <tr>
                                        <td><?php esc_html_e( 'Website: ', 'homy' );?></td>
                                        <td><a href="<?php echo esc_url( $agency_website_url ) ?>"><?php echo esc_url( $agency_website_url ) ?></a></td>
                                    </tr>
                                    <?php endif; ?>
                                    
                                </tbody>
                            </table>
                        </div>
                        <ul class="style-none d-flex align-items-center social-icon">
                            
                            <?php if ( ! empty( $agency_facebook_url ) ): ?>
                                <li>
                                    <a title="Facebook" href="<?php echo esc_url($agency_facebook_url); ?>">
                                        <i class="bi bi-facebook"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if ( ! empty( $agency_twitter_url ) ): ?>
                                <li>
                                    <a title="Twitter" href="<?php echo esc_url($agency_twitter_url); ?>">
                                        <i class="bi bi-twitter"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if (!empty($agency_skype)): ?>
                                <li>
                                    <a title="Email" href="mailto:<?php echo esc_attr($agency_skype); ?>">
                                        <i class="bi bi-skype"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if (!empty($agency_linkedin_url)): ?>
                                <li>
                                    <a title="Linkedin" href="<?php echo esc_url($agency_linkedin_url); ?>">
                                        <i class="bi bi-linkedin"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if (!empty($agency_pinterest_url)): ?>
                                <li>
                                    <a title="Pinterest" href="<?php echo esc_url($agency_pinterest_url); ?>">
                                        <i class="bi bi-pinterest"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if (!empty($agency_instagram_url)): ?>
                                <li>
                                    <a title="Instagram" href="<?php echo esc_url($agency_instagram_url); ?>">
                                        <i class="bi bi-instagram"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if (!empty($agency_youtube_url)): ?>
                                <li>
                                    <a title="Youtube" href="<?php echo esc_url($agency_youtube_url); ?>">
                                        <i class="bi bi-youtube-play"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if (!empty($agency_vimeo_url)): ?>
                                <li>
                                    <a title="Vimeo" href="<?php echo esc_url($agency_vimeo_url); ?>">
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
        
        <?php if (!empty($agency_content)): ?>
        <div class="agent-overview bottom-line-dark pb-40 mb-80 xl-mb-50">
            <h4 class="mb-20"><?php esc_html_e( 'Overview', 'homy' );?></h4>
            <div class="fs-20 lh-lg"><?php echo wp_kses_post($agency_content) ?></div>
        </div>
        <?php endif; ?>
        
    </div>
    
    <!-- Sidebar Start -->
    <div class="col-lg-4">
    	<div class="theme-sidebar-one dot-bg p-30 ms-xxl-3 md-mt-60">
        	<div class="tour-schedule contact-agent  bg-white p-30">
                <h5 class="mb-40"><?php esc_html_e('Contact', 'homy'); ?></h5>
                
                <form method="post" enctype="multipart/form-data" action="#" id="contact-agent-form">
                	<input type="hidden" name="target_email" value="<?php echo esc_attr( $agency_email ); ?>">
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
            </div>
            <!-- /.tour-schedule -->
            
        </div>
    </div>
    
</div>



<?php $enable_property_of_agency = ere_get_option( 'enable_property_of_agency', '1' ); ?>
	<div class="agency-details-tab__cus te-tabs m-0">
		<ul class="nav nav-tabs" id="ere-agency-details-tabs">
			<?php if ( ! empty( $agency_content ) ): ?>
				<li class="nav-item"><a class="nav-link active" data-toggle="tab"
				                      href="#agency-overview"><?php esc_html_e( 'Overview', 'homy' ); ?></a>
				</li>
			<?php endif; ?>
			<?php if ( $enable_property_of_agency ): ?>
				<li class="nav-item"><a class="nav-link<?php echo (empty($agency_content)) ? ' active' : '' ?>" data-toggle="tab"
				                                                                              href="#agency-properties"><?php esc_html_e( 'Properties', 'homy' ); ?></a>
				</li>
			<?php endif; ?>
			<?php if ( ! empty( $agency_map_address['location'] ) ): ?>
				<li class="nav-item">
					<a class="nav-link<?php echo ( empty( $agency_content ) && ! $enable_property_of_agency ) ? ' active' : '' ?>" data-toggle="tab"
					   href="#agency-location"><?php esc_html_e( 'Location', 'homy' ); ?></a>
				</li>
			<?php endif; ?>
		</ul>
		<div class="tab-content">
			<?php if ( ! empty( $agency_content ) ): ?>
				<div id="agency-overview" class="tab-pane fade show active">
					<?php echo wp_kses_post( $agency_content ); ?>
				</div>
			<?php endif; ?>
			<?php if ( $enable_property_of_agency ): ?>
				<div id="agency-properties"
				     class="tab-pane fade <?php if ( empty( $agency_content ) ): ?> show active<?php endif; ?>">
					<?php
					$property_of_agency_layout_style = ere_get_option( 'property_of_agency_layout_style', 'property-grid' );
					$property_of_agency_items_amount = ere_get_option( 'property_of_agency_items_amount', 6 );
					$property_of_agency_image_size   = ere_get_option( 'property_of_agency_image_size', '330x180' );
					$property_of_agency_show_paging  = ere_get_option( 'property_of_agency_show_paging', array() );

					$property_of_agency_column_lg = ere_get_option( 'property_of_agency_column_lg', '3' );
					$property_of_agency_column_md = ere_get_option( 'property_of_agency_column_md', '3' );
					$property_of_agency_column_sm = ere_get_option( 'property_of_agency_column_sm', '2' );
					$property_of_agency_column_xs = ere_get_option( 'property_of_agency_column_xs', '1' );
					$property_of_agency_column_mb = ere_get_option( 'property_of_agency_column_mb', '1' );

					$property_of_agency_columns_gap = ere_get_option( 'property_of_agency_columns_gap', 'col-gap-30' );

					if ( ! is_array( $property_of_agency_show_paging ) ) {
						$property_of_agency_show_paging = array();
					}

					if ( in_array( "show_paging_property_of_agency", $property_of_agency_show_paging ) ) {
						$property_of_agency_show_paging = 'true';
					} else {
						$property_of_agency_show_paging  = '';
						$property_of_agency_items_amount = '-1';
					}

					echo ere_do_shortcode( 'ere_property', array(
						'layout_style' => $property_of_agency_layout_style,
						'item_amount'  => $property_of_agency_items_amount,
						'columns'      => $property_of_agency_column_lg,
						'items_md'     => $property_of_agency_column_md,
						'items_sm'     => $property_of_agency_column_sm,
						'items_xs'     => $property_of_agency_column_xs,
						'items_mb'     => $property_of_agency_column_mb,
						'image_size'   => $property_of_agency_image_size,
						'columns_gap'  => $property_of_agency_columns_gap,
						'show_paging'  => $property_of_agency_show_paging,
						'author_id'    => $author_id_arr,
						'agent_id'     => $agent_id_arr
					) );
					?>
				</div>
			<?php endif; ?>
			<div id="agency-location"
			     class="tab-pane fade <?php if ( empty( $agency_content ) && ! $enable_property_of_agency ): ?> show active<?php endif; ?>">
				<?php
				list( $lat, $lng ) = explode( ',', $agency_map_address['location'] );
				echo ere_do_shortcode( 'ere_property_map', array(
					'map_style'  => 'normal',
					'lat'        => $lat,
					'lng'        => $lng,
					'map_height' => '400px'
				) );
				?>
			</div>
		</div>
	</div>
<?php
$agency_term_slug = $agency_term->slug;
do_action( 'ere_taxonomy_agency_agents', $agency_term_slug ); ?>