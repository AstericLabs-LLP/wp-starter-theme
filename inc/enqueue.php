<?php
/**
 * Enqueue scripts and styles.
 *
 * @package WPStarterTheme
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'wp_enqueue_scripts', 'wp_starter_enqueue' );

function wp_starter_enqueue(): void {
	// Main theme stylesheet
	wp_enqueue_style(
		'wp-starter-style',
		get_stylesheet_uri(),
		[],
		WP_STARTER_VERSION
	);

	// Google Fonts
	wp_enqueue_style(
		'wp-starter-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap',
		[],
		null
	);

	// Theme JavaScript
	wp_enqueue_script(
		'wp-starter-script',
		WP_STARTER_URI . '/assets/js/main.js',
		[],
		WP_STARTER_VERSION,
		true
	);

	// Pass data to JS
	wp_localize_script( 'wp-starter-script', 'wpStarterData', [
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'wp_starter_nonce' ),
		'homeUrl' => home_url(),
	] );

	// Comment reply script
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	// WooCommerce styles on relevant pages
	if ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) {
		wp_enqueue_style(
			'wp-starter-woo',
			WP_STARTER_URI . '/assets/css/woocommerce.css',
			[ 'wp-starter-style' ],
			WP_STARTER_VERSION
		);
	}
}

// ─── Editor styles ────────────────────────────────────────────────────────────

add_action( 'enqueue_block_editor_assets', 'wp_starter_block_editor_assets' );

function wp_starter_block_editor_assets(): void {
	wp_enqueue_style(
		'wp-starter-editor',
		WP_STARTER_URI . '/assets/css/editor-style.css',
		[],
		WP_STARTER_VERSION
	);
}
