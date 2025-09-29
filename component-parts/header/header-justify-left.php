<?php
/**
 * Header Navigation Basic
 *
 * @package seoplus+
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'ACF' ) ) {
	exit;
}

// Stop if ACF not exists.
if ( ! class_exists( 'ACF' ) ) {
	return;
}

// Start Mobile Classes.
if ( $header_start_mobile_view && 'always' !== $header_start_mobile_view ) {

	$navbar_expand_class = "navbar-expand-{$header_start_mobile_view}";
	$navbar_cta_class    = "d-none d-{$header_start_mobile_view}-inline-flex";

	$navbar_phone_desktop = "d-none d-{$header_start_mobile_view}-inline-flex";
	$navbar_phone_mobile  = "d-inline-flex d-{$header_start_mobile_view}-none";

	$navbar_buttons_mobile_class = "d-flex d-{$header_start_mobile_view}-none";
	$navbar_menu_class           = "order-2 order-{$header_start_mobile_view}-1";

} elseif ( $header_start_mobile_view && 'always' === $header_start_mobile_view ) {

	$navbar_expand_class = '';
	$navbar_cta_class    = 'd-none';

	$navbar_phone_desktop = 'd-none';
	$navbar_phone_mobile  = 'd-inline-flex';

	$navbar_buttons_mobile_class = 'd-flex';
	$navbar_menu_class           = 'order-2';

} else {

	$navbar_expand_class = 'navbar-expand-xl';
	$navbar_cta_class    = 'd-none d-xl-inline-flex';

	$navbar_phone_desktop = 'd-none d-xl-inline-flex';
	$navbar_phone_mobile  = 'd-inline-flex d-xl-none';

	$navbar_buttons_mobile_class = 'd-flex d-xl-none';
	$navbar_menu_class           = 'order-2 order-xl-1';
}
?>

<nav 
	id="main-nav" 
	class="navbar header-navbar <?php echo esc_attr( $component_class_list ); ?> <?php echo esc_attr( $navbar_expand_class ); ?> navbar-light header-navbar-justify-left js-header-navbar" 
	aria-labelledby="main-nav-label"
>

	<h2 id="main-nav-label" class="screen-reader-text">
		<?php esc_html_e( 'Main Navigation', 'understrap' ); ?>
	</h2>

	<div class="container-fluid">

		<!-- Start Header Logo -->
		<?php if ( $header_nav_logo ) : ?>
			<a href="/" class="navbar-brand">
				<img 
					src="<?php echo esc_url( $header_nav_logo['url'] ); ?>" 
					alt="<?php echo esc_textarea( $header_nav_logo['alt'] ); ?>"
				>
			</a>
		<?php endif; ?>
		<!-- End Header Logo -->

		<!-- Start Header Navigation Menu -->
		<?php
			wp_nav_menu(
				array(
					'theme_location'  => 'primary',
					'container_class' => "collapse navbar-collapse {$navbar_menu_class}",
					'container_id'    => 'navbarNavDropdown',
					'menu_class'      => 'navbar-nav mt-4 mt-xxl-0',
					'fallback_cb'     => '',
					'menu_id'         => 'main-menu',
					'depth'           => 2,
					'walker'          => new Understrap_WP_Bootstrap_Navwalker(),
				)
			);
			?>
		<!-- End Header Navigation Menu -->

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
			<?php 
				// TODO: Add Code for Buttons + add custom class.
			?>
			<a 
				href="<?php echo esc_attr( $link_href ); ?>"
				class="btn-alt-primary ms-3 <?php echo esc_attr( $navbar_cta_class ); ?> order-1"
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
				class="btn-alt-secondary ms-3 <?php echo esc_attr( $navbar_cta_class ); ?> order-1"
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

		<!-- Start Mobile Links -->
		<div class="<?php echo esc_attr( $navbar_buttons_mobile_class ); ?> order-1">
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
		</div>
		<!-- End Mobile Links -->

	</div><!-- .container(-fluid) -->

</nav>
