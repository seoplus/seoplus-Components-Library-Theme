<?php
/**
 * Section Image with Content.
 *
 * @package Understrap
 */

$acf_field = ( isset( $args['acf-field'] ) ) ? $args['acf-field'] : '';

// Section Content.
$content_title_description = ( isset( $acf_field['section_title_description'] ) ) ? $acf_field['section_title_description'] : '';
$content_position          = ( isset( $content_title_description['content_position'] ) ) ? $content_title_description['content_position'] : '';
$section_title             = ( isset( $content_title_description['title'] ) ) ? $content_title_description['title'] : '';
$section_title_tag         = ( isset( $content_title_description['title_tag'] ) ) ? $content_title_description['title_tag'] : '';
$section_description       = ( isset( $content_title_description['description'] ) ) ? $content_title_description['description'] : '';

$cta_buttons           = ( isset( $acf_field['section_cta_buttons'] ) ) ? $acf_field['section_cta_buttons'] : '';
$buttons_alignment     = ( isset( $cta_buttons['cta_buttons_alignment'] ) ) ? $cta_buttons['cta_buttons_alignment'] : '';
$primary_link          = ( isset( $cta_buttons['cta_button_primary'] ) ) ? $cta_buttons['cta_button_primary']['cta_button']['link'] : '';
$primary_link_title    = ( ! empty( $primary_link ) ) ? $primary_link['title'] : '';
$primary_link_url      = ( ! empty( $primary_link ) ) ? $primary_link['url'] : '';
$primary_link_target   = ( ! empty( $primary_link ) ) ? $primary_link['target'] : '_self';
$secondary_link        = ( isset( $cta_buttons['cta_button_secondary'] ) ) ? $cta_buttons['cta_button_secondary']['cta_button']['link'] : '';
$secondary_link_title  = ( ! empty( $secondary_link ) ) ? $secondary_link['title'] : '';
$secondary_link_url    = ( ! empty( $secondary_link ) ) ? $secondary_link['url'] : '';
$secondary_link_target = ( ! empty( $secondary_link ) ) ? $secondary_link['target'] : '_self';

// Image Content.
$image_video             = ( isset( $acf_field['image_video_content_title_description'] ) ) ? $acf_field['image_video_content_title_description'] : '';
$image_video_position    = ( isset( $acf_field['image_video_content_position'] ) ) ? $acf_field['image_video_content_position'] : '';
$image_video_title       = ( isset( $image_video['title'] ) ) ? $image_video['title'] : '';
$image_video_title_tag   = ( isset( $image_video['title_tag'] ) ) ? $image_video['title_tag'] : '';
$image_video_description = ( isset( $image_video['description'] ) ) ? $image_video['description'] : '';

// Buttons.
$image_video_buttons               = ( isset( $acf_field['image_video_content_cta_buttons'] ) ) ? $acf_field['image_video_content_cta_buttons'] : '';
$image_video_buttons_alignment     = ( isset( $image_video_buttons['cta_buttons_alignment'] ) ) ? $image_video_buttons['cta_buttons_alignment'] : '';
$image_video_primary_link          = ( isset( $image_video_buttons['cta_button_primary'] ) ) ? $image_video_buttons['cta_button_primary']['cta_button']['link'] : '';
$image_video_primary_link_title    = ( ! empty( $image_video_primary_link ) ) ? $image_video_primary_link['title'] : '';
$image_video_primary_link_url      = ( ! empty( $image_video_primary_link ) ) ? $image_video_primary_link['url'] : '';
$image_video_primary_link_target   = ( ! empty( $image_video_primary_link ) ) ? $image_video_primary_link['target'] : '_self';
$image_video_secondary_link        = ( isset( $image_video_buttons['cta_button_secondary'] ) ) ? $image_video_buttons['cta_button_secondary']['cta_button']['link'] : '';
$image_video_secondary_link_title  = ( ! empty( $image_video_secondary_link ) ) ? $image_video_secondary_link['title'] : '';
$image_video_secondary_link_url    = ( ! empty( $image_video_secondary_link ) ) ? $image_video_secondary_link['url'] : '';
$image_video_secondary_link_target = ( ! empty( $image_video_secondary_link ) ) ? $image_video_secondary_link['target'] : '_self';

// Image/Video.
$image_video_content_type = ( isset( $acf_field['image_video_content_type'] ) ) ? $acf_field['image_video_content_type'] : '';
$image_video_image        = ( isset( $acf_field['image_video_image'] ) ) ? $acf_field['image_video_image'] : '';
$image_video_image_url    = ( ! empty( $image_video_image ) ) ? $image_video_image['url'] : '';
$image_video_image_alt    = ( ! empty( $image_video_image ) ) ? $image_video_image['alt'] : '';
$image_video_video        = ( isset( $acf_field['image_video_video'] ) ) ? $acf_field['image_video_video'] : '';


