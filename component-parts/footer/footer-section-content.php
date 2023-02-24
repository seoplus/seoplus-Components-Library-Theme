<?php
/**
 * Footer Section Content
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! isset( $args['section_options'] ) || empty( $args['section_options'] ) ) {
	return;
}

$section_options        = $args['section_options'];
$heading_color_class    = ( $args['heading_color_class'] ) ? $args['heading_color_class'] : '';
$text_color_class       = ( $args['text_color_class'] ) ? $args['text_color_class'] : '';
$links_color_class      = ( $args['links_color_class'] ) ? $args['links_color_class'] : '';
$navigation_color_class = ( $args['navigation_color_class'] ) ? $args['navigation_color_class'] : '';
?>

<!-- Start Footer Section -->
<?php if ( ! empty( $section_options ) ) : ?>
	<?php foreach ( $section_options as $section ) : ?>
		<?php if ( 'heading' === $section['acf_fc_layout'] ) : ?>
			<strong class="main-footer-heading <?php echo esc_attr( $heading_color_class ); ?>">
				<?php echo wp_kses( $section['heading'], true ); ?>
			</strong>
		<?php endif; ?>

		<?php if ( 'textarea' === $section['acf_fc_layout'] ) : ?>
			<p class="main-footer-textarea <?php echo esc_attr( $text_color_class ); ?> mb-0">
				<?php echo wp_kses( $section['textarea'], true ); ?>
			</p>
		<?php endif; ?>

		<?php if ( 'links' === $section['acf_fc_layout'] ) : ?>
			<ul class="main-footer-links list-reset">
				<?php foreach ( $section['links'] as $link_item ) : ?>
					<?php
					if ( empty( $link_item ) && isset( $link_item['link'] ) ) {
						continue;
					}

						$link_url    = $link_item['link']['url'];
						$link_title  = $link_item['link']['title'];
						$link_target = ( $link_item['link']['target'] ) ? $link_item['link']['target'] : '_self';
					?>

					<li>
						<a 
							href="<?php echo esc_url( $link_url ); ?>" 
							target="<?php echo esc_attr( $link_target ); ?>"
							class="<?php echo esc_attr( $links_color_class ); ?>"
						>
							<?php echo esc_textarea( $link_title ); ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<?php if ( 'navigation' === $section['acf_fc_layout'] ) : ?>
			<ul class="main-footer-navigation list-reset">
				<?php foreach ( $section['navigation'] as $link_item ) : ?>
					<?php
					if ( empty( $link_item ) && isset( $link_item['navigation_link'] ) ) {
						continue;
					}

						$link_url    = $link_item['navigation_link']['url'];
						$link_title  = $link_item['navigation_link']['title'];
						$link_target = ( $link_item['navigation_link']['target'] ) ? $link_item['navigation_link']['target'] : '_self';
					?>

					<li>
						<a 
							href="<?php echo esc_url( $link_url ); ?>" 
							target="<?php echo esc_attr( $link_target ); ?>"
							class="<?php echo esc_attr( $navigation_color_class ); ?>"
						>
							<?php echo esc_textarea( $link_title ); ?> 
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<?php if ( 'spacer' === $section['acf_fc_layout'] ) : ?>
			<div class="main-footer-spacer d-block" style="height: <?php echo esc_attr( $section['spacer'] ); ?>px;"></div>
		<?php endif; ?>
	<?php endforeach; ?>
<?php endif; ?>
<!-- End Footer Section -->
