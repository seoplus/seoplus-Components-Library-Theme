<?php
/**
 * Header Navigation Basic
 *
 * @package Understrap
 */

?>

<nav class="header-nav-basic">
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
</nav>
