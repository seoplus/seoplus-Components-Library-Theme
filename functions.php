<?php
/**
 * Understrap Child Theme functions and definitions
 *
 * @package UnderstrapChild
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;
// defined( 'CHILD_THEME_PATH' ) || exit;

/**
 * Enqueue our stylesheet and javascript file
 */
require dirname(__FILE__) . '/inc/seoplus-inc/register-components-enqueue.php';
require dirname(__FILE__) . '/inc/seoplus-inc/enqueue.php';



/**
 * Theme Settings Functions 
 * Example: add_child_theme_textdomain, understrap_default_bootstrap_version
 * 
 */
require dirname(__FILE__) . '/inc/seoplus-inc/theme-support.php';
