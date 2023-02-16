<?php
/**
 * Header Navigation Basic
 *
 * @package seoplus+
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'ACF' ) ) {
	echo '123';
	exit;
}

$container = get_theme_mod( 'understrap_container_type' );

// Options Variables.
$header_nav_logo          = $args['header_nav_logo'];
$header_nav_phone         = $args['header_nav_phone'];
$header_nav_cta_button    = $args['header_nav_cta_button'];
$header_start_mobile_view = $args['header_start_mobile_view'];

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

<nav id="main-nav" class="navbar <?php echo esc_attr( $navbar_expand_class ); ?> navbar-light header-navbar-basic" aria-labelledby="main-nav-label">

	<h2 id="main-nav-label" class="screen-reader-text">
		<?php esc_html_e( 'Main Navigation', 'understrap' ); ?>
	</h2>

	<div class="<?php echo esc_attr( $container ); ?>">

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
					'menu_class'      => 'navbar-nav',
					'fallback_cb'     => '',
					'menu_id'         => 'main-menu',
					'depth'           => 2,
					'walker'          => new Understrap_WP_Bootstrap_Navwalker(),
				)
			);
			?>
		<!-- End Header Navigation Menu -->

		<!-- Start Phone Link Desktop -->
		<?php if ( $header_nav_phone ) : ?>
		<ul class="navbar-nav <?php echo esc_attr( $navbar_phone_desktop ); ?> order-1">
			<li class="nav-item">
				<a 
					href="tel:<?php echo esc_attr( convert_phone_to_href( $header_nav_phone ) ); ?>" 
					class="nav-link"
				>
					<?php echo esc_textarea( $header_nav_phone ); ?>
				</a>
			</li>
		</ul>
		<?php endif; ?>
		<!-- End Phone Link Desktop -->

		<!-- Start Header CTA Button -->
		<?php if ( $header_nav_cta_button ) : ?>
			<?php
				$link_href   = $header_nav_cta_button['url'];
				$link_target = $header_nav_cta_button['target'] ? $header_nav_cta_button['target'] : '_self';
				$link_title  = $header_nav_cta_button['title'];
			?>
			<a 
				href="<?php echo esc_attr( $link_href ); ?>"
				class="btn btn-light ms-3 order-1 <?php echo esc_attr( $navbar_cta_class ); ?>"
				target="<?php echo esc_attr( $link_target ); ?>"
			>
				<?php echo esc_textarea( $link_title ); ?>
			</a>
		<?php endif; ?>
		<!-- End Header CTA Button -->

		<!-- Start Mobile Links -->
		<div class="<?php echo esc_attr( $navbar_buttons_mobile_class ); ?> order-1">

			<!-- Start Phone Link Mobile -->
			<?php if ( $header_nav_phone ) : ?>
			<a 
				href="tel:<?php echo esc_attr( convert_phone_to_href( $header_nav_phone ) ); ?>" 
				class="<?php echo esc_attr( $navbar_phone_mobile ); ?> btn btn-light"
			>
				<i class="bi bi-telephone-fill"></i>
			</a>
			<?php endif; ?>
			<!-- End Phone Link Mobile -->

			<button 
				class="navbar-toggler" 
				type="button" 
				data-bs-toggle="collapse" 
				data-bs-target="#navbarNavDropdown" 
				aria-controls="navbarNavDropdown" 
				aria-expanded="false" 
				aria-label="<?php esc_attr_e( 'Toggle navigation', 'understrap' ); ?>"
			>
				<span class="navbar-toggler-icon"></span>
			</button>
		</div>
		<!-- End Mobile Links -->

	</div><!-- .container(-fluid) -->

</nav>
