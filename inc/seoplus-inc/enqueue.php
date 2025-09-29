<?php
/**
 * Theme enqueue scripts
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Removes the parent themes stylesheet and scripts from inc/enqueue.php
 */
function understrap_remove_scripts() {
	wp_dequeue_style( 'understrap-styles' );
	wp_deregister_style( 'understrap-styles' );

	wp_dequeue_script( 'understrap-scripts' );
	wp_deregister_script( 'understrap-scripts' );
}
add_action( 'wp_enqueue_scripts', 'understrap_remove_scripts', 20 );


/**
 * Enqueue our stylesheet and javascript file
 */
function theme_enqueue_styles() {

	// Get the theme data.
	$the_theme = wp_get_theme();

	$suffix = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min';

	// Grab asset urls.
	$theme_styles  = "/css/child-theme{$suffix}.css";
	$theme_scripts = "/js/child-theme{$suffix}.js";

	// Components temp.
	// TO-DO: Test and remove after finish QA.
	wp_enqueue_style( 'example', get_stylesheet_directory_uri() . "/css/components/example{$suffix}.css", array(), $the_theme->get( 'Version' ) );
	wp_enqueue_style( 'blockquote', get_stylesheet_directory_uri() . "/css/components/blockquote{$suffix}.css", array(), $the_theme->get( 'Version' ) );
	wp_enqueue_style( 'card-icon', get_stylesheet_directory_uri() . "/css/components/card-icon{$suffix}.css", array(), $the_theme->get( 'Version' ) );

	// Google Maps.
	$google_maps_api_key = get_field( 'google_maps_api_key', 'options' );
	wp_enqueue_script( 'google-maps-external', 'https://maps.googleapis.com/maps/api/js?key=' . $google_maps_api_key . '&callback=Function.prototype', array(), $the_theme->get( 'Version' ) );

	// Libraries.
	wp_register_script( 'swiper-js', get_stylesheet_directory_uri() . '/libs/swiper/swiper-bundle.js', array(), $the_theme->get( 'Version' ), true );
	wp_register_style( 'swiper-js', get_stylesheet_directory_uri() . "/libs/swiper/swiper-bundle{$suffix}.css", array(), $the_theme->get( 'Version' ) );
	wp_register_style( 'custom-swiper-js', get_stylesheet_directory_uri() . "/css/components/swiper-js{$suffix}.css", array(), $the_theme->get( 'Version' ) );
	wp_register_script( 'marquee', get_stylesheet_directory_uri() . '/libs/jQuery.Marquee-1.6/jquery.marquee.min.js', array( 'jquery' ), $the_theme->get( 'Version' ), true );
	wp_register_script( 'fancybox', get_stylesheet_directory_uri() . '/libs/fancybox/fancybox.umd.js', array( 'jquery' ), $the_theme->get( 'Version' ), true );
	wp_enqueue_style( 'fancybox', get_stylesheet_directory_uri() . '/libs/fancybox/fancybox.css', array(), $the_theme->get( 'Version' ) );
	wp_enqueue_script( 'select2', get_stylesheet_directory_uri() . "/libs/select2/dist/js/select2{$suffix}.js", array( 'jquery' ), '4.0.13', true );
	wp_enqueue_style( 'select2', get_stylesheet_directory_uri() . "/libs/select2/dist/css/select2{$suffix}.css", array(), '4.0.13' );
	wp_enqueue_script( 'popup', get_stylesheet_directory_uri() . "/js/components/popup{$suffix}.js", array(), $the_theme->get( 'Version' ) );
	wp_enqueue_style( 'popup', get_stylesheet_directory_uri() . "/css/components/popup{$suffix}.css", array(), $the_theme->get( 'Version' ) );
	wp_enqueue_script( 'jump-to-section', get_stylesheet_directory_uri() . "/js/components/jump-to-section{$suffix}.js", array( 'jquery' ), $the_theme->get( 'Version' ) );

	wp_enqueue_script( 'main-nav', get_stylesheet_directory_uri() . "/js/components/main-nav{$suffix}.js", array( 'jquery' ), $the_theme->get( 'Version' ) );


	wp_enqueue_script( 'jquery' );
	wp_enqueue_script( 'underscore' );
	wp_enqueue_script( 'form-validation', get_stylesheet_directory_uri() . "/js/components/form-validation{$suffix}.js", array( 'jquery' ), $the_theme->get( 'Version' ), true );
	wp_enqueue_script( 'select2-theme', get_stylesheet_directory_uri() . "/js/components/select2{$suffix}.js", array( 'jquery' ), $the_theme->get( 'Version' ), true );
	wp_enqueue_script( 'child-understrap-scripts', get_stylesheet_directory_uri() . $theme_scripts, array( 'jquery', 'google-maps-external' ), $the_theme->get( 'Version' ), true );
	wp_enqueue_script( 'custom-scripts', get_stylesheet_directory_uri() . '/js/custom-scripts.js', array( 'jquery' ), $the_theme->get( 'Version' ), true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	wp_enqueue_style( 'child-understrap-styles', get_stylesheet_directory_uri() . $theme_styles, array(), $the_theme->get( 'Version' ) );

	// Register Top Banner Styles/Scripts.
	register_top_banner_enqueue();

	// Register Custom Header Styles/Scripts.
	register_header_enqueue();

	// Register Custom Footer Styles/Scripts.
	register_footer_enqueue();

	// Register Custom Footer Copyright Styles/Scripts.
	register_footer_copyright_custom_enqueue();

	// Register Components Styles/Scripts.
	register_components_enqueue( array(), array( 'jquery', 'underscore', 'marquee', 'fancybox' ) );

	// Register Datepicker.
	wp_enqueue_script( 'datepicker-theme', get_stylesheet_directory_uri() . "/js/components/datepicker{$suffix}.js", array( 'jquery', 'jquery-ui-datepicker' ), $the_theme->get( 'Version' ), true );

	wp_enqueue_style( 'datepicker_gform_theme', get_stylesheet_directory_uri() . "/libs/datepicker/gravity-theme/theme.min.css", array(), $the_theme->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'theme_enqueue_styles' );
