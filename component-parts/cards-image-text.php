<?php
/**
 * Component Cards + Image + Text.
 *
 * @package Understrap
 */

$acf_field = ( isset( $args['acf-field'] ) ) ? $args['acf-field'] : '';

$card_items          = ( isset( $acf_field['cards_items'] ) ) ? $acf_field['cards_items'] : '';

$cards_settings      = ( isset( $acf_field['cards_settings'] ) ) ? $acf_field['cards_settings'] : '';
$cards_layout        = ( isset( $cards_settings['cards_layout'] ) ) ? $cards_settings['cards_layout'] : '';
$cards_cards_per_row = ( isset( $cards_settings['cards_cards_per_row'] ) ) ? $cards_settings['cards_cards_per_row'] : '';
$cards_equal_height  = ( isset( $cards_settings['cards_equal_height'] ) ) ? $cards_settings['cards_equal_height'] : '';

$extra_class             = ( isset( $args['class'] ) ) ? $args['class'] : '';
$page_id                 = ( isset( $args['page-id'] ) ) ? $args['page-id'] : '';
$unique_key              = ( isset( $args['unique-key'] ) ) ? $args['unique-key'] : '';
$content_layout_class    = 'col-12';
$content_position_class  = '';
$buttons_position_class  = '';
$cards_layout_item_class = '';
$cards_item_class        = '';

// ACF component settings.
$component_setting = ( isset( $acf_field['additional_settings'] ) ) ? $acf_field['additional_settings'] : '';

// Default variables.
$component_extra_class   = '';
$component_extra_id      = '';
$component_id            = '';
$component_unique_class  = $acf_field['css_class_default'] ?? '';
$component_class_list    = '';
$component_spacing_class = '';

if ( isset( $acf_field['section_title_description']['title'] ) || isset( $acf_field['section_title_description']['description'] ) ) {
	$component_spacing_class .= ' mt-6';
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

if ( ! $cards_equal_height ) {
	$cards_item_class .= ' h-auto';
}


if ( ! empty( $component_setting ) ) {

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

		<?php require dirname( __FILE__ ) . '/block-title-description-buttons.php'; ?>

		<div class="container <?php echo esc_attr( $component_spacing_class ); ?>">
			<?php if ( $card_items ) : ?>
				<div class="row">
					<?php foreach ( $card_items as $key => $item ) : ?>

						<?php 
							$card_type = ( ! empty( $item['type'] ) ) ? $item['type'] : '';

							if ( 'Custom' === $card_type ) {
								$card_image     = ( ! empty( $item['image'] ) ) ? $item['image'] : get_field( 'default_image', 'options' );
								$card_image_url = ( isset( $card_image['sizes'] ) ) ? $card_image['sizes']['post-item'] : '';
								$card_image_alt = ( isset( $card_image ) ) ? $card_image['alt'] : '';
								$card_title_tag = ( isset( $item['title_tag'] ) ) ? $item['title_tag'] : 'h3';
								$card_title     = $item['title'] ?: 'Lorem ipsum dolor sit amet consectetur.';
								$card_text      = $item['text'] ?: 'Lorem ipsum dolor sit amet consectetur. Etiam enim leo sem sit vehicula aliquam sed. Leo facilisi nunc vel risus. Ultrices elit diam non mattis. Ut pretium scelerisque pellentesque lorem diam aliquet vestibulum erat ipsum.';
								$card_link      = $item['link'];
							} else if ( 'Service Post' === $card_type || 'Blog Post' === $card_type || 'CPT Post' === $card_type  ) {

								// Get Post ID.
								if ( 'Service Post' === $card_type ) {
									$post_id = $item['service_page'];
								} elseif ( 'Blog Post' === $card_type ) {
									$post_id = $item['blog_post'];
								} elseif ( 'CPT Post' === $card_type ) {
									$post_id = $item['cpt_post'];
								}

								$card_image_url = '';
								$card_image_alt = '';
								$card_title_tag = ( isset( $item['title_tag'] ) ) ? $item['title_tag'] : 'h3';
								$card_title     = get_the_title( $post_id );
								$card_text      = '';
								$card_link      = array(
									'title'  => $item['link_text'] ?: __( 'Ream More', 'understrap' ),
									'url'    => get_permalink( $post_id ),
									'target' => '_self',
								);

								// Get Excerpt.
								$card_text  = get_the_excerpt( $post_id );
								$card_text  = preg_replace( '/<a\b[^>]*>(.*?)<\/a>/i', '', $card_text );
								$card_text  = str_replace( '[...]', '...', $card_text );
								$card_text  = wp_strip_all_tags( $card_text );

								if ( has_post_thumbnail( $post_id ) ) {
									$thumbnail_id   = get_post_thumbnail_id( $post_id );
									$card_image_url = wp_get_attachment_image_src( $thumbnail_id, 'post-item' )[0];
									$card_image_alt = get_post_meta( $thumbnail_id, '_wp_attachment_image_alt', true );
								}
							}

							$column_additional_settings = ( ! empty( $item['column_additional_settings'] ) ) ? $item['column_additional_settings'] : '';
							$column_additional_css      = ( ! empty( $column_additional_settings['css_class'] ) ) ? $column_additional_settings['css_class'] : '';
							$column_additional_id       = ( ! empty( $column_additional_settings['css_id'] ) ) ? $column_additional_settings['css_id'] : '';
						?>

						<div 
							class="<?php echo esc_attr( $cards_layout_item_class ); ?> <?php echo esc_attr( $column_additional_css ); ?> mt-8"
							id="<?php echo esc_attr( $column_additional_id ); ?>"
							>
							<div class="cards-image-text <?php echo esc_attr( $cards_item_class ); ?>">
								<div class="cards-image-text-image">
									<img 
										src="<?php echo esc_url( $card_image_url ); ?>" 
										alt="<?php echo esc_attr( $card_image_alt ); ?>"
										>
								</div>

								<div class="cards-image-text-content-wrap">
									<?php if ( $card_title ) : ?>
										<<?php echo esc_attr( $card_title_tag ); ?> class="cards-image-text-title mt-3 lh-1-2">
											<?php echo wp_kses( $card_title, true ); ?>
										</<?php echo esc_attr( $card_title_tag ); ?>>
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

