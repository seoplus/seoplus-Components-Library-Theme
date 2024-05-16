<?php
/**
 * Component Wrapper.
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$acf_field        = ( isset( $args['acf-field'] ) ) ? $args['acf-field'] : '';
$flexible_content = ( isset( $acf_field['flexible_content'] ) ) ? $acf_field['flexible_content'] : '';
$extra_class      = ( isset( $args['class'] ) ) ? $args['class'] : '';
$page_id          = ( isset( $args['page-id'] ) ) ? $args['page-id'] : '';
$unique_key       = ( isset( $args['unique-key'] ) ) ? $args['unique-key'] : '';


// ACF component settings.
$component_setting = ( isset( $acf_field['additional_settings'] ) ) ? $acf_field['additional_settings'] : '';

// Default variables.
$component_extra_class  = '';
$component_extra_id     = '';
$component_id           = '';
$component_unique_class = '';
$component_class_list   = '';

if ( ! empty( $component_setting ) ) {

	// Create unique class.
	$page_id_md5            = substr( md5( $page_id ), 0, 5 );
	$component_unique_class = "component-{$page_id_md5}-{$unique_key}";

	// Register component styles.
	register_component_general_styles( $component_setting, $component_unique_class );

	// Component colors classes.
	$class_list_arr         = get_component_class_list( $component_setting );
	$component_extra_class  = $class_list_arr['css-class'];
	$bg_class               = $class_list_arr['background'];
	$border_color_class     = $class_list_arr['border-color'];

	// Generate classes list.
	$component_class_list = array(
		$component_unique_class,
		$component_extra_class,
		$bg_class,
		$border_color_class,
	);

	$component_class_list = implode( ' ', array_filter( $component_class_list ) );

	// Component ID.
	$component_extra_id = get_component_general_css_id( $component_setting );
}
?>

<?php if ( $acf_field ) : ?>
	<div 
		class="component-wrapper <?php echo esc_attr( $extra_class . ' ' . $component_class_list ); ?>"
		id="<?php echo esc_attr( $component_extra_id ); ?>"
		>
		<?php
			if ( $flexible_content ) :
				
				foreach ( $flexible_content as $index => $component ) : the_row();

					$component_name    = str_replace( '_', '-', $component['acf_fc_layout'] );

					get_template_part( 
						"component-parts/{$component_name}", 
						'', 
						array( 
							'acf-field'  => $component,
							'page-id'    => get_the_ID(),
							'unique-key' => $page_id . '-' . $unique_key . '-' . $index,
						),
					);
					
				endforeach;
				
			endif;
			?>
	</div>
<?php endif ?>
