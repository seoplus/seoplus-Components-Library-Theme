<?php
/**
 * Section Map
 *
 * @package Understrap
 */

$acf_field = ( isset( $args['acf-field'] ) ) ? $args['acf-field'] : '';

$map                  = ( isset( $acf_field['map'] ) ) ? $acf_field['map'] : '';
$map_type             = ( isset( $map['type'] ) ) ? $map['type'] : '';
$map_text_position    = ( isset( $map['text_position'] ) ) ? $map['text_position'] : '';
$map_marker_position  = '';
$map_format           = ( isset( $map['format'] ) ) ? $map['format'] : '';
$map_google_api       = ( isset( $map['google_api'] ) ) ? $map['google_api'] : '';
$default_map_image    = get_images_path() . 'default-map.jpg';
$default_map_image_bg = get_images_path() . 'default-map-bg.jpg';
$map_image            = ( isset( $map['image'] ) ) ? $map['image'] : '';
$map_image_url        = ( isset( $map_image['url'] ) ) ? $map_image['url'] : $default_map_image;
$map_image_alt        = ( isset( $map_image['alt'] ) ) ? $map_image['alt'] : '';
$map_image_bg         = ( isset( $map['image_background'] ) ) ? $map['image_background'] : '';
$map_image_bg_url     = ( isset( $map_image_bg['url'] ) ) ? $map_image_bg['url'] : $map_image_bg;
$map_image_bg_alt     = ( isset( $map_image_bg['alt'] ) ) ? $map_image_bg['alt'] : '';
$map_content          = ( isset( $acf_field['map_content'] ) ) ? $acf_field['map_content'] : '';
$map_title            = ( isset( $map_content['map_title'] ) ) ? $map_content['map_title'] : '';
$map_description      = ( isset( $map_content['map_description'] ) ) ? $map_content['map_description'] : '';
$map_address          = ( isset( $map_content['map_address'] ) ) ? $map_content['map_address'] : '';
$map_contacts         = ( isset( $map_content['map_contacts'] ) ) ? $map_content['map_contacts'] : '';

$map_buttons           = ( isset( $acf_field['map_buttons'] ) ) ? $acf_field['map_buttons'] : '';
$primary_link          = ( isset( $map_buttons['cta_button_primary'] ) ) ? $map_buttons['cta_button_primary']['cta_button']['link'] : '';
$primary_link_title    = ( ! empty( $primary_link ) ) ? $primary_link['title'] : '';
$primary_link_url      = ( ! empty( $primary_link ) ) ? $primary_link['url'] : '';
$primary_link_target   = ( ! empty( $primary_link ) ) ? $primary_link['target'] : '_self';
$secondary_link        = ( isset( $map_buttons['cta_button_secondary'] ) ) ? $map_buttons['cta_button_secondary']['cta_button']['link'] : '';
$secondary_link_title  = ( ! empty( $secondary_link ) ) ? $secondary_link['title'] : '';
$secondary_link_url    = ( ! empty( $secondary_link ) ) ? $secondary_link['url'] : '';
$secondary_link_target = ( ! empty( $secondary_link ) ) ? $secondary_link['target'] : '_self';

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
$component_spacing_class = '';
$extra_class_map         = '';
$extra_class_text        = '';
$map_image_bg_styles     = '';

if ( isset( $acf_field['section_title_description']['title'] ) || isset( $acf_field['section_title_description']['description'] ) ) {
	$component_spacing_class .= ' mt-10';
}

if ( 'map-right' === $map_text_position && 'default' === $map_type ) {
	$extra_class_map  .= 'order-lg-1';
	$extra_class_text .= 'order-lg-0';
} else {
	$extra_class_map  .= 'order-lg-0';
	$extra_class_text .= 'order-lg-1';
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
	
	// Default Image Extra Class.
	if ( 'default' === $map_type ) {
		$component_class_list .= ' py-18';
	} elseif ( 'background' === $map_type && 'image' === $map_format ) {
		$component_class_list .= ' map-content-has-bg-wrap pb-8 py-lg-8';
		$map_image_bg_styles  .= ' background-image: url(' . $map_image_bg_url . ');';
	} elseif ( 'background' === $map_type && 'google-map' === $map_format ) {
		$component_class_list .= ' map-content-has-google-bg-wrap pb-8 py-lg-8';
		$map_marker_position   = 'marker-right';
	}
}
?>

