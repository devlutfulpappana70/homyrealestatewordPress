<?php

require_once get_template_directory() . '/includes/loader.php';

add_action( 'after_setup_theme', 'homy_setup_theme' );
add_action( 'after_setup_theme', 'homy_load_default_hooks' );


function homy_setup_theme() {

	load_theme_textdomain( 'homy', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.

	/*
	 * Let WordPress manage the document title.
	 * By adding theme support, we declare that this theme does not use a
	 * hard-coded <title> tag in the document head, and expect WordPress to
	 * provide it for us.
	 */
	add_theme_support( 'title-tag' );
	add_theme_support( 'custom-header' );
	add_theme_support( 'custom-background' );
	add_theme_support( 'responsive-embeds' );

	/*
	 * Enable support for Post Thumbnails on posts and pages.
	 *
	 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
	 */
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
    
	// Set the default content width.
	$GLOBALS['content_width'] = 525;
	
	/*---------- Register image sizes ----------*/
	
	//Register image sizes
	add_image_size( 'homy_27x25', 27, 25, true ); //homy_27x25 Service Grid
	add_image_size( 'homy_60x60', 60, 60, true ); //homy_60x60 Testimonial Carousel
	add_image_size( 'homy_140x150', 140, 150, true ); //homy_140x150 Testimonial Carousel
	add_image_size( 'homy_330x400', 330, 400, true ); //homy_330x400 Team Carousel
	add_image_size( 'homy_440x410', 440, 410, true ); //homy_440x410 Project Tabs
	add_image_size( 'homy_685x631', 685, 631, true ); //homy_685x631 Project Tabs
	add_image_size( 'homy_685x492', 685, 492, true ); //homy_685x492 Project Tabs
	add_image_size( 'homy_687x695', 687, 695, true ); //homy_687x695 Project Tabs
	add_image_size( 'homy_80x80', 80, 80, true ); //homy_80x80 Single Project
	add_image_size( 'homy_411x295', 411, 295, true ); //homy_80x80 Single Project
	
	/*---------- Register image sizes ends ----------*/
	
	
	// This theme uses wp_nav_menu() in two locations.
	register_nav_menus( array(
		'main_menu' => esc_html__( 'Main Menu', 'homy' ),
		'footer_menu' => esc_html__( 'Footer Menu', 'homy' ),
	) );

	/*
	 * Switch default core markup for search form, comment form, and comments
	 * to output valid HTML5.
	 */
	add_theme_support( 'html5', array(
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
	) );

	// Add theme support for Custom Logo.
	add_theme_support( 'custom-logo', array(
		'width'      => 250,
		'height'     => 250,
		'flex-width' => true,
	) );

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/*
	 * This theme styles the visual editor to resemble the theme style,
	 * specifically font, colors, and column width.
 	 */
	add_editor_style();
	add_action( 'admin_init', 'homy_admin_init', 2000000 );
}

/**
 * [homy_admin_init]
 *
 * @param  array $data [description]
 *
 * @return [type]       [description]
 */


function homy_admin_init() {
	remove_action( 'admin_notices', array( 'ReduxFramework', '_admin_notices' ), 99 );
}

/*---------- Sidebar settings ----------*/

/**
 * [homy_widgets_init]
 *
 * @param  array $data [description]
 *
 * @return [type]       [description]
 */
function homy_widgets_init() {

	global $wp_registered_sidebars;

	$theme_options = get_theme_mod( 'homy' . '_options-mods' );

	register_sidebar( array(
		'name'          => esc_html__( 'Default Sidebar', 'homy' ),
		'id'            => 'default-sidebar',
		'description'   => esc_html__( 'Widgets in this area will be shown on the right-hand side.', 'homy' ),
		'before_widget' => '<div id="%1$s" class="widget bg-white bg-wrapper mb-30 %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h5 class="mb-20">',
		'after_title'   => '</h5>',
	) );
	register_sidebar(array(
		'name' => esc_html__('Footer Widget', 'homy'),
		'id' => 'footer-sidebar',
		'description' => esc_html__('Widgets in this area will be shown in Footer Area.', 'homy'),
		'before_widget'=>'<div class="col-lg4"><div id="%1$s" class="footer-widget %2$s">',
		'after_widget'=>'</div></div>',
		'before_title' => '<h5 class="footer-title text-white">',
		'after_title' => '</h5>'
	));
	if ( class_exists( '\Elementor\Plugin' )){
	register_sidebar(array(
		'name' => esc_html__('Footer Widget Two', 'homy'),
		'id' => 'footer-sidebar2',
		'description' => esc_html__('Widgets in this area will be shown in Footer Area.', 'homy'),
		'before_widget'=>'<div class="col-lg4"><div id="%1$s" class="footer-widget %2$s">',
		'after_widget'=>'</div></div>',
		'before_title' => '<h5 class="footer-title text-white">',
		'after_title' => '</h5>'
	));
	register_sidebar(array(
		'name' => esc_html__('Footer Widget Three', 'homy'),
		'id' => 'footer-sidebar3',
		'description' => esc_html__('Widgets in this area will be shown in Footer Area.', 'homy'),
		'before_widget'=>'<div class="col-lg-3"><div id="%1$s" class="footer-widget %2$s">',
		'after_widget'=>'</div></div>',
		'before_title' => '<h5 class="footer-title">',
		'after_title' => '</h5>'
	));
	register_sidebar(array(
		'name' => esc_html__('Footer Widget Four', 'homy'),
		'id' => 'footer-sidebar4',
		'description' => esc_html__('Widgets in this area will be shown in Footer Area.', 'homy'),
		'before_widget'=>'<div class="col-lg-3"><div id="%1$s" class="footer-widget %2$s">',
		'after_widget'=>'</div></div>',
		'before_title' => '<h5 class="footer-title">',
		'after_title' => '</h5>'
	));
	register_sidebar(array(
		'name' => esc_html__('Footer Widget Five', 'homy'),
		'id' => 'footer-sidebar5',
		'description' => esc_html__('Widgets in this area will be shown in Footer Area.', 'homy'),
		'before_widget'=>'<div class="col-lg4"><div id="%1$s" class="footer-widget %2$s">',
		'after_widget'=>'</div></div>',
		'before_title' => '<h5 class="footer-title">',
		'after_title' => '</h5>'
	));
	register_sidebar(array(
		'name' => esc_html__('Footer Widget Six', 'homy'),
		'id' => 'footer-sidebar6',
		'description' => esc_html__('Widgets in this area will be shown in Footer Area.', 'homy'),
		'before_widget'=>'<div class="col-lg4"><div id="%1$s" class="footer-widget %2$s">',
		'after_widget'=>'</div></div>',
		'before_title' => '<h5 class="footer-title text-white">',
		'after_title' => '</h5>'
	));
	register_sidebar(array(
		'name' => esc_html__('Service Widget', 'homy'),
		'id' => 'service-sidebar',
		'description' => esc_html__('Widgets in this area will be shown in Services Area.', 'homy'),
		'before_widget'=>'<div id="%1$s" class="service-widget mb-45 %2$s">',
		'after_widget'=>'</div>',
		'before_title' => '<h4 class="text-white">',
		'after_title' => '</h4>'
	));
	}
	register_sidebar(array(
	  'name' => esc_html__( 'Blog Listing', 'homy' ),
	  'id' => 'blog-sidebar',
	  'description' => esc_html__( 'Widgets in this area will be shown on the right-hand side.', 'homy' ),
	  'description'   => esc_html__( 'Widgets in this area will be shown on the right-hand side.', 'homy' ),
	  'before_widget' => '<div id="%1$s" class="widget bg-white bg-wrapper mb-30 %2$s">',
	  'after_widget'  => '</div>',
	  'before_title'  => '<h5 class="mb-20">',
	  'after_title'   => '</h5>',
	));
	if ( ! is_object( homy_WSH() ) ) {
		return;
	}

	$sidebars = homy_set( $theme_options, 'custom_sidebar_name' );

	foreach ( array_filter( (array) $sidebars ) as $sidebar ) {

		if ( homy_set( $sidebar, 'topcopy' ) ) {
			continue;
		}

		$name = $sidebar;
		if ( ! $name ) {
			continue;
		}
		$slug = str_replace( ' ', '_', $name );

		register_sidebar( array(
			'name'          => $name,
			'id'            => sanitize_title( $slug ),
			'before_widget' => '<div id="%1$s" class="%2$s widget sidebar-widget">',
			'after_widget'  => '</div>',
			'before_title'  => '<div class="sidebar-title"><h3>',
			'after_title'   => '</h3><div class="separator"></div></div>',
		) );
	}

	update_option( 'wp_registered_sidebars', $wp_registered_sidebars );
}

add_action( 'widgets_init', 'homy_widgets_init' );

/*---------- Sidebar settings ends ----------*/

/*---------- Gutenberg settings ----------*/

function homy_gutenberg_editor_palette_styles() {
    add_theme_support( 'editor-color-palette', array(
        array(
            'name' => esc_html__( 'strong yellow', 'homy' ),
            'slug' => 'strong-yellow',
            'color' => '#f7bd00',
        ),
        array(
            'name' => esc_html__( 'strong white', 'homy' ),
            'slug' => 'strong-white',
            'color' => '#fff',
        ),
		array(
            'name' => esc_html__( 'light black', 'homy' ),
            'slug' => 'light-black',
            'color' => '#242424',
        ),
        array(
            'name' => esc_html__( 'very light gray', 'homy' ),
            'slug' => 'very-light-gray',
            'color' => '#797979',
        ),
        array(
            'name' => esc_html__( 'very dark black', 'homy' ),
            'slug' => 'very-dark-black',
            'color' => '#000000',
        ),
    ) );
	
	add_theme_support( 'editor-font-sizes', array(
		array(
			'name' => esc_html__( 'Small', 'homy' ),
			'size' => 10,
			'slug' => 'small'
		),
		array(
			'name' => esc_html__( 'Normal', 'homy' ),
			'size' => 15,
			'slug' => 'normal'
		),
		array(
			'name' => esc_html__( 'Large', 'homy' ),
			'size' => 24,
			'slug' => 'large'
		),
		array(
			'name' => esc_html__( 'Huge', 'homy' ),
			'size' => 36,
			'slug' => 'huge'
		)
	) );
	
}
add_action( 'after_setup_theme', 'homy_gutenberg_editor_palette_styles' );

/*---------- Gutenberg settings ends ----------*/

/*---------- Enqueue Styles and Scripts ----------*/

function homy_enqueue_scripts() {
	//styles
    wp_enqueue_style( 'homy-bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.css');
	wp_enqueue_style( 'homy-gordita', get_template_directory_uri() . '/assets/fonts/gordita/stylesheet.css');
	wp_enqueue_style( 'bootstrap-icons', get_template_directory_uri() . '/assets/fonts/bootstrap-icons/font/bootstrap-icons.css');
	wp_enqueue_style( 'homy-font-awesome', get_template_directory_uri() . '/assets/fonts/font-awesome/css/all.css' );
	wp_enqueue_style( 'homy-main', get_stylesheet_uri() );
	wp_enqueue_style( 'homy-main-style', get_template_directory_uri() . '/assets/css/style.min.css');
	wp_enqueue_style( 'homy-custom', get_template_directory_uri() . '/assets/css/custom.css');
	wp_enqueue_style( 'homy-tut', get_template_directory_uri() . '/assets/css/tut.css');
	wp_enqueue_style( 'homy-gutenberg', get_template_directory_uri() . '/assets/css/gutenberg.css');
	wp_enqueue_style( 'homy-responsive', get_template_directory_uri() . '/assets/css/responsive.css');
	
	//scripts
	wp_enqueue_script( 'jquery-ui-core');
	wp_enqueue_script( 'bootstrap-bundle', get_template_directory_uri().'/assets/vendor/bootstrap/js/bootstrap.bundle.min.js', array( 'jquery' ), '2.1.2', true );
	wp_enqueue_script( 'wow', get_template_directory_uri().'/assets/vendor/wow/wow.min.js', array( 'jquery' ), '2.1.2', true );
	wp_enqueue_script( 'slick', get_template_directory_uri().'/assets/vendor/slick/slick.min.js', array( 'jquery' ), '2.1.2', true );
	wp_enqueue_script( 'fancybox', get_template_directory_uri().'/assets/vendor/fancybox/fancybox.umd.js', array( 'jquery' ), '2.1.2', true );
	wp_enqueue_script( 'jquery-lazy', get_template_directory_uri().'/assets/vendor/jquery.lazy.min.js', array( 'jquery' ), '2.1.2', true );
	wp_enqueue_script( 'jquery-counterup', get_template_directory_uri().'/assets/vendor/jquery.counterup.min.js', array( 'jquery' ), '2.1.2', true );
	wp_enqueue_script( 'jquery-waypoints', get_template_directory_uri().'/assets/vendor/jquery.waypoints.min.js', array( 'jquery' ), '2.1.2', true );
	wp_enqueue_script( 'jquery-nice-select', get_template_directory_uri().'/assets/vendor/nice-select/jquery.nice-select.min.js', array( 'jquery' ), '2.1.2', true );
	wp_enqueue_script( 'isotope-pkgd', get_template_directory_uri().'/assets/vendor/isotope.pkgd.min.js', array( 'jquery' ), '2.1.2', true );
	//Script.js
	wp_enqueue_script( 'homy-main-script', get_template_directory_uri().'/assets/js/theme.js', array(), false, true );
	if( is_singular() ) wp_enqueue_script('comment-reply');
}
add_action( 'wp_enqueue_scripts', 'homy_enqueue_scripts' );



/*---------- Enqueue styles and scripts ends ----------*/

/*---------- Google fonts ----------*/

function homy_fonts_url() {
	
	$fonts_url = '';
	
		
		$font_families['EB+Garamond']      = 'EB Garamond:400,500,600,700';

		$font_families = apply_filters( 'HOUSELAND/includes/classes/header_enqueue/font_families', $font_families );

		$query_args = array(
			'family' => urlencode( implode( '|', $font_families ) ),
			'subset' => urlencode( 'latin,latin-ext' ),
		);

		$protocol  = is_ssl() ? 'https' : 'http';
		$fonts_url = add_query_arg( $query_args, $protocol . '://fonts.googleapis.com/css' );

		return esc_url_raw($fonts_url);

}

function homy_theme_styles() {
    wp_enqueue_style( 'homy-theme-fonts', homy_fonts_url(), array(), null );
}

add_action( 'wp_enqueue_scripts', 'homy_theme_styles' );
add_action( 'admin_enqueue_scripts', 'homy_theme_styles' );

/*---------- Google fonts ends ----------*/

/*---------- More functions ----------*/

// 1) homy_set function

/**
 * [homy_set description]
 *
 * @param  array $data [description]
 *
 * @return [type]       [description]
 */
if ( ! function_exists( 'homy_set' ) ) {
	function homy_set( $var, $key, $def = '' ) {

		if ( is_object( $var ) && isset( $var->$key ) ) {
			return $var->$key;
		} elseif ( is_array( $var ) && isset( $var[ $key ] ) ) {
			return $var[ $key ];
		} elseif ( $def ) {
			return $def;
		} else {
			return false;
		}
	}
}

// 2) homy_add_editor_styles function

function homy_add_editor_styles() {
    add_editor_style( 'editor-style.css' );
}
add_action( 'admin_init', 'homy_add_editor_styles' );

// 3) Add specific CSS class by filter body class.

$options = homy_WSH()->option(); 
if( homy_set($options, 'boxed_wrapper') ){

add_filter( 'body_class', function( $classes ) {
    $classes[] = 'boxed_wrapper';
    return $classes;
} );
}

function homy_register_block_patterns() {
    register_block_pattern(
        'homy/custom-pattern-1',
        array(
            'title'       => __('Custom Pattern 1', 'homy'),
            'description' => __('Description of Custom Pattern 1.', 'homy'),
            'content'     => '<!-- Your block pattern content here -->',
            'categories'  => array('text'),
            'keywords'    => array('pattern', 'layout', 'custom'),
        )
    );

    // Add more block patterns as needed
}
add_action('init', 'homy_register_block_patterns');
function homy_register_block_styles() {
    // Register custom block styles for specific blocks
    register_block_style(
        'core/paragraph',
        array(
            'name'         => 'homy-custom-style-1',
            'label'        => __('Custom Style 1', 'homy'),
            'style_handle' => 'homy-custom-style-1-css', // Enqueue your custom style CSS
        )
    );

    // Add more custom block styles as needed
}
add_action('init', 'homy_register_block_styles');