<?php
/**
 * Block with Title, Description and Buttons.
 *
 * @package Understrap
 */

// Section Content.
$content_title_description = ( isset( $acf_field['section_title_description'] ) ) ? $acf_field['section_title_description'] : '';
$content_position          = ( isset( $content_title_description['content_position'] ) ) ? $content_title_description['content_position'] : '';
$section_title             = ( isset( $content_title_description['title'] ) ) ? $content_title_description['title'] : '';
$section_title_tag         = ( isset( $content_title_description['title_tag'] ) ) ? $content_title_description['title_tag'] : '';
$section_description       = ( isset( $content_title_description['description'] ) ) ? $content_title_description['description'] : '';

$cta_buttons           = ( isset( $acf_field['section_cta_buttons'] ) ) ? $acf_field['section_cta_buttons'] : '';
$buttons_alignment     = ( isset( $cta_buttons['cta_buttons_alignment'] ) ) ? $cta_buttons['cta_buttons_alignment'] : '';
$primary_link          = ( isset( $cta_buttons['cta_button_primary'] ) ) ? $cta_buttons['cta_button_primary']['cta_button']['link'] : '';
$primary_link_title    = ( ! empty( $primary_link ) ) ? $primary_link['title'] : '';
$primary_link_url      = ( ! empty( $primary_link ) ) ? $primary_link['url'] : '';
$primary_link_target   = ( ! empty( $primary_link ) ) ? $primary_link['target'] : '_self';
$secondary_link        = ( isset( $cta_buttons['cta_button_secondary'] ) ) ? $cta_buttons['cta_button_secondary']['cta_button']['link'] : '';
$secondary_link_title  = ( ! empty( $secondary_link ) ) ? $secondary_link['title'] : '';
$secondary_link_url    = ( ! empty( $secondary_link ) ) ? $secondary_link['url'] : '';
$secondary_link_target = ( ! empty( $secondary_link ) ) ? $secondary_link['target'] : '_self';

$content_position_class = '';
$buttons_position_class = '';

if ( $content_position && 'center' === $content_position ) {
	$content_position_class .= ' text-center';
}

if ( $buttons_alignment && 'center' === $buttons_alignment ) {
	$buttons_position_class .= ' justify-content-center';
}
?>

<?php if ( $section_title || $section_description || $primary_link_url || $secondary_link_url || false ) : ?>
	<div class="popup-content">
		<?php if ( $section_title || $section_description ) : ?>
			<div class="<?php echo esc_attr( $content_position_class ); ?>">
				<?php if ( $section_title ) : ?>
					<div class="popup-content-title">
						<?php echo esc_textarea( $section_title ); ?>
					</div>
				<?php endif; ?>

				<?php if ( $section_description ) : ?>
					<div class="popup-content-description mt-5">
						<?php echo wp_kses( $section_description, true ); ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $primary_link_url || $secondary_link_url ) : ?>
			<div class="popup-content-links mt-8 <?php echo esc_attr( $buttons_position_class ); ?>">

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
	</div>
<?php endif; ?>

