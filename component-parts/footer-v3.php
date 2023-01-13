<?php
/**
 * Footer V3
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$container = get_theme_mod( 'understrap_container_type' );

$footer_col_1 = get_field( 'footer-v3-col-1', 'option' );
$footer_col_2 = get_field( 'footer-v3-col-2', 'option' );
$footer_col_3 = get_field( 'footer-v3-col-3', 'option' );
$footer_col_4 = get_field( 'footer-v3-col-4', 'option' );
?>

<?php if ( $footer_col_1 || $footer_col_2 || $footer_col_3 || $footer_col_4 ) : ?>
<footer id="main-footer">
	<div class="<?php echo esc_attr( $container ); ?>">

		<div class="row">
			<div class="col-xl-3 border-bottom border-bottom-xl-0 border-end-xl border-light pb-7 mb-7 pe-xl-6">      
				<?php
				if ( $footer_col_1 ) {
					echo wp_kses( $footer_col_1, true );
				}
				?>
			</div>

			<div class="col-xl-3 border-bottom border-bottom-xl-0 border-end-xl border-light pb-7 mb-7 px-xl-6">
				<?php
				if ( $footer_col_2 ) {
					echo wp_kses( $footer_col_2, true );
				}
				?>
			</div>

			<div class="col-xl-3 border-bottom border-bottom-xl-0 border-end-xl border-light pb-7 mb-7 px-xl-6">
				<?php
				if ( $footer_col_3 ) {
					echo wp_kses( $footer_col_3, true );
				}
				?>
			</div>

			<div class="col-xl-3 border-bottom border-bottom-xl-0 border-light pb-7 mb-7 ps-xl-6">
				<?php
				if ( $footer_col_4 ) {
					echo wp_kses( $footer_col_4, true );
				}
				?>
			</div>
		</div>

	</div><!-- .container(-fluid) -->

</footer><!-- .site-navigation -->
<?php endif; ?>
