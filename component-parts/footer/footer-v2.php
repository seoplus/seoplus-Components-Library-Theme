<?php
/**
 * Footer V2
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

$section_2_args = array(
	'section_options'        => $footer_section_2,
	'heading_color_class'    => $heading_color_class,
	'text_color_class'       => $text_color_class,
	'links_color_class'      => $links_color_class,
	'navigation_color_class' => $navigation_color_class,
);

$section_3_args = array(
	'section_options'        => $footer_section_3,
	'heading_color_class'    => $heading_color_class,
	'text_color_class'       => $text_color_class,
	'links_color_class'      => $links_color_class,
	'navigation_color_class' => $navigation_color_class,
);

$section_4_args = array(
	'section_options'        => $footer_section_4,
	'heading_color_class'    => $heading_color_class,
	'text_color_class'       => $text_color_class,
	'links_color_class'      => $links_color_class,
	'navigation_color_class' => $navigation_color_class,
);
?>

<div class="row">
	<div class="col-lg-3">
		<?php get_template_part( '/component-parts/footer/footer-section-content', '', $section_1_args ); ?>
	</div>

	<div class="col-lg-3 mt-6 mt-lg-0">
		<?php get_template_part( '/component-parts/footer/footer-section-content', '', $section_2_args ); ?>
	</div>

	<div class="col-lg-3 mt-6 mt-lg-0">
		<?php get_template_part( '/component-parts/footer/footer-section-content', '', $section_3_args ); ?>
	</div>

	<div class="col-lg-3 mt-6 mt-lg-0">
		<?php get_template_part( '/component-parts/footer/footer-section-content', '', $section_4_args ); ?>
	</div>
</div>
