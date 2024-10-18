<?php
/**
 * Section Video
 *
 * @package Understrap
 */

$acf_field     = ( isset( $args['acf-field'] ) ) ? $args['acf-field'] : '';
$image_default = get_field( 'default_image', 'options' );

// Content.
$popup_type        = ( isset( $acf_field['popup_type'] ) ) ? $acf_field['popup_type'] : '';
$popup_image_video = ( isset( $acf_field['popup_image_video'] ) ) ? $acf_field['popup_image_video'] : '';
$popup_position    = ( isset( $acf_field['popup_position'] ) ) ? $acf_field['popup_position'] : '';
$popup_video       = ( isset( $acf_field['popup_video'] ) ) ? $acf_field['popup_video'] : '';
$popup_image       = ( isset( $acf_field['popup_image'] ) ) ? $acf_field['popup_image'] : $image_default;
$popup_image_url   = ( isset( $popup_image['url'] ) ) ? $popup_image['url'] : '';
$popup_image_alt   = ( isset( $popup_image['alt'] ) ) ? $popup_image['alt'] : '';
$popup_form        = ( isset( $acf_field['popup_form'] ) ) ? $acf_field['popup_form'] : '';
$popup_form_text   = __( 'Select a Form Shortcode', 'understrap' );
$popup_attrs       = 'data-popup=""';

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
$container_wrap_class    = 'container';
$content_position_class  = '';
$component_spacing_class = '';
$extra_image_video_class = '';
$extra_content_class     = '';

if ( isset( $acf_field['section_title_description']['title'] ) || isset( $acf_field['section_title_description']['description'] ) ) {
	$component_spacing_class .= ' mt-10';
}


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

if ( 'content_left' === $popup_position ) {
	$extra_image_video_class .= 'order-lg-0';
	$extra_content_class     .= 'order-lg-1';
} else {
	$extra_image_video_class .= 'order-lg-1';
	$extra_content_class     .= 'order-lg-0';
}
?>

<?php if ( 'default' === $popup_type && 'image' === $popup_image_video ) : ?>
	<div class="popup-wrap popup-layout-v1 js-popup" id="js-popup" style="display: none;">
		<div class="d-flex flex-wrap">
			<div class="col-lg-6 order-1 <?php echo esc_attr( $extra_image_video_class ); ?>">
				<?php require dirname( __FILE__ ) . '/popup/popup-content.php'; ?>
			</div>

			<div class="col-lg-6 order-0 <?php echo esc_attr( $extra_content_class ); ?>">
				<img 
					src="<?php echo esc_url( $popup_image_url ); ?>" 
					class="popup-image" 
					alt="<?php echo esc_url( $popup_image_alt ); ?>"
					>
			</div>
		</div>
	</div>
<?php elseif ( 'default' === $popup_type && 'video' === $popup_image_video ) : ?>
	<div class="popup-wrap popup-layout-v1 js-popup" id="js-popup" style="display: none;">
		<div class="d-flex flex-wrap">
			<div class="col-12 col-lg-6 col-xl-8 d-flex align-items-center order-0 <?php echo esc_attr( $extra_content_class ); ?>">
				<div class="popup-video ratio ratio-16x9">
					<?php echo $popup_video; ?>
				</div>
			</div>

			<div class="col-12 col-lg-6 col-xl-4 order-1 <?php echo esc_attr( $extra_image_video_class ); ?>">
				<?php require dirname( __FILE__ ) . '/popup/popup-content.php'; ?>
			</div>
		</div>
	</div>
<?php elseif ( 'image_video_form' === $popup_type && 'image' === $popup_image_video ) : ?>
	<div class="popup-wrap popup-layout-v2 js-popup" id="js-popup" style="display: none;">
		<div class="d-flex flex-wrap">
			<div class="col-lg-6 order-1 <?php echo esc_attr( $extra_image_video_class ); ?>">
				<div class="popup-form">
					<?php echo do_shortcode( $popup_form ); ?>
				</div>
			</div>

			<div class="col-lg-6 order-0 <?php echo esc_attr( $extra_content_class ); ?>">
				<img 
					src="<?php echo esc_url( $popup_image_url ); ?>" 
					class="popup-image" 
					alt="<?php echo esc_url( $popup_image_alt ); ?>"
					>
			</div>
		</div>
	</div>
<?php elseif ( 'image_video_form' === $popup_type && 'video' === $popup_image_video ) : ?>
	<div class="popup-wrap popup-layout-v2 js-popup" id="js-popup" style="display: none;">
		<div class="d-flex flex-wrap">
			<div class="col-12 col-lg-6 col-xl-4 order-1 <?php echo esc_attr( $extra_image_video_class ); ?>">
				<div class="popup-form">
					<?php if ( $popup_form ) : ?>
						<?php echo do_shortcode( $popup_form ); ?>
					<?php else : ?>
						<div class="text-center">
							<?php echo esc_textarea( $popup_form_text ); ?>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<div class="col-12 col-lg-6 col-xl-8 d-flex align-items-center order-0 <?php echo esc_attr( $extra_content_class ); ?>">
				<div class="popup-video ratio ratio-16x9">
					<?php echo $popup_video; ?>
				</div>
			</div>
		</div>
	</div>
<?php elseif ( 'plain_content' === $popup_type ) : ?>
	<div class="popup-wrap popup-layout-v3 popup-sm js-popup" id="js-popup" style="display: none;">
		<?php require dirname( __FILE__ ) . '/popup/popup-content.php'; ?>
	</div>
<?php elseif ( 'plain_form' === $popup_type ) : ?>
	<div class="popup-wrap popup-layout-v4 popup-sm js-popup" id="js-popup" style="display: none;">
		<div class="popup-form">
			<?php if ( $popup_form ) : ?>
				<?php echo do_shortcode( $popup_form ); ?>
			<?php else : ?>
				<div class="text-center">
					<?php echo esc_textarea( $popup_form_text ); ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
<?php endif; ?>

