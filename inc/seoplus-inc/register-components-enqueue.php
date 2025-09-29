<?php
/**
 * Understrap enqueue scripts
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

// Stop if ACF not exists.
if ( ! class_exists( 'ACF' ) ) {
	return;
}


if ( ! function_exists( 'register_components_enqueue' ) ) :
	/**
	 * Register Componenrs Enqueue
	 *
	 * @param array $css_deps - JavaScript Dependencies.
	 * @param array $js_deps - CSS Dependencies.
	 * @return void
	 */
	function register_components_enqueue( array $css_deps = array(), array $js_deps = array(), array $components = array() ) : void {
		$post_meta = get_post_meta( get_the_ID() );

		$components = ( ! empty( $components ) ) ? $components : get_field( 'flexible_content', get_the_ID() );
	
		if ( ! isset( $components ) ) {
			return;
		}

		// Get the theme data.
		$the_theme = wp_get_theme();
		$suffix    = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min';

		foreach ( $components as $key => $value ) {

			$component_name = $value['acf_fc_layout'];
			$file_name      = str_replace( '_', '-', $component_name );

			// Register scripts/styles for components inside Wrapper.
			if ( 'wrapper' === $component_name ) {
				register_components_enqueue( [], [], $value['flexible_content'] );
			}

			$file_dir_css = get_stylesheet_directory() . "/css/components/{$file_name}.css";
			$file_uri_css = get_stylesheet_directory_uri() . "/css/components/{$file_name}.css";

			$file_dir_js = get_stylesheet_directory() . "/js/components/{$file_name}.js";
			$file_uri_js = get_stylesheet_directory_uri() . "/js/components/{$file_name}.js";

			// Add dependencies.
			switch ( $file_name ) {
				case 'primary-hero': // component name.
					array_push( $css_deps, 'swiper-js', 'custom-swiper-js' ); // CSS dependencies.
					array_push( $js_deps, 'swiper-js' ); // JS dependencies.
					break;
			}

			// Register CSS.
			if ( file_exists( $file_dir_css ) ) {
				wp_enqueue_style( $file_name, $file_uri_css, $css_deps, $the_theme->get( 'Version' ) );
			}

			// Register JS.
			if ( file_exists( $file_dir_js ) ) {
				wp_enqueue_script( $file_name, $file_uri_js, $js_deps, $the_theme->get( 'Version' ), true );
			}
		}
	}
endif;


if ( ! function_exists( 'register_header_enqueue' ) ) :
	/**
	 * Register Custom Footer Enqueue
	 *
	 * @param array $css_deps - CSS Dependencies.
	 * @param array $js_deps - JavaScript Dependencies.
	 * @return void
	 */
	function register_header_enqueue( array $css_deps = array(), array $js_deps = array() ) : void {
		$post_meta = get_option( 'options_header_type' );

		// Get the theme data.
		$the_theme = wp_get_theme();
		$suffix    = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min';

		if ( 'custom' !== $post_meta && 'disable' !== $post_meta ) {
			wp_enqueue_style( 'header-nav', get_stylesheet_directory_uri() . "/css/components/header-navbar{$suffix}.css", array(), $the_theme->get( 'Version' ) );
			wp_enqueue_style( 'header-nav-sticky', get_stylesheet_directory_uri() . "/css/components/header-navbar-sticky{$suffix}.css", array(), $the_theme->get( 'Version' ) );
		}
		if ( 'custom' === $post_meta ) {
			$file_dir_css = get_stylesheet_directory() . "/css/components/header-custom{$suffix}.css";
			$file_uri_css = get_stylesheet_directory_uri() . "/css/components/header-custom{$suffix}.css";

			$file_dir_js = get_stylesheet_directory() . "/js/components/header-custom{$suffix}.js";
			$file_uri_js = get_stylesheet_directory_uri() . "/js/components/header-custom{$suffix}.js";

			// Register CSS.
			if ( file_exists( $file_dir_css ) ) {
				wp_enqueue_style( 'header-custom', $file_uri_css, $css_deps, $the_theme->get( 'Version' ) );
			}

			// Register JS.
			if ( file_exists( $file_dir_js ) ) {
				wp_enqueue_script( 'header-custom', $file_uri_js, $js_deps, $the_theme->get( 'Version' ), true );
			}
		}
	}
