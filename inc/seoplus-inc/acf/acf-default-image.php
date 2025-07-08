<?php

/**
 * Add default value to image field
 *
 * @param array $field - the field array containing all settings.
 */
function add_default_value_to_image_field( $field ) {
	acf_render_field_setting(
		$field,
		array(
			'label'        => __( 'Default Image', 'understrap' ),
			'instructions' => __( 'Appears when creating a new post', 'understrap' ),
			'type'         => 'image',
			'name'         => 'default_value',
		)
	);
}
add_action( 'acf/render_field_settings/type=image', 'add_default_value_to_image_field', 20 );


/**
 * Reset default image
 *
 * @param mixed $value - the value of the field.
 * @param int   $post_id - the post ID for this field.
 * @param array $field - the field array containing all settings.
 */
function reset_default_image( $value, $post_id, $field ) {

	// Check if array offset exists. Sets the default state.
	if ( ! array_key_exists( 'default_value', $field ) ) :
		$field['default_value'] = '';
	endif;

	if ( ! $value && $field['default_value'] ) {
		$value = $field['default_value'];
	}
	return $value;
}
add_filter( 'acf/load_value/type=image', 'reset_default_image', 10, 3 );
