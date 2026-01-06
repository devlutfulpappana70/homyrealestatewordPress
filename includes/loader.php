<?php



define( 'HOMY_ROOT', get_template_directory() . '/' );



require_once get_template_directory() . '/includes/functions/functions.php';

include_once get_template_directory() . '/includes/classes/base.php';

include_once get_template_directory() . '/includes/classes/dotnotation.php';

include_once get_template_directory() . '/includes/classes/header-enqueue.php';

include_once get_template_directory() . '/includes/classes/options.php';

include_once get_template_directory() . '/includes/classes/ajax.php';

include_once get_template_directory() . '/includes/classes/common.php';

include_once get_template_directory() . '/includes/classes/bootstrap_walker.php';

include_once get_template_directory() . '/includes/library/class-tgm-plugin-activation.php';

require_once get_template_directory() . '/includes/library/hook.php';



// Merlin demo import.

require_once get_template_directory() . '/demo-import/class-merlin.php';

require_once get_template_directory() . '/demo-import/merlin-config.php';

require_once get_template_directory() . '/demo-import/merlin-filters.php';



add_action( 'after_setup_theme', 'homy_wp_load', 5 );



function homy_wp_load() {



	defined( 'HOMY_URL' ) or define( 'HOMY_URL', get_template_directory_uri() . '/' );

	define(  'HOMY_KEY','!@#homy');

	define(  'HOMY_URI', get_template_directory_uri() . '/');



	if ( ! defined( 'HOMY_NONCE' ) ) {

		define( 'HOMY_NONCE', 'homy_wp_theme' );

	}



	( new \HOMY\Includes\Classes\Base )->loadDefaults();

	( new \HOMY\Includes\Classes\Ajax )->actions();



}

add_action( 'init', 'homy_bunch_theme_init');

function homy_bunch_theme_init()

{

	$bunch_exlude_hooks = include_once get_template_directory(). '/includes/resource/remove_action.php';

	foreach( $bunch_exlude_hooks as $k => $v )

	{

		foreach( $v as $value )

		remove_action( $k, $value[0], $value[1] );

	}



}

