<?php
/**
 * Header Navigation Basic
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$container = get_theme_mod( 'understrap_container_type' );
?>

<nav id="main-nav" class="navbar navbar-expand-xl navbar-light header-navbar-basic" aria-labelledby="main-nav-label">

	<h2 id="main-nav-label" class="screen-reader-text">
		<?php esc_html_e( 'Main Navigation', 'understrap' ); ?>
	</h2>

	<div class="<?php echo esc_attr( $container ); ?> pe-0">
        <div class="row w-100 align-items-center">
            <div class="col-3 col-xl-5">
                <?php
                wp_nav_menu(
                    array(
                        'theme_location'  => 'primary',
                        'container_class' => 'collapse navbar-collapse d-none d-xl-block',
                        'container_id'    => 'navbarNavDropdown',
                        'menu_class'      => 'navbar-nav',
                        'fallback_cb'     => '',
                        'menu_id'         => 'main-menu',
                        'depth'           => 2,
                        'walker'          => new Understrap_WP_Bootstrap_Navwalker(),
                    )
                );
                ?>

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

            <div class="col-6 col-xl-2 text-center">
                 <!-- Your site title as branding in the menu -->
                <a href="/" class="navbar-brand">
                    <img src="<?php echo get_stylesheet_directory_uri() . '/images/logo-example-default.svg';  ?>" alt="Logo Alt">
                </a>
                <!-- end custom logo -->
            </div>

            <div class="col-3 col-xl-5 text-end">
                <ul class="navbar-nav d-none d-xl-inline-flex order-1">
                    <li class="nav-item">
                        <a href="#" class="nav-link">1 (800) 000-0000</a>
                    </li>
                </ul>

                <a href="#" class="d-inline-flex d-xl-none btn btn-light">
                    <i class="bi bi-telephone-fill"></i>
                </a>

                <a href="#" class="btn btn-light ms-3 d-none d-xl-inline-flex">CTA Button</a>
            </div>

            <div class="col-12 d-block d-xl-none">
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
        </div>
		<!-- The WordPress Menu goes here -->

	</div><!-- .container(-fluid) -->

</nav><!-- .site-navigation -->
