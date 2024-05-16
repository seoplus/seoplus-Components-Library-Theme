<?php
/**
 * Header Navigation Basic
 *
 * @package seoplus+
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$container        = get_theme_mod( 'understrap_container_type' );
$container_spacer = get_understrap_container_spacer();

// Options Variables.
$header_nav_logo          = $args['header_nav_logo'];
$header_nav_cta_button    = $args['header_nav_cta_button'];
$header_start_mobile_view = $args['header_start_mobile_view'];

if ( $header_start_mobile_view && 'always' !== $header_start_mobile_view ) {

	$navbar_expand_class = "navbar-expand-{$header_start_mobile_view}";
	$navbar_cta_class    = "d-none d-{$header_start_mobile_view}-flex";

} elseif ( $header_start_mobile_view && 'always' === $header_start_mobile_view ) {

	$navbar_expand_class = '';
	$navbar_cta_class    = 'd-none';

} else {

	$navbar_expand_class = 'navbar-expand-lg';
	$navbar_cta_class    = 'd-none d-lg-flex';

}
?>

<nav id="main-nav" class="navbar <?php echo esc_attr( $navbar_expand_class ); ?> navbar-light header-navbar-basic" aria-labelledby="main-nav-label">

	<h2 id="main-nav-label" class="screen-reader-text">
		<?php esc_html_e( 'Main Navigation', 'understrap' ); ?>
	</h2>


	<div class="<?php echo esc_attr( $container . ' ' . $container_spacer ); ?>">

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
			<span class="navbar-toggler-icon"></span>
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

		<!-- Start Header CTA Button -->
		<?php if ( $header_nav_cta_button ) : ?>
			<?php
				$link_href   = $header_nav_cta_button['url'];
				$link_target = $header_nav_cta_button['target'] ? $header_nav_cta_button['target'] : '_self';
				$link_title  = $header_nav_cta_button['title'];
			?>
			<a 
				href="<?php echo esc_attr( $header_nav_cta_button['url'] ); ?>"
				class="btn btn-light ms-3 <?php echo esc_attr( $navbar_cta_class ); ?>"
				target="<?php echo esc_attr( $link_target ); ?>"
			>
				<?php echo esc_attr( $link_title ); ?>
			</a>
		<?php endif; ?>
		<!-- End Header CTA Button -->

	</div><!-- .container(-fluid) -->

</nav>
