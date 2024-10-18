<?php

// Change Reuired text.
function custom_gform_required_asterisk( $content, $field, $value, $lead_id, $form_id ) {
	if ( $field->isRequired ) {
		$content = str_replace( '(Required)', '*', $content );
	}
	return $content;
}

add_filter( 'gform_field_content', 'custom_gform_required_asterisk', 10, 5 );
