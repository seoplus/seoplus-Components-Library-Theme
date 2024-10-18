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

	<header id="wrapper-navbar">
		<?php get_template_part( 'component-parts/top-banner' ); ?>
		<?php get_template_part( 'component-parts/header' ); ?>
	</header><!-- #wrapper-navbar end -->

	<?php get_template_part( 'component-parts/popup', '', array( 'acf-field' => get_field( 'popup', 'options' ) ) ); ?>

