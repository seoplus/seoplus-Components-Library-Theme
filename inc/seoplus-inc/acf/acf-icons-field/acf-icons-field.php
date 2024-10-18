<?php
/**
 * An font icon selector field that lets you preview a font icon.
 *
 * @package Understrap
 */

if ( ! function_exists( 'acf_load_select_icons_choices' ) && class_exists( 'ACF' ) ) {
	/**
	 * Select Icons Choices
	 *
	 * @param array $field - Array with field parameters from ACF filer.
	 * @return array.
	 */
	function acf_load_select_icons_choices( $field ) {
		// Reset Values.
		$field['choices'] = array();

		$json_params   = array();
		$json_file_dir = get_stylesheet_directory() . '/inc/seoplus-inc/acf/acf-icons-field/icons-classes.json';
		$json_file_uri = get_stylesheet_directory_uri() . '/inc/seoplus-inc/acf/acf-icons-field/icons-classes.json';

		if ( file_exists( $json_file_dir ) ) {
			$json_params = wp_json_file_decode( $json_file_dir, array( 'associative' => true ) );
		}

		foreach ( $json_params as $main_class => $icon_classes ) {

			foreach ( $icon_classes as $icon_class ) {
				// @codingStandardsIgnoreLine
				// Example: $field['choices']['value'] = 'label';
				$label_output = '';
				$label_output = str_replace( 'bi-', '', $icon_class );
				$label_output = str_replace( '-', ' ', $label_output );
				$label_output = ucwords( $label_output );
				$label_output = trim( $label_output );

				$option_value = "<i class='{$main_class} {$icon_class}'></i>";
				$option_label = "<i class='{$main_class} {$icon_class}' style='font-size: 20px; margin-right: 5px;'></i> $label_output";

				$field['choices'][ $option_value ] = $option_label;
			}
		}

		return $field;
	}

	// Filter for the field with name "select_icon".
	add_filter( 'acf/load_field/name=sp_select_icon', 'acf_load_select_icons_choices' );
}


if ( ! function_exists( 'acf_load_select_icons_choices_print_styles' ) ) {
	/**
	 * Register Icon Font Styles
	 *
	 * @return void
	 */
	function acf_load_select_icons_choices_print_styles() {
		$the_theme = wp_get_theme();

		// wp_enqueue_style( 'acf-load-select-icons-choices', get_stylesheet_directory_uri() . '/inc/seoplus-inc/acf/acf-icons-field/css/acf-icons-field.css', array(), $the_theme->get( 'Version' ) );

		wp_enqueue_script( 'acf-load-select-icons-choices', get_stylesheet_directory_uri() . '/inc/seoplus-inc/acf/acf-icons-field/js/acf-icons-field.js', array( 'select2', 'jquery' ), $the_theme->get( 'Version' ) );
	}

	// @codingStandardsIgnoreLine
	// Uncoment this line to register icon font styles in the admin area.
	add_action( 'admin_head', 'acf_load_select_icons_choices_print_styles' );
}
