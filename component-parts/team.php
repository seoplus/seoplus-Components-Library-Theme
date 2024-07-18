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

// Team Content.
$team_members_per_row = ( isset( $acf_field['team_members_per_row'] ) ) ? $acf_field['team_members_per_row'] : '';
$team_members_type    = ( isset( $acf_field['team_members_type'] ) ) ? $acf_field['team_members_type'] : '';
$team_members_list    = ( isset( $acf_field['team_members_list'] ) ) ? $acf_field['team_members_list'] : '';
$default_image        = get_field( 'default_image', 'options' );

// Extra Classes.
$extra_class               = ( isset( $args['class'] ) ) ? $args['class'] : '';
$page_id                   = ( isset( $args['page-id'] ) ) ? $args['page-id'] : '';
$unique_key                = ( isset( $args['unique-key'] ) ) ? $args['unique-key'] : '';
$content_layout_class      = 'col-12';
$content_position_class    = '';
$buttons_position_class    = '';
$team_content_column_class = '';
$team_member_type_class    = '';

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

if ( 'with-background' === $team_members_type ) {
	$team_member_type_class .= ' team-member-has-bg';
}

switch ( $team_members_per_row ) {
	case '1':
		$team_content_column_class = 'col-12';
		$team_member_type_class   .= ' team-member-single';
		break;
	
	case '2':
		$team_content_column_class = 'col-12 col-lg-6';
		break;

	case '3':
		$team_content_column_class = 'col-12 col-lg-6 col-xl-4';
		break;

	case '4':
		$team_content_column_class = 'col-12 col-lg-6 col-xxl-3';
		break;

	default:
		$team_content_column_class = 'col-6';
}
?>

<?php if ( $acf_field ) : ?>
	<div 
		class="team-wrap py-18 <?php echo esc_attr( $extra_class . ' ' . $component_class_list ); ?>" 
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

			<?php if ( $team_members_list ) : ?>
				<div class="team-content mt-13">
					<div class="row">

						<?php foreach ( $team_members_list as $key => $team_member ) : ?>
							<?php 
								$team_member_photo          = ( is_array( $team_member['photo'] ) ) ? $team_member['photo'] : $default_image;
								$team_member_photo_vertical = ( isset( $team_member_photo ) ) ? $team_member_photo['sizes']['post-item'] : '';
								$team_member_photo_square   = ( isset( $team_member_photo ) ) ? $team_member_photo['sizes']['medium_large'] : '';
								$team_member_photo_alt      = ( isset( $team_member_photo ) ) ? $team_member_photo['alt'] : '';
								$team_member_photo_url      = '';
								$team_member_name           = $team_member['name'];
								$team_member_job_title      = $team_member['job_title'];
								$team_member_text           = $team_member['text'];
								$team_member_link           = $team_member['link'];
								$team_member_link_url       = ( isset( $team_member_link ) ) ? $team_member_link['url'] : '';
								$team_member_link_title     = ( isset( $team_member_link ) ) ? $team_member_link['title'] : __( 'Read Bio', 'understrap' );
								$team_member_link_target    = ( isset( $team_member_link ) ) ? $team_member_link['target'] : '_self';
								$team_member_phone          = $team_member['phone'];
								$team_member_email          = $team_member['email'];
								$team_member_social_links   = $team_member['social_links'];

								if ( '1' === $team_members_per_row ) {
									$team_member_photo_url = $team_member_photo_square;
								} else {
									$team_member_photo_url = $team_member_photo_vertical;
								}
								?>
							<div class="<?php echo esc_attr( $team_content_column_class ); ?> mb-8">
								<div class="team-member <?php echo esc_attr( $team_member_type_class ); ?>">

									<?php if ( $team_member_photo_url ) : ?>
										<div class="team-member-photo">
											<picture>
												<source 
													media="(max-width: 991px)"
													srcset="<?php echo esc_url( $team_member_photo_vertical ); ?>">
												<img 
													src="<?php echo esc_url( $team_member_photo_url ); ?>"
													alt="<?php echo esc_url( $team_member_photo_alt ); ?>"
													class="w-100 img-fluid"
													>
											</picture>
										</div>
									<?php endif; ?>

									<div class="team-member-info">
										<?php if ( $team_member_name ) : ?>
											<div class="team-member-name mt-2">
												<?php echo esc_textarea( $team_member_name ); ?>
											</div>
										<?php endif; ?>

										<?php if ( $team_member_job_title ) : ?>
											<div class="team-member-position">
												<?php echo esc_textarea( $team_member_job_title ); ?>
											</div>
										<?php endif; ?>

										<?php if ( $team_member_text ) : ?>
											<div class="team-member-bio mt-4">
												<?php echo wp_kses( $team_member_text, true ); ?>
											</div>
										<?php endif; ?>

										<?php if ( $team_member_link_url ) : ?>
											<div class="team-member-link mt-3">
												<a 
													href="<?php echo esc_url( $team_member_link_url ); ?>"
													target="<?php echo esc_attr( $team_member_link_target ); ?>"
													>
													<span>
														<?php echo esc_textarea( $team_member_link_title ); ?>
													</span>
													<i class="bi bi-arrow-right ps-1"></i>
												</a>
											</div>
										<?php endif; ?>

										<?php if ( $team_member_phone || $team_member_email || $team_member_social_links ) : ?>
											<div class="team-member-contacts mt-6">
												<ul>
													<?php if ( $team_member_phone ) : ?>
														<li>
															<a href="tel:<?php echo convert_phone_to_href( $team_member_phone ); ?>">
																<i class="bi bi-telephone-fill"></i>
															</a>
														</li>
													<?php endif; ?>

													<?php if ( $team_member_email ) : ?>
														<li>
															<a href="mailto:<?php echo esc_attr( $team_member_email ); ?>">
																<i class="bi bi-envelope-fill"></i>
															</a>
														</li>
													<?php endif; ?>

													<?php if ( $team_member_social_links ) : ?>
														<?php foreach ( $team_member_social_links as $key => $social_link ) : ?>
															<?php 
																$social_link_icon = ( is_array( $social_link['icon'] ) ) ? $social_link['icon']['sp_select_icon'] : '';
																$social_link_link = ( is_array( $social_link['link'] ) ) ? $social_link['link']['url'] : '';

																if ( empty( $social_link_icon ) || empty( $social_link_link ) ) {
																	continue;
																}
																?>
															<li>
																<a href="<?php echo esc_url( $social_link_link ); ?>" target="_blank">
																	<?php echo wp_kses( $social_link_icon, true ); ?>
																</a>
															</li>
														<?php endforeach; ?>
													<?php endif; ?>
												</ul>
											</div>
										<?php endif; ?>
									</div>
								</div>
							</div>
						<?php endforeach; ?>

					</div>
				</div> <!-- .team-content -->
			<?php endif; ?>
		</div> <!-- .container -->

	</div> <!-- .-wrap -->
<?php endif; ?>
