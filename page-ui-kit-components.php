<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

get_header();

$container = get_theme_mod( 'understrap_container_type' );

?>

<div class="container-fluid">
    <div class="container">
        <div class="row mt-5">
            <div class="col-12">
                <h2>Notification</h2>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <?php get_template_part('component-parts/top-banner-notification'); ?>
    </div>
</div>


<div class="container-fluid mt-10">
    <div class="container">
        <div class="row mt-5">
            <div class="col-12">
                <h2>Headers</h2>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <?php get_template_part('component-parts/header-nav-basic'); ?>
        <?php get_template_part('component-parts/header-nav-justify-left'); ?>
        <?php get_template_part('component-parts/header-nav-centered'); ?>
    </div>
</div>

<div class="container">
    <div class="row mt-10">
        <div class="col-12">
            <h2>Blockquotes</h2>
        </div>

        <div class="col-12 mt-3">
            <figure class="py-7 border-top border-bottom border-3">
                <blockquote class="blockquote">
                    <p>
                        Pullquote ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                    </p>
                </blockquote>

                <figcaption class="blockquote-footer">
                    <span class="d-block">First Last,</span> 
                    <span class="d-block">Job Title, Company</span>
                </figcaption>
            </figure>
        </div>
    </div>
</div>

<div class="mt-5 bg-primary">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <figure class="p-7 py-10 text-center">
                    <i class="bi bi-person text-white" style="font-size: 65px"></i>

                    <blockquote class="">
                        <p class="fs-2 fst-italic font-monospace text-white">
                            "Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat."
                        </p>
                    </blockquote>

                    <figcaption class="text-white font-monospace">
                        <span class="d-block">- First Last, Title</span> 
                        <span class="d-block">Company</span>
                    </figcaption>
                </figure>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row mt-10 mb-10">
        <div class="col-12">
            <h2>Card Icon</h2>
        </div>

        <div class="col-lg-4 my-3">
            <div class="card-icon card-icon-group">
                <i class="bi bi-search"></i>
                <h5 class="card-icon-title">Column Title (H5)</h5>
                <p>
                    Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do.
                </p>
                <a href="#">Learn More</a>
            </div>
        </div>

        <div class="col-lg-4 my-3">
            <div class="card-icon card-icon-group">
                <i class="bi bi-file-earmark-text"></i>
                <h5 class="card-icon-title">Column Title (H5)</h5>
                <p>
                    Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do. Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do.
                </p>
                <a href="#">Learn More</a>
            </div>
        </div>

        <div class="col-lg-4 my-3">
            <div class="card-icon card-icon-group">
                <i class="bi bi-award"></i>
                <h5 class="card-icon-title">Column Title Column Title Column Title (H5)</h5>
                <p>
                    Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do.
                </p>
                <a href="#">Learn More</a>
            </div>
        </div>
    </div>
</div>


<div class="container">
    <hr>
    
    <div class="row mt-10 mb-10">
        <div class="col-12">
            <h2>Post Meta</h2>
        </div>

        <div class="col-12 mt-3">
            <div class="mt-4">
                <button class="button-tag">Category Tag</button>
            </div>
            
            <p class="mt-7">
                <i class="bi bi-calendar3 me-2"></i>
                <span class="fs-8">Sep 21, 2022</span>
            </p>

            <div class="d-flex mt-7">
                <div class="me-4">
                    <img 
                        src="<?php bloginfo( 'stylesheet_directory' ); ?>/images/default-author.png" 
                        class="rounded-pill float-start w-100 h-auto" alt="Default Image"
                    >
                </div>

                <div class="fs-8">
                    <strong class="d-block">First Last,</strong>
                    <span class="d-block">Title, Company</span>
                </div>
            </div>
        </div>
    </div>

    <hr>
</div>

<section>
    <div class="container">
        <div class="row mt-10 mb-10">
            <div class="col-12">
                <h2>Footer V1. 1/2 + 1/4 + 1/4</h2>
            </div>
        </div>
    </div>

    <div class="bg-primary text-white pt-10 pb-7 py-xl-17 fs-7">
        <?php get_template_part('component-parts/footer-v1'); ?>
    </div>
</section>

<section>
    <div class="container">
        <div class="row mt-10 mb-10">
            <div class="col-12">
                <h2>Footer V2. 1/4 + 1/4 + 1/4 + 1/4</h2>
            </div>
        </div>
    </div>

    <div class="bg-primary text-white pt-10 pb-7 py-xl-17 fs-7">
        <?php get_template_part('component-parts/footer-v2'); ?>
    </div>
</section>

<section>
    <div class="container">
        <div class="row mt-10 mb-10">
            <div class="col-12">
                <h2>Footer V3. 1/4 + 1/4 + 1/4 + 1/4</h2>
            </div>
        </div>
    </div>

    <div class="bg-primary text-white pt-10 pb-7 py-xl-17 fs-7">
        <?php get_template_part('component-parts/footer-v3'); ?>
    </div>
</section>

<section>
    <div class="container">
        <div class="row mt-10 mb-10">
            <div class="col-12">
                <h2>Footer Minimal</h2>
            </div>
        </div>
    </div>

    <div class="bg-primary text-white pt-10 pb-12 fs-7">
        <?php get_template_part('component-parts/footer-minimal'); ?>
    </div>
</section>

<section>
    <div class="container">
        <div class="row mt-10 mb-10">
            <div class="col-12">
                <h2>Footer Copiright V1</h2>
            </div>
        </div>
    </div>

    <?php get_template_part('component-parts/footer-copyright-v1'); ?>
</section>

<section>
    <div class="container">
        <div class="row mt-10 mb-10">
            <div class="col-12">
                <h2>Footer Copiright Minimal</h2>
            </div>
        </div>
    </div>

    <?php get_template_part('component-parts/footer-copyright-minimal'); ?>
</section>


<?php
get_footer();
