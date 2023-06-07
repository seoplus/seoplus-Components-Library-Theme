<?php
/**
 * Fuctions for Regiter Heading Navigation Styles.
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'register_header_navigation_styles' ) ) :
	/**
	 * Register Component General Styles
	 *
	 * @param array  $navigation_manu_color - Array with ACF options.
	 * @param string $component_class - String with unique component class name.
	 * @return void
	 */
	function register_header_navigation_styles( array $navigation_manu_color = array(), string $component_class = '' ) : void {

		if ( ! isset( $navigation_manu_color ) || empty( $navigation_manu_color ) || empty( $component_class ) ) {
			return;
		}

		$inline_styles                    = '';
		$main_menu_color                  = $navigation_manu_color['main_menu_color'];
		$menu_hover_underline_color       = $navigation_manu_color['menu_hover_underline_color'];
		$secondary_menu_color             = $navigation_manu_color['secondary_menu_color'];
		$secondary_background_color       = $navigation_manu_color['secondary_background_color'];
		$secondary_hover_background_color = $navigation_manu_color['secondary_hover_background_color'];
		$burger_menu_icon_color           = $navigation_manu_color['burger_menu_icon_color'];

		// Primary Menu Link Color.
		if ( ! empty( $main_menu_color ) && 'default' !== $main_menu_color ) {
			$inline_styles .= ".{$component_class} .nav-link {";
			$inline_styles .= 'color: var(--bs-' . $main_menu_color . ');';
			$inline_styles .= '}';
		}

		// Menu Hover Underline Color.
		if ( ! empty( $menu_hover_underline_color ) && 'default' !== $menu_hover_underline_color ) {
			$inline_styles .= ".{$component_class} .nav-link:hover::before {";
			$inline_styles .= 'background-color: var(--bs-' . $menu_hover_underline_color . ');';
			$inline_styles .= '}';
		}

		// Secondary Menu Link Color.
		if ( ! empty( $secondary_menu_color ) && 'default' !== $secondary_menu_color ) {
			$inline_styles .= ".{$component_class} a.dropdown-item {";
			$inline_styles .= 'color: var(--bs-' . $secondary_menu_color . ');';
			$inline_styles .= '}';
		}

		// Secondary Menu Background Color.
		if ( ! empty( $secondary_background_color ) && 'default' !== $secondary_background_color ) {
			$inline_styles .= ".{$component_class} .dropdown-menu {";
			$inline_styles .= 'background-color: var(--bs-' . $secondary_background_color . ');';
			$inline_styles .= '}';
		}

		// Secondary Menu Hover Background Color.
		if ( ! empty( $secondary_hover_background_color ) && 'default' !== $secondary_hover_background_color ) {
			$inline_styles .= ".{$component_class} .dropdown-item:hover, .{$component_class} .dropdown-item:focus {";
			$inline_styles .= "background-color: $secondary_hover_background_color;";
			$inline_styles .= '}';
		}

		// Burger Menu Icon Color.
		if ( ! empty( $burger_menu_icon_color ) && 'default' !== $burger_menu_icon_color ) {
			$inline_styles .= ".{$component_class} .navbar-toggler i {";
			$inline_styles .= 'color: var(--bs-' . $burger_menu_icon_color . ');';
			$inline_styles .= '}';
		}

		// @codingStandardsIgnoreLine
		wp_register_style( $component_class, false );
		wp_enqueue_style( $component_class );
		wp_add_inline_style( $component_class, $inline_styles );
	}
endif;
