<?php
/**
 * Blogs Archive Page.
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$blog_title_description = get_field( 'blog_title_description', 'options' );
$section_title          = ( isset( $blog_title_description ['title'] ) ) ? $blog_title_description ['title'] : '';
$section_title_tag      = ( isset( $blog_title_description ['title_tag'] ) ) ? $blog_title_description ['title_tag'] : '';
$section_description    = ( isset( $blog_title_description ['description'] ) ) ? $blog_title_description ['description'] : '';
$blog_posts_per_row     = get_field( 'blog_posts_per_row', 'options' );
$blog_posts_sidebar     = get_field( 'blog_posts_sidebar', 'options' );
$default_image          = get_field( 'default_image', 'options' );
$blog_posts_have_bg     = get_field( 'blog_posts_have_bg', 'options' );
$blog_sidebar_has_bg    = get_field( 'blog_sidebar_has_bg', 'options' );
$blog_sidebar_mobile    = get_field( 'blog_sidebar_mobile', 'options' );
$blog_container_class   = '';
$blog_sidebar_class     = '';
$single_post_class      = 'col-12 col-md-6';
$blog_posts_wrap_class  = 'col-12';

$blog_paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;

if ( $blog_sidebar_has_bg ) {
	$blog_sidebar_class = 'blog-sidebar-has-bg';
}

if ( '3' === $blog_posts_per_row ) {
	$single_post_class = 'col-12 col-md-6 col-xxl-4';
}

if ( 'default' !== $blog_posts_sidebar ) {
	$blog_posts_wrap_class = 'col-12 col-lg-8';
}

if ( $blog_sidebar_mobile ) {
	$blog_container_class .= ' blog-has-sidebar-mobile';
}

$args = array(
	'post_type'      => 'post',
	'post_status'    => 'publish',
	'posts_per_page' => 6,
	'paged'          => $blog_paged,
	'orderby'        => 'date',
	'order'          => 'DESC',
);

$the_query = new WP_Query( $args );

get_header();
?>

<div class="container mt-10 mb-10 <?php echo esc_attr( $blog_container_class ); ?>">

	<?php if ( $section_title || $section_description ) : ?>
		<div class="row mb-8">
			<div class="col-12 col-lg-10 m-auto">
				<div class="blog-title-description-wrap mb-10">
					<div class="col-xl-8 m-auto">
						<div class="blog-title-description text-center">
							<?php if ( $section_title ) : ?>
								<<?php echo esc_attr( $section_title_tag ); ?> class="block-title-description-buttons-title fs-2">
									<?php echo esc_textarea( $section_title ); ?>
								</<?php echo esc_attr( $section_title_tag ); ?>>
							<?php endif; ?>

							<?php if ( $section_description ) : ?>
								<div class="block-title-description-buttons-text mt-8">
									<?php echo wp_kses( $section_description, true ); ?>
								</div>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	<?php endif; ?>	

	<div class="row">
		<?php if ( 'left' === $blog_posts_sidebar ) : ?>
			<div class="col-lg-4 blog-sidebar-wrap">
				<div class="<?php echo esc_attr( $blog_sidebar_class ); ?>">
					<?php
					if ( is_active_sidebar( 'blog-sidebar' ) ) {
						dynamic_sidebar( 'blog-sidebar' );
					}
					?>
				</div>
			</div>
		<?php endif; ?>

		<div class="<?php echo esc_attr( $blog_posts_wrap_class ); ?> blog-items-wrap">	
			<?php if ( $the_query->have_posts() ) : ?>
				<div class="row">
					<?php
					while ( $the_query->have_posts() ) :
						$the_query->the_post();
						?>
						<div class="<?php echo esc_attr( $single_post_class ); ?> mb-8">
							<?php
								get_template_part(
									'component-parts/post-item',
									'',
									array(
										'post-item-has-bg' => $blog_posts_have_bg,
										'post-id'          => get_the_ID(),
										'class'            => 'h-100',
									)
								);
							?>
						</div>
					<?php endwhile; ?>
				</div>

				<?php wp_reset_query(); ?>
			<?php endif; ?>

			<?php
				$pagination_args = array(
					'base'    => str_replace( 99999999, '%#%', esc_url( get_pagenum_link( 99999999 ) ) ),
					'format'  => '?paged=%#%',
					'current' => max( 1, $the_query->get( 'paged' ) ),
					'total'   => $the_query->max_num_pages,
				);
				understrap_pagination( $pagination_args, 'pagination pt-5' );
				?>
		</div> <!-- .col -->

		<?php if ( 'right' === $blog_posts_sidebar ) : ?>
			<div class="col-lg-4 blog-sidebar-wrap">
				<div class="<?php echo esc_attr( $blog_sidebar_class ); ?>">
					<?php
					if ( is_active_sidebar( 'blog-sidebar' ) ) {
						dynamic_sidebar( 'blog-sidebar' );
					}
					?>
				</div>
			</div>
		<?php endif; ?>

	</div> <!-- .row -->
</div> <!-- .container -->

<?php
get_footer();
