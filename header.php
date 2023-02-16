<?php
/**
 * The header for our theme
 *
 * Displays all of the <head> section and everything up till <div id="content">
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

// $bootstrap_version = get_theme_mod( 'understrap_bootstrap_version', 'bootstrap4' );
// $navbar_type       = get_theme_mod( 'understrap_navbar_type', 'collapse' );

// Header Options Variables.
// $header_nav_type          = get_field( 'header_type', 'options' );
// $header_nav_logo          = get_field( 'header_logo', 'options' );
// $header_nav_phone         = get_field( 'header_phone', 'options' );
// $header_nav_cta_button    = get_field( 'header_cta_button', 'options' );
// $header_start_mobile_view = get_field( 'header_start_mobile_view', 'options' );

// $header_args = array(
// 	'header_nav_logo'          => $header_nav_logo,
// 	'header_nav_phone'         => $header_nav_phone,
// 	'header_nav_cta_button'    => $header_nav_cta_button,
// 	'header_start_mobile_view' => $header_start_mobile_view,
// );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<link rel="profile" href="http://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?> <?php understrap_body_attributes(); ?>>
<?php do_action( 'wp_body_open' ); ?>


<div class="site" id="page">
	<!-- ******************* The Navbar Area ******************* -->
	<?php //if ( $header_nav_type ) : ?>
	<header id="wrapper-navbar">
	<?php get_template_part( 'component-parts/top-banner' ); ?>
		<?php //get_template_part( 'component-parts/header-nav', $header_nav_type, $header_args ); ?>
	</header><!-- #wrapper-navbar end -->
	<?php //endif; ?>
