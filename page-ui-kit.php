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

<?php get_template_part('component-parts/top-banner-notification'); ?>
<?php get_template_part('component-parts/header-nav-basic'); ?>

<div class="container">
    <div class="row mt-5">
        <div class="col-12">
            <h2 id="headings">Headings</h2>
        </div>

        <div class="col-12 mt-3">
            <h1>h1. Bootstrap heading</h1>
            <h2>h2. Bootstrap heading</h2>
            <h3>h3. Bootstrap heading</h3>
            <h4>h4. Bootstrap heading</h4>
            <h5>h5. Bootstrap heading</h5>
            <h6>h6. Bootstrap heading</h6>
        </div>
    </div>

    
    <div class="row mt-10">
        <div class="col-12">
            <h2 id="headings">Font size</h2>
            <p>Has responsive settings</p>
        </div>

        <div class="col-12 col-md-6 border-xl">
            <p class="fs-1 mb-0">.fs-1 text</p>
            <p class="fs-2 mb-0">.fs-2 text</p>
            <p class="fs-3 mb-0">.fs-3 text</p>
            <p class="fs-4 mb-0">.fs-4 text</p>
            <p class="fs-5 mb-0">.fs-5 text</p>
            <p class="fs-6 mb-0">.fs-6 text</p>
            <p class="fs-7 mb-0">.fs-7 text</p>
            <p class="fs-8 mb-0">.fs-8 text</p>
            <p class="fs-9 mb-0">.fs-9 text</p>
        </div>

        <div class="col-12 col-md-6 border-xl">
            <p class="fs-xl-1 mb-0">.fs-xl-1 responsive</p>
            <p class="fs-xl-2 mb-0">.fs-xl-2 responsive</p>
            <p class="fs-xl-3 mb-0">.fs-xl-3 responsive</p>
            <p class="fs-xl-4 mb-0">.fs-xl-4 responsive</p>
            <p class="fs-xl-5 mb-0">.fs-xl-5 responsive</p>
            <p class="fs-xl-6 mb-0">.fs-xl-6 responsive</p>
            <p class="fs-xl-7 mb-0">.fs-xl-7 responsive</p>
            <p class="fs-xl-8 mb-0">.fs-xl-8 responsive</p>
            <p class="fs-xl-9 mb-0">.fs-xl-9 responsive</p>
        </div>
    </div>

    <div class="row mt-10">
        <div class="col-12">
            <h2 id="headings">Font Family</h2>
        </div>

        <div class="col-6">
            <strong>default</strong>
            <p class="fs-xl-4">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Pariatur minus modi ipsa officia culpa? Sint nulla exercitationem optio minima dolor.
            </p>
        </div>

        <div class="col-6">
            <strong>.font-monospace (alt font)</strong>
            <p class="fs-xl-4 font-monospace">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Pariatur minus modi ipsa officia culpa? Sint nulla exercitationem optio minima dolor.
            </p>
        </div>
    </div>

    <div class="row mt-10">
        <div class="col-6">
            <h2 id="headings">Font Weight</h2>

            <p class="fw-light mb-0">.fw-light 300</p>
            <p class="fw-normal mb-0">.fw-normal 400</p>
            <p class="fw-medium mb-0">.fw-medium 500</p>
            <p class="fw-bold mb-0">.fw-bold 700</p>
            <p class="fst-italic mb-0">.fst-italic</p>
            <p class="fst-normal mb-0">.fst-normal</p>
        </div>

        <div class="col-6">
            <h2 id="headings">Text Decoration</h2>

            <p class="text-decoration-underline">.text-decoration-underline</p>
            <p class="text-decoration-line-through">.text-decoration-line-through</p>
            <a href="#" class="text-decoration-none">.text-decoration-none</a>
        </div>
    </div>

    <div class="row mt-10">
        <div class="col-6">
            <h2 id="headings">Text wrapping and overflow</h2>

            <div class="row">
                <div class="col-auto">
                    <p class="border border-dark text-wrap p-3" style="width: 140px;">
                        <strong>.text-wrap</strong>
                        Lorem ipsum dolor sit amet.
                    </p>
                </div>

                <div class="col-auto">
                    <p class="border border-dark text-nowrap p-3" style="width: 140px;">
                        <strong>.text-nowrap</strong>
                        Lorem ipsum dolor sit amet.
                    </p>
                </div>
            </div>      
        </div>

        <div class="col-6">
            <h2 id="headings">Word break</h2>

            <p class="border border-dark text-break p-3" >
                <strong>.text-break</strong>
                OneLongWord_mmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmm
            </p>
        </div>
    </div>

    <div class="row mt-10">
        <div class="col-6">
            <h2 id="headings">Text transform</h2>

            <p class="text-lowercase"><strong>.text-lowercase</strong> Lowercased text.</p>
            <p class="text-uppercase"><strong>.text-uppercase</strong> Uppercased text.</p>
            <p class="text-capitalize"><strong>.text-capitalize</strong> CapiTaliZed text.</p>
        </div>
    </div>

    <div class="row mt-10">
        <div class="col-6">
            <h2>Link Decoration</h2>

            <a href="#" class="d-inline-block my-2">default link styles</a><br>
            <a href="#" class="d-inline-block my-2 link-decoration-dotted">.link-decoration-dotted</a><br>
            <a href="#" class="d-inline-block my-2 link-decoration-underline">.link-decoration-underline</a><br>
            <a href="#" class="d-inline-block my-2 text-decoration-none">.text-decoration-none</a><br>
            <a href="#" class="d-inline-block my-2 link-hover-underline">.link-hover-underline</a><br>
            <a href="#" class="d-inline-block my-2 link-hover-decoration-none">.link-hover-decoration-none</a>
        </div>

        <div class="col-6">
            <h2>Cursors</h2>

            <div class="cursor-pointer my-2">.cursor-pointer</div>
            <div class="cursor-not-allowed my-2">.cursor-not-allowed</div>
            <div class="cursor-wait my-2">.cursor-wait</div>
            <div class="cursor-text my-2">.cursor-text</div>
            <div class="cursor-default my-2">.cursor-default</div>
            <div class="cursor-auto my-2">.cursor-auto</div>
        </div>
    </div>

    <div class="row mt-10">
        <div class="col-12">
            <h2>Border-radius Sizes</h2>

            <div class="row mt-3">
                <?php for($i=0; $i<4; $i++): ?>
                    <div class="col-md-3">
                        <div class="px-4 py-10 bg-dark text-white rounded-<?php echo $i; ?>">
                            .rounded-<?php echo $i; ?>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </div>

    <div class="row mt-10">
        <div class="col-12">
            <h2>Buttons</h2>
        </div>

        <div class="col-12 mt-3">
            <button type="button" class="btn btn-primary">Primary</button>
            <button type="button" class="btn btn-secondary">Secondary</button>
            <button type="button" class="btn btn-success">Success</button>
            <button type="button" class="btn btn-danger">Danger</button>
            <button type="button" class="btn btn-warning">Warning</button>
            <button type="button" class="btn btn-info">Info</button>
            <button type="button" class="btn btn-light">Light</button>
            <button type="button" class="btn btn-dark">Dark</button>
        </div>

        <div class="col-12 mt-3">
            <button type="button" class="btn btn-outline-primary">Primary</button>
            <button type="button" class="btn btn-outline-secondary">Secondary</button>
            <button type="button" class="btn btn-outline-success">Success</button>
            <button type="button" class="btn btn-outline-danger">Danger</button>
            <button type="button" class="btn btn-outline-warning">Warning</button>
            <button type="button" class="btn btn-outline-info">Info</button>
            <button type="button" class="btn btn-outline-light">Light</button>
            <button type="button" class="btn btn-outline-dark">Dark</button>
        </div>
    </div>

    <div class="row mt-10">
        <div class="col-12">
            <h2>List Styles</h2>
        </div>

        <div class="col-3 mt-3">
            <ul>
                <li>A first item</li>
                <li>A second item</li>
                <li>A third item</li>
                <li>A fourth item</li>
                <li>And a fifth one</li>
            </ul>
        </div>

        <div class="col-3 mt-3">
            <ul>
                <li>A first item</li>
                <ul>
                    <li>A first item</li>
                    <li>A second item</li>
                </ul>
                <li>A second item</li>
                <li>A third item</li>                
            </ul>
        </div>

        <div class="col-3 mt-3">
            <ol>
                <li>A first item</li>
                <li>A second item</li>
                <li>A third item</li>
                <li>A fourth item</li>
                <li>And a fifth one</li>
            </ol>
        </div>

        <div class="col-3 mt-3">
            <ol>
                <li>A first item</li>
                <ol>
                    <li>A first item</li>
                    <li>A second item</li>
                </ol>
                <li>A second item</li>
                <li>A third item</li>
            </ol>
        </div>
    </div>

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

    <hr>

    <div class="row mt-10 mb-10">
        <div class="col-12">
            <h2>Images</h2>
        </div>

        <?php for($i=0; $i < 3; $i++): ?>
            <div class="col-lg-4 my-3">
                <img 
                    src="<?php bloginfo( 'stylesheet_directory' ); ?>/images/default-image.jpg" 
                    class="rounded float-start w-100 h-auto" alt="Default Image"
                >
            </div>
        <?php endfor; ?>
    </div>
    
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

    <div class="row mt-10 mb-10">
        <div class="col-12">
            <h2>Pagination</h2>
        </div>

        <div class="col-12 mt-6">
            <nav aria-label="...">
                <ul class="pagination">
                    <li class="page-item disabled">
                        <a class="page-link">&laquo;</a>
                    </li>

                    <li class="page-item active" aria-current="page">
                        <a class="page-link" href="#">1</a>
                    </li>

                    <li class="page-item">
                        <a class="page-link" href="#">2</a>
                    </li>

                    <li class="page-item">
                        <span class="page-dots">…</span>
                    </li>

                    <li class="page-item">
                        <a class="page-link" href="#">3</a>
                    </li>
                    
                    <li class="page-item">
                        <a class="page-link" href="#">&raquo;</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>

    <div class="row mt-10 mb-10">
        <div class="col-12">
                
            <figure class="bg-primary p-7 py-10 text-center">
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

<?php
get_footer();
