<?php
/**
 * Footer Copiright Custom
 *
 * @package seoplus+
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$container = get_theme_mod( 'understrap_container_type' );
?>

<section id="footer-copyright" class="bg-black py-7">
	<div class="<?php echo esc_attr( $container ); ?>">
		Here should be your code.
	</div><!-- .container(-fluid) -->
</section><!-- .site-navigation -->

