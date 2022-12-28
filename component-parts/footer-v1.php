<?php
/**
 * Footer V1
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
            <div class="col-xl-6 pe-xl-5 border-end-xl border-bottom border-bottom-xl-0 border-light pb-7 mb-7">
                <a href="/" class="navbar-brand">
                    <img src="<?php echo get_stylesheet_directory_uri() . '/images/logo-example-default.svg';  ?>" alt="Logo Alt">
                </a>

                <p class="mt-6 lh-2-2">
                    Our Mission Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco consequat.
                </p>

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
            
            <div class="col-xl-3 ps-xl-5 border-bottom border-bottom-xl-0 border-light pb-7 mb-7">
                <strong class="fw-medium fs-5 fs-xl-7">Corporate Head Office</strong>

                <p class="mt-2 lh-2-2">
                    333 Preston Street, Suite 1010</br>
                    Ottawa, ON, Canada, K1S 5N4
                </p>

                <ul class="list-reset mt-5">
                    <li class="mt-3">
                        <a href="tel:18669807587" class="text-white link-decoration-underline">
                            1-866-980-PLUS (7587)
                        </a>
                    </li>

                    <li class="mt-3">
                        <a href="mailto:info@seoplus.ca" class="text-white link-decoration-underline">
                            info@seoplus.ca
                        </a>
                    </li>
                </ul>
                
            </div>

            <div class="col-xl-3 border-bottom border-bottom-xl-0 border-light pb-7 mb-7">
                <strong class="fw-medium fs-5 fs-xl-7">Contact Info 2</strong>

                <p class="mt-2 lh-2-2">
                    333 Preston Street, Suite 1010</br>
                    Ottawa, ON, Canada, K1S 5N4
                </p>

                <ul class="list-reset mt-5">
                    <li class="mt-3">
                        <a href="tel:18669807587" class="text-white link-decoration-underline">
                            1-866-980-PLUS (7587)
                        </a>
                    </li>

                    <li class="mt-3">
                        <a href="mailto:info@seoplus.ca" class="text-white link-decoration-underline">
                            info@seoplus.ca
                        </a>
                    </li>
                </ul>
                
            </div>
        </div>

	</div><!-- .container(-fluid) -->

</footer><!-- .site-navigation -->