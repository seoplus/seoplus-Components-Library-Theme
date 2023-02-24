<?php
/**
 * Top Banner Default
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

// Stop if ACF not exists.
if ( ! class_exists( 'ACF' ) ) {
	return;
}
?>

<div 
	id="<?php echo esc_attr( $component_extra_id ); ?>" 
	class="top-banner text-center <?php echo esc_attr( $component_class_list ); ?>"
>
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
			<?php if ( $top_banner_icon ) : ?>
				<?php echo wp_kses( $top_banner_icon, true ); ?>
			<?php endif; ?>

			<?php if ( $top_banner_message ) : ?>
				<span>
					<?php echo wp_kses( $top_banner_message, true ); ?>
				</span>
			<?php endif; ?>
			</div>
		</div>
	</div>
</div>
