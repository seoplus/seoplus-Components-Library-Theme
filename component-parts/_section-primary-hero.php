<?php
/**
 * Section Primary Hero.
 *
 * @package Understrap
 */

$acf_field             = ( isset( $args['acf-field'] ) ) ? $args['acf-field'] : '';
$hero_content_type     = ( isset( $acf_field['slide_type'] ) ) ? $acf_field['slide_type'] : '';
$hero_title            = ( isset( $acf_field['title'] ) ) ? $acf_field['title'] : '';
$hero_description      = ( isset( $acf_field['content'] ) ) ? $acf_field['content'] : '';
$hero_image            = ( ! empty( $acf_field['image'] ) ) ? $acf_field['image'] : '';
$primary_link          = ( isset( $acf_field['cta_button_primary'] ) ) ? $acf_field['cta_button_primary']['cta_button']['link'] : '';
$primary_link_title    = ( ! empty( $primary_link ) ) ? $primary_link['title'] : '';
$primary_link_url      = ( ! empty( $primary_link ) ) ? $primary_link['url'] : '';
$primary_link_target   = ( ! empty( $primary_link ) ) ? $primary_link['target'] : '_self';
$secondary_link        = ( isset( $acf_field['cta_button_secondary'] ) ) ? $acf_field['cta_button_secondary']['cta_button']['link'] : '';
$secondary_link_title  = ( ! empty( $secondary_link ) ) ? $secondary_link['title'] : '';
$secondary_link_url    = ( ! empty( $secondary_link ) ) ? $secondary_link['url'] : '';
$secondary_link_target = ( ! empty( $secondary_link ) ) ? $secondary_link['target'] : '_self';
$image                 = ( isset( $acf_field['image'] ) ) ? $acf_field['image'] : '';
$form_shortcode        = ( isset( $acf_field['form_shortcode'] ) ) ? $acf_field['form_shortcode'] : '';
$additional_settings   = ( isset( $acf_field['additional_settings'] ) ) ? $acf_field['additional_settings'] : '';
$extra_class           = ( isset( $args['class'] ) ) ? $args['class'] : '';
?>

<?php if ( $acf_field ) : ?>
	<div class="swiper-slide hero-slider-item <?php echo "hero-slider-item-{$hero_content_type}"; ?>">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-12 col-xl-6 order-1 order-xl-0 mt-8 mt-xl-0">

					<?php if ( $hero_title ) : ?>
						<div class="hero-slider-item-title fs-1 lh-1-2">
							<?php echo esc_textarea( $hero_title ); ?>
						</div>
					<?php endif; ?>

					<?php if ( $hero_description ) : ?>
						<div class="hero-slider-item-text mt-6">
							<?php echo wp_kses( $hero_description, true ); ?>
						</div>
					<?php endif; ?>

					<?php if ( $primary_link_url || $secondary_link_url ) : ?>
						<div class="hero-slider-item-links mt-7">

							<?php if ( $primary_link_url ) : ?>	
								<a 
									href="<?php echo esc_url( $primary_link_url ); ?>" 
									class="btn-alt-primary mb-3 me-md-2 w-100 w-md-auto"
									target="<?php echo esc_attr( $primary_link_target ); ?>"
									>
									<span><?php echo esc_textarea( $primary_link_title ); ?></span>
								</a>
							<?php endif; ?>

							<?php if ( $secondary_link_url ) : ?>
								<a 
									href="<?php echo esc_url( $secondary_link_url ); ?>" 
									class="btn-alt-secondary mb-3 me-md-2 w-100 w-md-auto"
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
					if ( 'image' === $hero_content_type && ! empty( $hero_image ) ) :
					?>
					<div class="col-12 col-xl-6 order-0 order-xl-1 hero-slider-item-image-wrap">
						<img 
							src="<?php echo esc_url( $hero_image['url']); ?>" 
							alt="<?php echo esc_textarea( $hero_image['alt'] ); ?>" 
							class="w-100 h-auto"
							>
					</div>
				<?php endif; ?>

				<?php
					// Content Type: Image.
					if ( 'form' === $hero_content_type && ! empty( $form_shortcode ) ) :
					?>
					<div class="col-12 col-xl-6 order-2">
						<div class="hero-slider-item-form-wrap py-5 px-8">
							<?php echo do_shortcode( $form_shortcode ); ?>
						</div>
					</div>
				<?php endif; ?>

			</div>
		</div>
	</div>
<?php endif; ?>
