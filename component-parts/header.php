<?php
/**
 * Header Navigation
 *
 * @package Understrap
 * phpcs:disable WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

// Stop if ACF not exists.
if ( ! class_exists( 'ACF' ) ) {
	return;
}

// ACF options.
$header_nav_type             = get_field( 'header_type', 'options' );
$header_start_mobile_view    = get_field( 'header_start_mobile_view', 'options' );
$header_nav_logo             = get_field( 'header_logo', 'options' );
$header_cta_button_primary   = get_field( 'header_cta_button_primary', 'options' );
$header_cta_button_secondary = get_field( 'header_cta_button_secondary', 'options' );

// ACF component settings.
$component_field_obj   = get_field_object( 'header_settings', 'options' );
$component_setting     = get_field( 'header_settings', 'options' );
$navigation_manu_color = get_field( 'navigation_manu_color', 'options' );

// Default variables.
$component_extra_class        = '';
$component_extra_id           = '';
$component_id                 = '';
$component_unique_class       = '';
$component_class_list         = '';
$button_primary_color_class   = '';
$button_secondary_color_class = '';

// Component Classes.
if ( ! empty( $component_setting ) && 'custom' !== $header_nav_type && 'disable' !== $header_nav_type ) {
	// Register component styles.
	$component_id           = $component_field_obj['ID'];
	$component_unique_class = "component-{$component_id}";

	register_component_general_styles( $component_setting, $component_unique_class );
	register_header_navigation_styles( $navigation_manu_color, $component_unique_class );

	// Component colors classes.
	$class_list_arr         = get_component_class_list( $component_setting );
	$component_extra_class  = $class_list_arr['css-class'];
	$background_color_class = $class_list_arr['background-color'];
	$border_color_class     = $class_list_arr['border-color'];

	// Generate classes list.
	$component_class_list = array(
		$component_unique_class,
		$component_extra_class,
		$background_color_class,
		$border_color_class,
	);

	$component_class_list = implode( ' ', array_filter( $component_class_list ) );

	// Component ID.
	$component_extra_id = get_component_general_css_id( $component_setting );
}

if ( $header_nav_type && 'disable' !== $header_nav_type ) {
	include dirname( __FILE__ ) . "/header/header-${header_nav_type}.php";
}
