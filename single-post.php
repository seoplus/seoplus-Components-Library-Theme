<?php
/**
 * The template for displaying all single posts
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

get_header();

$blog_posts_have_bg = get_field( 'blog_posts_have_bg', 'options' );
$post_hero          = '';
$post_hero_custom   = get_field( 'post_custom_hero_show' );

if ( $post_hero_custom ) {
	$post_hero = get_field( 'post_custom_hero' );
} else {
	$post_hero = get_field( 'post_hero', 'options' );
}

$post_hero_layout  = ( isset( $post_hero['single_post_hero_position'] ) ) ? $post_hero['single_post_hero_position'] : '';
$jump_to_a_section = get_field( 'single_post_jump_to_a_section', 'option' );

$related_posts_ids     = get_field( 'post_related_posts' );
$post_modified_date    = get_the_modified_date();
$post_text_after_title = get_field( 'post_text_after_title' );
$posts_page_id         = get_option( 'page_for_posts' );
$posts_page_url        = get_permalink( $posts_page_id );

$author_id         = $post->post_author;
$author_first_name = get_the_author_meta( 'first_name', $author_id );
$author_last_name  = get_the_author_meta( 'last_name', $author_id );
$author_info_show  = get_field( 'single_post_author_info_section', 'options' );
$author_info       = get_field( 'author_info', "user_{$author_id}" );
$author_photo      = $author_info['photo'];
$author_name       = $author_info['name_and_last_name'];
$author_position   = $author_info['position'];
$author_about      = $author_info['about'];
$author_facebook   = $author_info['facebook'];
$author_instagram  = $author_info['instagram'];
$author_linkedin   = $author_info['linkedin'];
$author_twitter    = $author_info['twitter'];
$author_youtube    = $author_info['youtube'];
$author_social     = array( 'facebook', 'instagram', 'linkedin', 'twitter', 'youtube' );

$extra_class = ( isset( $args['class'] ) ) ? $args['class'] : '';
$page_id     = ( isset( $args['page-id'] ) ) ? $args['page-id'] : get_the_ID();
$unique_key  = ( isset( $args['unique-key'] ) ) ? $args['unique-key'] : get_the_ID();


// ACF component settings.
$component_setting = ( isset( $post_hero['additional_settings'] ) ) ? $post_hero['additional_settings'] : '';

// Default variables.
$component_extra_class  = '';
$component_extra_id     = '';
$component_id           = '';
$component_unique_class = '';
$component_class_list   = '';
$post_hero_class_list   = '';

if ( $related_posts_ids ) {
	$related_posts_args = array(
		'post_type'    => 'post',
		'post_status'  => 'publish',
		'orderby'      => 'post__in',
		'post__in'     => array_slice( $related_posts_ids, 0, 3 ),
		'post__not_in' => array( get_the_ID() ),
	);
} else {
	$related_posts_args = array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 3,
		'orderby'        => 'rand',
		'order'          => 'DESC',
		'post__not_in'   => array( get_the_ID() ),
	);
}

if ( 'center' === $post_hero_layout ) {
	$post_hero_class_list .= ' single-post-hero-center';
} else {
	$post_hero_class_list .= ' single-post-hero-default';
}

$related_posts_query = new WP_Query( $related_posts_args );

// Component settings.
if ( ! empty( $component_setting ) ) {

	// Create unique class.
	$page_id_md5            = substr( md5( $page_id ), 0, 5 );
	$component_unique_class = "component-{$page_id_md5}-{$unique_key}";

	// Register component styles.
	register_component_general_styles( $component_setting, $component_unique_class );

	// Component colors classes.
	$class_list_arr         = get_component_class_list( $component_setting );
	$background_color_class = $class_list_arr['background'];
	$component_extra_class  = $class_list_arr['css-class'];

	// Generate classes list.
	$component_class_list = array(
		$component_unique_class,
		$background_color_class,
		$component_extra_class,
	);

	$component_class_list = implode( ' ', array_filter( $component_class_list ) );

	// Component ID.
	$component_extra_id = get_component_general_css_id( $component_setting );
}
?>

<div class="wrapper p-0" id="single-wrapper">

	<!-- Start Single Post Hero. -->
	<section 
		class="single-post-hero <?php echo esc_attr( $component_class_list . ' ' . $post_hero_class_list ); ?>" 
		id="<?php echo esc_attr( $component_extra_id ); ?>"
		>
		<div class="container">
			<div class="row">
				<div class="col-xl-8 col-lg-10 col-lg-10 col-lg-10 m-auto">

					<h1 class="single-post-hero-title mt-6 <?php echo esc_attr( $class_list_arr['heading-color'] ); ?>">
						<?php echo esc_textarea( get_the_title() ); ?>
					</h1>

					<div class="single-post-hero-details mt-5 <?php echo esc_attr( $class_list_arr['text-color'] ); ?>">
						<div class="single-post-hero-date mt-1">
							<i class="bi bi-calendar pe-1"></i>

							<span class="fw-bold">
								<?php echo esc_textarea( $post_modified_date ); ?>
							</span>
						</div>

						<?php if ( $author_first_name || $author_last_name ) : ?>
							<div class="single-post-hero-author mt-1">
								<i class="bi bi-person-circle pe-1"></i>

								<span class="fw-bold">
									<?php echo $author_first_name . ' ' . $author_last_name; ?>
								</span>
							</div>
						<?php endif; ?>
					</div>

					<?php if ( $post_text_after_title ) : ?>
						<p class="single-post-hero-description mt-5 <?php echo esc_attr( $class_list_arr['text-color'] ); ?>">
							<?php echo wp_kses( $post_text_after_title, true ); ?>
						</p>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
	<!-- End Single Post Hero. -->

	<section class="single-post-content-wrap">
		<div class="container">

			<div class="row">
				<div class="col-xl-8 col-lg-10 col-lg-10 col-lg-10 m-auto">
					<div class="post-header">
						<div class="single-post-thumbnail">
							<?php the_post_thumbnail( 'post-item' ); ?>
						</div>

						<?php if ( function_exists( 'yoast_breadcrumb' ) ) : ?>
							<?php yoast_breadcrumb( '<div id="breadcrumbs" class="breadcrumbs py-2 d-none d-sm-block">','</div>' ); ?>
						<?php endif; ?>

						<?php if ( function_exists( 'ADDTOANY_SHARE_SAVE_KIT' ) ) : ?>
							<div class="post-header-social d-none d-xl-inline-flex">
								<?php echo do_shortcode( '[addtoany]' ); ?>
							</div>
						<?php endif; ?>
					</div>

					<?php if ( $jump_to_a_section ) : ?>
						<div class="title-anchor-links mt-7 js-jump-to-section-wrap">
							<div class="title-anchor-links-title">
								<?php echo esc_html__( 'Jump to a Section', 'understrap' ); ?>
							</div>

							<ul class="title-anchor-links-list js-jump-to-section">
							</ul>

							<div class="select2-light-wrap js-jump-to-section-select-wrap d-block d-xl-none">
								<select name="city" class="js-jump-to-section-select">
									<option></option>
								</select>
							</div>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<div class="row single-post-content js-content-before-banner mt-10">
				<div class="col-xl-6 col-lg-8 col-md-10 m-auto">
					<?php the_content(); ?>
				</div>
			</div>

			<div class="row mt-3">
				<div class="col-xl-6 col-lg-8 col-md-10 m-auto">
					<hr class="text-dark-secondary opacity-100">
				</div>
			</div>

			<?php if ( function_exists( 'ADDTOANY_SHARE_SAVE_KIT' ) ) : ?>
				<div class="row">
					<div class="col-xl-6 col-lg-8 col-md-10 m-auto">

						<div class="blog-share mt-5">
							<div class="blog-share-title">Share This Post</div>	
							<div class="mt-5">
								<?php echo do_shortcode( '[addtoany]' ); ?>
							</div>
						</div>
					</div>
				</div>
			<?php endif; ?>

		</div>
	</section>

	<?php if ( $author_info && $author_info_show ) : ?>
		<section class="container">
			<div class="row mt-7">
				<div class="col-xl-8 col-lg-10 col-lg-10 col-lg-10 m-auto">
					<div class="author-info author-info-column1">

						<?php if ( $author_photo ) : ?>
							<div class="author-info-img">
								<img src="<?php echo esc_url( $author_photo['url'] ); ?>" alt="<?php echo esc_textarea( $author_name ); ?>">
							</div>
						<?php endif; ?>

						<div class="author-info-content mt-7 mt-md-0">
							<?php if ( $author_name ) : ?>
								<div class="author-info-name">
									<?php echo esc_textarea( $author_name ); ?>
								</div>
							<?php endif; ?>

							<?php if ( $author_position ) : ?>
								<div class="author-info-job mt-2">
									<?php echo esc_textarea( $author_position ); ?>
								</div>
							<?php endif; ?>

							<?php if ( $author_about ) : ?>
								<div class="author-info-about mt-5">
									<?php echo esc_textarea( $author_about ); ?>
								</div>
							<?php endif; ?>

							<?php if ( $author_facebook || $author_instagram || $author_linkedin || $author_twitter || $author_youtube ) : ?>
								<ul class="author-info-social mt-5">

									<?php foreach ( $author_social  as $key => $social_name ) : ?>
										<?php if ( ${ 'author_' . $social_name } ) : ?>
											<li>
												<a 
													href="<?php echo esc_url( ${ 'author_' . $social_name } ); ?>" 
													target="_blank"
												>
													<i class="bi bi-<?php echo esc_textarea( $social_name ); ?>"></i>
												</a>
											</li>
										<?php endif; ?>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="more-posts">
		<div class="container mb-7 mb-md-12 mt-14">
			<div class="row">
				<div class="d-flex align-center justify-content-between">
					<h2 class="more-posts-title">More Posts</h2>

					<a 
						href="<?php echo esc_url( $posts_page_url ); ?>" 
						class="more-posts-link"
						>
						<span>
							<?php echo esc_html__( 'See All', 'understrap' ); ?>
						</span>
						<i class="bi bi-arrow-right ms-2"></i>
					</a>
				</div>
			</div>

			<?php if ( $related_posts_query->have_posts() ) : ?>
				<div class="more-posts-items">
					<div class="row mt-6">
						<?php while ( $related_posts_query->have_posts() ) : ?>
							<?php $related_posts_query->the_post(); ?>

							<div class="col-12 col-md-6 col-xl-4 mb-7">
								<?php
									get_template_part(
										'component-parts/post-item',
										'',
										array(
											'post-item-has-bg' => $blog_posts_have_bg,
											'post-id' => get_the_ID(),
											'class'   => 'h-100',
										)
									);
								?>
							</div>
						<?php endwhile; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>

</div><!-- #single-wrapper -->

<?php
get_footer();
