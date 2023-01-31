<?php
/**
 * Fuctions for Getting/Regiter Component General Styles.
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;


if ( ! function_exists( 'get_component_general_margin_styles' ) ) :
	/**
	 * Get Component General Margin Styles
	 *
	 * @param array $general_setting - Array with ACF options.
	 * @return string
	 */
	function get_component_general_margin_styles( array $general_setting = array() ) : string {

		if ( ! isset( $general_setting['margin'] ) ) {
			return '';
		}

		// Margins.
		$margin        = $general_setting['margin'];
		$margin_top    = ( $margin['top'] ) ? "margin-top: {$margin['top']}px !important;" : '';
		$margin_bottom = ( $margin['bottom'] ) ? "margin-bottom: {$margin['bottom']}px !important;" : '';
		$margin_left   = ( $margin['left'] ) ? "margin-left: {$margin['left']}px !important;" : '';
		$margin_right  = ( $margin['right'] ) ? "margin-right: {$margin['right']}px !important;" : '';
		$margin_styles = '';

		$margin_styles = $margin_top . $margin_bottom . $margin_left . $margin_right;

		return $margin_styles;
	}
endif;


if ( ! function_exists( 'get_component_general_padding_styles' ) ) :
	/**
	 * Get Component General Padding Styles
	 *
	 * @param array $general_setting - Array with ACF options.
	 * @return string
	 */
	function get_component_general_padding_styles( array $general_setting = array() ) : string {

		if ( ! isset( $general_setting['padding'] ) ) {
			return '';
		}

		// Paddings.
		$padding        = $general_setting['padding'];
		$padding_top    = ( $padding['top'] ) ? "padding-top: {$padding['top']}px !important;" : '';
		$padding_bottom = ( $padding['bottom'] ) ? "padding-bottom: {$padding['bottom']}px !important;" : '';
		$padding_left   = ( $padding['left'] ) ? "padding-left: {$padding['left']}px !important;" : '';
		$padding_right  = ( $padding['right'] ) ? "padding-right: {$padding['right']}px !important;" : '';

		$padding_styles = $padding_top . $padding_bottom . $padding_left . $padding_right;

		return $padding_styles;
	}
endif;


if ( ! function_exists( 'get_component_general_background_styles' ) ) :
	/**
	 * Get Component General Background Styles
	 *
	 * @param array $general_setting - Array with ACF options.
	 * @return string
	 */
	function get_component_general_background_styles( array $general_setting = array() ) : string {

		if ( ! isset( $general_setting['background'] ) ) {
			return '';
		}

		// Background.
		$background          = $general_setting['background'];
		$background_type     = ( $background['type'] ) ?: '';
		$background_color    = ( $background['color'] ) ?: '';
		$background_gradient = ( $background['gradient'] ) ?: '';
		$background_image    = ( $background['image'] ) ?: '';
		$background_styles   = '';

		if ( 'color' === $background_type && ! empty( $background_color ) ) {

			// Background.Color.
			$background_styles .= "background-color: {$background_color} !important;";

		} elseif ( 'gradient' === $background_type && ! empty( $background_gradient ) ) {

			// Background.Gradient.
			$background_styles .= "background: {$background_gradient} !important;";

		} elseif ( 'image' === $background_type && ! empty( $background_image['url'] ) ) {
			// Background.Image.
			$background_image_url      = ( $background_image['url'] ) ? "background-image: url({$background_image['url']['url']});" : '';
			$background_image_position = ( $background_image['position'] ) ? "background-position: {$background_image['position']};" : '';
			$background_image_repeat   = ( $background_image['repeat'] ) ? "background-repeat: {$background_image['repeat']};" : '';
			$background_image_size     = ( $background_image['size'] ) ? "background-size: {$background_image['size']};" : '';

			$background_styles .= $background_image_url . $background_image_position . $background_image_repeat . $background_image_size;
		}

		return $background_styles;
	}
endif;


if ( ! function_exists( 'get_component_general_border_styles' ) ) :
	/**
	 * Get Component General Border Styles
	 *
	 * @param array $general_setting - Array with ACF options.
	 * @return string
	 */
	function get_component_general_border_styles( array $general_setting = array() ) : string {

		if ( ! isset( $general_setting['border'] ) ) {
			return '';
		}

		// Borders.
		$border          = $general_setting['border'];
		$border_type     = $border['type'];
		$border_width    = $border['width'];
		$border_color    = $border['color'];
		$border_position = $border['position'];
		$border_styles   = '';

		if ( 'none' === $border_type || empty( $border_position ) ) {
			return '';
		}

		foreach ( $border_position as $key => $value ) {
			$border_styles .= "border-{$value}: {$border_width}px solid $border_color;";
		}

		return $border_styles;
	}
endif;


