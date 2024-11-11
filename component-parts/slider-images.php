<?php
/**
 * Component Slider Images.
 *
 * @package Understrap
 */

$acf_field     = ( isset( $args['acf-field'] ) ) ? $args['acf-field'] : '';

$slider_images                = ( isset( $acf_field['slider_images'] ) ) ? $acf_field['slider_images'] : '';
$slider_layout                = ( isset( $slider_images['layout'] ) ) ? $slider_images['layout'] : '';
$slider_items                 = ( isset( $slider_images['items'] ) ) ? $slider_images['items'] : '';
$slider_slides_number_desktop = ( isset( $slider_images['slides_number_desktop'] ) ) ? $slider_images['slides_number_desktop'] : '4';
$slider_slides_number_tablet  = ( isset( $slider_images['slides_number_tablet'] ) ) ? $slider_images['slides_number_tablet'] : '3';
$slider_slides_number_mobile  = ( isset( $slider_images['slides_number_mobile'] ) ) ? $slider_images['slides_number_mobile'] : '1';

$extra_class = ( isset( $args['class'] ) ) ? $args['class'] : '';
$page_id     = ( isset( $args['page-id'] ) ) ? $args['page-id'] : '';
$unique_key  = ( isset( $args['unique-key'] ) ) ? $args['unique-key'] : '';


// ACF component settings.
$component_setting = ( isset( $acf_field['additional_settings'] ) ) ? $acf_field['additional_settings'] : '';

// Default variables.
$component_extra_class       = '';
$component_extra_id          = '';
$component_id                = '';
$component_unique_class      = '';
$component_class_list        = '';
$slider_layout_class_list    = '';
$slider_container_class_list = '';
$component_spacing_class     = '';

// Component Class if block has Title and Description.
if ( isset( $acf_field['section_title_description']['title'] ) || isset( $acf_field['section_title_description']['description'] ) ) {
	$component_spacing_class .= ' mt-15';
}

// Slider layout classes.
if ( 'mixed' === $slider_layout ) {
	$slider_layout_class_list .= ' slider-images-swiper-no-overflow';
}

if ( 'full-width' === $slider_layout ) {
	$slider_container_class_list .= ' container-fluid px-0';
} else {
	$slider_container_class_list .= ' container';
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

<?php if ( $acf_field ) : ?>
	<div 
		class="slider-images-wrap pt-16 pb-7 <?php echo esc_attr( $extra_class . ' ' . $component_class_list ); ?>"
		id="<?php echo esc_attr( $component_extra_id ); ?>"
		>

		<?php require dirname( __FILE__ ) . '/block-title-description-buttons.php'; ?>

		<?php if ( $slider_items ) : ?>
			<div class="slider-images-swiper <?php echo esc_attr( $component_spacing_class ); ?>">

				<div class="<?php echo esc_attr( $slider_container_class_list ); ?>">
					<div 
						class="swiper js-slider-images <?php echo esc_attr( $slider_layout_class_list ); ?>"
						data-desktop="<?php echo esc_attr( $slider_slides_number_desktop ); ?>"
						data-tablet="<?php echo esc_attr( $slider_slides_number_tablet ); ?>"
						data-mobile="<?php echo esc_attr( $slider_slides_number_mobile ); ?>"
						>

						<!-- Additional required wrapper -->
						<div class="swiper-wrapper">
							<?php foreach ( $slider_items as $key => $items ) : ?>
								<div class="swiper-slide">
									<img 
										src="<?php echo esc_url( $items['url'] ); ?>"
										class="rounded-2"
										alt="<?php echo esc_url( $items['alt'] ); ?>"
										>
								</div>
							<?php endforeach; ?>
						</div>

						<!-- If we need pagination -->
						<div class="swiper-pagination mt-12"></div>
					</div>
				</div>

				<!-- If we need navigation buttons -->
				<div class="swiper-button-prev swiper-button-custom d-none d-md-flex"></div>
				<div class="swiper-button-next swiper-button-custom d-none d-md-flex"></div>
			</div>
		<?php endif; ?>
	</div>
<?php endif; ?>
