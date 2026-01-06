<?php

return array(
	'title'      => esc_html__( 'Footer Setting', 'homy' ),
	'id'         => 'footer_setting',
	'desc'       => '',
	'subsection' => false,
	'fields'     => array(
		array(
			'id'      => 'footer_source_type',
			'type'    => 'button_set',
			'title'   => esc_html__( 'Footer Source Type', 'homy' ),
			'options' => array(
				'd' => esc_html__( 'Default', 'homy' ),
				'e' => esc_html__( 'Elementor', 'homy' ),
			),
			'default' => 'd',
		),
		array(
			'id'       => 'footer_elementor_template',
			'type'     => 'select',
			'title'    => __( 'Template', 'homy' ),
			'data'     => 'posts',
			'args'     => [
				'post_type' => [ 'elementor_library' ],
				'posts_per_page'	=> -1
			],
			'required' => [ 'footer_source_type', '=', 'e' ],
		),
		array(
			'id'       => 'footer_style_section_start',
			'type'     => 'section',
			'indent'      => true,
			'title'    => esc_html__( 'Footer Settings', 'homy' ),
			'required' => array( 'footer_source_type', '=', 'd' ),
		),
		array(
		    'id'       => 'footer_style_settings',
		    'type'     => 'image_select',
		    'title'    => esc_html__( 'Choose Footer Styles', 'homy' ),
		    'subtitle' => esc_html__( 'Choose Footer Styles', 'homy' ),
		    'options'  => array(

			    'footer_v1'  => array(
				    'alt' => esc_html__( 'Footer Style 1', 'homy' ),
				    'img' => get_template_directory_uri() . '/assets/images/redux/footer/footer_v1.png',
			    ),
			    'footer_v2'  => array(
				    'alt' => esc_html__( 'Footer Style 2', 'homy' ),
				    'img' => get_template_directory_uri() . '/assets/images/redux/footer/footer_v2.png',
			    ),
				'footer_v3'  => array(
				    'alt' => esc_html__( 'Footer Style 3', 'homy' ),
				    'img' => get_template_directory_uri() . '/assets/images/redux/footer/footer_v3.png',
			    ),
				'footer_v4'  => array(
				    'alt' => esc_html__( 'Footer Style 4', 'homy' ),
				    'img' => get_template_directory_uri() . '/assets/images/redux/footer/footer_v4.png',
			    ),
				'footer_v5'  => array(
				    'alt' => esc_html__( 'Footer Style 5', 'homy' ),
				    'img' => get_template_directory_uri() . '/assets/images/redux/footer/footer_v5.png',
			    ),
				'footer_v6'  => array(
				    'alt' => esc_html__( 'Footer Style 6', 'homy' ),
				    'img' => get_template_directory_uri() . '/assets/images/redux/footer/footer_v6.png',
			    ),
				'footer_v7'  => array(
				    'alt' => esc_html__( 'Footer Style 7', 'homy' ),
				    'img' => get_template_directory_uri() . '/assets/images/redux/footer/footer_v7.png',
			    ),
			),
			'required' => array( 'footer_source_type', '=', 'd' ),
			'default' => 'footer_v1',
	    ),
		
		
		/***********************************************************************
								Footer Version 1 Start
		************************************************************************/
		array(
			'id'       => 'footer_v1_settings_section_start',
			'type'     => 'section',
			'indent'      => true,
			'title'    => esc_html__( 'Footer Style One Settings', 'homy' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v1' ),
		),
		/***********************************************************************
								Footer Version 2 Start
		************************************************************************/
		array(
			'id'       => 'footer_v2_settings_section_start',
			'type'     => 'section',
			'indent'      => true,
			'title'    => esc_html__( 'Footer Style Two Settings', 'homy' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v2' ),
		),
		array(
			'id'       => 'footer_logo_image2',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__( 'Footer Image', 'homy' ),
			'subtitle' => esc_html__( 'Insert footer logo image', 'homy' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v2' ),
		),
		/***********************************************************************
								Footer Version 3 Start
		************************************************************************/
		array(
			'id'       => 'footer_v3_settings_section_start',
			'type'     => 'section',
			'indent'      => true,
			'title'    => esc_html__( 'Footer Style Three Settings', 'homy' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v3' ),
		),
        //Newsletter Info
		array(
            'id' => 'show_newsletter_info_v3',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Newsletter Info', 'homy'),
            'default' => false,
			'required' => array( 'footer_style_settings', '=', 'footer_v3' ),
        ),
        array(
			'id'      => 'mailchimp_title_v3',
			'type'    => 'text',
			'title'   => __( 'Mailchimp Title', 'homy' ),
			'required' => array( 'show_newsletter_info_v3', '=', true ),
		),
         array(
			'id'      => 'mailchimp_text_v3',
			'type'    => 'textarea',
			'title'   => __( 'Mailchimp Text', 'homy' ),
			'required' => array( 'show_newsletter_info_v3', '=', true ),
		),
		array(
			'id'      => 'mailchimp_form_url_v3',
			'type'    => 'text',
			'title'   => __( 'Mailchimp Form Url', 'homy' ),
			'required' => array( 'show_newsletter_info_v3', '=', true ),
		),
        //Company Info
		array(
            'id' => 'show_company_info_v3',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Company Info', 'homy'),
            'default' => false,
			'required' => array( 'footer_style_settings', '=', 'footer_v3' ),
        ),
		array(
			'id'       => 'footer_logo_img3',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__( 'Footer logo Image', 'homy' ),
			'subtitle' => esc_html__( 'Insert footer logo image', 'homy' ),
			'required' => array( 'show_company_info_v3', '=', true ),
		),
        array(
			'id'      => 'address_v3',
			'type'    => 'textarea',
			'title'   => __( 'Address', 'homy' ),
			'required' => array( 'show_company_info_v3', '=', true ),
		),
        array(
			'id'      => 'email_v3',
			'type'    => 'text',
			'title'   => __( 'Email Address', 'homy' ),
			'required' => array( 'show_company_info_v3', '=', true ),
		),
        array(
			'id'      => 'phone_no_v3',
			'type'    => 'text',
			'title'   => __( 'Phone Number', 'homy' ),
			'required' => array( 'show_company_info_v3', '=', true ),
		),
        array(
            'id' => 'show_social_icon_v3',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Social Icon', 'homy'),
            'default' => false,
            'required' => array( 'show_company_info_v3', '=', true ),
        ),
        //Footer Menu
		array(
            'id' => 'show_footer_menu_v3',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Footer Menu', 'homy'),
            'default' => false,
			'required' => array( 'footer_style_settings', '=', 'footer_v3' ),
        ),
        //Coypright
		array(
			'id'      => 'copyright_text_v3',
			'type'    => 'textarea',
			'title'   => __( 'Copyright Text', 'homy' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v3' ),
		),
        /***********************************************************************
								Footer Version 4 Start
		************************************************************************/
		array(
			'id'       => 'footer_v4_settings_section_start',
			'type'     => 'section',
			'indent'      => true,
			'title'    => esc_html__( 'Footer Style Four Settings', 'homy' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v4' ),
		),
		 //Footer Menu
		array(
            'id' => 'show_footer_menu_v4',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Footer Menu', 'homy'),
            'default' => false,
			'required' => array( 'footer_style_settings', '=', 'footer_v4' ),
        ),
        //Coypright
		array(
			'id'      => 'copyright_text_v4',
			'type'    => 'textarea',
			'title'   => __( 'Copyright Text', 'homy' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v4' ),
		),
		 /***********************************************************************
								Footer Version 5 Start
		************************************************************************/
		array(
			'id'       => 'footer_v5_settings_section_start',
			'type'     => 'section',
			'indent'      => true,
			'title'    => esc_html__( 'Footer Style Five Settings', 'homy' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v5' ),
		),
		 //Newsletter Info
		array(
            'id' => 'show_newsletter_info_v5',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Newsletter Info', 'homy'),
            'default' => false,
			'required' => array( 'footer_style_settings', '=', 'footer_v5' ),
        ),
        array(
			'id'       => 'newsletter_bg_img',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__( 'Newsletter Bg Image', 'homy' ),
			'subtitle' => esc_html__( 'Insert nesletter bg image', 'homy' ),
			'required' => array( 'show_newsletter_info_v5', '=', true ),
		),
        array(
			'id'      => 'mailchimp_title_v5',
			'type'    => 'text',
			'title'   => __( 'Mailchimp Title', 'homy' ),
			'required' => array( 'show_newsletter_info_v5', '=', true ),
		),
		array(
			'id'      => 'mailchimp_form_url_v5',
			'type'    => 'text',
			'title'   => __( 'Mailchimp Form Url', 'homy' ),
			'required' => array( 'show_newsletter_info_v5', '=', true ),
		),
        array(
			'id'       => 'footer_bg_img4',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__( 'Footer Bg Image', 'homy' ),
			'subtitle' => esc_html__( 'Insert footer bg image', 'homy' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v5' ),
		),
        //Coypright
		array(
			'id'      => 'copyright_text_v5',
			'type'    => 'textarea',
			'title'   => __( 'Copyright Text', 'homy' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v5' ),
		),
		/***********************************************************************
								Footer Version 6 Start
		************************************************************************/
		array(
			'id'       => 'footer_v6_settings_section_start',
			'type'     => 'section',
			'indent'      => true,
			'title'    => esc_html__( 'Footer Style Six Settings', 'homy' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v6' ),
		),
		 //Newsletter Info
		array(
            'id' => 'show_newsletter_info_v6',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Newsletter Info', 'homy'),
            'default' => false,
			'required' => array( 'footer_style_settings', '=', 'footer_v6' ),
        ),
        array(
			'id'      => 'mailchimp_title_v6',
			'type'    => 'text',
			'title'   => __( 'Mailchimp Title', 'homy' ),
			'required' => array( 'show_newsletter_info_v6', '=', true ),
		),
         array(
			'id'      => 'mailchimp_text_v6',
			'type'    => 'textarea',
			'title'   => __( 'Mailchimp Text', 'homy' ),
			'required' => array( 'show_newsletter_info_v6', '=', true ),
		),
		array(
			'id'      => 'mailchimp_form_url_v6',
			'type'    => 'text',
			'title'   => __( 'Mailchimp Form Url', 'homy' ),
			'required' => array( 'show_newsletter_info_v6', '=', true ),
		),
        //Coypright
		array(
			'id'      => 'copyright_text_v6',
			'type'    => 'textarea',
			'title'   => __( 'Copyright Text', 'homy' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v6' ),
		),
		/***********************************************************************
								Footer Version 7 Start
		************************************************************************/
		array(
			'id'       => 'footer_v7_settings_section_start',
			'type'     => 'section',
			'indent'      => true,
			'title'    => esc_html__( 'Footer Style Seven Settings', 'homy' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v7' ),
		),
		array(
			'id'       => 'footer_bg_img7',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__( 'Footer Bg Image', 'homy' ),
			'subtitle' => esc_html__( 'Insert footer bg image', 'homy' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v7' ),
		),
        //Coypright
		array(
			'id'      => 'copyright_text_v7',
			'type'    => 'textarea',
			'title'   => __( 'Copyright Text', 'homy' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v7' ),
		),
		array(
			'id'       => 'footer_default_ed',
			'type'     => 'section',
			'indent'   => false,
			'required' => [ 'footer_source_type', '=', 'd' ],
		),
	),
);
