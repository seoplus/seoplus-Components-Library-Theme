<?php
	add_filter( 'acf/fields/flexible_content/layout_title', 'my_acf_fields_flexible_content_layout_title', 10, 4 );
function my_acf_fields_flexible_content_layout_title( $title, $field, $layout, $i ) {

	// Display thumbnail image.
	if ( $image = get_sub_field( 'image' ) ) {
		$title .= '<div class="thumbnail"><img src="' . esc_url( $image['sizes']['thumbnail'] ) . '" height="36px" /></div>';
	}

	// load text sub field.
	if ( $text = get_sub_field( 'layout_title' ) ) {
		$title .= ' - <b>' . esc_html( $text ) . '</b>';
	}

	// load text sub field from clone.
	if ( get_sub_field( 'additional_settings' ) ) {
		$text = get_sub_field( 'additional_settings' )['layout_title'];

		if ( $text ) {
			$title .= ' - <b>' . esc_html( $text ) . '</b>';
		}
	}

	return $title;
}

