<?php

/**

 * Creating post type array

 *

 * @package WordPress

 * @subpackage Homy

 * @author Shahbaz Ahmed <shahbazahmed9@hotmail.com>

 * @version 1.0

 */



if ( ! defined( 'ABSPATH' ) ) {

	die( 'Restricted' );

}





/**

* EPL Properties and Rental

*/

class Homy_Property extends EPL_Property_Meta

{





	function __construct( $id )	{

		

		$post = get_post( $id );



		if ( ! $post ) {

			return false;

		}



		parent::__construct( $post );

	}





	/**

	 * Price Display

	 *

	 * @since 2.0

	 * @return string Return formatted price based on selected options

	 */

	public function get_property_price_display() {



		$property_price_search	= number_format( $this->get_property_meta('property_price') );

		$property_price_view	= $this->get_property_meta('property_price_view');

		$property_price_view = is_numeric( $property_price_view ) ? number_format($property_price_view) : $property_price_view;

		if ( $property_price_search == '') {

			$property_price = '';

		} elseif( $property_price_view != '' ) {

			$property_price = $property_price_view;

		} else {

			$property_price = epl_currency_formatted_amount( $property_price_search );

		}

		// Auction Details and Price override

		if ( $this->get_property_meta('property_authority') == 'auction') {

			$property_price = apply_filters('epl_get_property_auction_label',__( 'Auction' , 'homy' ) ). ' ' . $this->get_property_auction();

		}

		// Commercial Lease Override

		if ( $this->get_property_meta('property_com_listing_type') == 'lease' ) {

			$property_price = $property_price_view;

		}

		// Commercial Both Override

		if ( $this->get_property_meta('property_com_listing_type') == 'both' && $property_price_view != '' ) {

			$property_price = $property_price_view;

		}

		return apply_filters('epl_get_property_price_display',$property_price);

	}



	/**

	 * Get Bedrooms

	 *

	 * @since 2.0

	 * @param string $returntype Options i = span, d = string, l = list item

	 * @return string based on $returntype Options i = span, d = string, l = list item

	 */

	public function get_property_bed( $returntype = 'i', $labels = '' ) {

		if( $this->get_property_meta('property_bedrooms' , false ) == '' )

			return;

		$bed['i'] = '<span title="'.apply_filters('epl_get_property_bedrooms_label',__('Bedrooms', 'homy' ) ).'" class="icon beds"><span class="icon-value">'. $this->get_property_meta('property_bedrooms') . '</span></span>';

		$bed['d'] = $this->get_property_meta('property_bedrooms') . ' '.apply_filters('epl_get_property_bed_label',__('bed', 'homy' ) ).' ';

		$bed['l'] = '<li class="bedrooms"> ' . apply_filters('epl_get_property_bed_label', '<i class="fas fa-bed"></i> ' ) . $this->get_property_meta('property_bedrooms') . ' ' . $labels . '</li>';



		return apply_filters('epl_get_property_bed',$bed[$returntype]);

	}



	/**

	 * Get Bathrooms

	 *

	 * @since 2.0

	 * @param string $returntype Options i = span, d = string, l = list item

	 * @return string based on $returntype Options i = span, d = string, l = list item

	 */

	public function get_property_bath( $returntype = 'i', $labels = '' ) {

		if( $this->get_property_meta('property_bathrooms' , false ) == '' )

			return;

		$bath['i'] = '<span title="'.apply_filters('epl_get_property_bathrooms_label',__('Bathrooms', 'homy' ) ).'" class="icon bath"><span class="icon-value">'. $this->get_property_meta('property_bathrooms') . '</span></span>';

		$bath['d'] = $this->get_property_meta('property_bathrooms') . ' '.apply_filters('epl_get_property_bath_label',__('bath', 'homy' ) ).' ';

		$bath['l'] = '<span class="bathrooms">' . apply_filters('epl_get_property_bath_label','<span class="icon flaticon-vintage-bathtub"></span>' ) . ' ' . $this->get_property_meta('property_bathrooms') . ' '. $labels . '</span>';



		return apply_filters('epl_get_property_bath',$bath[$returntype]);

	}



	/**

	 * Get Parking

	 *

	 * Caluclated value based on number of garages + carports

	 *

	 * @since 2.0

	 * @param string $returntype Options i = span, d = string, l = list item

	 * @return string based on $returntype Options i = span, d = string, l = list item

	 */

	public function get_property_parking( $returntype = 'i', $labels = '' ) {

		if( $this->get_property_meta('property_garage') == '' && $this->get_property_meta('property_carport') == '' )

			return;

		$property_garage 	= intval($this->get_property_meta('property_garage'));

		$property_carport 	= intval($this->get_property_meta('property_carport'));

		$property_parking 	= $property_carport + $property_garage;

		if ( $property_parking == 0)

			return;

		$label = apply_filters('epl_get_parking_spaces_label',__('Parking', 'homy' ) );

		$parking['i'] = '<span title="'.__('Parking', 'homy' ).'" class="icon flaticon-garage"><span class="icon-value">' .$property_parking. '</span></span>';

		$parking['d'] = $property_parking . ' '.$label.' ';

		$parking['l'] = '<li class="parking"><span class="icon flaticon-garage"></span> ' . $property_parking . ' ' . $labels .'</li>';



		return apply_filters('epl_get_property_parking',$parking[$returntype]);

	}



	/**

	 * Listing Category

	 *

	 * @since 2.0

	 * @param string $tag HTML wrapper type, default div

	 * @param string $class name, default property-category

	 * @return string

	 */

