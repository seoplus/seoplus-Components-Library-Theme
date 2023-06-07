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
	wp_enqueue_style( 'example', get_stylesheet_directory_uri() . "/css/components/example{$suffix}.css", array(), $the_theme->get( 'Version' ) );
	wp_enqueue_style( 'blockquote', get_stylesheet_directory_uri() . "/css/components/blockquote{$suffix}.css", array(), $the_theme->get( 'Version' ) );
	wp_enqueue_style( 'card-icon', get_stylesheet_directory_uri() . "/css/components/card-icon{$suffix}.css", array(), $the_theme->get( 'Version' ) );


	wp_register_script( 'swiper-js', get_stylesheet_directory_uri() . '/libs/swiper/swiper-bundle.js', array(), $the_theme->get( 'Version' ), true );
	wp_register_style( 'swiper-js', get_stylesheet_directory_uri() . "/libs/swiper/swiper-bundle{$suffix}.css", array(), $the_theme->get( 'Version' ) );
	wp_register_style( 'custom-swiper-js', get_stylesheet_directory_uri() . "/css/components/swiper-js{$suffix}.css", array(), $the_theme->get( 'Version' ) );


	wp_enqueue_script( 'hero-slider', get_stylesheet_directory_uri() . "/js/components/hero-slider{$suffix}.js", array( 'jquery', 'swiper-js' ), $the_theme->get( 'Version' ), true );
	wp_enqueue_style( 'hero-slider', get_stylesheet_directory_uri() . "/css/components/hero-slider{$suffix}.css", array( 'swiper-js', 'custom-swiper-js' ), $the_theme->get( 'Version' ) );

	wp_enqueue_script( 'jquery' );
	wp_enqueue_script( 'child-understrap-scripts', get_stylesheet_directory_uri() . $theme_scripts, array(), $the_theme->get( 'Version' ), true );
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
}
add_action( 'wp_enqueue_scripts', 'theme_enqueue_styles' );
