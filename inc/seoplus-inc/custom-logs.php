<?php
/**
 * Save logs data in debug.log
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'custom_logs' ) ) {
	/**
	 * Custom Logs
	 * Function save logs data in debug.log file in the theme folder.
	 *
	 * @param mixed   $message - message you want to save.
	 * @param boolean $pretty_array - decorate array|object structure.
	 * @return void
	 */
	function custom_logs( $message, $pretty_array = true ) {
		// @codingStandardsIgnoreStart
		if ( is_array( $message ) || is_object( $message ) ) {
			$json_pretty_print = ( $pretty_array ) ? JSON_PRETTY_PRINT : 0;

			$message = json_encode( $message, $json_pretty_print );
		}

		$file_path = get_stylesheet_directory() . '/debug.log';
		$file      = fopen( $file_path, 'a' );
		fwrite( $file, "\n" . date( 'Y-m-d h:i:s' ) . ' :: ' . $message );
		fclose( $file );
		// @codingStandardsIgnoreEnd
	}
}
