<?php
return  array(
    'title'      => esc_html__( 'Category Page Settings', 'homy' ),
    'id'         => 'category_setting',
    'desc'       => '', 
    'subsection' => true,
    'fields'     => array(
	    array(
		    'id'      => 'category_source_type',
		    'type'    => 'button_set',
		    'title'   => esc_html__( 'Category Source Type', 'homy' ),
		    'options' => array(
			    'd' => esc_html__( 'Default', 'homy' ),
			    'e' => esc_html__( 'Elementor', 'homy' ),
		    ),
		    'default' => 'd',
	    ),
	    array(
		    'id'       => 'category_elementor_template',
		    'type'     => 'select',
		    'title'    => __( 'Template', 'homy' ),
		    'data'     => 'posts',
		    'args'     => [
			    'post_type' => [ 'elementor_library' ],
				'posts_per_page'=> -1,

		    ],
		    'required' => [ 'category_source_type', '=', 'e' ],
	    ),
	    array(
		    'id'       => 'category_default_st',
		    'type'     => 'section',
		    'title'    => esc_html__( 'Category Default', 'homy' ),
		    'indent'   => true,
		    'required' => [ 'category_source_type', '=', 'd' ],
	    ),
	    array(
		    'id'      => 'category_page_banner',
		    'type'    => 'switch',
		    'title'   => esc_html__( 'Show Banner', 'homy' ),
		    'desc'    => esc_html__( 'Enable to show banner on blog', 'homy' ),
		    'default' => true,
	    ),
	    array(
			'id'       => 'category_banner_style',
			'type'     => 'image_select',
			'title'    => esc_html__( 'Banner Style', 'homy' ),
			'desc'     => esc_html__( 'Select Banner Style', 'homy' ),
			'required' => array( 'category_page_banner', '=', true ),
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
			'id'       => 'category_banner_title',
			'type'     => 'text',
			'title'    => esc_html__( 'Banner Section Title', 'homy' ),
			'desc'     => esc_html__( 'Enter the title to show in banner section', 'homy' ),
			'required' => array( 'category_page_banner', '=', true ),
		),
		array(
			'id'       => 'category_banner_text',
			'type'     => 'textarea',
			'title'    => esc_html__( 'Banner Section Text', 'homy' ),
			'desc'     => esc_html__( 'Enter the text to show in banner section', 'homy' ),
			'required' => array( 
				'category_banner_style', '=', 'banner_v2' ,
				'category_page_banner', '=', true ,
			),
		),
		array(
			'id'       => 'category_page_background',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__( 'Background Image', 'homy' ),
			'desc'     => esc_html__( 'Insert background image for banner', 'homy' ),
			'default'  => array(
			    'url' => '',
		    ),
			'required' => array( 'category_page_banner', '=', true ),
		),
	    array(
		    'id'       => 'category_sidebar_layout',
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
		    'id'       => 'category_page_sidebar',
		    'type'     => 'select',
		    'title'    => esc_html__( 'Sidebar', 'homy' ),
		    'desc'     => esc_html__( 'Select sidebar to show at blog listing page', 'homy' ),
		    'required' => array(
			    array( 'category_sidebar_layout', '=', array( 'left', 'right' ) ),
		    ),
		    'options'  => homy_get_sidebars(),
	    ),
	    array(
		    'id'       => 'category_default_ed',
		    'type'     => 'section',
		    'indent'   => false,
		    'required' => [ 'category_source_type', '=', 'd' ],
	    ),
    ),
);