endif;


if ( ! function_exists( 'register_top_banner_enqueue' ) ) :
	/**
	 * Register Custom Footer Enqueue
	 *
	 * @param array $css_deps - CSS Dependencies.
	 * @param array $js_deps - JavaScript Dependencies.
	 * @return void
	 */
	function register_top_banner_enqueue( array $css_deps = array(), array $js_deps = array() ) : void {
		$post_meta = get_option( 'options_top_banner_type' );

		// Get the theme data.
		$the_theme = wp_get_theme();
		$suffix    = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min';

		if ( 'disable' !== $post_meta ) {

			// Register CSS.
			wp_enqueue_style( 'top-banner', get_stylesheet_directory_uri() . "/css/components/top-banner{$suffix}.css", array(), $the_theme->get( 'Version' ) );
		}
	}
endif;


if ( ! function_exists( 'register_footer_enqueue' ) ) :
	/**
	 * Register Custom Footer Enqueue
	 *
	 * @param array $css_deps - CSS Dependencies.
	 * @param array $js_deps - JavaScript Dependencies.
	 * @return void
	 */
	function register_footer_enqueue( array $css_deps = array(), array $js_deps = array() ) : void {
		$post_meta = get_option( 'options_footer_type' );

		// Get the theme data.
		$the_theme = wp_get_theme();
		$suffix    = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min';

		if ( 'footer-custom' === $post_meta ) {
			$file_dir_css = get_stylesheet_directory() . "/css/components/footer-custom{$suffix}.css";
			$file_uri_css = get_stylesheet_directory_uri() . "/css/components/footer-custom{$suffix}.css";

			$file_dir_js = get_stylesheet_directory() . "/js/components/footer-custom{$suffix}.js";
			$file_uri_js = get_stylesheet_directory_uri() . "/js/components/footer-custom{$suffix}.js";

			// Register CSS.
			if ( file_exists( $file_dir_css ) ) {
				wp_enqueue_style( 'footer-custom', $file_uri_css, $css_deps, $the_theme->get( 'Version' ) );
			}

			// Register JS.
			if ( file_exists( $file_dir_js ) ) {
				wp_enqueue_script( 'footer-custom', $file_uri_js, $js_deps, $the_theme->get( 'Version' ), true );
			}
		} elseif ( 'footer-custom' !== $post_meta && 'disable' !== $post_meta ) {
			wp_enqueue_style( 'footer', get_stylesheet_directory_uri() . "/css/components/footer{$suffix}.css", array(), $the_theme->get( 'Version' ) );
		}
	}
endif;


if ( ! function_exists( 'register_footer_copyright_custom_enqueue' ) ) :
	/**
	 * Register Custom Footer Enqueue
	 *
	 * @param array $css_deps - CSS Dependencies.
	 * @param array $js_deps - JavaScript Dependencies.
	 * @return void
	 */
	function register_footer_copyright_custom_enqueue( array $css_deps = array(), array $js_deps = array() ) : void {
		$post_meta = get_option( 'options_footer_copyright_type' );

		// Get the theme data.
		$the_theme = wp_get_theme();
		$suffix    = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min';

		if ( 'footer-copyright-custom' === $post_meta ) {
			$file_dir_css = get_stylesheet_directory() . "/css/components/footer-copyright-custom{$suffix}.css";
			$file_uri_css = get_stylesheet_directory_uri() . "/css/components/footer-copyright-custom{$suffix}.css";

			$file_dir_js = get_stylesheet_directory() . "/js/components/footer-copyright-custom{$suffix}.js";
			$file_uri_js = get_stylesheet_directory_uri() . "/js/components/ffooter-copyright-custom{$suffix}.js";

			// Register CSS.
			if ( file_exists( $file_dir_css ) ) {
				wp_enqueue_style( 'footer-copyright-custom', $file_uri_css, $css_deps, $the_theme->get( 'Version' ) );
			}

			// Register JS.
			if ( file_exists( $file_dir_js ) ) {
				wp_enqueue_script( 'footer-copyright-custom', $file_uri_js, $js_deps, $the_theme->get( 'Version' ), true );
			}
		}
	}
endif;
