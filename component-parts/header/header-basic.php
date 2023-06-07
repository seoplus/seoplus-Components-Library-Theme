<?php
/**
 * Header Navigation Basic
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

// Stop if ACF not exists.
if ( ! class_exists( 'ACF' ) ) {
	return;
}

// Header Start Mobile View.
if ( $header_start_mobile_view && 'always' !== $header_start_mobile_view ) {

	$navbar_expand_class = "navbar-expand-{$header_start_mobile_view}";
	$navbar_cta_class    = "d-none d-{$header_start_mobile_view}-flex";

} elseif ( $header_start_mobile_view && 'always' === $header_start_mobile_view ) {

	$navbar_expand_class = 'navbar-expand-always';
	$navbar_cta_class    = 'd-none';

} else {

	$navbar_expand_class = 'navbar-expand-lg';
	$navbar_cta_class    = 'd-none d-lg-flex';

}
?>

<nav 
	id="header-navbar" 
	class="navbar header-navbar header-navbar-basic <?php echo esc_attr( $component_class_list ); ?> <?php echo esc_attr( $navbar_expand_class ); ?>" 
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
				src="<?php echo esc_attr( $header_nav_logo['url'] ); ?>" 
				alt="<?php echo esc_attr( $header_nav_logo['alt'] ); ?>"
			>
		</a>
		<?php endif; ?>
		<!-- End Header Logo -->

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
			<!-- <span class="navbar-toggler-icon"></span> -->
			<i class="bi bi-list"></i>
		</button>
		<!-- End Header Navigation Button -->

		<!-- Start Header Navigation Menu -->
		<?php
		wp_nav_menu(
			array(
				'theme_location'  => 'primary',
				'container_class' => 'collapse navbar-collapse',
				'container_id'    => 'navbarNavDropdown',
				'menu_class'      => 'navbar-nav ms-auto',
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

	</div><!-- .container(-fluid) -->

</nav>
