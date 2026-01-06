<?php
/**
 * Footer Template  File
 *
 * @package HOMY
 * @author  TemplatePath
 * @version 1.0
 */

$options = homy_WSH()->option();
$allowed_html = wp_kses_allowed_html( 'post' );

?>
	
    
    <!--
		=====================================================
			Footer Four
		=====================================================
		-->
		<div class="footer-four dark-bg position-relative z-1">
			<?php if($options->get('show_newsletter_info_v6')){ ?>
            <div class="news-letter-area">
				<div class="container container-large">
					<div class="line-wrapper">
						<div class="row align-items-center">
							<div class="col-lg-6">
								<div class="text-center text-lg-start md-mb-40">
									<?php if($options->get( 'mailchimp_title_v6')){ ?><h2 class="text-white"><?php echo wp_kses($options->get('mailchimp_title_v6'), true); ?></h2><?php } ?>
									<?php if($options->get( 'mailchimp_text_v6')){ ?><p class="fs-24 text-white opacity-75 m0"><?php echo wp_kses($options->get('mailchimp_text_v6'), true); ?></p><?php } ?>
								</div>
							</div>
							<div class="col-lg-6">
								<?php if($options->get( 'mailchimp_form_url_v6')){ ?>
                                <div class="form-wrapper me-auto ms-auto me-lg-0">
									<?php echo do_shortcode($options->get('mailchimp_form_url_v6')); ?>
								</div>
                                <?php } ?>
							</div>
						</div>
					</div>
					<!-- /.line-wrapper -->
				</div>
			</div>
            <?php } ?>
			<!-- /.news-letter-area -->
			<div class="container container-large">
				<?php if ( is_active_sidebar( 'footer-sidebar6' ) ) { ?>
                <div class="bg-wrapper position-relative z-1">
					<div class="d-flex justify-content-between te-footer__one flex-wrap style-two">
						<?php dynamic_sidebar( 'footer-sidebar6' ); ?>
					</div>
				</div>
                <?php } ?>
				<!-- /.bg-wrapper -->
				<div class="bottom-footer">
					<p class="m0 text-center fs-16"><?php echo wp_kses($options->get('copyright_text_v6', 'Copyright © 2024. All Rights Reserved.'), true); ?></p>
				</div>
			</div>
		</div> <!-- /.footer-four -->
    
    