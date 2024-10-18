<?php
/**
 * Check and setup theme's general functions
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'convert_phone_to_href' ) ) {
	/**
	 * Convert phone from string to link.
	 * Example:
	 * - the function gets 1 (800) 000-0000,
	 * - the functions return 18000000000
	 *
	 * @param string $phote_text - phote number text.
	 * @return string
	 */
	function convert_phone_to_href( $phote_text = '' ) {

		if ( empty( $phote_text ) ) {
			return '';
		}

		$main_phone_href = preg_replace( '/[^0-9]/', '', $phote_text );

		return $main_phone_href;
	}
}

if ( ! function_exists( 'get_understrap_container_spacer' ) ) {
	/**
	 * Get spacer for container.
	 *
	 * @return string
	 */
	function get_understrap_container_spacer() {
		$container        = get_theme_mod( 'understrap_container_type' );
		$container_spacer = '';

		if ( empty( $container ) ) {
			return '';
		}

		if ( 'container-fluid' === $container ) {
			$container_spacer = 'px-7';
		}

		return $container_spacer;
	}
}

if ( ! function_exists( 'get_images_path' ) ) {
	/**
	 * Get path to the images folder.
	 *
	 * @return string
	 */
	function get_images_path() {
		$image_path = get_stylesheet_directory_uri() . '/images/';

		return $image_path;
	}
}
