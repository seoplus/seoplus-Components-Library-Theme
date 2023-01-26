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
 * Adding Codemirror Library.
 * This is the default WP library that beautifies the textarea code.
 */
function codemirror_enqueue_scripts() {
	$cm_settings['codeEditor'] = wp_enqueue_code_editor( array( 'type' => 'text/css' ) );
	wp_localize_script( 'jquery', 'cm_settings', $cm_settings );

	wp_enqueue_script( 'wp-theme-plugin-editor' );
	wp_enqueue_style( 'wp-codemirror' );
}

// phpcs:ignore
// add_action( 'admin_enqueue_scripts', 'codemirror_enqueue_scripts' ); 

/**
 * Adding Scripts to Admin Area
 */
function seoplus_admin_enqueue_scripts() {
	$the_theme = wp_get_theme();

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

