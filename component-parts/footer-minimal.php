<?php
/**
 * Footer Minimal
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$container = get_theme_mod( 'understrap_container_type' );
?>

<footer id="main-footer">
	<div class="<?php echo esc_attr( $container ); ?>">

        <div class="row">
            <div class="col-12 text-center">      
                <a href="/" class="navbar-brand">
                    <img src="<?php echo get_stylesheet_directory_uri() . '/images/logo-example-default.svg';  ?>" alt="Logo Alt">
                </a>

                <p class="lh-2-2 mt-4">
                    333 Preston Street, Suite 1010<br>
                    Ottawa, ON, Canada, K1S 5N4
                </p>
                
                <ul class="list-reset mt-5 d-flex flex-column flex-sm-row align-items-center justify-content-center">
                    <li class="py-2 py-sm-0">
                        <a href="tel:18669807587" class="text-white link-decoration-underline">
                            1-866-980-PLUS (7587)
                        </a>
                    </li>

                    <li class="px-2 lh-0 d-none d-sm-inline-block py-3 py-sm-0">
                        <div class="vr opacity-100"></div>
                    </li>

                    <li class="py-2 py-sm-0">
                        <a href="mailto:info@seoplus.ca" class="text-white link-decoration-underline">
                            info@seoplus.ca
                        </a>
                    </li>
                </ul>

                <hr class="my-7 m-auto" style="width: 320px;">

                <ul class="social-list social-list-white">
                    <li class="social-list-item">
                        <a href="#">
                            <i class="bi bi-facebook"></i>
                        </a>
                    </li>

                    <li class="social-list-item">
                        <a href="#">
                            <i class="bi bi-instagram"></i>
                        </a>
                    </li>

                    <li class="social-list-item">
                        <a href="#">
                            <i class="bi bi-twitter"></i>
                        </a>
                    </li>

                    <li class="social-list-item">
                        <a href="#">
                            <i class="bi bi-linkedin"></i>
                        </a>
                    </li>
                    
                    <li class="social-list-item">
                        <a href="#">
                            <i class="bi bi-youtube"></i>
                        </a>
                    </li>

                </ul>
            </div>
        </div>

	</div><!-- .container(-fluid) -->

</footer><!-- .site-navigation -->