// Extra Classes.
$extra_class               = ( isset( $args['class'] ) ) ? $args['class'] : '';
$page_id                   = ( isset( $args['page-id'] ) ) ? $args['page-id'] : '';
$unique_key                = ( isset( $args['unique-key'] ) ) ? $args['unique-key'] : '';
$content_layout_class      = 'col-12';
$content_position_class    = '';
$buttons_position_class    = '';
$cards_layout_class        = '';
$cards_item_class          = '';
$image_video_content_class = '';

// ACF component settings.
$component_setting = ( isset( $acf_field['additional_settings'] ) ) ? $acf_field['additional_settings'] : '';

// Default variables.
$component_extra_class  = '';
$component_extra_id     = '';
$component_id           = '';
$component_unique_class = '';
$component_class_list   = '';
$extra_class_image      = '';
$extra_class_text       = '';


if ( $content_position && 'center' === $content_position ) {
	$content_layout_class    = 'col-xl-8';
	$content_position_class .= ' text-center';
}

if ( $buttons_alignment && 'center' === $buttons_alignment ) {
	$buttons_position_class .= ' justify-content-center';
}

if ( 'image' === $image_video_content_type && ( $image_video_title || $image_video_description ) ) {
	$image_video_content_class .= ' mt-13';
} else {
	$image_video_content_class .= ' mt-13 mt-lg-0';
}

if ( 'image-right' === $image_video_position ) {
	$extra_class_image .= 'order-lg-1';
	$extra_class_text  .= 'order-lg-0';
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

<?php if ( $acf_field ) : ?>
	<div 
		class="image-video-content-wrap py-18 <?php echo esc_attr( $extra_class . ' ' . $component_class_list ); ?>" 
		id="<?php echo esc_attr( $component_extra_id ); ?>"
		>

		<div class="container">
			<?php if ( $content_title_description ) : ?>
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

			<div class="image-video-content <?php echo esc_attr( $image_video_content_class ); ?>">
				<div class="row d-flex flex-wrap">

					<div class="col-lg-6 <?php echo esc_attr( $extra_class_image ); ?>">
						<?php if ( 'image' === $image_video_content_type ) : ?>
							<div class="image-video-content-img">
								<img 
									src="<?php echo esc_url( $image_video_image_url ); ?>" 
									alt="<?php echo esc_url( $image_video_image_alt ); ?>" 
									class="img-fluid rounded-2"
								>
							</div>
						<?php elseif ( 'video' === $image_video_content_type ) : ?>
							<div class="image-video-content-video">
								<div class="ratio ratio-16x9">
									<?php echo $image_video_video; ?>
								</div>
							</div>
						<?php endif; ?>
					</div>	

					<div class="col-lg-6 d-flex flex-column justify-content-center <?php echo esc_attr( $extra_class_text ); ?>">

						<div class="image-video-content-text">
							<?php if ( $image_video_title ) : ?>
								<?php
								printf(
									'<%s class="h4 image-video-content-title lh-1-2 mt-7">%s</%s>',
									esc_html( $image_video_title_tag ),
									esc_textarea( $image_video_title ),
									esc_html( $image_video_title_tag )
								);
								?>
							<?php endif; ?>

							<?php if ( $image_video_description ) : ?>
								<div class="image-video-content-description mt-8">
									<?php echo wp_kses( $image_video_description, true ); ?>
								</div>
							<?php endif; ?>
						</div>

						<?php if ( $image_video_primary_link || $image_video_secondary_link ) : ?>
							<div class="image-video-content-links d-flex flex-wrap mt-5">

								<?php if ( $image_video_primary_link_url ) : ?>	
									<a 
										href="<?php echo esc_url( $image_video_primary_link_url ); ?>" 
										class="btn-alt-primary mb-3 me-md-2 w-100 w-md-auto order-1 order-md-0""
										target="<?php echo esc_attr( $image_video_primary_link_target ); ?>"
										>
										<span><?php echo esc_textarea( $image_video_primary_link_title ); ?></span>
									</a>
								<?php endif; ?>

								<?php if ( $image_video_secondary_link_url ) : ?>
									<a 
										href="<?php echo esc_url( $image_video_secondary_link_url ); ?>" 
										class="btn-alt-secondary mb-3 me-md-2 w-100 w-md-auto order-0 order-md-1"
										target="<?php echo esc_attr( $image_video_secondary_link_target ); ?>"
										>
										<span><?php echo esc_textarea( $image_video_secondary_link_title ); ?></span>
									</a>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div> <!-- .image-video-content -->
		</div> <!-- .container -->

	</div> <!-- .-wrap -->
<?php endif; ?>
