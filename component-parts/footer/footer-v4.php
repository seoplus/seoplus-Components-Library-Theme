<?php
/**
 * Footer V3
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

// Stop if ACF not exists.
if ( ! class_exists( 'ACF' ) ) {
	return;
}

$section_1_args = array(
	'section_options'        => $footer_section_1,
	'heading_color_class'    => $heading_color_class,
	'text_color_class'       => $text_color_class,
	'links_color_class'      => $links_color_class,
	'navigation_color_class' => $navigation_color_class,
);
?>

<div class="row">
	<div class="offset-3 col-xl-6 text-center">
		<?php get_template_part( '/component-parts/footer/footer-section-content', '', $section_1_args ); ?>
	</div>
</div>
