<?php
/**
 * Slider with Testimonials
 *
 * @package Understrap
 */

$acf_field = ( isset( $args['acf-field'] ) ) ? $args['acf-field'] : '';

$slider_items                 = ( isset( $acf_field['slider_testimonials_items'] ) ) ? $acf_field['slider_testimonials_items'] : '';
$slider_settings              = ( isset( $acf_field['slider_testimonials'] ) ) ? $acf_field['slider_testimonials'] : '';
$slider_items_type            = ( isset( $slider_settings['type'] ) ) ? $slider_settings['type'] : '';
$slider_slides_number_desktop = ( isset( $slider_settings['slides_number_desktop'] ) ) ? $slider_settings['slides_number_desktop'] : '2';
$slider_slides_number_tablet  = ( isset( $slider_settings['slides_number_tablet'] ) ) ? $slider_settings['slides_number_tablet'] : '2';
$slider_slides_number_mobile  = ( isset( $slider_settings['slides_number_mobile'] ) ) ? $slider_settings['slides_number_mobile'] : '1';

$extra_class            = ( isset( $args['class'] ) ) ? $args['class'] : '';
$page_id                = ( isset( $args['page-id'] ) ) ? $args['page-id'] : '';
$unique_key             = ( isset( $args['unique-key'] ) ) ? $args['unique-key'] : '';

// ACF component settings.
$component_setting = ( isset( $acf_field['additional_settings'] ) ) ? $acf_field['additional_settings'] : '';

// Default variables.
$component_extra_class   = '';
$component_extra_id      = '';
$component_id            = '';
$component_unique_class  = '';
$component_class_list    = '';
$component_spacing_class = '';
$slide_layout_item_class = '';

if ( isset( $acf_field['section_title_description']['title'] ) || isset( $acf_field['section_title_description']['description'] ) ) {
	$component_spacing_class .= ' mt-10';
}

switch ( $slider_items_type ) {
	case 'with-background':
		$slide_layout_item_class .= ' slider-testimonials-slide-has-bg';
		break;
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
		class="slider-testimonials-wrap pt-18 pb-12 <?php echo esc_attr( $extra_class . ' ' . $component_class_list ); ?>"
		id="<?php echo esc_attr( $component_extra_id ); ?>"
		>

		<?php require dirname( __FILE__ ) . '/block-title-description-buttons.php'; ?>

		<?php if ( $slider_items ) : ?>
			<div class="slider-testimonials-swiper <?php echo esc_attr( $component_spacing_class ); ?>">
				<div class="container">
					<div 
						class="swiper js-slider-testimonials"
						data-desktop="<?php echo esc_attr( $slider_slides_number_desktop ); ?>"
						data-tablet="<?php echo esc_attr( $slider_slides_number_tablet ); ?>"
						data-mobile="<?php echo esc_attr( $slider_slides_number_mobile ); ?>"
						>

						<!-- Additional required wrapper -->
						<div class="swiper-wrapper">
							<?php foreach ( $slider_items as $key => $items ) : ?>

								<?php
									$default_photo = get_images_path() . 'default-author.png';
									$user_photo    = ( isset( $items['user_photo']['url'] ) ) ? $items['user_photo']['url'] : $default_photo;
									$rating        = ( isset( $items['rating'] ) ) ? $items['rating'] : 0;
									$feedback      = ( isset( $items['feedback'] ) ) ? $items['feedback'] : '';
									$user_name     = ( isset( $items['user_name'] ) ) ? $items['user_name'] : '';
									$company_name  = ( isset( $items['company_name'] ) ) ? $items['company_name'] : '';
									$job_position  = ( isset( $items['job_position'] ) ) ? $items['job_position'] : '';

									$rating_full_stars  = floor( $rating );
									$rating_half_star   = ( $rating - $rating_full_stars >= 0.5 ) ? true : false;
									$rating_empty_stars = 5 - $rating_full_stars - ( $rating_half_star ? 1 : 0 );
								?>

								<div class="swiper-slide">
									<div class="slider-testimonials-slide p-8 rounded-2 <?php echo esc_attr( $slide_layout_item_class ); ?>">
										<div class="slider-testimonials-slide-img">
											<img 
												src="<?php echo esc_url( $user_photo ); ?>" 
												alt=""
												>
										</div>

										<?php if ( $rating ) : ?>
											<div class="slider-testimonials-slide-rating mt-5">
												<?php for ( $i = 0; $i < $rating_full_stars; $i++ ) : ?>
													<i class="bi bi-star-fill"></i>
												<?php endfor; ?>

												<?php if ( $rating_half_star ) : ?>
													<i class="bi bi-star-half"></i>
												<?php endif; ?>

												<?php for ( $i = 0; $i < $rating_empty_stars; $i++ ) : ?>
													<i class="bi bi-star"></i>
												<?php endfor; ?>
											</div>
										<?php endif; ?>

										<?php if ( $feedback ) : ?>
											<div class="slider-testimonials-slide-text mt-5">
												<?php echo esc_textarea( $feedback ); ?>
											</div>
										<?php endif; ?>

										<?php if ( $user_name ) : ?>
											<div class="slider-testimonials-slide-name mt-6">
												<?php echo $user_name; ?>
											</div>
										<?php endif; ?>

										<?php if ( $company_name || $job_position ) : ?>
											<div class="slider-testimonials-slide-position">
												<?php echo trim( $company_name . ', ' . $job_position, ', ' ); ?>
											</div>
										<?php endif; ?>
									</div>
								</div>
							<?php endforeach; ?>
						</div>

						<!-- If we need pagination -->
						<div class="swiper-pagination mt-12"></div>
					</div>
				</div>

				<div class="swiper-button-prev swiper-button-custom d-none d-md-flex"></div>
				<div class="swiper-button-next swiper-button-custom d-none d-md-flex"></div>
			</div>
		<?php endif; ?>
	</div>
<?php endif; ?>