<div 
	class="map-wrap <?php echo esc_attr( $extra_class . ' ' . $component_class_list ); ?>"
	id="<?php echo esc_attr( $component_extra_id ); ?>"
	style="<?php echo esc_attr( $map_image_bg_styles ); ?>"
	>

	<?php if ( 'default' === $map_type ) : ?>
		<div class="map-boxed-wrap">
			<div class="container">
				<div class="row align-items-center">
					<div class="col-lg-6 order-1 mt-5 mt-lg-0 <?php echo esc_attr( $extra_class_map ); ?>">
						<?php if ( 'image' === $map_format ) : ?>
							<img 
								src="<?php echo esc_url( $map_image_url ); ?>" 
								alt="<?php echo esc_attr( $map_image_alt ); ?>" 
								class="map-image"
								>
						<?php elseif ( 'google-map' === $map_format ) : ?>
							<div class="acf-map" data-zoom="16">
								<div 
									class="marker" 
									data-lat="<?php echo esc_attr( $map_google_api['lat'] ); ?>" 
									data-lng="<?php echo esc_attr( $map_google_api['lng'] ); ?>"
									>
								</div>
							</div>
						<?php endif; ?>
					</div>

					<div class="col-lg-6 order-0 mt-8 mt-lg-0 <?php echo esc_attr( $extra_class_text ); ?>">
						<div class="map-content">

							<?php if ( $map_title ) : ?>
								<div class="map-content-title">
									<?php echo esc_textarea( $map_title ); ?>
								</div>
							<?php endif; ?>

							<?php if ( $map_description ) : ?>
								<div class="map-content-text mt-5">
									<?php echo wp_kses( $map_description, true ); ?>
								</div>
							<?php endif; ?>

							<?php if ( $map_address || $map_contacts ) : ?>
								<div class="row mt-5">
									<?php if ( $map_address ) : ?>
										<div class="col-6">
											<div class="map-address">
												<?php echo wp_kses( $map_address, true ); ?>
											</div>
										</div>
									<?php endif; ?>

									<?php if ( ! empty( $map_contacts ) ) : ?>
										<div class="col-6">
											<div class="map-contacts">
												<?php foreach ( $map_contacts as $key => $contact ) : ?>
													<?php if ( 'phone' === $contact['acf_fc_layout'] ) : ?>
														<?php 
															$phone_url = convert_phone_to_href( $contact['phone'] );
															?>
														<div class="map-contacts-phone">
															<a href="tel:<?php echo esc_attr( $phone_url ); ?>">
																<?php echo esc_textarea( $contact['phone'] ); ?>
															</a>
														</div>
													<?php elseif ( 'email' === $contact['acf_fc_layout'] ) : ?>
														<div class="map-contacts-email">
															<a href="mailto:<?php echo esc_attr( $contact['email'] ); ?>">
																<?php echo esc_textarea( $contact['email'] ); ?>
															</a>
														</div>
													<?php endif ?>
												<?php endforeach; ?>
											</div>
										</div>
									<?php endif; ?>
								</div>
							<?php endif; ?>

							<?php if ( $primary_link_url || $secondary_link_url ) : ?>
								<div class="map-buttons-links d-flex flex-wrap mt-8">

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

						</div> <!-- .map-content -->
					</div> <!-- .col -->
				</div> <!-- .row -->
			</div> <!-- .container -->
		</div> <!-- .wrap -->
	<?php elseif ( 'background' === $map_type ) : ?>

		<?php if ( 'image' === $map_format ) : ?>
			<div class="map-image d-block d-lg-none">
				<img 
					src="<?php echo esc_url( $map_image_bg_url ); ?>" 
					alt="<?php echo esc_attr( $map_image_bg_alt ); ?>" 
					class="map-image"
					>
			</div>
		<?php elseif ( 'google-map' === $map_format ) : ?>
			<div class="acf-map" data-zoom="16" data-marker="<?php echo esc_attr( $map_marker_position ); ?>">
				<div 
					class="marker" 
					data-lat="<?php echo esc_attr( $map_google_api['lat'] ); ?>" 
					data-lng="<?php echo esc_attr( $map_google_api['lng'] ); ?>"
					>
				</div>
			</div>
		<?php endif; ?>

		<div class="container mt-n16 mt-lg-0">
			<div class="row">
				<div class="col-lg-8 col-xl-6">
					<div class="map-content p-5 p-md-8 pb-md-8">
						<?php if ( $map_title ) : ?>
							<div class="map-content-title">
								<?php echo esc_textarea( $map_title ); ?>
							</div>
						<?php endif; ?>

						<?php if ( $map_description ) : ?>
							<div class="map-content-text mt-5">
								<?php echo wp_kses( $map_description, true ); ?>
							</div>
						<?php endif; ?>

						<?php if ( $map_address || $map_contacts ) : ?>
							<div class="row mt-5">
								<?php if ( $map_address ) : ?>
									<div class="col-6">
										<div class="map-address">
											<?php echo wp_kses( $map_address, true ); ?>
										</div>
									</div>
								<?php endif; ?>

								<?php if ( ! empty( $map_contacts ) ) : ?>
									<div class="col-6">
										<div class="map-contacts">
											<?php foreach ( $map_contacts as $key => $contact ) : ?>
												<?php if ( 'phone' === $contact['acf_fc_layout'] ) : ?>
													<?php 
														$phone_url = convert_phone_to_href( $contact['phone'] );
														?>
													<div class="map-contacts-phone">
														<a href="tel:<?php echo esc_attr( $phone_url ); ?>">
															<?php echo esc_textarea( $contact['phone'] ); ?>
														</a>
													</div>
												<?php elseif ( 'email' === $contact['acf_fc_layout'] ) : ?>
													<div class="map-contacts-email">
														<a href="mailto:<?php echo esc_attr( $contact['email'] ); ?>">
															<?php echo esc_textarea( $contact['email'] ); ?>
														</a>
													</div>
												<?php endif ?>
											<?php endforeach; ?>
										</div>
									</div>
								<?php endif; ?>
							</div>
						<?php endif; ?>

						<?php if ( $primary_link_url || $secondary_link_url ) : ?>
							<div class="map-buttons-links d-flex flex-wrap mt-8">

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
					</div> <!-- .map-content -->
				</div> <!-- .col -->
			</div> <!-- .row -->
		</div> <!-- .container -->
	<?php endif; ?>

</div>
