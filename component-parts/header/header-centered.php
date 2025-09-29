<?php
/**
 * Header Navigation Centered
 *
 * @package seoplus+
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

// Stop if ACF not exists.
if ( ! class_exists( 'ACF' ) ) {
	return;
}

// Start Mobile Classes.
if ( $header_start_mobile_view && 'always' !== $header_start_mobile_view ) {

	$navbar_expand_class = "navbar-expand-{$header_start_mobile_view}";
	$navbar_cta_class    = "d-none d-{$header_start_mobile_view}-inline-flex";

	$navbar_column_left_class   = "col-{$header_start_mobile_view}-5";
	$navbar_column_center_class = "col-{$header_start_mobile_view}-2";
	$navbar_column_right_class  = "col-{$header_start_mobile_view}-5";

	$navbar_menu_desktop_class = "d-none d-{$header_start_mobile_view}-block";
	$navbar_menu_mobile_class  = "d-{$header_start_mobile_view}-none";

	$navbar_phone_desktop_class = "d-none d-{$header_start_mobile_view}-inline-flex";
	$navbar_phone_mobile_class  = "d-inline-flex d-{$header_start_mobile_view}-none";

} elseif ( $header_start_mobile_view && 'always' === $header_start_mobile_view ) {

	$navbar_expand_class = '';
	$navbar_cta_class    = 'd-none';

	$navbar_column_left_class   = '';
	$navbar_column_center_class = '';
	$navbar_column_right_class  = '';

	$navbar_menu_desktop_class = 'd-none';
	$navbar_menu_mobile_class  = '';

	$navbar_phone_desktop_class = 'd-none';
	$navbar_phone_mobile_class  = 'd-inline-flex';

} else {

	$navbar_expand_class = 'navbar-expand-xl';
	$navbar_cta_class    = 'd-none d-xl-inline-flex';

	$navbar_column_left_class   = 'col-xl-5';
	$navbar_column_center_class = 'col-xl-2';
	$navbar_column_right_class  = 'col-xl-5';

	$navbar_menu_desktop_class = 'd-none d-xl-block';
	$navbar_menu_mobile_class  = 'd-xl-none';

	$navbar_phone_desktop_class = 'd-none d-xl-inline-flex';
	$navbar_phone_mobile_class  = 'd-inline-flex d-xl-none';
}
?>

<nav 
	id="main-nav" 
	class="navbar header-navbar header-navbar-center <?php echo esc_attr( $component_class_list ); ?> <?php echo esc_attr( $navbar_expand_class ); ?> navbar-light js-header-navbar" 
	aria-labelledby="main-nav-label"
>

	<h2 id="main-nav-label" class="screen-reader-text">
		<?php esc_html_e( 'Main Navigation', 'understrap' ); ?>
	</h2>

	<div class="container-fluid">
		<div class="row w-100 align-items-center">

			<!-- Start Left Part -->
			<div class="col-3 <?php echo esc_attr( $navbar_column_left_class ); ?>">
				<!-- Start Header Navigation Menu Desktop -->
				<?php
				wp_nav_menu(
					array(
						'theme_location'  => 'primary',
						'container_class' => "collapse navbar-collapse {$navbar_menu_desktop_class}",
						'container_id'    => 'navbarNavDropdown',
						'menu_class'      => 'navbar-nav mt-4 mt-xxl-0',
						'fallback_cb'     => '',
						'menu_id'         => 'main-menu',
						'depth'           => 2,
						'walker'          => new Understrap_WP_Bootstrap_Navwalker(),
					)
				);
				?>
				<!-- End Header Navigation Menu Desktop -->

				<!-- Start Header Navigation Button -->
				<button 
					class="navbar-toggler" 
					type="button" 
					data-bs-toggle="collapse" 
					data-bs-target="#navbarNavDropdown" 
					aria-controls="navbarNavDropdown" 
					aria-expanded="false" 
					aria-label="<?php esc_attr_e( 'Toggle navigation', 'understrap' ); ?>"
				>
					<i class="bi bi-list"></i>
				</button>
				<!-- End Header Navigation Button -->
			</div>
			<!-- End Left Part -->

			<!-- Start Center Part -->
			<div class="col-6 <?php echo esc_attr( $navbar_column_center_class ); ?> text-center">
				<!-- Start Header Logo -->
				<?php if ( $header_nav_logo ) : ?>
				<a href="/" class="navbar-brand">
					<img 
						src="<?php echo esc_url( $header_nav_logo['url'] ); ?>" 
						alt="<?php echo esc_attr( $header_nav_logo['alt'] ); ?>"
					>
				</a>
				<?php endif; ?>
				<!-- End Header Logo -->
			</div>
			<!-- End Center Part -->

			<!-- Start Right Part -->
			<div class="col-3 <?php echo esc_attr( $navbar_column_right_class ); ?> text-end">
				<!-- Start Primary Link -->
				<?php if ( $header_cta_button_primary && ! empty( $header_cta_button_primary['link'] ) ) : ?>
					<?php
						$primary_link = $header_cta_button_primary['link'];
						$link_href    = $primary_link['url'];
						$link_target  = $primary_link['target'] ? $primary_link['target'] : '_self';
						$link_title   = $primary_link['title'];

						$primary_icon          = $header_cta_button_primary['icon']['sp_select_icon'];
						$primary_icon_position = $header_cta_button_primary['icon_position'];
					?>
					<a 
						href="<?php echo esc_attr( $link_href ); ?>"
						class="btn-alt-primary ms-3 <?php echo esc_attr( $navbar_cta_class ); ?>"
						target="<?php echo esc_attr( $link_target ); ?>"
					>
						<?php
						if ( ! empty( $primary_icon ) && 'before' === $primary_icon_position ) {
							echo wp_kses( $primary_icon, true );
						}

						if ( ! empty( $primary_icon ) ) {
							echo '<span>' . esc_textarea( $link_title ) . '</span>';
						} else {
							echo esc_textarea( $link_title );
						}

						if ( ! empty( $primary_icon ) && 'after' === $primary_icon_position ) {
							echo wp_kses( $primary_icon, true );
						}
						?>

					</a>
				<?php endif; ?>
				<!-- End Primary Link -->


				<!-- Start Secondary Link -->
				<?php if ( $header_cta_button_secondary && ! empty( $header_cta_button_secondary['link'] ) ) : ?>
					<?php
						$secondary_link = $header_cta_button_secondary['link'];
						$link_href      = $secondary_link['url'];
						$link_target    = $secondary_link['target'] ? $secondary_link['target'] : '_self';
						$link_title     = $secondary_link['title'];

						$secondary_icon          = $header_cta_button_secondary['icon']['sp_select_icon'];
						$secondary_icon_position = $header_cta_button_secondary['icon_position'];
					?>
					<a 
						href="<?php echo esc_attr( $link_href ); ?>"
						class="btn-alt-secondary ms-3 <?php echo esc_attr( $navbar_cta_class ); ?>"
						target="<?php echo esc_attr( $link_target ); ?>"
					>
						<?php
						if ( ! empty( $secondary_icon ) && 'before' === $secondary_icon_position ) {
							echo wp_kses( $secondary_icon, true );
						}

						if ( ! empty( $secondary_icon ) ) {
							echo '<span>' . esc_textarea( $link_title ) . '</span>';
						} else {
							echo esc_textarea( $link_title );
						}

						if ( ! empty( $secondary_icon ) && 'after' === $secondary_icon_position ) {
							echo wp_kses( $secondary_icon, true );
						}
						?>

					</a>
				<?php endif; ?>
				<!-- End Secondary Link -->
			</div>
			<!-- End Right Part -->

			<!-- Start Header Navigation Menu Mobile -->
			<div class="col-12 d-block <?php echo esc_attr( $navbar_menu_mobile_class ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location'  => 'primary',
						'container_class' => 'collapse navbar-collapse',
						'container_id'    => 'navbarNavDropdown',
						'menu_class'      => 'navbar-nav mt-4 mt-xxl-0',
						'fallback_cb'     => '',
						'menu_id'         => 'main-menu',
						'depth'           => 2,
						'walker'          => new Understrap_WP_Bootstrap_Navwalker(),
					)
				);
				?>
			</div>
			<!-- End Header Navigation Menu Mobile -->

		</div>

	</div><!-- .container(-fluid) -->

</nav>