if ( ! function_exists( 'get_component_general_overlay_styles' ) ) :
	/**
	 * Get Component General Overlay Styles
	 *
	 * @param array  $general_setting - Array with ACF options.
	 * @param string $component_class - String with unique component class name.
	 * @return string
	 */
	function get_component_general_overlay_styles( array $general_setting = array(), string $component_class ) : string {

		if ( ! isset( $general_setting['overlay'] ) || empty( $component_class ) ) {
			return '';
		}

		// Overlay.
		$overlay          = $general_setting['overlay'];
		$overlay_type     = $overlay['type'];
		$overlay_color    = $overlay['color'];
		$overlay_gradient = $overlay['gradient'];
		$overlay_opacity  = $overlay['opacity'];
		$overlay_styles   = '';

		// Prepare Inline Styles.
		if ( ! empty( $overlay ) && 'none' !== $overlay_type ) {
			$overlay_styles .= ".{$component_class} {";
			$overlay_styles .= 'position: relative;';
			$overlay_styles .= '}';

			$overlay_styles .= ".{$component_class} > * {";
			$overlay_styles .= 'position: inherit;';
			$overlay_styles .= 'z-index: 2;';
			$overlay_styles .= '}';

			$overlay_styles .= ".{$component_class}:before {";
			$overlay_styles .= "content: '';";
			$overlay_styles .= 'display: inline-block;';
			$overlay_styles .= 'position: absolute;';
			$overlay_styles .= 'top: 0;';
			$overlay_styles .= 'left: 0;';
			$overlay_styles .= 'width: 100%;';
			$overlay_styles .= 'height: 100%;';

			if ( 'color' === $overlay_type ) {
				$overlay_styles .= "background-color: {$overlay_color};";

			} elseif ( 'gradient' === $overlay_type ) {
				$overlay_styles .= "background: {$overlay_gradient};";
			}

			$overlay_styles .= 'z-index: 1;';

			if ( $overlay_opacity ) {
				$overlay_styles .= "opacity: {$overlay_opacity}%;";
			}

			$overlay_styles .= '}';
		}

		return $overlay_styles;
	}
endif;


if ( ! function_exists( 'get_component_general_responsive_styles' ) ) :
	/**
	 * Get Component General Responsive Styles
	 *
	 * @param array  $general_setting - Array with ACF options.
	 * @param string $component_class - String with unique component class name.
	 * @return string
	 */
	function get_component_general_responsive_styles( array $general_setting = array(), string $component_class ) : string {

		if ( ! isset( $general_setting['visibility'] ) || empty( $component_class ) ) {
			return '';
		}

		// Responsive.
		$responsive        = $general_setting['visibility'];
		$responsive_styles = '';

		// Break Points.
		$css_break_point_xxl = '@media (min-width: 1400px)';
		$css_break_point_xl  = '@media (min-width: 1200px) and (max-width: 1400px)';
		$css_break_point_lg  = '@media (min-width: 992px) and (max-width: 1200px)';
		$css_break_point_md  = '@media (min-width: 768px) and (max-width: 992px)';
		$css_break_point_sm  = '@media (min-width: 567px) and (max-width: 768px)';
		$css_break_point_xs  = '@media (max-width: 567px)';

		if ( array_search( 'always', $responsive, true ) ) {
			// @codingStandardsIgnoreStart
			$responsive_styles .= 	'.' . $component_class . '{';
			$responsive_styles .=   	'display: none !important;';
			$responsive_styles .= 	'}';
			// @codingStandardsIgnoreEnd

		} else {
			foreach ( $responsive as $key => $value ) {
				// @codingStandardsIgnoreStart
				$responsive_styles .= ${'css_break_point_' . $value} . '{';
				$responsive_styles .= 	'.' . $component_class . '{';
				$responsive_styles .=   	'display: none !important;';
				$responsive_styles .= 	'}';
				$responsive_styles .= '}';
				// @codingStandardsIgnoreEnd
			}
		}

		return $responsive_styles;
	}
endif;


if ( ! function_exists( 'register_component_general_styles' ) ) :
	/**
	 * Register Component General Styles
	 *
	 * @param array  $general_setting - Array with ACF options.
	 * @param string $component_class - String with unique component class name.
	 * @return void
	 */
	function register_component_general_styles( array $general_setting = array(), string $component_class ) : void {

		if ( ! isset( $general_setting ) || empty( $general_setting ) || empty( $component_class ) ) {
			return;
		}

		$inline_styles     = '';
		$margin_styles     = get_component_general_margin_styles( $general_setting );
		$padding_styles    = get_component_general_padding_styles( $general_setting );
		$background_styles = get_component_general_background_styles( $general_setting );
		$border_styles     = get_component_general_border_styles( $general_setting );
		$overlay_styles    = get_component_general_overlay_styles( $general_setting, $component_class );
		$responsive_styles = get_component_general_responsive_styles( $general_setting, $component_class );

		// Prepare Inline Styles.
		$inline_styles .= ".{$component_class} {";
		$inline_styles .= $margin_styles;
		$inline_styles .= $padding_styles;
		$inline_styles .= $background_styles;
		$inline_styles .= $border_styles;
		$inline_styles .= '}';

		$inline_styles .= $overlay_styles;
		$inline_styles .= $responsive_styles;

		// @codingStandardsIgnoreLine
		wp_register_style( $component_class, false );
		wp_enqueue_style( $component_class );
		wp_add_inline_style( $component_class, $inline_styles );
	}
endif;


if ( ! function_exists( 'get_component_general_css_class' ) ) :
	/**
	 * Get Component General CSS Class
	 *
	 * @param array $general_setting - Array with ACF options.
	 * @return string
	 */
	function get_component_general_css_class( array $general_setting = array() ) : string {

		if ( ! isset( $general_setting['css_class'] ) ) {
			return '';
		}

		$css_class = $general_setting['css_class'];

		return $css_class;
	}
endif;


if ( ! function_exists( 'get_component_general_css_id' ) ) :
	/**
	 * Get Component General CSS ID
	 *
	 * @param array $general_setting - Array with ACF options.
	 * @return string
	 */
	function get_component_general_css_id( array $general_setting = array() ) : string {

		if ( ! isset( $general_setting['css_id'] ) ) {
			return '';
		}

		$css_class = $general_setting['css_id'];

		return $css_class;
	}
endif;
