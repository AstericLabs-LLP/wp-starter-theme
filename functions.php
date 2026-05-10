<?php
/**
 * WP Starter Theme — functions.php
 *
 * @package WPStarterTheme
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ─── Constants ────────────────────────────────────────────────────────────────

define( 'WP_STARTER_VERSION', '1.0.0' );
define( 'WP_STARTER_DIR',     get_template_directory() );
define( 'WP_STARTER_URI',     get_template_directory_uri() );

// ─── Includes ─────────────────────────────────────────────────────────────────

require_once WP_STARTER_DIR . '/inc/theme-setup.php';
require_once WP_STARTER_DIR . '/inc/enqueue.php';
require_once WP_STARTER_DIR . '/inc/menus.php';
require_once WP_STARTER_DIR . '/inc/widgets.php';
require_once WP_STARTER_DIR . '/inc/custom-post-types.php';
require_once WP_STARTER_DIR . '/inc/acf-fields.php';
require_once WP_STARTER_DIR . '/inc/helpers.php';
require_once WP_STARTER_DIR . '/inc/template-functions.php';
require_once WP_STARTER_DIR . '/inc/customizer.php';

if ( class_exists( 'WooCommerce' ) ) {
	require_once WP_STARTER_DIR . '/inc/woocommerce.php';
}
