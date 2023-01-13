<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$container             = get_theme_mod( 'understrap_container_type' );
$footer_type           = get_field( 'footer_type', 'options' );
$footer_copyright_type = get_field( 'footer_copyright_type', 'options' );
?>

<!-- Start Footer -->
<?php if ( $footer_type && 'footer-custom' !== $footer_type && 'footer-disable' !== $footer_type ) : ?>
	<div class="bg-primary text-white pt-10 pb-7 py-xl-17 fs-7">
		<?php get_template_part( "component-parts/{$footer_type}" ); ?>
	</div>
<?php elseif ( 'footer-custom' === $footer_type ) : ?>
	<?php get_template_part( "component-parts/{$footer_type}" ); ?>
<?php endif; ?>
<!-- End Footer -->

<!-- Start Footer Copyright -->
<?php if ( $footer_copyright_type && 'footer-copyright-custom' !== $footer_copyright_type && 'footer-copyright-disable' !== $footer_copyright_type ) : ?>
	<?php get_template_part( "component-parts/{$footer_copyright_type}" ); ?>
<?php elseif ( 'footer-copyright-custom' === $footer_copyright_type ) : ?>
	<?php get_template_part( "component-parts/{$footer_copyright_type}" ); ?>
<?php endif; ?>
<!-- End Footer Copyright -->


</div><!-- #page we need this extra closing tag here -->

<?php wp_footer(); ?>

</body>

</html>
