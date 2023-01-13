<?php
/**
 * Header Navigation Basic
 *
 * @package seoplus+
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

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

<nav id="main-nav" class="navbar <?php echo esc_attr( $navbar_expand_class ); ?> navbar-light header-navbar-basic" aria-labelledby="main-nav-label">

	<h2 id="main-nav-label" class="screen-reader-text">
		<?php esc_html_e( 'Main Navigation', 'understrap' ); ?>
	</h2>

	<div class="<?php echo esc_attr( $container ); ?> pe-0">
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
						'menu_class'      => 'navbar-nav',
						'fallback_cb'     => '',
						'menu_id'         => 'main-menu',
						'depth'           => 2,
						'walker'          => new Understrap_WP_Bootstrap_Navwalker(),
					)
				);
				?>
				<!-- End Header Navigation Menu Desktop -->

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

				<!-- Start Phone Link -->
				<?php if ( $header_nav_phone ) : ?>
				<ul class="navbar-nav <?php echo esc_attr( $navbar_phone_desktop_class ); ?> order-1">
					<li class="nav-item">
						<a 
							href="tel:<?php echo esc_textarea( convert_phone_to_href( $header_nav_phone ) ); ?>" 
							class="nav-link"
						>
							<?php echo esc_textarea( $header_nav_phone ); ?>
						</a>
					</li>
				</ul>

				<a 
					href="tel:<?php echo esc_textarea( convert_phone_to_href( $header_nav_phone ) ); ?>" 
					class="<?php echo esc_attr( $navbar_phone_mobile_class ); ?> btn btn-light"
				>
					<i class="bi bi-telephone-fill"></i>
				</a>
				<?php endif; ?>
				<!-- End Phone Link -->

				<!-- Start Header CTA Button -->
				<?php if ( $header_nav_cta_button ) : ?>
					<?php
						$link_href   = $header_nav_cta_button['url'];
						$link_target = $header_nav_cta_button['target'] ? $header_nav_cta_button['target'] : '_self';
						$link_title  = $header_nav_cta_button['title'];
					?>
					<a 
						href="<?php echo esc_url( $link_href ); ?>"
						class="btn btn-light ms-3 <?php echo esc_attr( $navbar_cta_class ); ?>"
						target="<?php echo esc_attr( $link_target ); ?>"
					>
						<?php echo esc_attr( $link_title ); ?>
					</a>
				<?php endif; ?>
				<!-- End Header CTA Button -->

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
						'menu_class'      => 'navbar-nav',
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
