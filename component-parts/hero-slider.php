<?php
/**
 * Top Banner Notification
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
?>

<section class="swiper hero-slider bg-light js-hero-slider">
	<div class="swiper-wrapper">
		<?php for ( $i = 0; $i < 2; $i++ ) : ?>
			<div class="swiper-slide hero-slider-item">
				<div class="container">
					<div class="row align-items-center">
						<div class="col-12 col-xl-6 order-1 order-xl-0 mt-8 mt-xl-0">
							<div class="hero-slider-item-title fs-1 lh-1-2">
								Lorem ipsum dolor sit amet consectetur. Ipsum sapien at id est.
							</div>

							<p class="hero-slider-item-text mt-6">
								Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. 
							</p>

							<div class="hero-slider-item-links mt-7">
								<a href="#" class="btn-alt-primary mb-3 me-md-2 w-100 w-md-auto">
									<span>Button Text</span>
									<i class="bi bi-arrow-right"></i>
								</a>

								<a href="#" class="btn-alt-secondary mb-3 me-md-2 w-100 w-md-auto">
									<span>Button Text</span>
									<i class="bi bi-arrow-right"></i>
								</a>
							</div>
						</div>

						<div class="col-12 col-xl-6 order-0 order-xl-1">
							<div class="hero-slider-item-image">
								<img src="/wp-content/uploads/2023/06/Hero-Slider-Example.png" alt="" class="w-100 h-auto">
							</div>
						</div>
					</div>
				</div>
			</div>
		<?php endfor; ?>
	</div>

	<!-- If we need pagination -->
	<div class="swiper-pagination"></div>

	<!-- If we need navigation buttons -->
	<div class="swiper-button-prev"></div>
	<div class="swiper-button-next"></div>
</section>
