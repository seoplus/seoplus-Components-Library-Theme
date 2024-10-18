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

