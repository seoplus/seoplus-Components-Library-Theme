<?php
/**
 * Footer Copiright V1
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$container = get_theme_mod( 'understrap_container_type' );
?>

<section id="footer-copyright-minimal" class="bg-black py-7">
	<div class="<?php echo esc_attr( $container ); ?>">

		<div class="row">
			<div class="col-12 d-flex flex-wrap align-items-center justify-content-center flex-column flex-md-row">
				<p class="mb-0 pe-3 text-light">Website Design & Development by:</p>
				<a href="https://seoplus.com/" class="mt-3 mt-md-n1" target="_blank" rel="noindex, nofollow">
					<img 
						class="mt-md-0" 
						src="<?php echo esc_url( get_stylesheet_directory_uri() . '/images/logo-example-grey-default.svg' ); ?>" alt="seoplus+ logo"
					>
				</a>
			</div>
		</div>

	</div><!-- .container(-fluid) -->
</footer><!-- .site-navigation -->
