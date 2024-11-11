<?php
/**
 * Section Tab
 *
 * @package Understrap
 */

$acf_field = ( isset( $args['acf-field'] ) ) ? $args['acf-field'] : '';

$tab_settings           = ( isset( $acf_field['tab'] ) ) ? $acf_field['tab'] : '';
$tab_type               = ( isset( $tab_settings['type'] ) ) ? $tab_settings['type'] : '';
$tab_nav_number_desktop = ( isset( $tab_settings['nav_number_desktop'] ) ) ? $tab_settings['nav_number_desktop'] : '3';
$tab_nav_number_tablet  = ( isset( $tab_settings['nav_number_tablet'] ) ) ? $tab_settings['nav_number_tablet'] : '2';
$tab_nav_number_mobile  = ( isset( $tab_settings['nav_number_mobile'] ) ) ? $tab_settings['nav_number_mobile'] : '1';
$tab_items              = ( isset( $acf_field['tab_items'] ) ) ? $acf_field['tab_items'] : '';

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

if ( isset( $acf_field['section_title_description']['title'] ) || isset( $acf_field['section_title_description']['description'] ) ) {
	$component_spacing_class .= ' mt-10';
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
}
?>

<?php if ( $acf_field ) : ?>
	<div 
		class="tab-wrap pt-18 pb-12 <?php echo esc_attr( $extra_class . ' ' . $component_class_list ); ?>"
		id="<?php echo esc_attr( $component_extra_id ); ?>"
		>

		<?php require dirname( __FILE__ ) . '/block-title-description-buttons.php'; ?>

		<div class="container <?php echo esc_attr( $component_spacing_class ); ?>">
			<?php if ( 'horizontal' === $tab_type ) : ?>
				<div class="tab tab-vertical js-tab-vertical">
					<div 
						class="swiper js-tab-swiper"
						data-desktop="<?php echo esc_attr( $tab_nav_number_desktop ); ?>"
						data-tablet="<?php echo esc_attr( $tab_nav_number_tablet ); ?>"
						data-mobile="<?php echo esc_attr( $tab_nav_number_mobile ); ?>"
					>
						<div class="swiper-wrapper tab-navigation tab-navigation-vertical nav nav-pills" role="tablist">
							<?php foreach ( $tab_items as $key => $item ) : ?>
								<?php 
									$nav_title       = $item['nav_title'];
									$nav_description = $item['nav_description'];
									$nav_class       = '';

									if ( 0 === $key ) {
										$nav_class .= ' active';
									}
								?>
								<div class="swiper-slide">
									<a 
										href="javascript:;"
										class="tab-navigation-link <?php echo esc_attr( $nav_class ); ?>" 
										id="v-pills-tab-<?php echo esc_attr( $unique_key . '-' . $key ); ?>" 
										data-bs-toggle="pill" 
										data-bs-target="#v-pills-<?php echo esc_attr( $unique_key . '-' . $key ); ?>" 
										type="button" 
										role="tab" 
										aria-controls="v-pills-<?php echo esc_attr( $unique_key . '-' . $key ); ?>" 
										aria-selected="true" 
										>
										<?php if ( $nav_title ) : ?>
											<span class="tab-navigation-link-header">
												<?php echo esc_textarea( $nav_title ); ?>
											</span>
										<?php endif; ?>

										<?php if ( $nav_description ) : ?>
											<span class="tab-navigation-link-content mt-3">
												<?php echo wp_kses( $nav_description, true ); ?>
											</span>
										<?php endif; ?>
									</a>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				</div>

				<div class="tab tab-vertical mt-5">
					<div class="tab-content">
						<?php if ( count( $tab_items ) ) : ?>
							<?php foreach ( $tab_items as $key => $item ) : ?>

								<?php
									$tab_position         = ( isset( $item['position'] ) ) ? $item['position'] : '';
									$tab_type             = ( isset( $item['type'] ) ) ? $item['type'] : '';
									$tab_content_position = ( isset( $item['tab_content_position'] ) ) ? $item['tab_content_position'] : '';
									$tab_image            = ( ! empty( $item['tab_image'] ) ) ? $item['tab_image'] : get_field( 'default_image', 'options' );
									$tab_image_url        = ( isset( $tab_image['sizes'] ) ) ? $tab_image['sizes']['post-item'] : '';
									$tab_image_alt        = ( isset( $tab_image['alt'] ) ) ? $tab_image['alt'] : '';
									$tab_video            = ( isset( $item['tab_video'] ) ) ? $item['tab_video'] : '';
									$tab_content          = ( isset( $item['tab_content'] ) ) ? $item['tab_content'] : '';
									$tab_content_class    = '';
									$tab_column_class     = '';

									$extra_class_image_video = 'order-lg-0';
									$extra_class_content     = 'order-lg-1';

									if ( 0 === $key ) {
										$tab_content_class .= ' show active';
									}

									if ( 'image' === $tab_type || 'video' === $tab_type ) {
										$tab_column_class .= ' col-lg-6';
									} else {
										$tab_column_class .= ' col-12';
									}

									if ( 'image-right' === $tab_content_position ) {
										$extra_class_image_video = 'order-lg-1';
										$extra_class_content     = 'order-lg-0';
									}
								?>

								<div 
									class="tab-pane fade <?php echo esc_attr( $tab_content_class ); ?>" 
									id="v-pills-<?php echo esc_attr( $unique_key . '-' . $key ); ?>" 
									role="tabpanel" 
									aria-labelledby="v-pills-<?php echo esc_attr( $unique_key . '-' . $key ); ?>" 
									tabindex="0"
									>

									<div class="row">
										<?php if ( 'image' === $tab_type || 'video' === $tab_type ) : ?>
											<div class="<?php echo esc_attr( $tab_column_class . ' ' . $extra_class_image_video ); ?> mb-6 mb-lg-0">
												<?php if ( $tab_image_url && 'image' === $tab_type ) : ?>
													<img 
														class="tab-content-image"
														src="<?php echo esc_url( $tab_image_url ); ?>" 
														alt="<?php echo esc_textarea( $tab_image_alt ); ?>"
														>
												<?php elseif ( $tab_video && 'video' === $tab_type ) : ?>
													<div class="tab-content-iframe ratio ratio-16x9">
														<?php echo $tab_video; ?>
													</div>
												<?php endif; ?>
											</div>
										<?php endif; ?>

										<div class="<?php echo esc_attr( $tab_column_class . ' ' . $extra_class_content ); ?>">
											<?php echo wp_kses( $tab_content, true ); ?>
										</div>
									</div>
								</div>
							<?php endforeach; ?>
						<?php endif; ?>
					</div>
				</div>
			<?php else : ?>
				<div class="tab tab-horizontal">
					<div class="tab-navigation nav nav-pills" role="tablist" aria-orientation="vertical">
						<div 
							class="swiper js-tab-swiper-horizontal"
							data-desktop="5"
							data-tablet="2"
							data-mobile="2"
						>
							<div class="swiper-wrapper tab-navigation tab-navigation-vertical nav nav-pills" role="tablist">
								<?php foreach ( $tab_items as $key => $item ) : ?>
									<?php 
										$nav_title       = ( isset( $item['nav_title'] ) ) ? $item['nav_title'] : '';
										$nav_description = ( isset( $item['nav_description'] ) ) ? $item['nav_description'] : '';
										$nav_class       = '';

										if ( 0 === $key ) {
											$nav_class .= ' active';
										}
									?>
									<div class="swiper-slide">
										<a 
											href="javascript:;" 
											class="tab-navigation-link <?php echo esc_attr( $nav_class ); ?>" 
											id="v-pills-<?php echo esc_attr( $unique_key . '-' . $key . '-tab' ); ?>" 
											data-bs-toggle="pill" 
											data-bs-target="#v-pills-<?php echo esc_attr( $unique_key . '-' . $key ); ?>" 
											type="button" 
											role="tab" 
											aria-controls="v-pills-<?php echo esc_attr( $unique_key . '-' . $key ); ?>" 
											aria-selected="true"
											>			
											<?php if ( $nav_title ) : ?>	
												<span class="tab-navigation-link-header">
													<?php echo esc_textarea( $nav_title ); ?>
												</span>
											<?php endif; ?>

											<?php if ( $nav_description ) : ?>
												<span class="tab-navigation-link-content mt-3">
													<?php echo wp_kses( $nav_description, true ); ?>
												</span>
											<?php endif; ?>
										</a>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
					</div>

					<div class="tab-content mt-5 mt-xxl-0">
						<?php foreach ( $tab_items as $key => $item ) : ?>
							<?php
								$tab_position      = ( isset( $item['position'] ) ) ? $item['position'] : '';
								$tab_image         = ( isset( $item['tab_image'] ) ) ? $item['tab_image'] : '';
								$tab_video         = ( isset( $item['tab_video'] ) ) ? $item['tab_video'] : '';
								$tab_content       = ( isset( $item['tab_content'] ) ) ? $item['tab_content'] : '';
								$tab_content_class = '';

								if ( 0 === $key ) {
									$tab_content_class .= ' show active';
								}
							?>
							<div 
								class="tab-pane fade <?php echo esc_attr( $tab_content_class ); ?>" 
								id="v-pills-<?php echo esc_attr( $unique_key . '-' . $key ); ?>" 
								role="tabpanel" 
								aria-labelledby="v-pills-<?php echo esc_attr( $unique_key . '-' . $key . '-tab' ); ?>" 
								tabindex="0"
								>
								<?php echo wp_kses( $tab_content, true ); ?>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
<?php endif; ?>
