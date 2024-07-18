<?php
/**
 * Component Slider Images.
 *
 * @package Understrap
 */

$acf_field                = ( isset( $args['acf-field'] ) ) ? $args['acf-field'] : '';
$conten_title_description = ( isset( $acf_field['slider_images_title_description'] ) ) ? $acf_field['slider_images_title_description'] : '';
$content_position         = ( isset( $conten_title_description['content_position'] ) ) ? $conten_title_description['content_position'] : '';
$section_title            = ( isset( $conten_title_description['title'] ) ) ? $conten_title_description['title'] : '';
$section_title_tag        = ( isset( $conten_title_description['title_tag'] ) ) ? $conten_title_description['title_tag'] : '';
$section_description      = ( isset( $conten_title_description['description'] ) ) ? $conten_title_description['description'] : '';


$cta_buttons              = ( isset( $acf_field['slider_images_cta_buttons'] ) ) ? $acf_field['slider_images_cta_buttons'] : '';
$buttons_alignment        = ( isset( $cta_buttons['cta_buttons_alignment'] ) ) ? $cta_buttons['cta_buttons_alignment'] : '';
$primary_link             = ( isset( $cta_buttons['cta_button_primary'] ) ) ? $cta_buttons['cta_button_primary']['cta_button']['link'] : '';
$primary_link_title       = ( ! empty( $primary_link ) ) ? $primary_link['title'] : '';
$primary_link_url         = ( ! empty( $primary_link ) ) ? $primary_link['url'] : '';
$primary_link_target      = ( ! empty( $primary_link ) ) ? $primary_link['target'] : '_self';
$secondary_link           = ( isset( $cta_buttons['cta_button_secondary'] ) ) ? $cta_buttons['cta_button_secondary']['cta_button']['link'] : '';
$secondary_link_title     = ( ! empty( $secondary_link ) ) ? $secondary_link['title'] : '';
$secondary_link_url       = ( ! empty( $secondary_link ) ) ? $secondary_link['url'] : '';
$secondary_link_target    = ( ! empty( $secondary_link ) ) ? $secondary_link['target'] : '_self';
$buttons_position_class   = '';

$slider_layout                = ( isset( $acf_field['slider_images_layout'] ) ) ? $acf_field['slider_images_layout'] : '';
$slider_items                 = ( isset( $acf_field['slider_images_items'] ) ) ? $acf_field['slider_images_items'] : '';
$slider_slides_number_desktop = ( isset( $acf_field['slider_images_slides_number_desktop'] ) ) ? $acf_field['slider_images_slides_number_desktop'] : '4';
$slider_slides_number_tablet  = ( isset( $acf_field['slider_images_slides_number_tablet'] ) ) ? $acf_field['slider_images_slides_number_tablet'] : '3';
$slider_slides_number_mobile  = ( isset( $acf_field['slider_images_slides_number_mobile'] ) ) ? $acf_field['slider_images_slides_number_mobile'] : '1';

$extra_class              = ( isset( $args['class'] ) ) ? $args['class'] : '';
$page_id                  = ( isset( $args['page-id'] ) ) ? $args['page-id'] : '';
$unique_key               = ( isset( $args['unique-key'] ) ) ? $args['unique-key'] : '';
$content_layout_class     = 'col-12';
$content_position_class   = '';


// ACF component settings.
$component_setting = ( isset( $acf_field['additional_settings'] ) ) ? $acf_field['additional_settings'] : '';

// Default variables.
$component_extra_class       = '';
$component_extra_id          = '';
$component_id                = '';
$component_unique_class      = '';
$component_class_list        = '';
$slider_class_list           = '';
$slider_layout_class_list    = '';
$slider_container_class_list = '';

if ( $content_position && 'center' === $content_position ) {
	$content_layout_class    = 'col-xl-8';
	$content_position_class .= ' text-center';
}

if ( $section_title || $section_description ) {
	$slider_class_list .= ' mt-15';
}


if ( $buttons_alignment && 'center' === $buttons_alignment ) {
	$buttons_position_class .= ' justify-content-center';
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

		<?php if ( $section_title || $section_description || $primary_link_url || $secondary_link_url ) : ?>
			<div class="container">
				<div class="row">
					<div class="<?php echo esc_attr( $content_layout_class ); ?> m-auto">

						<?php if ( $section_title || $section_description ) : ?>
							<div class="<?php echo esc_attr( $content_position_class ); ?>">
								<?php if ( $section_title ) : ?>
									<<?php echo esc_attr( $section_title_tag ); ?> class="slider-images-title fs-2 <?php echo esc_attr( $class_list_arr['heading-color'] ); ?>">
										<?php echo esc_textarea( $section_title ); ?>
									</<?php echo esc_attr( $section_title_tag ); ?>>
								<?php endif; ?>

								<?php if ( $section_description ) : ?>
									<div class="slider-images-text mt-8 <?php echo esc_attr( $class_list_arr['text-color'] ); ?>">
										<?php echo wp_kses( $section_description, true ); ?>
									</div>
								<?php endif; ?>
							</div>
						<?php endif; ?>

						<?php if ( $primary_link_url || $secondary_link_url ) : ?>
							<div class="slider-images-links d-flex flex-wrap mt-8 <?php echo esc_attr( $buttons_position_class ); ?>">

								<?php if ( $primary_link_url ) : ?>	
									<a 
										href="<?php echo esc_url( $primary_link_url ); ?>" 
										class="btn-alt-primary mb-3 me-md-2 w-100 w-md-auto order-1 order-md-0""
										target="<?php echo esc_attr( $primary_link_target ); ?>"
										>
										<span><?php echo esc_textarea( $primary_link_title ); ?></span>
									</a>
								<?php endif; ?>

								<?php if ( $secondary_link_url ) : ?>
									<a 
										href="<?php echo esc_url( $secondary_link_url ); ?>" 
										class="btn-alt-secondary mb-3 me-md-2 w-100 w-md-auto order-0 order-md-1"
										target="<?php echo esc_attr( $secondary_link_target ); ?>"
										>
										<span><?php echo esc_textarea( $secondary_link_title ); ?></span>
									</a>
								<?php endif; ?>
							</div>
						<?php endif; ?>

					</div>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( $slider_items ) : ?>
			<div class="slider-images-swiper <?php echo esc_attr( $slider_class_list ); ?>">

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
				<div class="swiper-button-prev d-none d-md-flex"></div>
				<div class="swiper-button-next d-none d-md-flex"></div>
			</div>
		<?php endif; ?>
	</div>
<?php endif; ?>
