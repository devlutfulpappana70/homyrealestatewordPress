<?php
$styles = [];
foreach(range(1, 28) as $val) {
    $styles[$val] = sprintf(esc_html__('Style %s', 'homy'), $val);
}
return  array(
    'title'      => esc_html__( 'General Setting', 'homy' ),
    'id'         => 'general_setting',
    'desc'       => '',
    'icon'       => 'el el-wrench',
    'fields'     => array(
        array(
            'id' => 'theme_preloader',
            'type' => 'switch',
            'title' => esc_html__('Enable Preloader', 'homy'),
            'default' => false,
        ),
		 array(
			'id'       => 'preloader_img',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__( 'Preloader Image', 'homy' ),
			'subtitle' => esc_html__( 'Insert preloader image', 'homy' ),
			'required' => array( 'theme_preloader', '=', true ),
		),
		 array(
            'id' => 'show_scroll_top_btn',
            'type' => 'switch',
            'title' => esc_html__('Enable Scroll Top', 'homy'),
            'default' => false,
        ),
    ),
);
