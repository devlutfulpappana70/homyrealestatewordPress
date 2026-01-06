<?php

/**

 * Theme config file.

 *

 * @package HOMY

 * @author  TemplatePath

 * @version 1.0

 * changed

 */



if ( ! defined( 'ABSPATH' ) ) {

	die( 'Restricted' );

}



$config = array();



$config['default']['homy_main_header'][] 	= array( 'homy_preloader', 98 );

$config['default']['homy_main_header'][] 	= array( 'homy_main_header_area', 99 );



$config['default']['homy_main_footer'][] 	= array( 'homy_preloader', 98 );

$config['default']['homy_main_footer'][] 	= array( 'homy_main_footer_area', 99 );



$config['default']['homy_sidebar'][] 	    = array( 'homy_sidebar', 99 );



$config['default']['homy_banner'][] 	    = array( 'homy_banner', 99 );





return $config;

