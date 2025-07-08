<?php
/**
 * Component Accordion.
 *
 * @package Understrap
 */

$acf_field                = ( isset( $args['acf-field'] ) ) ? $args['acf-field'] : '';
$conten_title_description = ( isset( $acf_field['accordion_title_description'] ) ) ? $acf_field['accordion_title_description'] : '';
$content_position         = ( isset( $conten_title_description['content_position'] ) ) ? $conten_title_description['content_position'] : '';
$section_title            = ( isset( $conten_title_description['title'] ) ) ? $conten_title_description['title'] : '';
$section_title_tag        = ( isset( $conten_title_description['title_tag'] ) ) ? $conten_title_description['title_tag'] : '';
$section_description      = ( isset( $conten_title_description['description'] ) ) ? $conten_title_description['description'] : '';
$accordion_items          = ( isset( $acf_field['accordion_items'] ) ) ? $acf_field['accordion_items'] : '';
$accordion_cta_buttons    = ( isset( $acf_field['accordion_cta_buttons'] ) ) ? $acf_field['accordion_cta_buttons'] : '';
$faq_schema               = ( isset( $acf_field['faq_schema'] ) ) ? $acf_field['faq_schema'] : '';

$buttons_alignment        = ( isset( $accordion_cta_buttons['cta_buttons_alignment'] ) ) ? $accordion_cta_buttons['cta_buttons_alignment'] : '';
$primary_link             = ( isset( $accordion_cta_buttons['cta_button_primary'] ) ) ? $accordion_cta_buttons['cta_button_primary']['cta_button']['link'] : '';
$primary_link_title       = ( ! empty( $primary_link ) ) ? $primary_link['title'] : '';
$primary_link_url         = ( ! empty( $primary_link ) ) ? $primary_link['url'] : '';
$primary_link_target      = ( ! empty( $primary_link ) ) ? $primary_link['target'] : '_self';
$secondary_link           = ( isset( $accordion_cta_buttons['cta_button_secondary'] ) ) ? $accordion_cta_buttons['cta_button_secondary']['cta_button']['link'] : '';
$secondary_link_title     = ( ! empty( $secondary_link ) ) ? $secondary_link['title'] : '';
$secondary_link_url       = ( ! empty( $secondary_link ) ) ? $secondary_link['url'] : '';
$secondary_link_target    = ( ! empty( $secondary_link ) ) ? $secondary_link['target'] : '_self';

$extra_class              = ( isset( $args['class'] ) ) ? $args['class'] : '';
$page_id                  = ( isset( $args['page-id'] ) ) ? $args['page-id'] : '';
$unique_key               = ( isset( $args['unique-key'] ) ) ? $args['unique-key'] : '';
$accordion_wrap_class     = '';
$content_position_class   = '';
$buttons_position_class   = '';

// ACF component settings.
$component_setting = ( isset( $acf_field['additional_settings'] ) ) ? $acf_field['additional_settings'] : '';

// Default variables.
$component_extra_class  = '';
$component_extra_id     = '';
$component_id           = '';
$component_unique_class = $acf_field['css_class_default'] ?? '';
$component_class_list   = '';

if ( $content_position && 'center' === $content_position ) {
	$content_position_class .= ' text-center';
}

if ( $buttons_alignment && 'center' === $buttons_alignment ) {
	$buttons_position_class .= ' justify-content-center';
}

if ( $section_title || $section_description ) {
	$accordion_wrap_class .= ' mt-8 mt-xl-16';
}

