<?php
/**
 * Section Video
 *
 * @package Understrap
 */

$acf_field = ( isset( $args['acf-field'] ) ) ? $args['acf-field'] : '';

// Video Content.
$video            = ( isset( $acf_field['video'] ) ) ? $acf_field['video'] : '';
$video_iframe     = ( isset( $video['iframe'] ) ) ? $video['iframe'] : '';
$video_width      = ( isset( $video['desktop_width'] ) ) ? $video['desktop_width'] : '';
$video_full_width = ( isset( $video['desktop_full_width'] ) ) ? $video['desktop_full_width'] : '';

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

if ( isset( $acf_field['section_title_description']['title'] ) || isset( $acf_field['section_title_description']['description'] ) ) {
	$component_spacing_class .= ' mt-10';
}

if ( $video_full_width ) {
	$container_wrap_class = 'container-fluid px-0';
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
?>

<?php if ( ! $video_full_width ) : ?>
	<style>
		@media screen and (min-width: 991px) {
			.<?php echo esc_attr( $component_unique_class ); ?> .ratio {
				width: <?php echo $video_width; ?>%;
				margin: auto;
			}
		}
	</style>
<?php endif; ?>

<?php if ( $acf_field ) : ?>
	<div 
		class="video-wrap py-18 <?php echo esc_attr( $extra_class . ' ' . $component_class_list ); ?>"
		id="<?php echo esc_attr( $component_extra_id ); ?>"
		>

		<?php require dirname( __FILE__ ) . '/block-title-description-buttons.php'; ?>

		<div class="<?php echo esc_attr( $container_wrap_class . ' ' . $component_spacing_class ); ?>">
			<?php if ( $video_iframe ) : ?>
				<div class="ratio ratio-16x9">
					<?php echo $video_iframe; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
<?php endif; ?>
