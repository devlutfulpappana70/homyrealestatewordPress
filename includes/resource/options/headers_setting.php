<?php
return array(
	'title'      => esc_html__( 'Header Setting', 'homy' ),
	'id'         => 'headers_setting',
	'desc'       => '',
	'subsection' => false,
	'fields'     => array(
		array(
			'id'      => 'header_source_type',
			'type'    => 'button_set',
			'title'   => esc_html__( 'Header Source Type', 'homy' ),
			'options' => array(
				'd' => esc_html__( 'Default', 'homy' ),
				'e' => esc_html__( 'Elementor', 'homy' ),
			),
			'default' => 'd',
		),
		array(
			'id'       => 'header_elementor_template',
			'type'     => 'select',
			'title'    => __( 'Template', 'homy' ),
			'data'     => 'posts',
			'args'     => [
				'post_type' => [ 'elementor_library' ],
				'posts_per_page'	=> -1
			],
			'required' => [ 'header_source_type', '=', 'e' ],
		),
		array(
			'id'       => 'header_style_section_start',
			'type'     => 'section',
			'indent'      => true,
			'title'    => esc_html__( 'Header Settings', 'homy' ),
			'required' => array( 'header_source_type', '=', 'd' ),
		),

		//Header Settings
		array(
		    'id'       => 'header_style_settings',
		    'type'     => 'image_select',
		    'title'    => esc_html__( 'Choose Header Styles', 'homy' ),
		    'subtitle' => esc_html__( 'Choose Header Styles', 'homy' ),
		    'options'  => array(

			    'header_v1'  => array(
				    'alt' => esc_html__( 'Header Style 1', 'homy' ),
				    'img' => get_template_directory_uri() . '/assets/images/redux/header/header_v1.png',
			    ),
			    'header_v2'  => array(
				    'alt' => esc_html__( 'Header Style 2', 'homy' ),
				    'img' => get_template_directory_uri() . '/assets/images/redux/header/header_v2.png',
			    ),
				'header_v3'  => array(
				    'alt' => esc_html__( 'Header Style 3', 'homy' ),
				    'img' => get_template_directory_uri() . '/assets/images/redux/header/header_v3.png',
			    ),
				'header_v4'  => array(
				    'alt' => esc_html__( 'Header Style 4', 'homy' ),
				    'img' => get_template_directory_uri() . '/assets/images/redux/header/header_v4.png',
			    ),
				'header_v5'  => array(
				    'alt' => esc_html__( 'Header Style 5', 'homy' ),
				    'img' => get_template_directory_uri() . '/assets/images/redux/header/header_v5.png',
			    ),
				'header_v6'  => array(
				    'alt' => esc_html__( 'Header Style 6', 'homy' ),
				    'img' => get_template_directory_uri() . '/assets/images/redux/header/header_v6.png',
			    ),
				'header_v7'  => array(
				    'alt' => esc_html__( 'Header Style 7', 'homy' ),
				    'img' => get_template_directory_uri() . '/assets/images/redux/header/header_v7.png',
			    ),
			),
			'required' => array( 'header_source_type', '=', 'd' ),
			'default' => 'header_v1',
	    ),

		/***********************************************************************
								Header Version 1 Start
		************************************************************************/
		array(
			'id'       => 'header_v1_settings_section_start',
			'type'     => 'section',
			'indent'      => true,
			'title'    => esc_html__( 'Header Style One Settings', 'homy' ),
			'required' => array( 'header_style_settings', '=', 'header_v1' ),
		),				
		//Logo Image
		array(
            'id' => 'show_logo_v1',
            'type' => 'switch',
            'title' => esc_html__('Enable Logo', 'homy'),
            'default' => false,
			'required' => array( 'header_style_settings', '=', 'header_v1' ),
        ),
		array(
			'id'       => 'logo_v1',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__( 'Logo Image', 'homy' ),
			'subtitle' => esc_html__( 'Insert site logo image', 'homy' ),
			'required' => array( 'show_logo_v1', '=', true ),
		),
		array(
			'id'       => 'logo_dimension_v1',
			'type'     => 'dimensions',
			'title'    => esc_html__( 'Logo Dimentions', 'homy' ),
			'subtitle' => esc_html__( 'Select Logo Dimentions', 'homy' ),
			'units'    => array( 'em', 'px', '%' ),
			'default'  => array( 'Width' => '', 'Height' => '' ),
			'required' => array( 'show_logo_v1', '=', true ),
		),
		//Top Header Info
		array(
            'id' => 'show_topbar_v1',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Header Topbar', 'homy'),
            'default' => false,
            'required' => array( 'header_style_settings', '=', 'header_v1' ),
        ),
		//Topbar Description
		array(
			'id'      => 'welcome_text',
			'type'    => 'textarea',
			'title'   => __( 'Topbar Description', 'homy' ),
			'required' => array( 'show_topbar_v1', '=', true ),
		),
		//Login Icon
		array(
            'id' => 'show_login_icon_v1',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Login Icon', 'homy'),
            'default' => false,
            'required' => array( 'header_style_settings', '=', 'header_v1' ),
        ),
		array(
			'id'      => 'link_v1',
			'type'    => 'text',
			'title'   => __( 'Link', 'homy' ),
			'required' => array( 'show_login_icon_v1', '=', true ),
		),
		array(
			'id'      => 'link_title_v1',
			'type'    => 'text',
			'title'   => __( 'Title', 'homy' ),
			'required' => array( 'show_login_icon_v1', '=', true ),
		),
		//Button Info
		array(
            'id' => 'show_button_v1',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Listing Button', 'homy'),
            'default' => false,
            'required' => array( 'header_style_settings', '=', 'header_v1' ),
        ),
		array(
			'id'      => 'btn_title_v1',
			'type'    => 'text',
			'title'   => __( 'Button Title', 'homy' ),
			'required' => array( 'show_button_v1', '=', true ),
		),
		array(
			'id'      => 'btn_link_v1',
			'type'    => 'text',
			'title'   => __( 'Button Link', 'homy' ),
			'required' => array( 'show_button_v1', '=', true ),
		),		
			
		/***********************************************************************
								Header Version 2 Start
		************************************************************************/
		array(
			'id'       => 'header_v2_settings_section_start',
			'type'     => 'section',
			'indent'      => true,
			'title'    => esc_html__( 'Header Style Two Settings', 'homy' ),
			'required' => array( 'header_style_settings', '=', 'header_v2' ),
		),		
		//Logo Image
		array(
            'id' => 'show_logo_v2',
            'type' => 'switch',
            'title' => esc_html__('Enable Logo', 'homy'),
            'default' => false,
			'required' => array( 'header_style_settings', '=', 'header_v2' ),
        ),
		array(
			'id'       => 'logo_v2',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__( 'Logo Image', 'homy' ),
			'subtitle' => esc_html__( 'Insert site logo image', 'homy' ),
			'required' => array( 'show_logo_v2', '=', true ),
		),
		array(
			'id'       => 'logo_dimension_v2',
			'type'     => 'dimensions',
			'title'    => esc_html__( 'Logo Dimentions', 'homy' ),
			'subtitle' => esc_html__( 'Select Logo Dimentions', 'homy' ),
			'units'    => array( 'em', 'px', '%' ),
			'default'  => array( 'Width' => '', 'Height' => '' ),
			'required' => array( 'show_logo_v2', '=', true ),
		),
		//Login Icon
		array(
            'id' => 'show_login_icon_v2',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Login Icon', 'homy'),
            'default' => false,
            'required' => array( 'header_style_settings', '=', 'header_v2' ),
        ),
		array(
			'id'      => 'link_v2',
			'type'    => 'text',
			'title'   => __( 'Link', 'homy' ),
			'required' => array( 'show_login_icon_v2', '=', true ),
		),
		array(
			'id'      => 'link_title_v2',
			'type'    => 'text',
			'title'   => __( 'Title', 'homy' ),
			'required' => array( 'show_login_icon_v2', '=', true ),
		),
		//Button Info
		array(
            'id' => 'show_button_v2',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Listing Button', 'homy'),
            'default' => false,
            'required' => array( 'header_style_settings', '=', 'header_v2' ),
        ),
		array(
			'id'      => 'btn_title_v2',
			'type'    => 'text',
			'title'   => __( 'Button Title', 'homy' ),
			'required' => array( 'show_button_v2', '=', true ),
		),
		array(
			'id'      => 'btn_link_v2',
			'type'    => 'text',
			'title'   => __( 'Button Link', 'homy' ),
			'required' => array( 'show_button_v2', '=', true ),
		),
				
		//Sidebar Icon
		array(
            'id' => 'show_sidebar_icon_v2',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Sidebar Icon', 'homy'),
            'default' => false,
            'required' => array( 'header_style_settings', '=', 'header_v2' ),
        ),
        /***********************************************************************
								Header Version 3 Start
		************************************************************************/
		array(
			'id'       => 'header_v3_settings_section_start',
			'type'     => 'section',
			'indent'      => true,
			'title'    => esc_html__( 'Header Style Three Settings', 'homy' ),
			'required' => array( 'header_style_settings', '=', 'header_v3' ),
		),		
		//Logo Image
		array(
            'id' => 'show_logo_v3',
            'type' => 'switch',
            'title' => esc_html__('Enable Logo', 'homy'),
            'default' => false,
			'required' => array( 'header_style_settings', '=', 'header_v3' ),
        ),
		array(
			'id'       => 'logo_v3',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__( 'Logo Image', 'homy' ),
			'subtitle' => esc_html__( 'Insert site logo image', 'homy' ),
			'required' => array( 'show_logo_v3', '=', true ),
		),
		array(
			'id'       => 'logo_dimension_v3',
			'type'     => 'dimensions',
			'title'    => esc_html__( 'Logo Dimentions', 'homy' ),
			'subtitle' => esc_html__( 'Select Logo Dimentions', 'homy' ),
			'units'    => array( 'em', 'px', '%' ),
			'default'  => array( 'Width' => '', 'Height' => '' ),
			'required' => array( 'show_logo_v3', '=', true ),
		),
		//Login Icon
		array(
            'id' => 'show_login_icon_v3',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Login Icon', 'homy'),
            'default' => false,
            'required' => array( 'header_style_settings', '=', 'header_v3' ),
        ),
		array(
			'id'      => 'link_v3',
			'type'    => 'text',
			'title'   => __( 'Link', 'homy' ),
			'required' => array( 'show_login_icon_v3', '=', true ),
		),
		array(
			'id'      => 'link_title_v3',
			'type'    => 'text',
			'title'   => __( 'Title', 'homy' ),
			'required' => array( 'show_login_icon_v3', '=', true ),
		),
		//Button Info
		array(
            'id' => 'show_button_v3',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Listing Button', 'homy'),
            'default' => false,
            'required' => array( 'header_style_settings', '=', 'header_v3' ),
        ),
		array(
			'id'      => 'btn_title_v3',
			'type'    => 'text',
			'title'   => __( 'Button Title', 'homy' ),
			'required' => array( 'show_button_v3', '=', true ),
		),
		array(
			'id'      => 'btn_link_v3',
			'type'    => 'text',
			'title'   => __( 'Button Link', 'homy' ),
			'required' => array( 'show_button_v3', '=', true ),
		),
				
		//Sidebar Icon
		array(
            'id' => 'show_sidebar_icon_v3',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Sidebar Icon', 'homy'),
            'default' => false,
            'required' => array( 'header_style_settings', '=', 'header_v3' ),
        ),
		
		/***********************************************************************
								Header Version 4 Start
		************************************************************************/
		array(
			'id'       => 'header_v4_settings_section_start',
			'type'     => 'section',
			'indent'      => true,
			'title'    => esc_html__( 'Header Style Four Settings', 'homy' ),
			'required' => array( 'header_style_settings', '=', 'header_v4' ),
		),		
		//Logo Image
		array(
            'id' => 'show_logo_v4',
            'type' => 'switch',
            'title' => esc_html__('Enable Logo', 'homy'),
            'default' => false,
			'required' => array( 'header_style_settings', '=', 'header_v4' ),
        ),
		array(
			'id'       => 'logo_v4',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__( 'Logo Image', 'homy' ),
			'subtitle' => esc_html__( 'Insert site logo image', 'homy' ),
			'required' => array( 'show_logo_v4', '=', true ),
		),
		array(
			'id'       => 'logo_dimension_v4',
			'type'     => 'dimensions',
			'title'    => esc_html__( 'Logo Dimentions', 'homy' ),
			'subtitle' => esc_html__( 'Select Logo Dimentions', 'homy' ),
			'units'    => array( 'em', 'px', '%' ),
			'default'  => array( 'Width' => '', 'Height' => '' ),
			'required' => array( 'show_logo_v4', '=', true ),
		),
		//Phone No
		array(
            'id' => 'show_phone_no_v4',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Phone No.', 'homy'),
            'default' => false,
            'required' => array( 'header_style_settings', '=', 'header_v4' ),
        ),
		array(
			'id'      => 'phone_title_v4',
			'type'    => 'text',
			'title'   => __( 'Phone Title', 'homy' ),
			'required' => array( 'show_phone_no_v4', '=', true ),
		),
		array(
			'id'      => 'phone_no_v4',
			'type'    => 'text',
			'title'   => __( 'Phone No.', 'homy' ),
			'required' => array( 'show_phone_no_v4', '=', true ),
		),
		//Login Icon
		array(
            'id' => 'show_login_icon_v4',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Login Icon', 'homy'),
            'default' => false,
            'required' => array( 'header_style_settings', '=', 'header_v4' ),
        ),
		array(
			'id'      => 'link_v4',
			'type'    => 'text',
			'title'   => __( 'Link', 'homy' ),
			'required' => array( 'show_login_icon_v4', '=', true ),
		),
		//Search Form Icon
		array(
            'id' => 'show_seach_form_v4',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Search Form Icon', 'homy'),
            'default' => false,
            'required' => array( 'header_style_settings', '=', 'header_v4' ),
        ),
			
		/***********************************************************************
								Header Version 5 Start
		************************************************************************/
		array(
			'id'       => 'header_v5_settings_section_start',
			'type'     => 'section',
			'indent'      => true,
			'title'    => esc_html__( 'Header Style Five Settings', 'homy' ),
			'required' => array( 'header_style_settings', '=', 'header_v5' ),
		),		
		//Logo Image
		array(
            'id' => 'show_logo_v5',
            'type' => 'switch',
            'title' => esc_html__('Enable Logo', 'homy'),
            'default' => false,
			'required' => array( 'header_style_settings', '=', 'header_v5' ),
        ),
		array(
			'id'       => 'logo_v5',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__( 'Logo Image', 'homy' ),
			'subtitle' => esc_html__( 'Insert site logo image', 'homy' ),
			'required' => array( 'show_logo_v5', '=', true ),
		),
		array(
			'id'       => 'logo_dimension_v5',
			'type'     => 'dimensions',
			'title'    => esc_html__( 'Logo Dimentions', 'homy' ),
			'subtitle' => esc_html__( 'Select Logo Dimentions', 'homy' ),
			'units'    => array( 'em', 'px', '%' ),
			'default'  => array( 'Width' => '', 'Height' => '' ),
			'required' => array( 'show_logo_v5', '=', true ),
		),
		//Email Address
		array(
            'id' => 'show_email_address_v5',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Email Address.', 'homy'),
            'default' => false,
            'required' => array( 'header_style_settings', '=', 'header_v5' ),
        ),
		array(
			'id'      => 'email_title_v5',
			'type'    => 'text',
			'title'   => __( 'Email Title', 'homy' ),
			'required' => array( 'show_email_address_v5', '=', true ),
		),
		array(
			'id'      => 'email_address_v5',
			'type'    => 'text',
			'title'   => __( 'Email Address.', 'homy' ),
			'required' => array( 'show_email_address_v5', '=', true ),
		),
		//Login Icon
		array(
            'id' => 'show_login_icon_v5',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Login Icon', 'homy'),
            'default' => false,
            'required' => array( 'header_style_settings', '=', 'header_v5' ),
        ),
		
		array(
			'id'      => 'link_v5',
			'type'    => 'text',
			'title'   => __( 'Link', 'homy' ),
			'required' => array( 'show_login_icon_v5', '=', true ),
		),
		array(
			'id'      => 'link_title_v5',
			'type'    => 'text',
			'title'   => __( 'Title', 'homy' ),
			'required' => array( 'show_login_icon_v5', '=', true ),
		),
		//Button Info
		array(
            'id' => 'show_button_v5',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Listing Button', 'homy'),
            'default' => false,
            'required' => array( 'header_style_settings', '=', 'header_v5' ),
        ),
		array(
			'id'      => 'btn_title_v5',
			'type'    => 'text',
			'title'   => __( 'Button Title', 'homy' ),
			'required' => array( 'show_button_v5', '=', true ),
		),
		array(
			'id'      => 'btn_link_v5',
			'type'    => 'text',
			'title'   => __( 'Button Link', 'homy' ),
			'required' => array( 'show_button_v5', '=', true ),
		),
				
		//Sidebar Icon
		array(
            'id' => 'show_sidebar_icon_v5',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Sidebar Icon', 'homy'),
            'default' => false,
            'required' => array( 'header_style_settings', '=', 'header_v5' ),
        ),
		
		/***********************************************************************
								Header Version 6 Start
		************************************************************************/
		array(
			'id'       => 'header_v6_settings_section_start',
			'type'     => 'section',
			'indent'      => true,
			'title'    => esc_html__( 'Header Style Six Settings', 'homy' ),
			'required' => array( 'header_style_settings', '=', 'header_v6' ),
		),		
		//Logo Image
		array(
            'id' => 'show_logo_v6',
            'type' => 'switch',
            'title' => esc_html__('Enable Logo', 'homy'),
            'default' => false,
			'required' => array( 'header_style_settings', '=', 'header_v6' ),
        ),
		array(
			'id'       => 'logo_v6',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__( 'Logo Image', 'homy' ),
			'subtitle' => esc_html__( 'Insert site logo image', 'homy' ),
			'required' => array( 'show_logo_v6', '=', true ),
		),
		array(
			'id'       => 'logo_dimension_v6',
			'type'     => 'dimensions',
			'title'    => esc_html__( 'Logo Dimentions', 'homy' ),
			'subtitle' => esc_html__( 'Select Logo Dimentions', 'homy' ),
			'units'    => array( 'em', 'px', '%' ),
			'default'  => array( 'Width' => '', 'Height' => '' ),
			'required' => array( 'show_logo_v6', '=', true ),
		),
		
		//Button Info
		array(
            'id' => 'show_button_v6',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Listing Button', 'homy'),
            'default' => false,
            'required' => array( 'header_style_settings', '=', 'header_v6' ),
        ),
		array(
			'id'      => 'btn_title_v6',
			'type'    => 'text',
			'title'   => __( 'Button Title', 'homy' ),
			'required' => array( 'show_button_v6', '=', true ),
		),
		array(
			'id'      => 'btn_link_v6',
			'type'    => 'text',
			'title'   => __( 'Button Link', 'homy' ),
			'required' => array( 'show_button_v6', '=', true ),
		),
		
		//Login Icon
		array(
            'id' => 'show_login_icon_v6',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Login Icon', 'homy'),
            'default' => false,
            'required' => array( 'header_style_settings', '=', 'header_v6' ),
        ),
		
		array(
			'id'      => 'link_v6',
			'type'    => 'text',
			'title'   => __( 'Link', 'homy' ),
			'required' => array( 'show_login_icon_v6', '=', true ),
		),
		array(
			'id'      => 'link_title_v6',
			'type'    => 'text',
			'title'   => __( 'Title', 'homy' ),
			'required' => array( 'show_login_icon_v6', '=', true ),
		),
		//Search Form Icon
		array(
            'id' => 'show_seach_form_v6',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Search Form Icon', 'homy'),
            'default' => false,
            'required' => array( 'header_style_settings', '=', 'header_v6' ),
        ),
		
		/***********************************************************************
								Header Version 7 Start
		************************************************************************/
		array(
			'id'       => 'header_v7_settings_section_start',
			'type'     => 'section',
			'indent'      => true,
			'title'    => esc_html__( 'Header Style Seven Settings', 'homy' ),
			'required' => array( 'header_style_settings', '=', 'header_v7' ),
		),		
		//Logo Image
		array(
            'id' => 'show_logo_v7',
            'type' => 'switch',
            'title' => esc_html__('Enable Logo', 'homy'),
            'default' => false,
			'required' => array( 'header_style_settings', '=', 'header_v7' ),
        ),
		array(
			'id'       => 'logo_v7',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__( 'Logo Image', 'homy' ),
			'subtitle' => esc_html__( 'Insert site logo image', 'homy' ),
			'required' => array( 'show_logo_v7', '=', true ),
		),
		array(
			'id'       => 'logo_dimension_v7',
			'type'     => 'dimensions',
			'title'    => esc_html__( 'Logo Dimentions', 'homy' ),
			'subtitle' => esc_html__( 'Select Logo Dimentions', 'homy' ),
			'units'    => array( 'em', 'px', '%' ),
			'default'  => array( 'Width' => '', 'Height' => '' ),
			'required' => array( 'show_logo_v7', '=', true ),
		),
		//Login Icon
		array(
            'id' => 'show_login_icon_v7',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Login Icon', 'homy'),
            'default' => false,
            'required' => array( 'header_style_settings', '=', 'header_v7' ),
        ),
		array(
			'id'      => 'link_v7',
			'type'    => 'text',
			'title'   => __( 'Link', 'homy' ),
			'required' => array( 'show_login_icon_v7', '=', true ),
		),
		array(
			'id'      => 'link_title_v7',
			'type'    => 'text',
			'title'   => __( 'Title', 'homy' ),
			'required' => array( 'show_login_icon_v7', '=', true ),
		),
		//Button Info
		array(
            'id' => 'show_button_v7',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Listing Button', 'homy'),
            'default' => false,
            'required' => array( 'header_style_settings', '=', 'header_v7' ),
        ),
		array(
			'id'      => 'btn_title_v7',
			'type'    => 'text',
			'title'   => __( 'Button Title', 'homy' ),
			'required' => array( 'show_button_v7', '=', true ),
		),
		array(
			'id'      => 'btn_link_v7',
			'type'    => 'text',
			'title'   => __( 'Button Link', 'homy' ),
			'required' => array( 'show_button_v7', '=', true ),
		),
			
		array(
			'id'       => 'header_style_section_end',
			'type'     => 'section',
			'indent'      => false,
			'required' => [ 'header_source_type', '=', 'd' ],
		),
	),
);
