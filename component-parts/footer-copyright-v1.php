<?php
/**
 * Footer Copiright V1
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$container                 = get_theme_mod( 'understrap_container_type' );
$footer_copyright_v1_col_1 = get_field( 'footer-copyright-v1-col-1', 'option' );
?>

<?php if ( $footer_copyright_v1_col_1 ) : ?>
<section id="footer-copyright" class="bg-black py-7">
	<div class="<?php echo esc_attr( $container ); ?>">

		<?php echo wp_kses( $footer_copyright_v1_col_1, true ); ?>

	</div><!-- .container(-fluid) -->
</section><!-- .site-navigation -->
<?php endif; ?>
