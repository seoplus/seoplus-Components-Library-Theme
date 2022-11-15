<?php
/**
 * Partial template for content in page.php
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;
?>

<article <?php post_class(); ?> id="post-<?php the_ID(); ?>">

	<header class="entry-header">

		

	</header><!-- .entry-header -->

	<?php echo get_the_post_thumbnail( $post->ID, 'large' ); ?>

	<div class="entry-content">
		<!-- Starter Theme Hero -->
		<div class="px-4 pt-5 my-5 text-center border-bottom">
			<h1 class="display-6 mb-4 fw-bold"><?php the_title(); ?>!</h1>
			<div class="col-lg-6 mx-auto">
			<p class="lead mb-5">Welcome to the seoplus+ starter theme! Use this theme to get started with custom web builds. Using this theme we can bring uniformity to the build process!</p>
			<div class="d-grid gap-2 d-sm-flex justify-content-sm-center mb-5">
				<a href="https://seoplus.com" target="_blank" class="btn btn-primary btn-lg px-4 me-sm-3">Visit seoplus+ site</a>
				<a href="https://my.wpengine.com/" target="_blank" class="btn btn-outline-secondary btn-lg px-4">WP Engine sites</a>
			</div>
			</div>
			<div class="overflow-hidden" style="max-height: 47vh;">
			<div class="container mt-5 px-5">
				<img src="<?php bloginfo( 'stylesheet_directory' ); ?>/images/hero-website-screenshot.jpg" class="img-fluid border rounded-3 shadow-lg mb-4" alt="Screenshot of seoplus homepage" width="700" height="760" loading="lazy">
			</div>
			</div>
		</div>

		<?php the_content(); ?>

		<?php // understrap_link_pages(); ?>

	</div><!-- .entry-content -->

	<footer class="entry-footer">

		<?php understrap_edit_post_link(); ?>

	</footer><!-- .entry-footer -->

</article><!-- #post-## -->
