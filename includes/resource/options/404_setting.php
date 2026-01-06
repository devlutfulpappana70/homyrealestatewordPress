<?php
return array(
	'title'      => esc_html__( '404 Page Settings', 'homy' ),
	'id'         => '404_setting',
	'desc'       => '',
	'subsection' => true,
	'fields'     => array(
		array(
			'id'      => '404_source_type',
			'type'    => 'button_set',
			'title'   => esc_html__( '404 Source Type', 'homy' ),
			'options' => array(
				'd' => esc_html__( 'Default', 'homy' ),
				'e' => esc_html__( 'Elementor', 'homy' ),
			),
			'default' => 'd',
		),
		array(
			'id'       => '404_elementor_template',
			'type'     => 'select',
			'title'    => __( 'Template', 'homy' ),
			'data'     => 'posts',
			'args'     => [
				'post_type' => [ 'elementor_library' ],
			],
			'required' => [ '404_source_type', '=', 'e' ],
		),
		array(
			'id'       => '404_default_st',
			'type'     => 'section',
			'title'    => esc_html__( '404 Default', 'homy' ),
			'indent'   => true,
			'required' => [ '404_source_type', '=', 'd' ],
		),
		array(
			'id'      => '404_page_banner',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Banner', 'homy' ),
			'desc'    => esc_html__( 'Enable to show banner on blog', 'homy' ),
			'default' => true,
		),
		array(
			'id'       => '404_banner_style',
			'type'     => 'image_select',
			'title'    => esc_html__( 'Banner Style', 'homy' ),
			'desc'     => esc_html__( 'Select Banner Style', 'homy' ),
			'required' => array( '404_page_banner', '=', true ),
			'options'  => array(
				'banner_v1' => array(
					'alt' => 'Banner Style V1',
					'img' => get_template_directory_uri() . '/assets/images/redux/banner/banner1.png',
				),
				'banner_v2' => array(
					'alt' => 'Banner Style V2',
					'img' => get_template_directory_uri() . '/assets/images/redux/banner/banner2.png',
				),
				'banner_v3' => array(
					'alt' => 'Banner Style V3',
					'img' => get_template_directory_uri() . '/assets/images/redux/banner/banner3.png',
				),				
			),
			'default'  => 'banner_v1',
		),
		array(
			'id'       => '404_banner_title',
			'type'     => 'text',
			'title'    => esc_html__( 'Banner Section Title', 'homy' ),
			'desc'     => esc_html__( 'Enter the title to show in banner section', 'homy' ),
			'required' => array( '404_page_banner', '=', true ),
		),
		array(
			'id'       => '404_banner_text',
			'type'     => 'textarea',
			'title'    => esc_html__( 'Banner Section Text', 'homy' ),
			'desc'     => esc_html__( 'Enter the text to show in banner section', 'homy' ),
			'required' => array( 
				'404_banner_style', '=', 'banner_v2' ,
				'404_page_banner', '=', true ,
			),
		),
		array(
			'id'       => '404_page_background',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__( 'Background Image', 'homy' ),
			'desc'     => esc_html__( 'Insert background image for banner', 'homy' ),
			'default'  => array(
			    'url' => '',
		    ),
			'required' => array( '404_page_banner', '=', true ),
		),
		array(
			'id'    => '404_page_heading',
			'type'  => 'text',
			'title' => esc_html__( '404 Page Heading', 'homy' ),
			'desc'  => esc_html__( 'Enter 404 section Page Heading that you want to show', 'homy' ),
		),
		array(
			'id'    => '404_page_title',
			'type'  => 'text',
			'title' => esc_html__( '404 Title', 'homy' ),
			'desc'  => esc_html__( 'Enter 404 section title that you want to show', 'homy' ),
		),
		array(
			'id'    => '404_page_text',
			'type'  => 'textarea',
			'title' => esc_html__( '404 Page Description', 'homy' ),
			'desc'  => esc_html__( 'Enter 404 page description that you want to show.', 'homy' ),
		),
		array(
			'id'    => 'back_home_btn',
			'type'  => 'switch',
			'title' => esc_html__( 'Show Button', 'homy' ),
			'desc'  => esc_html__( 'Enable to show back to home button.', 'homy' ),
			'default'  => true,
		),
		array(
			'id'       => 'back_home_btn_label',
			'type'     => 'text',
			'title'    => esc_html__( 'Button Label', 'homy' ),
			'desc'     => esc_html__( 'Enter back to home button label that you want to show.', 'homy' ),
			'default'  => esc_html__( 'Back To Home', 'homy' ),
			'required' => array( 'back_home_btn', '=', true ),
		),
		array(
			'id'       => 'error_bg_img',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__( 'Error Background Image', 'homy' ),
			'desc'     => esc_html__( 'Insert error background image', 'homy' ),
			'default'  => '',
		),
		array(
			'id'     => '404_post_settings_end',
			'type'   => 'section',
			'indent' => false,
		),
	),
);