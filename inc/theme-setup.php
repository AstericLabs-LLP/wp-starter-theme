<?php
/**
 * Theme setup — add_theme_support, image sizes, etc.
 *
 * @package WPStarterTheme
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'after_setup_theme', 'wp_starter_setup' );

function wp_starter_setup(): void {
	// Make theme available for translation
	load_theme_textdomain( 'wp-starter', WP_STARTER_DIR . '/languages' );

	// Add default posts and comments RSS feed links
	add_theme_support( 'automatic-feed-links' );

	// Title tag managed by WordPress
	add_theme_support( 'title-tag' );

	// Featured images
	add_theme_support( 'post-thumbnails' );

	// Custom logo
	add_theme_support( 'custom-logo', [
		'height'               => 60,
		'width'                => 200,
		'flex-height'          => true,
		'flex-width'           => true,
		'unlink-homepage-logo' => true,
	] );

	// HTML5 support
	add_theme_support( 'html5', [
		'search-form', 'comment-form', 'comment-list',
		'gallery', 'caption', 'style', 'script',
	] );

	// Custom background
	add_theme_support( 'custom-background', [
		'default-color' => 'ffffff',
	] );

	// Gutenberg editor styles
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor-style.css' );

	// Wide alignment support for blocks
	add_theme_support( 'align-wide' );

	// Responsive embeds
	add_theme_support( 'responsive-embeds' );

	// Block patterns
	add_theme_support( 'core-block-patterns' );

	// WooCommerce support
	add_theme_support( 'woocommerce', [
		'thumbnail_image_width'         => 450,
		'single_image_width'            => 800,
		'product_grid' => [
			'default_rows'    => 3,
			'min_rows'        => 2,
			'max_rows'        => 8,
			'default_columns' => 3,
			'min_columns'     => 2,
			'max_columns'     => 4,
		],
	] );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	// Image sizes
	add_image_size( 'starter-card',    800, 450, true );
	add_image_size( 'starter-hero',   1920, 720, true );
	add_image_size( 'starter-thumb',   400, 400, true );
	add_image_size( 'starter-feature', 800, 600, true );

	// Nav menus
	register_nav_menus( [
		'primary'  => __( 'Primary Navigation', 'wp-starter' ),
		'footer'   => __( 'Footer Navigation', 'wp-starter' ),
		'mobile'   => __( 'Mobile Navigation', 'wp-starter' ),
		'account'  => __( 'Account Menu', 'wp-starter' ),
	] );
}

// ─── Content width ────────────────────────────────────────────────────────────

function wp_starter_content_width(): void {
	$GLOBALS['content_width'] ??= 1280;
}
add_action( 'after_setup_theme', 'wp_starter_content_width', 0 );
