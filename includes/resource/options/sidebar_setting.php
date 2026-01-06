<?php

return array(

    'title'         => esc_html__( 'Sidebar Settings', 'homy' ),
    'id'            => 'sidebar_setting',
    'desc'          => '',
    'icon'          => 'el el-font',
    'fields'        => array(
		
		
		//Logo Image
		array(
            'id' => 'show_sidebar_logo_v1',
            'type' => 'switch',
            'title' => esc_html__('Enable Logo', 'homy'),
            'default' => false,
        ),
		array(
			'id'       => 'sidebar_logo_v1',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__( 'Logo Image', 'homy' ),
			'subtitle' => esc_html__( 'Insert site logo image', 'homy' ),
			'required' => array( 'show_sidebar_logo_v1', '=', true ),
		),
		array(
			'id'       => 'sidebar_logo_dimension_v1',
			'type'     => 'dimensions',
			'title'    => esc_html__( 'Logo Dimentions', 'homy' ),
			'subtitle' => esc_html__( 'Select Logo Dimentions', 'homy' ),
			'units'    => array( 'em', 'px', '%' ),
			'default'  => array( 'Width' => '', 'Height' => '' ),
			'required' => array( 'show_sidebar_logo_v1', '=', true ),
		),
		array(
			'id'      => 'sidebar_title_v1',
			'type'    => 'text',
			'title'   => __( 'Company Title', 'homy' ),
		),
		
		array(
            'id' => 'query_number',
            'type' => 'text',
            'title' => esc_html__('Number of post', 'homy'),
            'default' => esc_html__( '4', 'homy' ),
        ),
		
		array(
			'id'       => 'query_orderby',
			'type'     => 'select',
			'title'    => esc_html__( 'Order By', 'homy' ),
			'default' => 'date',
			'options' => array(
				'date'       => esc_html__( 'Date', 'homy' ),
				'title'      => esc_html__( 'Title', 'homy' ),
				'menu_order' => esc_html__( 'Menu Order', 'homy' ),
				'rand'       => esc_html__( 'Random', 'homy' ),
			),
		),
		
		array(
			'id'       => 'query_order',
			'type'     => 'select',
			'title'    => esc_html__( 'Order', 'homy' ),
			'default' => 'ASC',
			'options' => array(
				'DESC' => esc_html__( 'DESC', 'homy' ),
				'ASC'  => esc_html__( 'ASC', 'homy' ),
			),
		),
		
		array(
            'id' => 'show_company_info',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Company Info', 'homy'),
            'default' => false,
        ),
		array(
			'id'      => 'sidebar_address_title_v1',
			'type'    => 'text',
			'title'   => __( 'Address Title', 'homy' ),
			'required' => array( 'show_company_info', '=', true ),
		),
		array(
			'id'      => 'sidebar_address_v1',
			'type'    => 'textarea',
			'title'   => __( 'Address', 'homy' ),
			'required' => array( 'show_company_info', '=', true ),
		),
		array(
			'id'      => 'sidebar_phone_title_v1',
			'type'    => 'text',
			'title'   => __( 'Phone Title', 'homy' ),
			'required' => array( 'show_company_info', '=', true ),
		),
		array(
			'id'      => 'sidebar_phone_no_v1',
			'type'    => 'text',
			'title'   => __( 'Phone Number', 'homy' ),
			'required' => array( 'show_company_info', '=', true ),
		),
		array(
            'id' => 'show_sidebar_social_icon_v1',
            'type' => 'switch',
            'title' => esc_html__('Enable/Disable Social Icons', 'homy'),
            'default' => false,
        ),
    ),
);

