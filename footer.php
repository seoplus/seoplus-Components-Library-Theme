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

$container = get_theme_mod( 'understrap_container_type' );

// Vars Footer.
$footer_type            = get_field( 'footer-type', 'options' );
$footer_general_setting = get_field( 'footer-general-settings', 'options' );
$component_extra_class  = get_component_general_css_class( $footer_general_setting );
$component_extra_id     = get_component_general_css_id( $footer_general_setting );

$component_field_obj = get_field_object( 'footer-general-settings', 'options' );
$component_id        = $component_field_obj['ID'];
$component_class     = "component-{$component_id}";

// Vars Footer Copyright.
$footer_copyright_type = get_field( 'footer-copyright-type', 'options' );

register_component_general_styles( $footer_general_setting, $component_class );
?>

<!-- Start Footer -->
<?php if ( $footer_type && 'footer-custom' !== $footer_type && 'footer-disable' !== $footer_type ) : ?>
	<div 
		id="<?php echo esc_attr( $component_extra_id ); ?>" 
		class="<?php echo esc_attr( $component_class ) . ' ' . esc_attr( $component_extra_class ); ?> bg-primary text-white pt-10 pb-7 py-xl-17 fs-7"
	>
		<?php get_template_part( 'component-parts/' . esc_attr( $footer_type ) ); ?>
	</div>
<?php elseif ( 'footer-custom' === $footer_type ) : ?>
	<?php get_template_part( "component-parts/{$footer_type}" ); ?>
<?php endif; ?>
<!-- End Footer -->


<!-- Start Footer Copyright -->
<?php
if ( $footer_copyright_type
	&& 'footer-copyright-custom' !== $footer_copyright_type
	&& 'footer-copyright-disable' !== $footer_copyright_type
) :
	?>
	<?php get_template_part( "component-parts/{$footer_copyright_type}" ); ?>

<?php elseif ( 'footer-copyright-custom' === $footer_copyright_type ) : ?>
	<?php get_template_part( "component-parts/{$footer_copyright_type}" ); ?>
<?php endif; ?>
<!-- End Footer Copyright -->


</div><!-- #page we need this extra closing tag here -->

<?php wp_footer(); ?>

</body>

</html>
