<?php
/**
 * Component Shortcode
 *
 * @package Understrap
 */

$acf_field = ( isset( $args['acf-field'] ) ) ? $args['acf-field'] : '';

// Shortcode Content.
$shortcode = ( isset( $acf_field['shortcode'] ) ) ? $acf_field['shortcode'] : '';

$extra_class = ( isset( $args['class'] ) ) ? $args['class'] : '';
$page_id     = ( isset( $args['page-id'] ) ) ? $args['page-id'] : '';
$unique_key  = ( isset( $args['unique-key'] ) ) ? $args['unique-key'] : '';

// ACF component settings.
$component_setting = ( isset( $acf_field['additional_settings'] ) ) ? $acf_field['additional_settings'] : '';

// Default variables.
$component_extra_class   = '';
$component_extra_id      = '';
$component_id            = '';
$component_unique_class  = '';
$component_class_list    = '';
$component_spacing_class = '';

// Component Class if block has Title and Description.
if ( isset( $acf_field['section_title_description']['title'] ) || isset( $acf_field['section_title_description']['description'] ) ) {
	$component_spacing_class .= ' mt-10';
}

// Component settings.
if ( ! empty( $component_setting ) ) {

	// Create unique class.
	$page_id_md5            = substr( md5( $page_id ), 0, 5 );
	$component_unique_class = "component-{$page_id_md5}-{$unique_key}";

	// Register component styles.
	register_component_general_styles( $component_setting, $component_unique_class );

	// Component colors classes.
	$class_list_arr         = get_component_class_list( $component_setting );
	$background_color_class = $class_list_arr['background'];
	$component_extra_class  = $class_list_arr['css-class'];

	// Generate classes list.
	$component_class_list = array(
		$component_unique_class,
		$background_color_class,
		$component_extra_class,
	);

	$component_class_list = implode( ' ', array_filter( $component_class_list ) );

	// Component ID.
	$component_extra_id = get_component_general_css_id( $component_setting );
}
?>
<div 
	class="shortcode-wrap pt-18 pb-12 <?php echo esc_attr( $extra_class . ' ' . $component_class_list ); ?>"
	id="<?php echo esc_attr( $component_extra_id ); ?>"
	>

	<?php require dirname( __FILE__ ) . '/block-title-description-buttons.php'; ?>

	<div class="container <?php echo esc_attr( $component_spacing_class ); ?>">
		<?php if ( $shortcode ) : ?>
			<div class="shortcode-item">
				<?php echo do_shortcode( $shortcode ); ?>
			</div>
		<?php endif; ?>
	</div>
</div>
