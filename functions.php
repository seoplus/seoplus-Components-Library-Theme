<?php
/**
 * Understrap Child Theme functions and definitions
 *
 * @package UnderstrapChild
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Enqueue our stylesheet and javascript file.
 */
require dirname( __FILE__ ) . '/inc/seoplus-inc/custom-logs.php';
require dirname( __FILE__ ) . '/inc/seoplus-inc/theme-functions.php';
require dirname( __FILE__ ) . '/inc/seoplus-inc/register-components-enqueue.php';
require dirname( __FILE__ ) . '/inc/seoplus-inc/admin/ajax-footer-templates.php';
require dirname( __FILE__ ) . '/inc/seoplus-inc/admin/admin-area-enqueue.php';
require dirname( __FILE__ ) . '/inc/seoplus-inc/gravity-form.php';
require dirname( __FILE__ ) . '/inc/seoplus-inc/enqueue.php';
require dirname( __FILE__ ) . '/inc/seoplus-inc/component-general-styles.php';
require dirname( __FILE__ ) . '/inc/seoplus-inc/component-header-navigation-styles.php';
require dirname( __FILE__ ) . '/inc/seoplus-inc/acf/acf-icons-field/acf-icons-field.php';
require dirname( __FILE__ ) . '/inc/seoplus-inc/acf/acf-default-image.php';
require dirname( __FILE__ ) . '/inc/seoplus-inc/acf/acf-expand-collapse-toggle.php';
require dirname( __FILE__ ) . '/inc/seoplus-inc/acf/acf-layout-title.php';
require dirname( __FILE__ ) . '/inc/seoplus-inc/acf/acf-google-maps.php';

/**
 * Theme Settings Functions
 * Example: add_child_theme_textdomain, understrap_default_bootstrap_version
 */
require dirname( __FILE__ ) . '/inc/seoplus-inc/theme-support.php';


/**
 * Add section "Developed by"
 */
function footer_developed_by() {
	get_template_part( 'component-parts/footer-developed-by' );
}
add_action( 'wp_footer', 'footer_developed_by' );


/**
 * Set `css_class_default` ACF field for each row in the flexible content field.
 *
 * @param int $post_id The ID of the post to update.
 */
function set_flexible_content_css_classe_default( $post_id ) {

	if ( have_rows( 'flexible_content', $post_id ) ) {
		$rows    = get_field( 'flexible_content', $post_id );
		$changed = false;

		foreach ( $rows as $key => $row ) {
			$css_class_default = $row['css_class_default'] ?? '';

			// If the class is empty or doesn't belongs to this post, we generate a new one.
			if ( '' === $css_class_default || 
				false === strpos( $css_class_default, "block-$post_id-" ) // Check if existing class belongs to this post.
			) {

				$rows[ $key ]['css_class_default'] = uniqid( "block-$post_id-" );
				$changed = true;
				
			}
		}

		if ( $changed ) {
			update_field( 'flexible_content', $rows, $post_id );
		}
	}

};

add_filter(
	'acf/save_post',
	'set_flexible_content_css_classe_default',
	20
);

