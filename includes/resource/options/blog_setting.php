<?php

return array(
	'title'  => esc_html__( 'Blog Page Settings', 'homy' ),
	'id'     => 'blog_setting',
	'desc'   => '',
	'icon'   => 'el el-indent-left',
	'fields' => array(
		array(
			'id'      => 'blog_source_type',
			'type'    => 'button_set',
			'title'   => esc_html__( 'Blog Source Type', 'homy' ),
			'options' => array(
				'd' => esc_html__( 'Default', 'homy' ),
				'e' => esc_html__( 'Elementor', 'homy' ),
			),
			'default' => 'd',
		),
		array(
			'id'       => 'blog_elementor_template',
			'type'     => 'select',
			'title'    => __( 'Template', 'homy' ),
			'data'     => 'posts',
			'args'     => [
				'post_type' => [ 'elementor_library' ],
				'posts_per_page'=> -1,
			],
			'required' => [ 'blog_source_type', '=', 'e' ],
		),

		array(
			'id'       => 'blog_default_st',
			'type'     => 'section',
			'title'    => esc_html__( 'Blog Default', 'homy' ),
			'indent'   => true,
			'required' => [ 'blog_source_type', '=', 'd' ],
		),
		array(
			'id'      => 'blog_page_banner',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Banner', 'homy' ),
			'desc'    => esc_html__( 'Enable to show banner on blog', 'homy' ),
			'default' => true,
		),
		array(
			'id'       => 'blog_banner_style',
			'type'     => 'image_select',
			'title'    => esc_html__( 'Banner Style', 'homy' ),
			'desc'     => esc_html__( 'Select Banner Style', 'homy' ),
			'required' => array( 'blog_page_banner', '=', true ),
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
			'id'       => 'blog_banner_title',
			'type'     => 'text',
			'title'    => esc_html__( 'Banner Section Title', 'homy' ),
			'desc'     => esc_html__( 'Enter the title to show in banner section', 'homy' ),
			'required' => array( 'blog_page_banner', '=', true ),
		),
		array(
			'id'       => 'blog_banner_text',
			'type'     => 'textarea',
			'title'    => esc_html__( 'Banner Section Text', 'homy' ),
			'desc'     => esc_html__( 'Enter the text to show in banner section', 'homy' ),
			'required' => array( 
				'blog_banner_style', '=', 'banner_v2' ,
				'blog_page_banner', '=', true ,
			),
		),
		array(
			'id'       => 'blog_page_background',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__( 'Background Image', 'homy' ),
			'desc'     => esc_html__( 'Insert background image for banner', 'homy' ),
			'default'  => array(
			    'url' => '',
		    ),
			'required' => array( 'blog_page_banner', '=', true ),
		),

		array(
			'id'       => 'blog_sidebar_layout',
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
			'id'       => 'blog_page_sidebar',
			'type'     => 'select',
			'title'    => esc_html__( 'Sidebar', 'homy' ),
			'desc'     => esc_html__( 'Select sidebar to show at blog listing page', 'homy' ),
			'required' => array(
				array( 'blog_sidebar_layout', '=', array( 'left', 'right' ) ),
			),
			'options'  => homy_get_sidebars(),
		),
		array(
			'id'      => 'blog_post_comments',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Post Comments', 'homy' ),
			'desc'    => esc_html__( 'Enable to show post comments on posts listing', 'homy' ),
			'default' => true,
		),

		array(
			'id'      => 'blog_post_author',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Author', 'homy' ),
			'desc'    => esc_html__( 'Enable to show author on posts listing', 'homy' ),
			'default' => true,
		),
		array(
			'id'      => 'blog_post_date',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Post Date', 'homy' ),
			'desc'    => esc_html__( 'Enable to show post data on posts listing', 'homy' ),
			'default' => true,
		),
		array(
			'id'       => 'blog_default_ed',
			'type'     => 'section',
			'indent'   => false,
			'required' => [ 'blog_source_type', '=', 'd' ],
		),
	),
);