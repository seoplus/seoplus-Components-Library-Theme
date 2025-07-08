<?php
/**
 * Blogs Archive Page.
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$page_404_content     = get_field( 'page_404_content', 'options' );
$page_404_alignment   = ( isset( $page_404_content['alignment'] ) ) ? $page_404_content['alignment'] : '';
$page_404_image       = ( isset( $page_404_content['image'] ) ) ? $page_404_content['image'] : '';
$page_404_title       = ( isset( $page_404_content['title'] ) ) ? $page_404_content['title'] : '';
$page_404_description = ( isset( $page_404_content['description'] ) ) ? $page_404_content['description'] : '';

$cta_buttons           = get_field( 'page_404_buttons', 'options' );
$buttons_alignment     = ( isset( $cta_buttons['cta_buttons_alignment'] ) ) ? $cta_buttons['cta_buttons_alignment'] : '';
$primary_link          = ( isset( $cta_buttons['cta_button_primary'] ) ) ? $cta_buttons['cta_button_primary']['cta_button']['link'] : '';
$primary_link_title    = ( ! empty( $primary_link ) ) ? $primary_link['title'] : '';
$primary_link_url      = ( ! empty( $primary_link ) ) ? $primary_link['url'] : '';
$primary_link_target   = ( ! empty( $primary_link ) ) ? $primary_link['target'] : '_self';
$secondary_link        = ( isset( $cta_buttons['cta_button_secondary'] ) ) ? $cta_buttons['cta_button_secondary']['cta_button']['link'] : '';
$secondary_link_title  = ( ! empty( $secondary_link ) ) ? $secondary_link['title'] : '';
$secondary_link_url    = ( ! empty( $secondary_link ) ) ? $secondary_link['url'] : '';
$secondary_link_target = ( ! empty( $secondary_link ) ) ? $secondary_link['target'] : '_self';

// Extra Classes.
$content_alignment_class = '';
$buttons_position_class  = '';

if ( $page_404_alignment && 'center' === $page_404_alignment ) {
	$content_alignment_class .= ' text-center';
}

if ( $buttons_alignment && 'center' === $buttons_alignment ) {
	$buttons_position_class .= ' justify-content-center';
}

get_header();
?>

<div class="container">
	<div class="row">
		<div class="col-8 m-auto">

			<div class="page-404-content-wrap py-16">
				<div class="page-404-content <?php echo esc_attr( $content_alignment_class ); ?>">
					<?php if ( $page_404_image ) : ?>
						<img 
							src="<?php echo esc_url( $page_404_image['url'] ); ?>" 
							alt="<?php echo esc_attr( $page_404_image['url'] ); ?>"
							class="page-404-content-image mb-8"
							>
					<?php endif; ?>

					<?php if ( $page_404_title ) : ?>
						<h1 class="page-404-content-title mb-8 fs-2">
							<?php echo wp_kses( $page_404_title, true ); ?>
						</h1>
					<?php endif; ?>

					<?php if ( $page_404_description ) : ?>
						<div class="page-404-content-description mb-8">
							<?php echo wp_kses( $page_404_description, true ); ?>
						</div>
					<?php endif; ?>
				</div>

				<?php if ( $primary_link_url || $secondary_link_url ) : ?>
					<div class="block-title-description-buttons-links d-flex flex-wrap mt-8 <?php echo esc_attr( $buttons_position_class ); ?>">

						<?php if ( $primary_link_url ) : ?>	
							<a 
								href="<?php echo esc_url( $primary_link_url ); ?>" 
								class="btn-alt-primary mb-3 me-md-2 w-100 w-md-auto order-1 order-md-0""
								target="<?php echo esc_attr( $primary_link_target ); ?>"
								>
								<span><?php echo esc_textarea( $primary_link_title ); ?></span>
							</a>
						<?php endif; ?>

						<?php if ( $secondary_link_url ) : ?>
							<a 
								href="<?php echo esc_url( $secondary_link_url ); ?>" 
								class="btn-alt-secondary mb-3 me-md-2 w-100 w-md-auto order-0 order-md-1"
								target="<?php echo esc_attr( $secondary_link_target ); ?>"
								>
								<span><?php echo esc_textarea( $secondary_link_title ); ?></span>
							</a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div> <!-- .wrap -->

		</div> <!-- .col -->
	</div> <!-- .row -->
</div>

<?php
get_footer();
