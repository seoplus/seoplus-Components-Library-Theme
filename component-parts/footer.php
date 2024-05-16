<?php
/**
 * Footer.
 *
 * @package Understrap
 * phpcs:disable WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

// Stop if ACF not exists.
if ( ! class_exists( 'ACF' ) ) {
	return;
}

// ACF options.
$footer_type         = get_field( 'footer_type', 'option' );
$footer_logo         = get_field( 'footer_logo', 'options' );
$footer_section_1    = get_field( 'footer_section_1_footer_content', 'options' );
$footer_section_2    = get_field( 'footer_section_2_footer_content', 'options' );
$footer_section_3    = get_field( 'footer_section_3_footer_content', 'options' );
$footer_section_4    = get_field( 'footer_section_4_footer_content', 'options' );
$footer_social_links = get_field( 'social_links', 'options' );

// ACF component settings.
$component_field_obj = get_field_object( 'footer_settings', 'options' );
$component_setting   = get_field( 'footer_settings', 'options' );


// Default variables.
$component_extra_class  = '';
$component_extra_id     = '';
$component_id           = '';
$component_unique_class = '';
$component_class_list   = '';
$links_color_class      = '';
$icons_color_class      = '';

if ( ! empty( $component_setting ) ) {

	// Register component styles.
	$component_id           = $component_field_obj['ID'];
	$component_unique_class = "component-{$component_id}";

	register_component_general_styles( $component_setting, $component_unique_class );

	// Component colors classes.
	$class_list_arr         = get_component_class_list( $component_setting );
	$component_extra_class  = $class_list_arr['css-class'];
	$heading_color_class    = $class_list_arr['heading-color'];
	$text_color_class       = $class_list_arr['text-color'];
	$navigation_color_class = $class_list_arr['navigation-color'];
	$bg_class               = $class_list_arr['background'];
	$border_color_class     = $class_list_arr['border-color'];
	$links_color_class      = $class_list_arr['links-color'];
	$icons_color_class      = $class_list_arr['icons-color'];

	// Generate classes list.
	$component_class_list = array(
		$component_unique_class,
		$component_extra_class,
		$text_color_class,
		$bg_class,
		$border_color_class,
	);

	$component_class_list = implode( ' ', array_filter( $component_class_list ) );

	// Component ID.
	$component_extra_id = get_component_general_css_id( $component_setting );
}
?>

<?php if ( $footer_type && 'disable' !== $footer_type ) : ?>
	<?php if ( 'footer-custom' !== $footer_type ) : ?>
		<footer 
			id="<?php echo esc_attr( $component_extra_id ); ?>"
			class="main-footer main-<?php echo esc_attr( $footer_type ); ?> <?php echo esc_attr( $component_class_list ); ?>"
		>
			<div class="container d-flex flex-column">
				<!-- Start Logo -->
				<?php if ( $footer_logo['url'] ) : ?>
					<figure class="main-footer-logo">
						<img 
							src="<?php echo esc_attr( $footer_logo['url'] ); ?>" 
							alt="<?php echo esc_textarea( $footer_logo['alt'] ); ?>"
						>
					</figure>
				<?php endif; ?>
				<!-- End Logo -->
	<?php endif; ?>


	<?php include dirname( __FILE__ ) . "/footer/{$footer_type}.php"; ?>


	<?php if ( 'footer-custom' !== $footer_type ) : ?>

				<!-- Start Social Links -->
				<?php if ( ! empty( $footer_social_links ) ) : ?>
					<ul class="main-footer-social-list social-list">
						<?php foreach ( $footer_social_links as $social_link ) : ?>
							<?php if ( ! empty( $social_link['icon'] ) && ! empty( $social_link['link'] ) ) : ?>
								<?php
									$link_icon   = $social_link['icon']['sp_select_icon'];
									$link_url    = $social_link['link']['url'];
									$link_target = ( $social_link['link']['target'] ) ? $social_link['link']['target'] : '_self';
								?>
								
								<li class="social-list-item">
									<a 
										href="<?php echo esc_attr( $link_url ); ?>"
										target="<?php echo esc_attr( $link_target ); ?>" 
										class="<?php echo esc_attr( $icons_color_class ); ?>"
									>
										<?php echo wp_kses( $link_icon, true ); ?>
									</a>
								</li>
							<?php endif; ?>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<!-- End Social Links -->

			</div> <!-- .container -->
		</footer>
		<?php
	endif;
endif;