	public function get_property_category( $tag = 'div' , $class = 'property-category' ) {



		$property_category =	epl_listing_meta_property_category_value( $this->get_property_meta('property_category') );



		if ( $property_category == '' ) {

			$property_category = $property_category;

		}

		elseif ( $tag == 'none' || $tag == 'value' ) {

			$property_category = $property_category;

		} else {

			$property_category = '<'.$tag.' class="' . $class . '">' . $property_category . '</'.$tag.'>';

		}

		return apply_filters('epl_get_property_category', $property_category );

	}



	function the_property_features() {



		$post_type = $this->post_type;

		$the_property_feature_list = apply_filters('epl_the_property_feature_list_before', '' );



		if ( 'property' == $post_type || 'rental' == $post_type ) {

			$the_property_feature_list .= $this->get_property_category('li', 'icon flaticon-home');

		}



		if ( 'rural' == $post_type ) {

			$the_property_feature_list .= $this->get_property_rural_category('li');

		}



		if ( 'commercial' == $post_type || 'commercial_land' == $post_type || 'homy' == $post_type ) {

			$the_property_feature_list .= $this->get_property_commercial_category('li');

		}



		$the_property_feature_list .= $this->get_property_bed('l', 'Bedrooms').' '.$this->get_property_bath('l', ' Bathrooms').' ';

		$the_property_feature_list .= $this->get_property_parking('l', 'Garages').' ';

		$the_property_feature_list .= $this->get_property_air_conditioning('l').' '.$this->get_property_pool('l');

		$the_property_feature_list .= $this->get_property_security_system('l').' '.$this->get_property_land_value('l');

		$the_property_feature_list .= $this->get_property_building_area_value('l');



		$the_property_feature_list .= apply_filters('epl_the_property_feature_list_before_common_features', '' );



		return $the_property_feature_list;

	}





	function epl_property_tab_section() {

		global $property;

		$post_type = $this->post_type;

		$the_property_feature_list = apply_filters('epl_the_property_feature_list_before', '' );





		$common_features = array(

					'property_toilet',

					'property_ensuite',

					'property_pet_friendly',

					'property_garage',

					'property_carport',

					'property_open_spaces',

					'property_com_parking_comments', // Issue with label output

					'property_com_car_spaces', // Issue with label output

				);

		$common_features = apply_filters('epl_property_common_features_list',$common_features);



		foreach($common_features as $common_feature){

			$the_property_feature_list .= $this->get_additional_features_html($common_feature);

		}



		$the_property_feature_list .= apply_filters('epl_the_property_feature_list_before_additional_features', '' );



		$additional_features 	= array (

			'property_remote_garage',

			'property_secure_parking',

			'property_study',

			'property_dishwasher',

			'property_built_in_robes',

			'property_gym',

			'property_workshop',

			'property_rumpus_room',

			'property_floor_boards',

			'property_broadband',

			'property_pay_tv',

			'property_vacuum_system',

			'property_intercom',

			'property_spa',

			'property_tennis_court',

			'property_balcony',

			'property_deck',

			'property_courtyard',

			'property_outdoor_entertaining',

			'property_shed',

			'property_open_fire_place',

			'property_ducted_heating',

			'property_ducted_cooling',

			'property_split_system_heating',

			'property_hydronic_heating',

			'property_split_system_aircon',

			'property_gas_heating',

			'property_reverse_cycle_aircon',

			'property_evaporative_cooling',

			'property_land_fully_fenced'

		);

		$additional_features = apply_filters('epl_property_additional_features_list',$additional_features);



		if ( 'property' == $this->post_type || 'rental' == $this->post_type || 'rural' == $this->post_type){

			foreach($additional_features as $additional_feature){

				$the_property_feature_list .= $this->get_additional_features_html($additional_feature);

			}

		}



		$the_property_feature_list .= apply_filters('epl_the_property_feature_list_after', '' );



		if ( $this->post_type != 'land' || $this->post_type != 'homy') { ?>

			<?php $property_features_title = apply_filters( 'epl_property_sub_title_property_features' , __('Property Features', 'homy' ) ); ?>

			<div class="epl-tab-content tab-content">

				<ul class="list listing-info epl-tab-<?php echo esc_attr( $this->get_epl_settings('display_feature_columns') ); ?>-columns">

					<?php echo wp_kses_post( $the_property_feature_list ).' '.$this->get_features_from_taxonomy(); ?>

				</ul>

			</div>

		<?php } ?>



		<div class="epl-tab-content epl-tab-content-additional tab-content">

			<?php

				//Land Category

				if( 'land' == $this->post_type || 'commercial_land' == $this->post_type ) {

					echo '<div class="epl-land-category">' . $this->get_property_land_category('value') . '</div>';

				}



				//Commercial Options

				if ( $this->post_type == 'commercial' ) {

					if ( $this->get_property_meta('property_com_plus_outgoings') == 1) {

						echo '<div class="epl-commercial-outgoings price-type">' . apply_filters( 'epl_property_sub_title_plus_outgoings' ,__('Plus Outgoings', 'homy' ) ) .'</div>';

					}

				}

			?>

		</div>

		<?php

	}





	function getAgent() {



		if( $this->get_property_meta('_homy_property_gallery' , false ) == '' )

			return false;



		$meta = $this->get_property_meta('_homy_property_gallery' , false );



		if ( $meta ) {

			$agent = get_post( $meta['agent'] );



			return $agent;

		}



		return false;

	}

}



