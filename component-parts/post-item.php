<?php
	$post_item_has_bg = ( isset( $args['post-item-has-bg'] ) ) ? $args['post-item-has-bg'] : '';
	$post_item_id     = ( isset( $args['post-id'] ) ) ? $args['post-id'] : '';
	$extra_class      = ( isset( $args['class'] ) ) ? $args['class'] : '';

	$image_path = get_stylesheet_directory_uri() . '/images/';
	$post_url   = get_permalink();
	$post_title = get_the_title();

	$post_excerpt  = get_the_excerpt();
	$post_excerpt  = preg_replace( '/<a\b[^>]*>(.*?)<\/a>/i', '', $post_excerpt );
	$post_excerpt  = str_replace( '[...]', '...', $post_excerpt );
	$post_excerpt  = wp_strip_all_tags( $post_excerpt );
	$thumbnail_url = '';
	$thumbnail_alt = '';

if ( has_post_thumbnail() ) {
	$thumbnail_id  = get_post_thumbnail_id();
	$thumbnail_url = wp_get_attachment_image_src( $thumbnail_id, 'post-item' )[0];
	$thumbnail_alt = get_post_meta( $thumbnail_id, '_wp_attachment_image_alt', true );
} else {
	$thumbnail_default = get_field( 'default_image', 'options' );

	if ( ! empty( $thumbnail_default ) ) {
		$thumbnail_url = wp_get_attachment_image_src( $thumbnail_default['ID'], 'post-item' )[0];
		$thumbnail_alt = get_the_title();
	}
}

if ( $post_item_has_bg ) {
	$extra_class .= ' card-has-bg';
} else {
	$extra_class .= ' card-default';
}

if ( $post_item_id ) {
	$extra_class .= ' post-' . $post_item_id;
}
?>

<div class="card <?php echo esc_attr( $extra_class ); ?>">
	<a href="<?php echo esc_url( $post_url ); ?>">
		<img 
			src="<?php echo esc_url( $thumbnail_url ); ?>" 
			alt="<?php echo esc_textarea( $thumbnail_alt ); ?>"
			class="card-img-top"
			>
	</a>

	<div class="card-body">
		<div class="card-title">
			<a href="<?php echo esc_url( $post_url ); ?>">
				<?php the_title(); ?>
			</a>
		</div>

		<?php if ( '...' !== $post_excerpt ) : ?>
			<p class="card-text">
				<?php echo esc_textarea( $post_excerpt ); ?>
			</p>
		<?php endif; ?>
	</div>

	<div class="card-footer">
		<a 
			href="<?php echo esc_url( $post_url ); ?>" 
			class="card-link1"
			>
			<span>
				<?php esc_html_e( 'Read More', 'understrap' ); ?>
			</span>

			<i class="bi bi-arrow-right ps-1"></i>
		</a>
	</div>
</div>
