<?php

/**
 * Overrides the theme_mod to default to Bootstrap 5
 *
 * This function uses the `theme_mod_{$name}` hook and
 * can be duplicated to override other theme settings.
 *
 * @param string $current_mod The current value of the theme_mod.
 * @return string
 */
function understrap_default_bootstrap_version( $current_mod ) {
	return 'bootstrap5';
}
add_filter( 'theme_mod_understrap_bootstrap_version', 'understrap_default_bootstrap_version', 20 );

if ( function_exists( 'acf_add_options_page' ) ) {
	/**
	 * ACF Register Options Page.
	 */
	acf_add_options_page(
		array(
			'page_title' => 'Theme General Settings',
			'menu_title' => 'Theme Settings',
			'menu_slug'  => 'theme-general-settings',
			'capability' => 'edit_posts',
			'redirect'   => false,
		)
	);

	acf_add_options_sub_page(
		array(
			'page_title'  => 'Theme Header Settings',
			'menu_title'  => 'Header',
			'parent_slug' => 'theme-general-settings',
		)
	);

	acf_add_options_sub_page(
		array(
			'page_title'  => 'Theme Footer Settings',
			'menu_title'  => 'Footer',
			'parent_slug' => 'theme-general-settings',
		)
	);

	acf_add_options_sub_page(
		array(
			'page_title'  => 'Theme Popups Settings',
			'menu_title'  => 'Popups',
			'parent_slug' => 'theme-general-settings',
		)
	);
}


/**
 * Register Image Sizes.
 */
add_image_size( 'post-item', 600, 420, true );


if ( ! function_exists( 'custom_excerpt_length' ) ) {
	/**
	 * Quote Length.
	 *
	 * @param [type] $length - length of the quote.
	 * @return string.
	 */
	function custom_excerpt_length( $length ) {
		$quote_length = 32;

		return $quote_length;
	}
}
add_filter( 'excerpt_length', 'custom_excerpt_length' );


if ( ! function_exists( 'deregister_default_widgets' ) ) {
	/**
	 * Deregister Default Widgets.
	 *
	 * @return void
	 */
	function deregister_default_widgets() {
		unregister_sidebar( 'right-sidebar' );
		unregister_sidebar( 'left-sidebar' );
		unregister_sidebar( 'hero' );
		unregister_sidebar( 'herocanvas' );
		unregister_sidebar( 'statichero' );
		unregister_sidebar( 'footerfull' );
	}
}
add_action( 'widgets_init', 'deregister_default_widgets', 11 );


if ( ! function_exists( 'register_custom_sidebar' ) ) {
	/**
	 * Register Custom Sidebar.
	 *
	 * @return void
	 */
	function register_custom_sidebar() {
		register_sidebar(
			array(
				'name'          => __( 'Blog Sidebar', 'understrap' ),
				'id'            => 'blog-sidebar',
				'before_widget' => '<div id="%1$s" class="widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<h3 class="widget-title">',
				'after_title'   => '</h3>',
			)
		);
	}
}
add_action( 'widgets_init', 'register_custom_sidebar' );


if ( ! function_exists( 'understrap_all_excerpts_get_more_link' ) ) {
	/**
	 * Adds a custom read more link to all excerpts, manually or automatically generated
	 *
	 * @param string $post_excerpt Posts's excerpt.
	 *
	 * @return string
	 */
	function understrap_all_excerpts_get_more_link( $post_excerpt ) {
		if ( ! is_admin() && $post_excerpt != '' && get_post_type() != 'projects' ) {
			$post_excerpt = substr( $post_excerpt, 0, 200 );
			$post_excerpt = substr( $post_excerpt, 0, strrpos( $post_excerpt, ' ' ) );
			$post_excerpt = $post_excerpt . '...';
		}
		return $post_excerpt;
	}
}
add_filter( 'wp_trim_excerpt', 'understrap_all_excerpts_get_more_link' );


/**
 * Save custom URL field for image attachments.
 */
add_filter('attachment_fields_to_save', function ($post, $attachment) {
	if (isset($attachment['related_link'])) {
		$url = trim(wp_unslash($attachment['related_link']));

		if ($url !== '') {
			update_post_meta(
				(int) $post['ID'],
				'related_link',
				esc_url_raw($url)
			);
		} else {
			delete_post_meta((int) $post['ID'], 'related_link');
		}
	}

	return $post;
}, 10, 2);

/**
 * Add related_link to ACF Gallery image array.
 */
add_filter('acf/format_value/type=gallery', function ($value, $post_id, $field) {
	if ($field['name'] !== 'logos') {
		return $value;
	}

	if (empty($value) || !is_array($value)) {
		return $value;
	}

	foreach ($value as &$image) {
		if (!is_array($image)) {
			continue;
		}

		$image_id = $image['ID'] ?? $image['id'] ?? 0;

		$image['related_link'] = $image_id
			? get_post_meta($image_id, 'related_link', true)
			: '';
	}

	return $value;
}, 20, 3);

/**
 * Add custom URL field to image attachments.
 */
add_filter('attachment_fields_to_edit', function ($form_fields, $post) {
	if (!wp_attachment_is_image($post->ID)) {
		return $form_fields;
	}

	$value = get_post_meta($post->ID, 'related_link', true);

	$form_fields['related_link'] = [
		'label' => 'Related Link',
		'input' => 'html',
		'html'  => sprintf(
			'<input type="url" class="widefat" name="attachments[%d][related_link]" value="%s" placeholder="https://example.com" />',
			(int) $post->ID,
			esc_attr($value)
		),
		'helps' => 'Related URL for this image. Some components, like Logo Grid, can use this link to make each logo clickable.',
	];

	return $form_fields;
}, 10, 2);
