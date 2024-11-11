<?php
/**
 * Add Google Maps API key to ACF Google Maps field.
 *
 * @param array $api Google Maps API key.
 * @return array
 */
function my_acf_google_map_api( $api ){
	$google_maps_api_key = get_field( 'google_maps_api_key', 'options' );

	$api['key'] = $google_maps_api_key;
	return $api;
}
add_filter( 'acf/fields/google_map/api', 'my_acf_google_map_api' );

/**
 * Add Google Maps API key to ACF Google Maps field.
 */
function my_acf_init() {
	$google_maps_api_key = get_field( 'google_maps_api_key', 'options' );

	acf_update_setting( 'google_api_key', $google_maps_api_key );
}
add_action( 'acf/init', 'my_acf_init' );
