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

// color_name : class_prefix_displaying
$ui_theme_colors = [
    'primary'      => 'white',
    'secondary'  => 'white',
    'success' => 'white',
    'danger' => 'white',
    'warning' => 'dark',
    'info' => 'dark',
    'light' => 'dark',
    'dark' => 'white',
    'white' => 'dark',
];

$bootsctap_colors_text = __('<p>In addition, you can use <a href="https://getbootstrap.com/docs/5.2/customize/color/#theme-colors" target="_blank">Bootstrap colors</a>.</p>', 'seoplus+');
?>

<?php get_template_part('component-parts/top-banner-notification'); ?>
<?php get_template_part('component-parts/header-nav-basic'); ?>

<div class="container">
    <div class="row mt-5">
        <div class="col-12">
            <h1>Theme starter UI Kit</h1>
            <p>
                Current version of theme use Bootstrap v5.1.1. You can use all Bootstrap classes. 
                You can find custom classes which built in the same way as Bootstrap core.
            </p>
            <p class="mb-0">
                Documentation: 
                <a href="https://getbootstrap.com/docs/5.1/getting-started/introduction/" target="_blank">Bootstrap</a>
            </p>
            <p class="mb-0">
                Icons: 
                <a href="https://icons.getbootstrap.com//" target="_blank">Bootstrap Icons</a>
            </p>
        </div>
    </div>

    <div class="row mt-10">
        <div class="col-12">
            <h2>Headings</h2>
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
            <h2>Font size</h2>
            <p>Has responsive settings</p>
        </div>

        <div class="col-12 col-md-6">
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

        <div class="col-12 col-md-6">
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
            <h2>Font Family</h2>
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
            <h2>Font Weight</h2>

            <p class="fw-light mb-0">.fw-light 300</p>
            <p class="fw-normal mb-0">.fw-normal 400</p>
            <p class="fw-medium mb-0">.fw-medium 500</p>
            <p class="fw-bold mb-0">.fw-bold 700</p>
            <p class="fst-italic mb-0">.fst-italic</p>
            <p class="fst-normal mb-0">.fst-normal</p>
        </div>

        <div class="col-6">
            <h2>Text Decoration</h2>

            <p class="text-decoration-underline">.text-decoration-underline</p>
            <p class="text-decoration-line-through">.text-decoration-line-through</p>
            <a href="#" class="text-decoration-none">.text-decoration-none</a>
        </div>
    </div>

    <div class="row mt-10">
        <div class="col-12">
            <h2>Lihe Leight</h2>
        </div>

        <div class="col-12">
            <?php 
                for ($j=2.2; $j >= 0.7 ; $j-=0.1) {
                    $class_name = str_replace('.', '-', $j);
                    echo "<div class='d-block fs-4 lh-$class_name'>.lh-$class_name</div>";
                }

                echo "<div class='d-block fs-4 lh-0 mt-3'>.lh-0</div>";
            ?>
        </div>
    </div>

    <div class="row mt-10">
        <div class="col-6">
            <h2>Text wrapping and overflow</h2>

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
            <h2>Word break</h2>

            <p class="border border-dark text-break p-3" >
                <strong>.text-break</strong>
                OneLongWord_mmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmm
            </p>
        </div>
    </div>

    <div class="row mt-10">
        <div class="col-6">
            <h2>Text transform</h2>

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
            <h2>Theme Colors</h2>
            <?php echo $bootsctap_colors_text; ?>

            <div class="row mt-3">
                <?php foreach ($ui_theme_colors as $color_name => $class_for_displaying) : ?>
                    <div class="col-sm-6 col-md-4 col-lg-3 col-xl-2">
                        <div class="p-3 mt-4 border bg-<?php echo $color_name; ?> text-<?php echo $class_for_displaying; ?>">
                            .bg-<?php echo $color_name; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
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
            <h2>Borders</h2>

            <!-- Start Border Colors -->
            <div class="row mt-5">
                <div class="col-12">
                    <h3 class="mb-2">Border Color</h3>
                    <?php echo $bootsctap_colors_text; ?>

                    <div class="d-flex flex-wrap pt-5 pb-4 px-5" style="background-color: #dcdcdc;">
                        <?php foreach ($ui_theme_colors as $color_name => $class_for_displaying) : ?>
                            <div class="me-3 mb-5">
                                <span>.border-<?php echo $color_name; ?></span>
                                <div style="width: 140px; height: 140px;" class="border border-3 border-<?php echo $color_name; ?> mt-2"></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                </div>
            </div>
            <!-- End Border Colors -->
        </div>

        <div class="col-12 mt-8">
            <h3>Borders Responsive</h3>

            <div class="row mt-3">
                <div class="col-12">
                    <ul class="list-reset">
                        <li>.border-top-xl-1</li>
                        <li>.border-end-xl-1</li>
                        <li>.border-bottom-xl-1</li>
                        <li>.border-start-xl-1</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-10">
        <div class="col-12">
            <h2>Buttons</h2>
        </div>

        <div class="col-12 mt-3">
            <?php foreach ($ui_theme_colors as $color_name => $class_for_displaying) : ?>
                <button type="button" class="btn btn-<?php echo $color_name; ?> text-capitalize">
                    <?php echo $color_name; ?>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="col-12 mt-3">
            <?php foreach ($ui_theme_colors as $color_name => $class_for_displaying) : ?>
                <button type="button" class="btn btn-outline-<?php echo $color_name; ?> text-capitalize">
                    <?php echo $color_name; ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="row mt-10">
        <div class="col-12">
            <h2>Alt Buttons</h2>
        </div>

        <div class="col-12 mt-3">
            <a href="#" class="btn-alt btn-alt-primary">Button 1</a>
            <button type="button" class="btn-alt btn-alt-dark">Button 1</button>
            <button type="button" class="btn-alt btn-alt-secondary">Button 1</button>
        </div>
    </div>

    <div class="row mt-10">
        <div class="col-12">
            <h2>List Styles</h2>
        </div>

        <div class="col-12 my-3">
            <ul class="list-reset">
                <li>
                    <strong>.list-reset</strong>
                </li>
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
            <h2>Social Links</h2>
            <p>
                Icons for social media you can find in 
                <a href="https://icons.getbootstrap.com/" target="_blank">Bootstrap Icons</a>
            </p>
        </div>

        <div class="col-4 mt-5">
            <strong class="d-block">.social-list .social-list-primary</strong>
            <ul class="social-list mt-2">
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

        <div class="col-4 mt-5">
            <strong class="d-block">.social-list .social-list-secondary</strong>
            <ul class="social-list social-list-secondary mt-2">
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

        <div class="col-4 mt-5">
            <strong class="d-block">.social-list .social-list-dark</strong>
            <ul class="social-list social-list-dark mt-2">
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

        <div class="col-4 mt-5 bg-primary py-3">
            <strong class="d-block text-white">.social-list .social-list-white</strong>
            <ul class="social-list social-list-white mt-2">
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

        <div class="col-4 mt-5 bg-black py-3">
            <strong class="d-block text-white">.social-list .social-list-black-white </strong>

            <ul class="social-list social-list-white-black mt-2">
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
</div>

<?php
get_footer();
