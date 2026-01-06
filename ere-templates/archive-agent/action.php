<?php
/**
 * @var $keyword
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
?>
<div class="archive-agent-action d-flex justify-content-between align-items-center">
	<div class="archive-agent-action-item agent-filter">
		<div class="agent-seach__sidebar">
            <div class="search-form bg-white">
                <form method="get" action="<?php echo esc_url(get_post_type_archive_link( 'agent' )) ; ?>" class="position-relative">
                    <input type="search" name="agent_name" value="<?php echo esc_attr( $keyword ); ?>" placeholder="<?php esc_attr_e( 'Search...', 'homy' ); ?>">
                    <button type="submit"><i class="far fa-search"></i></button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="archive-agent-action-item short-filter sort-view-agent d-flex justify-content-between align-items-center ">
		<div class="sort-agent">
			<span class="sort-by te-sort-by"><?php esc_html_e( 'Sort By', 'homy' ); ?></span>
			<ul>
				<li><a data-sortby="a_name" href="<?php $pot_link_sortby = add_query_arg( array( 'sortby' => 'a_name' ) ); echo esc_url( $pot_link_sortby ) ?>"
				       title="<?php esc_attr_e( 'Name (A to Z)', 'homy' ); ?>"><?php esc_html_e( 'Name (A to Z)', 'homy' ); ?></a>
				</li>
				<li><a data-sortby="d_name" href="<?php
					$pot_link_sortby = add_query_arg( array( 'sortby' => 'd_name' ) );
					echo esc_url( $pot_link_sortby ) ?>"
				       title="<?php esc_attr_e( 'Name (Z to A)', 'homy' ); ?>"><?php esc_html_e( 'Name (Z to A)', 'homy' ); ?></a>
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
		
	</div>
</div>
