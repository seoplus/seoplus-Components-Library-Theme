<?php
/**
 * Component Cards + Image + Text.
 *
 * @package Understrap
 */

$acf_field                = ( isset( $args['acf-field'] ) ) ? $args['acf-field'] : '';
$conten_title_description = ( isset( $acf_field['section_title_description'] ) ) ? $acf_field['section_title_description'] : '';
$content_position         = ( isset( $conten_title_description['content_position'] ) ) ? $conten_title_description['content_position'] : '';
$section_title            = ( isset( $conten_title_description['title'] ) ) ? $conten_title_description['title'] : '';
$section_title_tag        = ( isset( $conten_title_description['title_tag'] ) ) ? $conten_title_description['title_tag'] : '';
$section_description      = ( isset( $conten_title_description['description'] ) ) ? $conten_title_description['description'] : '';

$cta_buttons              = ( isset( $acf_field['section_cta_buttons'] ) ) ? $acf_field['section_cta_buttons'] : '';
$buttons_alignment        = ( isset( $cta_buttons['cta_buttons_alignment'] ) ) ? $cta_buttons['cta_buttons_alignment'] : '';
$primary_link             = ( isset( $cta_buttons['cta_button_primary'] ) ) ? $cta_buttons['cta_button_primary']['cta_button']['link'] : '';
$primary_link_title       = ( ! empty( $primary_link ) ) ? $primary_link['title'] : '';
$primary_link_url         = ( ! empty( $primary_link ) ) ? $primary_link['url'] : '';
$primary_link_target      = ( ! empty( $primary_link ) ) ? $primary_link['target'] : '_self';
$secondary_link           = ( isset( $cta_buttons['cta_button_secondary'] ) ) ? $cta_buttons['cta_button_secondary']['cta_button']['link'] : '';
$secondary_link_title     = ( ! empty( $secondary_link ) ) ? $secondary_link['title'] : '';
$secondary_link_url       = ( ! empty( $secondary_link ) ) ? $secondary_link['url'] : '';
$secondary_link_target    = ( ! empty( $secondary_link ) ) ? $secondary_link['target'] : '_self';

$form_image_content_type          = ( isset( $acf_field['form_image_content_type'] ) ) ? $acf_field['form_image_content_type'] : '';
$form_image_content_position      = ( isset( $acf_field['form_image_content_position'] ) ) ? $acf_field['form_image_content_position'] : '';
$form_image_content_form          = ( isset( $acf_field['form_image_content_form'] ) ) ? $acf_field['form_image_content_form'] : '';
$form_image_content_image         = ( isset( $acf_field['form_image_content_image'] ) ) ? $acf_field['form_image_content_image'] : '';
$form_image_content_image_url     = ( ! empty( $form_image_content_image ) ) ? $form_image_content_image['url'] : '';
$form_image_content_image_alt     = ( ! empty( $form_image_content_image ) ) ? $form_image_content_image['alt'] : '';
$form_image_content_video         = ( isset( $acf_field['form_image_content_video'] ) ) ? $acf_field['form_image_content_video'] : '';
$form_image_content_content       = ( isset( $acf_field['form_image_content_title_description'] ) ) ? $acf_field['form_image_content_title_description'] : '';
$form_image_content_content_tag   = ( isset( $form_image_content_content ) ) ? $form_image_content_content['title_tag'] : '';
$form_image_content_content_title = ( isset( $form_image_content_content ) ) ? $form_image_content_content['title'] : '';
$form_image_content_content_descr = ( isset( $form_image_content_content ) ) ? $form_image_content_content['description'] : '';

// Extra Classes.
$extra_class              = ( isset( $args['class'] ) ) ? $args['class'] : '';
$page_id                  = ( isset( $args['page-id'] ) ) ? $args['page-id'] : '';
$unique_key               = ( isset( $args['unique-key'] ) ) ? $args['unique-key'] : '';
$content_layout_class     = 'col-12';
$content_position_class   = '';
$buttons_position_class   = '';
$cards_layout_item_class  = '';
$cards_item_class         = '';
$extra_class_image        = '';
$extra_class_text         = '';
$extra_class_form         = '';

// ACF component settings.
$component_setting = ( isset( $acf_field['additional_settings'] ) ) ? $acf_field['additional_settings'] : '';

// Default variables.
$component_extra_class  = '';
$component_extra_id     = '';
$component_id           = '';
$component_unique_class = '';
$component_class_list   = '';

