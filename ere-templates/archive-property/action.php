<?php
/**
 * @var $taxonomy_name
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
$current_url = '';
?>
<div class="archive-property-action property-status-filter d-flex align-items-center justify-content-between mb-40 lg-mb-30">
	<?php if ( $taxonomy_name != 'property-status' ): ?>
		<div class="archive-property-action-item">
			<div class="property-status property-filter">
				<ul>
					<li class="active"><a data-status="all" href="<?php
						$pot_link_status = add_query_arg( 'status', 'all', $current_url );
						echo esc_url( $pot_link_status ) ?>"
					                      title="<?php esc_attr_e( 'All', 'homy' ); ?>"><?php esc_html_e( 'All', 'homy' ); ?></a>
					</li>
					<?php
					$property_status = ere_get_property_status_search();
					if ( $property_status ) :
						foreach ( $property_status as $status ):?>
							<li><a data-status="<?php echo esc_attr( $status->slug ) ?>" href="<?php
								$pot_link_status = add_query_arg( 'status', $status->slug, $current_url );
								echo esc_url( $pot_link_status ) ?>"
							       title="<?php echo esc_attr( $status->name ) ?>"><?php echo esc_html( $status->name ) ?></a>
							</li>
						<?php endforeach;
					endif;
					?>
				</ul>
			</div>
		</div>
	<?php endif; ?>
	<div class="archive-property-action-item sort-view-property d-flex align-items-center">
		<div class="sort-property property-filter w-100">
                        <span class="property-filter-placeholder m-0"><?php esc_html_e( 'Sort By', 'homy' ); ?></span>
			<ul>
				<li><a data-sortby="default" href="<?php
					$pot_link_sortby = add_query_arg( array( 'sortby' => 'default' ) );
					echo esc_url( $pot_link_sortby ) ?>"
				       title="<?php esc_attr_e( 'Default Order', 'homy' ); ?>"><?php esc_html_e( 'Default Order', 'homy' ); ?></a>
				</li>
				<li><a data-sortby="featured" href="<?php
					$pot_link_sortby = add_query_arg( array( 'sortby' => 'featured' ) );
					echo esc_url( $pot_link_sortby ) ?>"
				       title="<?php esc_attr_e( 'Featured', 'homy' ); ?>"><?php esc_html_e( 'Featured', 'homy' ); ?></a>
				</li>
				<li><a data-sortby="most_viewed" href="<?php
					$pot_link_sortby = add_query_arg( array( 'sortby' => 'most_viewed' ) );
					echo esc_url( $pot_link_sortby ) ?>"
				       title="<?php esc_attr_e( 'Most Viewed', 'homy' ); ?>"><?php esc_html_e( 'Most Viewed', 'homy' ); ?></a>
				</li>
				<li><a data-sortby="a_price" href="<?php
					$pot_link_sortby = add_query_arg( array( 'sortby' => 'a_price' ) );
					echo esc_url( $pot_link_sortby ) ?>"
				       title="<?php esc_attr_e( 'Price (Low to High)', 'homy' ); ?>"><?php esc_html_e( 'Price (Low to High)', 'homy' ); ?></a>
				</li>
				<li><a data-sortby="d_price" href="<?php
					$pot_link_sortby = add_query_arg( array( 'sortby' => 'd_price' ) );
					echo esc_url( $pot_link_sortby ) ?>"
				       title="<?php esc_attr_e( 'Price (High to Low)', 'homy' ); ?>"><?php esc_html_e( 'Price (High to Low)', 'homy' ); ?></a>
				</li>
				<li><a data-sortby="a_date" href="<?php
					$pot_link_sortby = add_query_arg( array( 'sortby' => 'a_date' ) );
					echo esc_url( $pot_link_sortby ) ?>"
				       title="<?php esc_attr_e( 'Date (Old to New)', 'homy' ); ?>"><?php esc_html_e( 'Date (Old to New)', 'homy' ); ?></a>
				</li>
				<li><a data-sortby="d_date" href="<?php
					$pot_link_sortby = add_query_arg( array( 'sortby' => 'd_date' ) );
					echo esc_url( $pot_link_sortby ) ?>"
				       title="<?php esc_attr_e( 'Date (New to Old)', 'homy' ); ?>"><?php esc_html_e( 'Date (New to Old)', 'homy' ); ?></a>
				</li>
			</ul>
		</div>
		<div class="view-as d-flex align-items-center" data-admin-url="<?php echo esc_url(ERE_AJAX_URL) ; ?>">
						<span data-view-as="property-list" class="te-view-as-list"
						      title="<?php esc_attr_e( 'View as List', 'homy' ) ?>">
							<i class="far fa-list-ul"></i>
						</span>
			<span data-view-as="property-grid" class="te-view-as-grid"
			      title="<?php esc_attr_e( 'View as Grid', 'homy' ) ?>">
							<i class="far fa-th-large"></i>
						</span>
		</div>
	</div>
</div>
