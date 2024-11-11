<?php
/**
 * Component Cards + Image + Text.
 *
 * @package Understrap
 */

$acf_field = ( isset( $args['acf-field'] ) ) ? $args['acf-field'] : '';

$form_image_content               = ( isset( $acf_field['form_image_content'] ) ) ? $acf_field['form_image_content'] : '';
$form_image_content_type          = ( isset( $form_image_content['type'] ) ) ? $form_image_content['type'] : '';
$form_image_content_position      = ( isset( $form_image_content['position'] ) ) ? $form_image_content['position'] : '';
$form_image_content_form          = ( isset( $form_image_content['form'] ) ) ? $form_image_content['form'] : '';
$form_image_content_image         = ( isset( $form_image_content['image'] ) ) ? $form_image_content['image'] : '';
$form_image_content_image_url     = ( ! empty( $form_image_content_image ) ) ? $form_image_content_image['url'] : '';
$form_image_content_image_alt     = ( ! empty( $form_image_content_image ) ) ? $form_image_content_image['alt'] : '';
$form_image_content_video         = ( isset( $form_image_content['video'] ) ) ? $form_image_content['video'] : '';
$form_image_content_content       = ( isset( $form_image_content['title_description'] ) ) ? $form_image_content['title_description'] : '';
$form_image_content_content_tag   = ( isset( $form_image_content_content ) ) ? $form_image_content_content['title_tag'] : '';
$form_image_content_content_title = ( isset( $form_image_content_content ) ) ? $form_image_content_content['title'] : '';
$form_image_content_content_descr = ( isset( $form_image_content_content ) ) ? $form_image_content_content['description'] : '';

// Extra Classes.
$extra_class             = ( isset( $args['class'] ) ) ? $args['class'] : '';
$page_id                 = ( isset( $args['page-id'] ) ) ? $args['page-id'] : '';
$unique_key              = ( isset( $args['unique-key'] ) ) ? $args['unique-key'] : '';
$content_layout_class    = 'col-12';
$content_position_class  = '';
$buttons_position_class  = '';
$cards_layout_item_class = '';
$cards_item_class        = '';
$extra_class_image       = '';
$extra_class_text        = '';
$extra_class_form        = '';

// ACF component settings.
$component_setting = ( isset( $acf_field['additional_settings'] ) ) ? $acf_field['additional_settings'] : '';

// Default variables.
$component_extra_class   = '';
$component_extra_id      = '';
$component_id            = '';
$component_unique_class  = '';
$component_class_list    = '';
$component_spacing_class = '';

if ( isset( $acf_field['section_title_description']['title'] ) || isset( $acf_field['section_title_description']['description'] ) ) {
	$component_spacing_class .= ' mt-13';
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

	<?php require dirname( __FILE__ ) . '/block-title-description-buttons.php'; ?>

	<div class="container">
		<div class="form-image-content <?php echo esc_attr( $component_spacing_class ); ?>">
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
