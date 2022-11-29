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
        <a href="/" class="navbar-brand">
            <img src="<?php echo get_stylesheet_directory_uri() . '/images/logo-example-default.svg';  ?>" alt="Logo Alt">
        </a>
		<!-- end custom logo -->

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

		<!-- The WordPress Menu goes here -->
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

        <a href="#" class="btn btn-light ms-3 d-none d-lg-flex">CTA Button</a>

	</div><!-- .container(-fluid) -->

</nav><!-- .site-navigation -->


<!-- <nav class="header-nav-basic">
    <div class="container header-nav-basic-content">
        <a href="/">
            <img src="<?php echo get_stylesheet_directory_uri() . '/images/logo-example.png';  ?>" alt="Logo Alt">
        </a>

        <div class="">
            <?php if ( has_nav_menu( 'primary' ) ) : ?>
                <?php
                    wp_nav_menu( [
                        'theme_location'  => 'primary',
                        'container'       => 'div',
                        'container_class' => 'header-nav-basic-menu-wrapper',
                        'container_id'    => '',
                        'menu_class'      => 'header-nav-basic-menu js-header-nav-basic-menu',
                        'menu_id'         => '',
                        'echo'            => true,
                        'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                        'depth'           => 2,
                        'walker'          => new Understrap_WP_Bootstrap_Navwalker(),
                    ] );
                ?>
            <?php endif; ?>

            <div class=""></div>
        </div>
    </div>
</nav> -->
