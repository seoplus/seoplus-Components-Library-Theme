<?php
/**
 * Gravity Forms
 *
 * @package SeoPlus
 */

if ( ! function_exists( 'custom_gform_required_asterisk' ) ) :
	/**
	 * Change the required field indicator from "(Required)" to "*"
	 *
	 * @param string $content The field content.
	 * @param object $field The field object.
	 * @param string $value The field value.
	 * @param int $lead_id The lead ID.
	 * @param int $form_id The form ID.
	 * @return string
	 */
	function custom_gform_required_asterisk( $content, $field, $value, $lead_id, $form_id ) {
		if ( $field->isRequired ) {
			$content = str_replace( '(Required)', '*', $content );
		}
		return $content;
	}
endif;

add_filter( 'gform_field_content', 'custom_gform_required_asterisk', 10, 5 );
