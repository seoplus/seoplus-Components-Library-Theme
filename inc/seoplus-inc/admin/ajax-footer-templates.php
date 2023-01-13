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

/**
 * Function return default code templates for admin area.
 *
 * @return void
 */
function get_default_options_template() {
	if ( empty( $_POST['footer-type'] ) ) {
		echo '';
	}

	$footer_template_type = esc_attr( wp_unslash( $_POST['footer-type'] ) );

	$temfooter_template = get_stylesheet_directory() . '/inc/seoplus-inc/admin/templates/' . $footer_template_type . '.html';

	if ( file_exists( $temfooter_template ) ) {
		$file_content = file_get_contents( $temfooter_template );

		echo wp_kses( $file_content, true );
	} else {
		echo 'The file is not exist: ' . esc_textarea( $temfooter_template );
	}

	wp_die();
}
