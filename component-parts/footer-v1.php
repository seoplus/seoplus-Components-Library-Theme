<?php
/**
 * Footer V1
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$container = get_theme_mod( 'understrap_container_type' );

$footer_col_1 = get_field( 'footer-v1-col-1', 'option' );
$footer_col_2 = get_field( 'footer-v1-col-2', 'option' );
$footer_col_3 = get_field( 'footer-v1-col-3', 'option' );
?>

<?php if ( $footer_col_1 || $footer_col_2 || $footer_col_3 ) : ?>
<footer id="main-footer">
	<div class="<?php echo esc_attr( $container ); ?>">

		<div class="row">

			<div class="col-xl-6 pe-xl-5 border-end-xl border-bottom border-bottom-xl-0 border-light pb-7 mb-7">
				<?php
				if ( $footer_col_1 ) {
					echo wp_kses( $footer_col_1, true );
				}
				?>
			</div>

			<div class="col-xl-3 ps-xl-5 border-bottom border-bottom-xl-0 border-light pb-7 mb-7">
				<?php
				if ( $footer_col_2 ) {
					echo wp_kses( $footer_col_2, true );
				}
				?>
			</div>

			<div class="col-xl-3 border-bottom border-bottom-xl-0 border-light pb-7 mb-7">
				<?php
				if ( $footer_col_3 ) {
					echo wp_kses( $footer_col_3, true );
				}
				?>
			</div>

		</div>

	</div><!-- .container(-fluid) -->

</footer><!-- .site-navigation -->
<?php endif; ?>
