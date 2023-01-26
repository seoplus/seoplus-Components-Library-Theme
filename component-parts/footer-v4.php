<?php
/**
 * Footer Minimal
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$container = get_theme_mod( 'understrap_container_type' );

$footer_col_1 = get_field( 'footer-v4-col-1', 'option' );
?>

<footer id="main-footer">
	<div class="<?php echo esc_attr( $container ); ?>">

		<div class="row">
			<div class="col-12 text-center">      
				<?php
				if ( $footer_col_1 ) {
					echo wp_kses( $footer_col_1, true );
				}
				?>
			</div>
		</div>

	</div><!-- .container(-fluid) -->

</footer><!-- .site-navigation -->
