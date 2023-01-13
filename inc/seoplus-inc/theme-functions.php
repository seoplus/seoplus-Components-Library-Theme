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