if ( $content_position && 'center' === $content_position ) {
	$content_layout_class    = 'col-xl-8';
	$content_position_class .= ' text-center';
}

if ( $buttons_alignment && 'center' === $buttons_alignment ) {
	$buttons_position_class .= ' justify-content-center';
}

if ( 'form-right' === $form_image_content_position ) {
	$extra_class_image .= 'order-lg-0';
	$extra_class_form  .= 'order-lg-1';
} else {
	$extra_class_image .= 'order-lg-1';
	$extra_class_form  .= 'order-lg-0';
}

if ( ! empty( $component_setting ) ) {

	// Create unique class.
	$page_id_md5            = substr( md5( $page_id ), 0, 5 );
	$component_unique_class = "component-{$page_id_md5}-{$unique_key}";

	// Register component styles.
	register_component_general_styles( $component_setting, $component_unique_class );

	// Component colors classes.
	$class_list_arr        = get_component_class_list( $component_setting );
	$background_color_class = $class_list_arr['background'];
	$component_extra_class = $class_list_arr['css-class'];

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
	class="form-image-content-wrap py-18 <?php echo esc_attr( $extra_class . ' ' . $component_class_list ); ?>" 
	id="<?php echo esc_attr( $component_extra_id ); ?>"
	>

	<div class="container">
		<?php if ( $conten_title_description ) : ?>
			<div class="row">
				<div class="<?php echo esc_attr( $content_layout_class ); ?> m-auto">
					<div class="<?php echo esc_attr( $content_position_class ); ?>">
						<?php if ( $section_title ) : ?>
							<<?php echo esc_attr( $section_title_tag ); ?> class="section-title fs-2 <?php echo esc_attr( $class_list_arr['heading-color'] ); ?>">
								<?php echo esc_textarea( $section_title ); ?>
							</<?php echo esc_attr( $section_title_tag ); ?>>
						<?php endif; ?>

						<?php if ( $section_description ) : ?>
							<div class="section-description mt-8 <?php echo esc_attr( $class_list_arr['text-color'] ); ?>">
								<?php echo wp_kses( $section_description, true ); ?>
							</div>
						<?php endif; ?>

						<?php if ( $primary_link_url || $secondary_link_url ) : ?>
							<div class="section-links d-flex flex-wrap mt-8 <?php echo esc_attr( $buttons_position_class ); ?>">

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

		<div class="form-image-content mt-13">
			<div class="row d-flex flex-wrap">

				<div class="col-lg-6 <?php echo esc_attr( $extra_class_image ); ?>">
					<?php if ( 'image' === $form_image_content_type ) : ?>
						<div class="form-image-content-img">
							<img 
								src="<?php echo esc_url( $form_image_content_image_url ); ?>" 
								alt="<?php echo esc_url( $form_image_content_image_alt ); ?>" 
								class="img-fluid rounded-2"
							>
						</div>
					<?php elseif ( 'video' === $form_image_content_type ) : ?>
						<div class="form-image-content-video">
							<div class="ratio ratio-16x9">
								<?php echo $form_image_content_video; ?>
							</div>
						</div>
					<?php elseif ( 'content' === $form_image_content_type ) : ?>
						<div class="form-image-content-content">
							<?php if ( $form_image_content_content_title ) : ?>
								<<?php echo esc_attr( $form_image_content_content_tag ); ?> class="section-title fs-4">
									<?php echo esc_textarea( $form_image_content_content_title ); ?>
								</<?php echo esc_attr( $form_image_content_content_tag ); ?>>
							<?php endif; ?>

							<?php if ( $form_image_content_content_descr ) : ?>
								<div class="section-description mt-3">
									<?php echo wp_kses( $form_image_content_content_descr, true ); ?>
								</div>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>	

				<div class="col-lg-6 d-flex flex-column justify-content-center <?php echo esc_attr( $extra_class_form ); ?>">
					<?php if ( $form_image_content_form ) : ?>
						<div class="form-image-content-form mt-8 mt-lg-0 p-5 p-md-8">
							<?php echo do_shortcode( $form_image_content_form ); ?>
						</div>
					<?php endif; ?>
				</div>
			</div> <!-- .row -->
		</div> <!-- .form-image-content -->
	</div> <!-- .container -->
</div> <!-- .-wrap -->

