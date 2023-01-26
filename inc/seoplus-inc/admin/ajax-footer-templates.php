<?php
/**
 * Admin Area. Get Footer Default Templates Code
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;


add_action( 'wp_ajax_get_default_options_template', 'get_default_options_template' );
add_action( 'wp_ajax_nopriv_get_default_options_template', 'get_default_options_template' );

add_filter( 'https_ssl_verify', '__return_false' );


/**
 * Function return default code templates for admin area.
 *
 * @return void
 */
function get_default_options_template() {
	// @codingStandardsIgnoreLine
	if ( empty( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'ajax-nonce' ) ) { 
		echo '';
	}

	$footer_template_type = wp_kses( $_POST['footer-type'], true ); // @codingStandardsIgnoreLine
	$template_dir         = '/inc/seoplus-inc/admin/templates/' . $footer_template_type . '.html';
	$footer_template      = get_stylesheet_directory() . $template_dir;
	$footer_template_uri  = get_stylesheet_directory_uri() . $template_dir;

	if ( file_exists( $footer_template ) ) {
		// Get file content. Same function as file_get_contents().
		$response = wp_remote_get( $footer_template_uri );

		if ( is_array( $response ) && ! is_wp_error( $response ) ) {
			$file_content = $response['body'];

			echo wp_kses( $file_content, true );
		} else {
			echo 'Problems with the file: ' . esc_textarea( $footer_template );
		}
	} else {
		echo 'The file is not exist: ' . esc_textarea( $footer_template );
	}

	wp_die();
}