if ( ! empty( $component_setting ) ) {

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
		class="accordion-wrap py-18 <?php echo esc_attr( $extra_class . ' ' . $component_class_list ); ?>" 
		id="<?php echo esc_attr( $component_extra_id ); ?>"
		>
		<div class="container">

			<div class="row">
				<div class="col-xl-9 m-auto">
					<?php if ( $conten_title_description ) : ?>
						<div class="<?php echo esc_attr( $content_position_class ); ?>">
							<?php if ( $section_title ) : ?>
								<<?php echo esc_attr( $section_title_tag ); ?> class="primary-hero-item-title fs-2 <?php echo esc_attr( $class_list_arr['heading-color'] ); ?>">
									<?php echo esc_textarea( $section_title ); ?>
								</<?php echo esc_attr( $section_title_tag ); ?>>
							<?php endif; ?>

							<?php if ( $section_description ) : ?>
								<div class="primary-hero-item-text mt-8 <?php echo esc_attr( $class_list_arr['text-color'] ); ?>">
									<?php echo wp_kses( $section_description, true ); ?>
								</div>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php if ( $accordion_items ) : ?>
						<div class="accordion <?php echo esc_attr( $accordion_wrap_class ); ?>" id="<?php echo esc_attr( $component_unique_class ); ?>">
							<?php foreach ( $accordion_items as $key => $item ) : ?>
								<?php 
									$accordion_item_type         = $item['type'] ?: '';
									$accordion_item_title        = '';
									$accordion_item_description  = '';
									$accordion_item_button_class = '';
									$accordion_item_body_class   = 'show';


									if ( 0 !== $key ) {
										$accordion_item_button_class = 'collapsed';
										$accordion_item_body_class   = 'collapse';
									}

									if ( 'Custom' === $accordion_item_type ) {
										$accordion_item_title       = $item['title'];
										$accordion_item_description = $item['description'];
									} else if ( 'FAQ Item' === $accordion_item_type ) {
										$post_id                    = $item['faq_item'];
										$post_item                  = get_post( $post_id );
										$accordion_item_title       = get_the_title( $post_id );
										$accordion_item_description = apply_filters( 'the_content', $post_item->post_content );
									}
								?>

								<div class="accordion-item mt-5">
									<div class="accordion-header">
										<button 
											class="accordion-button <?php echo $accordion_item_button_class; ?>" 
											type="button" 
											data-bs-toggle="collapse" 
											data-bs-target="#<?php echo esc_attr( $component_unique_class . '-' . $key ); ?>" 
											aria-expanded="false" 
											aria-controls="<?php echo esc_attr( $component_unique_class . '-' . $key ); ?>"
											>
												<?php echo esc_textarea( $accordion_item_title ); ?>
										</button>
									</div>

									<div 
										id="<?php echo esc_attr( $component_unique_class . '-' . $key ); ?>" 
										class="accordion-collapse collapse <?php echo $accordion_item_body_class; ?>" 
										data-bs-parent="#<?php echo esc_attr( $component_unique_class ); ?>"
										>
										<div class="accordion-body">
											<?php echo wp_kses( $accordion_item_description, true ); ?>
										</div>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<?php if ( $primary_link_url || $secondary_link_url ) : ?>
						<div class="accordion-links d-flex flex-wrap mt-8 mt-xl-16 <?php echo esc_attr( $buttons_position_class ); ?>">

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
			</div><!-- .row -->
		</div><!-- .container -->
	</div><!-- .accordion-wrap -->

	<?php if ( $faq_schema ) : ?>
		<?php if ( $accordion_items ) : ?>
			<script type="application/ld+json">
			{
				"@context": "https://schema.org",
				"@type": "FAQPage",
				"mainEntity": [ 
				<?php foreach ( $accordion_items as $key => $item ) : ?>
					<?php 
						$accordion_item_type        = $item['type'] ?: '';
						$accordion_item_title       = '';
						$accordion_item_description = '';
						$accordion_last_key         = array_key_last( $accordion_items );
						$is_last                    = false;
						
						if ( $key === $accordion_last_key ) {
							$is_last = true;
						}

						if ( 'Custom' === $accordion_item_type ) {
							$accordion_item_title       = $item['title'];
							$accordion_item_description = $item['description'];
						} else if ( 'FAQ Item' === $accordion_item_type ) {
							$post_id                    = $item['faq_item'];
							$post_item                  = get_post( $post_id );
							$accordion_item_title       = get_the_title( $post_id );
							$accordion_item_description = apply_filters( 'the_content', $post_item->post_content );
						}
					?>
					{
						"@type": "Question",
						"name": "<?php echo strip_tags( $accordion_item_title ); ?>",
						"acceptedAnswer": {
							"@type": "Answer",
							"text": "<?php echo preg_replace('/[\r\n]+/', ' ', strip_tags( $accordion_item_description )); ?>"
						}
					}<?php if ( ! $is_last ) echo ','; ?>
				<?php endforeach; ?>
				]<?php if ( ! $is_last ) echo ','; ?>
			}
			</script>
		<?php endif; ?>
	<?php endif; ?>

<?php endif; ?>
