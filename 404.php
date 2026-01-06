<?php
/**
 * 404 page file
 *
 * @package    WordPress
 * @subpackage Homy
 * @author     TemplatePath <admin@template_path.com>
 * @version    1.0
 */
$options = homy_WSH()->option();
$allowed_html = wp_kses_allowed_html( 'post' );

$error_bg_img = $options->get( 'error_bg_img');
$error_bg_img = homy_set( $error_bg_img, 'url' );
?>

<?php get_header();
$data = \HOMY\Includes\Classes\Common::instance()->data( '404' )->get();
do_action( 'homy_banner', $data );

if ( class_exists( '\Elementor\Plugin' ) AND $data->get( 'tpl-type' ) == 'e' AND $data->get( 'tpl-elementor' ) ) {
	echo Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $data->get( 'tpl-elementor' ) );
} else {

?>
       
   <!-- 
    =============================================
        Error Page
    ============================================== 
    -->
    <div class="error-section position-relative z-1 bg-pink">
        <div class="container">
            <div class="row">
                <div class="col-xxl-8 col-xl-6 col-lg-7 col-md-8 m-auto">
                    <div class="title-one text-center mb-75 lg-mb-20 wow fadeInUp">
                        <h3>
                        	<span>
							<?php 
								if( $options->get( '404_page_heading' ) ){
									echo wp_kses( $options->get( '404_page_heading' ), true );
								}else{
									esc_html_e( 'Oops!', 'homy' );
								}
							?> 
                           <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/shape/title_shape_02.svg" data-src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/shape/title_shape_02.svg" alt="<?php esc_attr_e('Awesome Image', 'homy'); ?>" class="lazy-img">
                           </span>
                        	<?php 
								if( $options->get( '404_page_title' ) ){
									echo wp_kses( $options->get( '404_page_title' ), true );
								}else{
									esc_html_e( 'It looks like you\'re lost.', 'homy' );
								}
							?>
                        </h3>
                        <p class="fs-20 pb-45">
                       		<?php 
								if( $options->get( '404_page_text' ) ){
									echo wp_kses( $options->get( '404_page_text' ), true );
								}else{
									esc_html_e( 'The page you\'re looking for isn\'t available. Try to search again or use the go to', 'homy' );
								}
							?> 
                        </p>
                        <?php if ( $options->get( 'back_home_btn', true ) ) : ?>
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-five sm fw-normal text-uppercase">
                        	<?php 
								if( $options->get( 'back_home_btn_label' ) ){
									echo wp_kses( $options->get( 'back_home_btn_label' ), true );
								}else{
									esc_html_e( 'Back to home', 'homy' );
								}
							?>
                        </a>
                        <?php endif; ?>
                    </div>
                    <!-- /.title-one -->
                </div>
            </div>
        </div>
        <?php if( $error_bg_img ){?>
        <img src="<?php echo esc_url( $error_bg_img );?>" data-src="<?php echo esc_url( $error_bg_img );?>" alt="<?php esc_attr_e('Awesome Image', 'homy'); ?>" class="lazy-img w-100 position-absolute bottom-0 start-0 z-n1">
    	<?php };?>
    </div>
    <!-- /.error-section -->
 
   
        
<?php
}
get_footer('coming-soon'); ?>
