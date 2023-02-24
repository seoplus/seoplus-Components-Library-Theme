<?php
/**
 * Top Banner Notification
 *
 * @package Understrap
 * phpcs:disable WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

// Stop if ACF not exists.
if ( ! class_exists( 'ACF' ) ) {
	return;
}

// ACF options.
$top_banenr_type       = get_field( 'top_banner_type', 'option' );
$top_banner_icon       = get_field( 'top_banner_icon_sp_select_icon', 'options' );
$top_banner_message    = get_field( 'top_banner_message', 'options' );
$top_banner_phone      = get_field( 'top_banner_phone_phone_number', 'options' );
$top_banner_email      = get_field( 'top_banner_email', 'options' );
$top_banner_phone_href = convert_phone_to_href( $top_banner_phone );

// ACF component settings.
$component_field_obj = get_field_object( 'top_banner_settings', 'options' );
$component_setting   = get_field( 'top_banner_settings', 'options' );

// Default variables.
$component_extra_class  = '';
$component_extra_id     = '';
$component_id           = '';
$component_unique_class = '';
$component_class_list   = '';
$links_color_class      = '';

if ( ! empty( $component_setting ) ) {

	// Register component styles.
	$component_id           = $component_field_obj['ID'];
	$component_unique_class = "component-{$component_id}";

	register_component_general_styles( $component_setting, $component_unique_class );

	// Component colors classes.
	$class_list_arr        = get_component_class_list( $component_setting );
	$component_extra_class = $class_list_arr['css-class'];
	$text_color_class      = $class_list_arr['text-color'];
	$bg_color_class        = $class_list_arr['background-color'];
	$border_color_class    = $class_list_arr['border-color'];
	$links_color_class     = $class_list_arr['links-color'];

	// Generate classes list.
	$component_class_list = array(
		$component_unique_class,
		$component_extra_class,
		$text_color_class,
		$bg_color_class,
		$border_color_class,
	);

	$component_class_list = implode( ' ', array_filter( $component_class_list ) );

	// Component ID.
	$component_extra_id = get_component_general_css_id( $component_setting );
}
?>

<?php if ( $top_banenr_type && 'disable' !== $top_banenr_type ) : ?>
	<?php include dirname( __FILE__ ) . "/top-banner/top-banner-${top_banenr_type}.php"; ?>
	<?php
endif;
