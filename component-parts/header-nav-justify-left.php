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

<nav id="main-nav" class="navbar navbar-expand-lg navbar-light header-navbar-basic" aria-labelledby="main-nav-label">

	<h2 id="main-nav-label" class="screen-reader-text">
		<?php esc_html_e( 'Main Navigation', 'understrap' ); ?>
	</h2>


	<div class="<?php echo esc_attr( $container ); ?>">

		<!-- Your site title as branding in the menu -->
		<?php if ( ! has_custom_logo() ) { ?>

			<?php if ( is_front_page() && is_home() ) : ?>

				<h1 class="navbar-brand mb-0">
                    <a rel="home" href="<?php echo esc_url( home_url( '/' ) ); ?>" itemprop="url"><?php bloginfo( 'name' ); ?></a>
                </h1>

			<?php else : ?>

				<a class="navbar-brand" rel="home" href="<?php echo esc_url( home_url( '/' ) ); ?>" itemprop="url"><?php bloginfo( 'name' ); ?></a>

			<?php endif; ?>

			<?php
		} else {
			//the_custom_logo();
		}
		?>
        <a href="/" class="navbar-brand order-0">
            <img src="<?php echo get_stylesheet_directory_uri() . '/images/logo-example-default.svg';  ?>" alt="Logo Alt">
        </a>
		<!-- end custom logo -->

		<!-- The WordPress Menu goes here -->
		<?php
            wp_nav_menu(
                array(
                    'theme_location'  => 'primary',
                    'container_class' => 'collapse navbar-collapse order-2 order-lg-1',
                    'container_id'    => 'navbarNavDropdown',
                    'menu_class'      => 'navbar-nav',
                    'fallback_cb'     => '',
                    'menu_id'         => 'main-menu',
                    'depth'           => 2,
                    'walker'          => new Understrap_WP_Bootstrap_Navwalker(),
                )
            );
		?>

        <ul class="navbar-nav d-none d-xl-flex order-1">
            <li class="nav-item">
                <a href="#" class="nav-link">1 (800) 000-0000</a>
            </li>
        </ul>

        <a href="#" class="btn btn-light d-none d-xl-flex ms-3 order-1">CTA Button</a>

        <div class="d-flex d-xl-none order-1">
            <a href="#" class="d-flex btn btn-light">
                <i class="bi bi-telephone-fill"></i>
            </a>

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

	</div><!-- .container(-fluid) -->

</nav><!-- .site-navigation -->

