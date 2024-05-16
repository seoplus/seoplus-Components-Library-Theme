<?php
/**
 * Component Primary Hero.
 *
 * @package Understrap
 */

$acf_field          = ( isset( $args['acf-field'] ) ) ? $args['acf-field'] : '';
$hero_content_type  = ( isset( $acf_field['hero_type'] ) ) ? $acf_field['hero_type'] : '';
$hero_slider_slides = ( isset( $acf_field['hero_slider_slides'] ) ) ? $acf_field['hero_slider_slides'] : '';
$hero_content       = ( isset( $acf_field['hero_content'] ) ) ? $acf_field['hero_content'] : '';
$extra_class        = ( isset( $args['class'] ) ) ? $args['class'] : '';
$page_id            = ( isset( $args['page-id'] ) ) ? $args['page-id'] : '';
$unique_key         = ( isset( $args['unique-key'] ) ) ? $args['unique-key'] : '';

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
	$class_list_arr        = get_component_class_list( $component_setting );
	$component_extra_class = $class_list_arr['css-class'];

	// Generate classes list.
	$component_class_list = array(
		$component_unique_class,
		$component_extra_class,
	);

	$component_class_list = implode( ' ', array_filter( $component_class_list ) );

	// Component ID.
	$component_extra_id = get_component_general_css_id( $component_setting );
}
?>

<?php if ( $acf_field && 'slider' === $hero_content_type && ! empty( $hero_slider_slides ) ) : ?>
	<div 
		class="primary-hero swiper js-primary-hero-slider <?php echo esc_attr( $extra_class . ' ' . $component_class_list ); ?>" 
		id="<?php echo esc_attr( $component_extra_id ); ?>"
		>
		<div class="swiper-wrapper">
			<?php foreach ( $hero_slider_slides as $key => $slide ) : ?>
				<?php 
					get_template_part( 
						'component-parts/hero/primary-hero-item', 
						'', 
						array( 
							'acf-field'  => $slide, 
							'class'      => 'swiper-slide',
							'page-id'    => $page_id,
							'unique-key' => $unique_key . '-' . $key,
						) 
					);
				?>
			<?php endforeach; ?>
		</div>

		<!-- If we need pagination -->
		<div class="swiper-pagination"></div>

		<!-- If we need navigation buttons -->
		<div class="swiper-button-prev d-none d-xl-flex"></div>
		<div class="swiper-button-next d-none d-xl-flex"></div>
	</div>
<?php elseif ( $acf_field && ! empty( $hero_content ) ) : ?>
	<div 
		class="primary-hero <?php echo esc_attr( $extra_class . ' ' . $component_class_list ); ?>" 
		id="<?php echo esc_attr( $component_extra_id ); ?>"
		>
		<?php 
			get_template_part( 
				'component-parts/hero/primary-hero-item', 
				'', 
				array( 
					'acf-field'  => $hero_content,
					'page-id'    => $page_id,
					'unique-key' => $unique_key . '-1',
				) 
			);
		?>
	</div>
<?php endif ?>

