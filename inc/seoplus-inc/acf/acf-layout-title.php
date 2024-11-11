<?php

/**
 * ACF Flexible Content Layout Title
 *
 * @param string $title - The layout title.
 * @param array  $field - The field settings.
 * @param array  $layout - The layout settings.
 * @param int    $i - The layout index.
 *
 * @return string
 */
function my_acf_fields_flexible_content_layout_title( $title, $field, $layout, $i ) {

	// Display thumbnail image if available.
	$image = get_sub_field( 'image' );
	if ( $image ) {
		$thumbnail_url = esc_url( $image['sizes']['thumbnail'] );
		$title        .= '<div class="thumbnail"><img src="' . $thumbnail_url . '" height="36" alt="Thumbnail" /></div>';
	}

	// Append layout title from the text sub field if available.
	$layout_title = get_sub_field( 'layout_title' );
	if ( $layout_title ) {
		$title .= ' - <b>' . esc_html( $layout_title ) . '</b>';
	}

	// Append layout title from additional settings if available.
	$additional_settings = get_sub_field( 'additional_settings' ) ?: get_sub_field( 'additional_setting' );

	if ( $additional_settings && ! empty( $additional_settings['layout_title'] ) ) {
		$title .= ' - <b>' . esc_html( $additional_settings['layout_title'] ) . '</b>';
	}

	return $title;
}

add_filter( 'acf/fields/flexible_content/layout_title', 'my_acf_fields_flexible_content_layout_title', 10, 4 );
