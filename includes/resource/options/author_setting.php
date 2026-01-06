<?php
return array(
	'title'      => esc_html__( 'Author Page Settings', 'homy' ),
	'id'         => 'author_setting',
	'desc'       => '',
	'subsection' => true,
	'fields'     => array(
		array(
			'id'      => 'author_source_type',
			'type'    => 'button_set',
			'title'   => esc_html__( 'Author Source Type', 'homy' ),
			'options' => array(
				'd' => esc_html__( 'Default', 'homy' ),
				'e' => esc_html__( 'Elementor', 'homy' ),
			),
			'default' => 'd',
		),
		array(
			'id'       => 'author_elementor_template',
			'type'     => 'select',
			'title'    => __( 'Template', 'homy' ),
			'data'     => 'posts',
			'args'     => [
				'post_type' => [ 'elementor_library' ],
				'posts_per_page'=> -1,
			],
			'required' => [ 'author_source_type', '=', 'e' ],
		),
		array(
			'id'       => 'author_default_st',
			'type'     => 'section',
			'title'    => esc_html__( 'Author Default', 'homy' ),
			'indent'   => true,
			'required' => [ 'author_source_type', '=', 'd' ],
		),
		array(
			'id'      => 'author_page_banner',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Banner', 'homy' ),
			'desc'    => esc_html__( 'Enable to show banner on blog', 'homy' ),
			'default' => true,
		),
		array(
			'id'       => 'author_banner_style',
			'type'     => 'image_select',
			'title'    => esc_html__( 'Banner Style', 'homy' ),
			'desc'     => esc_html__( 'Select Banner Style', 'homy' ),
			'required' => array( 'author_page_banner', '=', true ),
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
			'id'       => 'author_banner_title',
			'type'     => 'text',
			'title'    => esc_html__( 'Banner Section Title', 'homy' ),
			'desc'     => esc_html__( 'Enter the title to show in banner section', 'homy' ),
			'required' => array( 'author_page_banner', '=', true ),
		),
		array(
			'id'       => 'author_banner_text',
			'type'     => 'textarea',
			'title'    => esc_html__( 'Banner Section Text', 'homy' ),
			'desc'     => esc_html__( 'Enter the text to show in banner section', 'homy' ),
			'required' => array( 
				'author_banner_style', '=', 'banner_v2' ,
				'author_page_banner', '=', true ,
			),
		),
		array(
			'id'       => 'author_page_background',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__( 'Background Image', 'homy' ),
			'desc'     => esc_html__( 'Insert background image for banner', 'homy' ),
			'default'  => array(
			    'url' => '',
		    ),
			'required' => array( 'author_page_banner', '=', true ),
		),
		array(
			'id'       => 'author_sidebar_layout',
			'type'     => 'image_select',
			'title'    => esc_html__( 'Layout', 'homy' ),
			'subtitle' => esc_html__( 'Select main content and sidebar alignment.', 'homy' ),
			'options'  => array(
				'left'  => array(
					'alt' => esc_html__( '2 Column Left', 'homy' ),
					'img' => get_template_directory_uri() . '/assets/images/redux/2cl.png',
				),
				'full'  => array(
					'alt' => esc_html__( '1 Column', 'homy' ),
					'img' => get_template_directory_uri() . '/assets/images/redux/1col.png',
				),
				'right' => array(
					'alt' => esc_html__( '2 Column Right', 'homy' ),
					'img' => get_template_directory_uri() . '/assets/images/redux/2cr.png',
				),
			),
			'default' => 'right',
		),
		array(
			'id'       => 'author_page_sidebar',
			'type'     => 'select',
			'title'    => esc_html__( 'Sidebar', 'homy' ),
			'desc'     => esc_html__( 'Select sidebar to show at blog listing page', 'homy' ),
			'required' => array(
				array( 'author_sidebar_layout', '=', array( 'left', 'right' ) ),
			),
			'options'  => homy_get_sidebars(),
		),
		array(
			'id'       => 'author_default_ed',
			'type'     => 'section',
			'indent'   => false,
			'required' => [ 'author_source_type', '=', 'd' ],
		),
	),
);