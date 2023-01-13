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

	wp_enqueue_style( 'child-understrap-styles', get_stylesheet_directory_uri() . $theme_styles, array(), $the_theme->get( 'Version' ) );

	// Components temp.
	wp_enqueue_style( 'example', get_stylesheet_directory_uri() . "/css/components/example{$suffix}.css", array(), $the_theme->get( 'Version' ) );
	wp_enqueue_style( 'top-banner-notification', get_stylesheet_directory_uri() . "/css/components/top-banner-notification{$suffix}.css", array(), $the_theme->get( 'Version' ) );
	wp_enqueue_style( 'header-nav-basic', get_stylesheet_directory_uri() . "/css/components/header-navbar-basic{$suffix}.css", array(), $the_theme->get( 'Version' ) );
	wp_enqueue_style( 'blockquote', get_stylesheet_directory_uri() . "/css/components/blockquote{$suffix}.css", array(), $the_theme->get( 'Version' ) );
	wp_enqueue_style( 'card-icon', get_stylesheet_directory_uri() . "/css/components/card-icon{$suffix}.css", array(), $the_theme->get( 'Version' ) );

	wp_enqueue_script( 'jquery' );
	wp_enqueue_script( 'child-understrap-scripts', get_stylesheet_directory_uri() . $theme_scripts, array(), $the_theme->get( 'Version' ), true );
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	// Register Custom Header Styles/Scripts.
	register_header_custom_enqueue();

	// Register Custom Footer Styles/Scripts.
	register_footer_custom_enqueue();

	// Register Custom Footer Copyright Styles/Scripts.
	register_footer_copyright_custom_enqueue();
}
add_action( 'wp_enqueue_scripts', 'theme_enqueue_styles' );
