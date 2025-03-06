<?php
/**
 * Register Styles and Scripts for the Admin Area
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Adding Styles to Admin Area
 */
function seoplus_action_admin_print_styles() {
	$the_theme = wp_get_theme();

	wp_enqueue_style( 'seoplus-admin', get_stylesheet_directory_uri() . '/css/admin-area.css', array(), $the_theme->get( 'Version' ) );
}

add_action( 'admin_head', 'seoplus_action_admin_print_styles' );

/**
 * Adding Scripts to Admin Area
 */
function seoplus_admin_enqueue_scripts() {
	$the_theme = wp_get_theme();

	if ( wp_script_is( 'code-editor', 'registered' ) ) {
		wp_enqueue_code_editor( array( 'type' => 'text/javascript' ) );
	}

	wp_enqueue_script( 'admin-area', get_stylesheet_directory_uri() . '/js/admin-area.js', array( 'jquery' ), $the_theme->get( 'Version' ), true );

	wp_localize_script(
		'admin-area',
		'admin',
		array(
			'url'   => admin_url( 'admin-ajax.php' ),
			'nonce' => wp_create_nonce( 'ajax-nonce' ),
		)
	);

}

add_action( 'admin_enqueue_scripts', 'seoplus_admin_enqueue_scripts' );
