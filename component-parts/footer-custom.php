<?php
/**
 * Header Navigation Custom
 *
 * @package seoplus+
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$container = get_theme_mod( 'understrap_container_type' );
?>

<footer id="main-footer-custom" class="footer-custom">
	<div class="<?php echo esc_attr( $container ); ?>">
		Here should be your code.
	</div><!-- .container(-fluid) -->
</footer>
