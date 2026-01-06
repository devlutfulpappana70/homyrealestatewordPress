<?php
$options = homy_WSH()->option();
$allowed_html = wp_kses_allowed_html( 'post' );

//Home Logo Settings
$sidebar_logo_v1 = $options->get( 'sidebar_logo_v1' );
$sidebar_logo_dimension_v1 = $options->get( 'sidebar_logo_dimension_v1' );

$logo_type = '';
$logo_text = '';
$logo_typography = ''; 

?>

    
	<!-- 
    =============================================
        Sidenav
    ============================================== 
    -->
    <div class="offcanvas offcanvas-end sidebar-nav" data-bs-backdrop="static" tabindex="-1" id="sideNav" aria-labelledby="staticBackdropLabel">
        <div class="offcanvas-header">
            <div class="logo order-lg-0">
                <div class="d-flex align-items-center">
                    <?php echo homy_logo( $logo_type, $sidebar_logo_v1, $sidebar_logo_dimension_v1, $logo_text, $logo_typography ); ?>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        
        <?php 
			
			$no_page = $options->get( 'query_number' );
			$query_orderby = $options->get( 'query_orderby' );
			$query_order = $options->get( 'query_order' );
			$args = array(
				'post_type'      => 'property',
				'posts_per_page' => $no_page,
				'orderby'        => $query_orderby,
				'order'          => $query_order,
			);
		
			$query = new \WP_Query( $args );
	
			if ( $query->have_posts() ) {
		?>
        
        <div class="wrapper mt-60">
            <div class="d-flex flex-column h-100">
                <div class="property-block">
                    <?php if($options->get('sidebar_title_v1')){ ?><h4 class="title pb-25"><?php echo wp_kses($options->get('sidebar_title_v1'), true); ?> </h4><?php } ?>
                    <div class="row">
                    	
                        <div class="col-12">
								
                                <?php while ( $query->have_posts() ) : $query->the_post();
									$property_id   = get_the_ID();
									$te_price = get_post_meta( get_the_id(), 'real_estate_property_price', true );
									$te_short_price = get_post_meta( get_the_id(), 'real_estate_property_price_short', true );
									$te_price_unit = get_post_meta( get_the_id(), 'real_estate_property_price_unit', true );
									$te_price_prefix = get_post_meta( get_the_id(), 'real_estate_price_prefix', true );
									$te_price_postfix = get_post_meta( get_the_id(), 'real_estate_property_price_postfix', true );
									$te_address = get_post_meta( get_the_id(), 'real_estate_property_address', true );
									$te_size = get_post_meta( get_the_id(), 'real_estate_property_size', true );
									$te_bedrooms = get_post_meta( get_the_id(), 'real_estate_property_bedrooms', true );
									$te_bathrroms = get_post_meta( get_the_id(), 'real_estate_property_bathrooms', true );
									$te_featured = get_post_meta( get_the_id(), 'real_estate_property_featured', true );
									
									$price              = isset( $te_price ) ? $te_price : '';
									$price_short        = isset( $te_short_price ) ? $te_short_price : '';
									$price_unit         = isset( $te_price_unit ) ? $te_price_unit : '';
									$price_prefix       = isset( $te_price_prefix ) ? $te_price_prefix : '';
									$price_postfix      = isset( $te_price_postfix ) ? $te_price_postfix : '';
									$property_address   = isset( $te_address ) ? $te_address : '';
									$property_size      = isset( $te_size ) ? $te_size : '';
									$property_bedrooms  = isset( $te_bedrooms ) ? $te_bedrooms : '0';
									$property_bathrooms = isset( $te_bathrroms ) ? $te_bathrroms : '0';
									$property_featured  = isset( $te_featured ) ? $te_featured : '0';
									
									$property_item_type   = get_the_terms( get_the_id(), 'property-type' );
									$property_item_label  = get_the_terms( $property_id, 'property-label' );
									$property_item_status = get_the_terms( $property_id, 'property-status' );
									
								?>
                                
                                <div class="listing-card-one shadow-none style-two mb-40">
									<div class="img-gallery">
										<div class="position-relative overflow-hidden">
											
                                            <?php if ( $property_item_label ): ?>
												<?php foreach ( $property_item_label as $label_item ): ?>
                                                    <div class="tag bg-white text-dark fw-500"><?php echo wp_kses( $label_item->name, true ); ?></div>
                                                <?php endforeach; ?>
                                            <?php endif;?>
                                            
                                            <?php if ( $property_item_status ): ?>
                                                <?php foreach ( $property_item_status as $status ): ?>
                                                    <div class="tag bg-white text-dark fw-500"><?php echo  wp_kses_post( $status->name ); ?></div>
                                                <?php endforeach; ?>
                                            <?php endif;?>
                                            
                                            <?php the_post_thumbnail( 'homy_446x286', array( 'class' => 'w-100 h-auto' ) ); ?>
                                            
										</div>
									</div>
									<!-- /.img-gallery -->
									<div class="property-info d-flex justify-content-between align-items-end pt-30">
										<div>
											
                                            <strong class="price fw-500 color-dark fs-3">
												<?php echo wp_kses_post(ere_get_format_money( $price_short, $price_unit ))  ?>
                                                <?php if ( ! empty( $price_postfix ) ) {
                                                    echo '<sub"> / ' . esc_html($price_postfix)  . '</sub>';
                                                } ?>
                                            </strong>
                                            <?php if ( !empty( $property_address ) ):
												$property_location = get_post_meta( get_the_id(), 'property_location', true );
												if ( $property_location ) {
													$google_map_address_url = "http://maps.google.com/?q=" . $property_location['address'];
												} else {
													$google_map_address_url = "http://maps.google.com/?q=" . $property_address;
												}
											?>
                                            <div class="address pt-5 m0"><a target="_blank" href="<?php echo esc_url( $google_map_address_url ); ?>"><?php echo wp_kses_post( $property_address ); ?></a></div>
                                            <?php endif; ?>
										</div>
										<a href="<?php echo esc_url( get_the_permalink( get_the_id() ) );?>" class="btn-four mb-5"><i class="bi bi-arrow-up-right"></i></a>
									</div>
									<!-- /.property-info -->
								</div>
								<!-- /.listing-card-one -->
                                <?php endwhile;?>
                                
							</div>
                    </div>
                </div>
                <?php
					if( $options->get( 'show_company_info' )):
				?>
                <div class="address-block mt-50">
                    <h4 class="title pb-15"><?php echo wp_kses($options->get('sidebar_address_title_v1'), true); ?></h4>
                    <p><?php echo wp_kses($options->get('sidebar_address_v1'), true); ?></p>
                    <p><?php echo wp_kses($options->get('sidebar_phone_title_v1'), true); ?> <br><a href="tel:<?php echo esc_attr($options->get('sidebar_phone_no_v1')); ?>"><?php echo wp_kses($options->get('sidebar_phone_no_v1'), true); ?></a></p>
                </div>
                <?php endif; ?>
                
				<?php
					if( $options->get( 'show_sidebar_social_icon_v1' )):
				?>
                <ul class="style-none d-flex flex-wrap w-100 justify-content-between align-items-center social-icon pt-25 mt-auto">
                    <?php echo esc_attr(homy_get_social_icon()); ?>
                </ul>
                <?php endif; ?>
            </div>
        </div>
        
        <?php }
			wp_reset_postdata();
		?>
        
    </div>