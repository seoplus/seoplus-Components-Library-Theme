<?php
/**
 * Footer Copiright V1
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$container = get_theme_mod( 'understrap_container_type' );
?>

<section id="footer-copyright" class="bg-black py-7">
	<div class="<?php echo esc_attr( $container ); ?>">

        <div class="row">
            <div class="col-12 d-flex justify-content-between flex-column flex-lg-row">
                <ul class="fs-7 list-reset d-flex flex-wrap justify-content-center justify-content-lg-start order-1 order-lg-0 mt-6">
                    <li class="text-white w-100 w-lg-auto text-center text-lg-left mb-3">
                        &copy; 2022 PUR.co <span class="px-2">//</span>All rights reserved.
                    </li>

                    <li class="px-3 py-1 py-lg-0 ps-lg-10">
                        <a href="#" class="text-white">Terms</a>
                    </li>

                    <li class="px-3 py-1 py-lg-0 ps-lg-10">
                        <a href="#" class="text-white">Privacy</a>
                    </li>

                    <li class="px-3 py-1 py-lg-0 ps-lg-10">
                        <a href="#" class="text-white">Legal</a>
                    </li>
                </ul>
        
                <ul class="social-list social-list-white-black order-0 order-lg-1">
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