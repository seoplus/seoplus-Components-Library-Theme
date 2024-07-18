<?php
/**
 * Component Cards + Image + Text.
 *
 * @package Understrap
 */

$acf_field                = ( isset( $args['acf-field'] ) ) ? $args['acf-field'] : '';
$conten_title_description = ( isset( $acf_field['cards_title_description'] ) ) ? $acf_field['cards_title_description'] : '';
$content_position         = ( isset( $conten_title_description['content_position'] ) ) ? $conten_title_description['content_position'] : '';
$section_title            = ( isset( $conten_title_description['title'] ) ) ? $conten_title_description['title'] : '';
$section_title_tag        = ( isset( $conten_title_description['title_tag'] ) ) ? $conten_title_description['title_tag'] : '';
$section_description      = ( isset( $conten_title_description['description'] ) ) ? $conten_title_description['description'] : '';
$card_items               = ( isset( $acf_field['cards_items'] ) ) ? $acf_field['cards_items'] : '';
$cards_layout             = ( isset( $acf_field['cards_layout'] ) ) ? $acf_field['cards_layout'] : '';
$cards_cards_per_row      = ( isset( $acf_field['cards_cards_per_row'] ) ) ? $acf_field['cards_cards_per_row'] : '';

$cta_buttons              = ( isset( $acf_field['cards_cta_buttons'] ) ) ? $acf_field['cards_cta_buttons'] : '';
$buttons_alignment        = ( isset( $cta_buttons['cta_buttons_alignment'] ) ) ? $cta_buttons['cta_buttons_alignment'] : '';
$primary_link             = ( isset( $cta_buttons['cta_button_primary'] ) ) ? $cta_buttons['cta_button_primary']['cta_button']['link'] : '';
$primary_link_title       = ( ! empty( $primary_link ) ) ? $primary_link['title'] : '';
$primary_link_url         = ( ! empty( $primary_link ) ) ? $primary_link['url'] : '';
$primary_link_target      = ( ! empty( $primary_link ) ) ? $primary_link['target'] : '_self';
$secondary_link           = ( isset( $cta_buttons['cta_button_secondary'] ) ) ? $cta_buttons['cta_button_secondary']['cta_button']['link'] : '';
$secondary_link_title     = ( ! empty( $secondary_link ) ) ? $secondary_link['title'] : '';
$secondary_link_url       = ( ! empty( $secondary_link ) ) ? $secondary_link['url'] : '';
$secondary_link_target    = ( ! empty( $secondary_link ) ) ? $secondary_link['target'] : '_self';

$extra_class              = ( isset( $args['class'] ) ) ? $args['class'] : '';
$page_id                  = ( isset( $args['page-id'] ) ) ? $args['page-id'] : '';
$unique_key               = ( isset( $args['unique-key'] ) ) ? $args['unique-key'] : '';
$content_layout_class     = 'col-12';
$content_position_class   = '';
$buttons_position_class   = '';
$cards_layout_item_class  = '';
$cards_item_class         = '';

// ACF component settings.
$component_setting = ( isset( $acf_field['additional_settings'] ) ) ? $acf_field['additional_settings'] : '';

// Default variables.
$component_extra_class  = '';
$component_extra_id     = '';
$component_id           = '';
$component_unique_class = '';
$component_class_list   = '';

if ( $content_position && 'center' === $content_position ) {
	$content_layout_class    = 'col-xl-8';
	$content_position_class .= ' text-center';
}

if ( $buttons_alignment && 'center' === $buttons_alignment ) {
	$buttons_position_class .= ' justify-content-center';
}

switch ( $cards_layout ) {
	case 'text-center':
		$cards_item_class .= ' cards-image-text-center';
		break;
	
	case 'with-background':
		$cards_item_class .= ' cards-image-text-has-bg';
		break;
	
	case 'with-background-center':
		$cards_item_class .= ' cards-image-text-has-bg cards-image-text-center';
		break;
}

switch ( $cards_cards_per_row ) {
	case '2':
		$cards_layout_item_class .= ' col-12 col-lg-6 mx-auto mx-lg-0';
		break;
	
	case '3':
		$cards_layout_item_class .= ' col-12 col-lg-6 col-xl-4 mx-auto mx-xl-0';
		break;
	
	case '4':
		$cards_layout_item_class .= ' col-12 col-lg-6 col-xxl-3 mx-auto mx-xl-0';
		break;

	default:
		$cards_layout_item_class .= ' col-12 col-lg-6 mx-auto mx-lg-0';
		break;
}

if ( ! empty( $component_setting ) ) {

	// Create unique class.
	$page_id_md5            = substr( md5( $page_id ), 0, 5 );
	$component_unique_class = "component-{$page_id_md5}-{$unique_key}";

	// Register component styles.
	register_component_general_styles( $component_setting, $component_unique_class );

	// Component colors classes.
	$class_list_arr        = get_component_class_list( $component_setting );
	$background_color_class = $class_list_arr['background'];
	$component_extra_class = $class_list_arr['css-class'];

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
		class="cards-image-text-wrap py-18 <?php echo esc_attr( $extra_class . ' ' . $component_class_list ); ?>" 
		id="<?php echo esc_attr( $component_extra_id ); ?>"
		>

		<div class="container">
			<?php if ( $conten_title_description ) : ?>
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

			<?php if ( $card_items ) : ?>
				<div class="row mt-6">
					<?php foreach ( $card_items as $key => $item ) : ?>

						<?php 
							$card_image     = ( ! empty( $item['image'] ) ) ? $item['image'] : get_field( 'default_image', 'options' );
							$card_image_url = ( isset( $card_image['sizes'] ) ) ? $card_image['sizes']['post-item'] : '';
							$card_image_alt = ( isset( $card_image ) ) ? $card_image['alt'] : '';
							$card_title     = $item['title'] ?: 'Lorem ipsum dolor sit amet consectetur.';
							$card_text      = $item['text'] ?: 'Lorem ipsum dolor sit amet consectetur. Etiam enim leo sem sit vehicula aliquam sed. Leo facilisi nunc vel risus. Ultrices elit diam non mattis. Ut pretium scelerisque pellentesque lorem diam aliquet vestibulum erat ipsum.';
							$card_link      = $item['link'];
						?>
						<div class="<?php echo esc_attr( $cards_layout_item_class ); ?> mt-8">
							<div class="cards-image-text <?php echo esc_attr( $cards_item_class ); ?>">
								<div class="cards-image-text-image">
									<img 
										src="<?php echo esc_url( $card_image_url ); ?>" 
										alt="<?php echo esc_attr( $card_image_alt ); ?>"
										>
								</div>

								<div class="cards-image-text-content-wrap">
									<?php if ( $card_title ) : ?>
										<div class="cards-image-text-title mt-3 lh-1-2">
											<?php echo wp_kses( $card_title, true ); ?>
										</div>
									<?php endif; ?>

									<?php if ( $card_text ) : ?>
										<div class="cards-image-text-content mt-3">
											<?php echo wp_kses( $card_text, true ); ?>
										</div>
									<?php endif; ?>

									<?php if ( $card_link ) : ?>

										<?php 
											$link_title  = $card_link['title'];
											$link_url    = $card_link['url'];
											$link_target = $card_link['target'] ?: '_self';
											?>
										<div class="cards-image-text-link">
											<a 
												href="<?php echo esc_url( $link_url ); ?>"
												target="<?php echo esc_attr( $link_target ); ?>"
												>
												<span><?php echo esc_textarea( $link_title ); ?></span>
												<i class="bi bi-arrow-right ps-1"></i>
											</a>
										</div>
									<?php endif; ?>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
<?php endif; ?>

