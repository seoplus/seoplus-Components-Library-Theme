<?php
/**
 * Top Banner Left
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
	class="top-banner <?php echo esc_attr( $component_class_list ); ?>"
>
	<div class="container-fluid">
		<div class="row">

			<!-- Start Info Message -->
			<?php if ( $top_banner_message ) : ?>
				<div class="col d-flex top-banner-message">
					<?php if ( $top_banner_icon ) : ?>
						<?php echo wp_kses( $top_banner_icon, true ); ?>
					<?php endif; ?>

					<?php if ( $top_banner_message ) : ?>
						<span>
							<?php echo wp_kses( $top_banner_message, true ); ?>
						</span>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<!-- End Info Message -->

			<!-- Start Links -->
			<?php if ( $top_banner_phone || $top_banner_email ) : ?>
				<?php
					$top_banner_links_class = ( $top_banner_message ) ? 'col-auto' : 'col-12 d-flex justify-content-end';
				?>

				<div class="<?php echo esc_attr( $top_banner_links_class ); ?> top-banner-links">
					<?php if ( $top_banner_phone ) : ?>
						<a href="tel:<?php echo esc_textarea( $top_banner_phone_href ); ?>" class="top-banner-link-desktop <?php echo esc_attr( $links_color_class ); ?>">
							<?php echo esc_textarea( $top_banner_phone ); ?>
						</a>

						<a href="tel:<?php echo esc_textarea( $top_banner_phone_href ); ?>" class="top-banner-link-mob <?php echo esc_attr( $links_color_class ); ?>"> 
							<i class="bi bi-telephone-fill"></i>
						</a>
					<?php endif; ?>

					<?php if ( $top_banner_email ) : ?>
						<a href="mailto:<?php echo esc_textarea( $top_banner_email ); ?>" class="top-banner-link-desktop <?php echo esc_attr( $links_color_class ); ?>">
							<?php echo esc_textarea( $top_banner_email ); ?>
						</a>

						<a href="mailto:<?php echo esc_textarea( $top_banner_email ); ?>" class="top-banner-link-mob <?php echo esc_attr( $links_color_class ); ?>"> 
							<i class="bi bi-envelope-fill"></i>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<!-- End Links -->

		</div>
	</div>
</div>
