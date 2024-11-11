<?php
/**
 * Primary Hero Item.
 *
 * @package Understrap
 */

$acf_field             = ( isset( $args['acf-field'] ) ) ? $args['acf-field'] : '';
$content_type          = ( isset( $acf_field['content_type'] ) ) ? $acf_field['content_type'] : '';
$section_content       = ( isset( $acf_field['content'] ) ) ? $acf_field['content'] : '';
$section_title_tag     = ( isset( $section_content['title_tag'] ) ) ? $section_content['title_tag'] : 'h2';
$section_title         = ( isset( $section_content['title'] ) ) ? $section_content['title'] : '';
$description           = ( isset( $section_content['content'] ) ) ? $section_content['content'] : '';
$image                 = ( ! empty( $acf_field['image'] ) ) ? $acf_field['image'] : '';
$primary_link          = ( isset( $acf_field['cta_button_primary'] ) ) ? $acf_field['cta_button_primary']['cta_button']['link'] : '';
$primary_link_title    = ( ! empty( $primary_link ) ) ? $primary_link['title'] : '';
$primary_link_url      = ( ! empty( $primary_link ) ) ? $primary_link['url'] : '';
$primary_link_target   = ( ! empty( $primary_link ) ) ? $primary_link['target'] : '_self';
$secondary_link        = ( isset( $acf_field['cta_button_secondary'] ) ) ? $acf_field['cta_button_secondary']['cta_button']['link'] : '';
$secondary_link_title  = ( ! empty( $secondary_link ) ) ? $secondary_link['title'] : '';
$secondary_link_url    = ( ! empty( $secondary_link ) ) ? $secondary_link['url'] : '';
$secondary_link_target = ( ! empty( $secondary_link ) ) ? $secondary_link['target'] : '_self';
$form_shortcode        = ( isset( $acf_field['form_shortcode'] ) ) ? $acf_field['form_shortcode'] : '';
$extra_class           = ( isset( $args['class'] ) ) ? $args['class'] : '';
$page_id               = ( isset( $args['page-id'] ) ) ? $args['page-id'] : '1';
$unique_key            = ( isset( $args['unique-key'] ) ) ? $args['unique-key'] : '1';


// ACF component settings.
$component_setting = $acf_field['additional_settings'];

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

	register_component_general_styles( $component_setting, $component_unique_class );

	// Component colors classes.
	$class_list_arr        = get_component_class_list( $component_setting );
	$component_extra_class = $class_list_arr['css-class'];
	$bg_class              = $class_list_arr['background'];

	// Generate classes list.
	$component_class_list = array(
		$component_unique_class,
		$component_extra_class,
		$bg_class,
	);

	$component_class_list = implode( ' ', array_filter( $component_class_list ) );

	// Component ID.
	$component_extra_id = get_component_general_css_id( $component_setting );
}
?>

<?php if ( $acf_field ) : ?>
	<div 
		class="primary-hero-item <?php echo "primary-hero-item-{$content_type}" . ' ' . esc_attr( $extra_class . ' ' . $component_class_list ); ?>"
		id="<?php echo esc_attr( $component_extra_id ); ?>"
		>
		<div class="container">
			<div class="row align-items-center">
				<div class="col-12 col-xl-6 order-1 order-xl-0 mt-8 mt-xl-0">

					<?php if ( $section_title ) : ?>
						<<?php echo esc_attr( $section_title_tag ); ?> class="primary-hero-item-title fs-1 lh-1-2 <?php echo esc_attr( $class_list_arr['heading-color'] ); ?>">
							<?php echo esc_textarea( $section_title ); ?>
						</<?php echo esc_attr( $section_title_tag ); ?>>
					<?php endif; ?>

					<?php if ( $description ) : ?>
						<div class="primary-hero-item-text mt-6 <?php echo esc_attr( $class_list_arr['text-color'] ); ?>">
							<?php echo wp_kses( $description, true ); ?>
						</div>
					<?php endif; ?>

					<?php if ( $primary_link_url || $secondary_link_url ) : ?>
						<div class="primary-hero-item-links d-flex flex-wrap mt-7">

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

				<?php
					// Content Type: Image.
				if ( 'image' === $content_type && ! empty( $image ) ) :
					?>
					<div class="col-12 col-xl-6 order-0 order-xl-1 primary-hero-item-image-wrap">
						<img 
							src="<?php echo esc_url( $image['url'] ); ?>" 
							alt="<?php echo esc_textarea( $image['alt'] ); ?>" 
							class="w-100 h-auto"
							>
					</div>
				<?php endif; ?>

				<?php
					// Content Type: Image.
				if ( 'form' === $content_type && ! empty( $form_shortcode ) ) :
					?>
					<div class="col-12 col-xl-6 order-2 mt-2 mt-xl-0">
						<div class="primary-hero-item-form-wrap py-5 px-8">
						<?php echo do_shortcode( $form_shortcode ); ?>
						</div>
					</div>
				<?php endif; ?>

			</div>
		</div>
	</div>
<?php endif; ?>
