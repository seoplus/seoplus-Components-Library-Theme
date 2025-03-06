<?php
/**
 * Section Tab
 *
 * @package Understrap
 */

$acf_field = ( isset( $args['acf-field'] ) ) ? $args['acf-field'] : '';

$logo_grid        = ( isset( $acf_field['logo_grid'] ) ) ? $acf_field['logo_grid'] : '';
$logo_grid_type   = ( isset( $logo_grid['type'] ) ) ? $logo_grid['type'] : '';
$logo_grid_images = ( isset( $logo_grid['images'] ) ) ? $logo_grid['images'] : '';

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
	class="logo-grid-wrap pt-18 pb-12 <?php echo esc_attr( $extra_class . ' ' . $component_class_list ); ?>"
	id="<?php echo esc_attr( $component_extra_id ); ?>"
	>

	<?php require dirname( __FILE__ ) . '/block-title-description-buttons.php'; ?>

	<?php if ( 'slider' === $logo_grid_type && ! empty( $logo_grid_images ) ) : ?>
		<!-- Start Logo Grid Slider -->
		<div class="logo-grid-slider-wrap overflow-hidden <?php echo esc_attr( $component_spacing_class ); ?>">
			<div class="marquee js-marquee">
				<div class="marquee-container d-inline-flex align-items-center">
					<?php for ( $i = 0; $i < 3; $i++ ) : ?>
						<?php foreach ( $logo_grid_images as $key => $image ) : ?>
							<div class="me-5">
								<img 
									src="<?php echo esc_url( $image['url'] ); ?>" 
									alt="<?php echo esc_url( $image['alt'] ); ?>"
									class="logo-grid-image"
									>
							</div>
						<?php endforeach; ?>
					<?php endfor; ?>
				</div>
			</div>
		</div>
		<!-- End Logo Grid Slider -->
	<?php elseif ( ! empty( $logo_grid_images ) ) : ?>
		<!-- Start Logo Grid Boxed -->
		<div class="logo-grid-boxed-wrap <?php echo esc_attr( $component_spacing_class ); ?>">
			<div class="container">
				<div class="d-flex flex-wrap justify-content-center align-items-center">

					<?php foreach ( $logo_grid_images as $key => $image ) : ?>
						<div class="mx-3 mb-4">
							<img 
								src="<?php echo esc_url( $image['url'] ); ?>" 
								alt="<?php echo esc_url( $image['alt'] ); ?>"
								class="logo-grid-image"
								>
						</div>
					<?php endforeach; ?>

				</div>
			</div>
		</div>
		<!-- End Logo Grid Boxed -->
	<?php endif; ?>
</div>
