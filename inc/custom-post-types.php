<?php
/**
 * Custom Post Types and Taxonomies.
 *
 * @package WPStarterTheme
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'init', 'wp_starter_register_post_types' );

function wp_starter_register_post_types(): void {

	// ── Portfolio ──────────────────────────────────────────────────────────────
	register_post_type( 'portfolio', [
		'labels' => [
			'name'               => __( 'Portfolio', 'wp-starter' ),
			'singular_name'      => __( 'Portfolio Item', 'wp-starter' ),
			'add_new'            => __( 'Add New Item', 'wp-starter' ),
			'add_new_item'       => __( 'Add New Portfolio Item', 'wp-starter' ),
			'edit_item'          => __( 'Edit Portfolio Item', 'wp-starter' ),
			'view_item'          => __( 'View Portfolio Item', 'wp-starter' ),
			'search_items'       => __( 'Search Portfolio', 'wp-starter' ),
			'not_found'          => __( 'No portfolio items found', 'wp-starter' ),
			'menu_name'          => __( 'Portfolio', 'wp-starter' ),
		],
		'public'             => true,
		'has_archive'        => true,
		'menu_icon'          => 'dashicons-portfolio',
		'menu_position'      => 5,
		'supports'           => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ],
		'rewrite'            => [ 'slug' => 'portfolio' ],
		'show_in_rest'       => true, // Gutenberg support
	] );

	// ── Testimonials ──────────────────────────────────────────────────────────
	register_post_type( 'testimonial', [
		'labels' => [
			'name'          => __( 'Testimonials', 'wp-starter' ),
			'singular_name' => __( 'Testimonial', 'wp-starter' ),
			'add_new_item'  => __( 'Add New Testimonial', 'wp-starter' ),
			'edit_item'     => __( 'Edit Testimonial', 'wp-starter' ),
			'menu_name'     => __( 'Testimonials', 'wp-starter' ),
		],
		'public'        => false,
		'show_ui'       => true,
		'menu_icon'     => 'dashicons-format-quote',
		'menu_position' => 6,
		'supports'      => [ 'title', 'editor', 'thumbnail' ],
		'show_in_rest'  => true,
	] );

	// ── Team Members ──────────────────────────────────────────────────────────
	register_post_type( 'team_member', [
		'labels' => [
			'name'          => __( 'Team', 'wp-starter' ),
			'singular_name' => __( 'Team Member', 'wp-starter' ),
			'add_new_item'  => __( 'Add New Team Member', 'wp-starter' ),
			'menu_name'     => __( 'Team', 'wp-starter' ),
		],
		'public'        => false,
		'show_ui'       => true,
		'menu_icon'     => 'dashicons-groups',
		'menu_position' => 7,
		'supports'      => [ 'title', 'editor', 'thumbnail' ],
		'show_in_rest'  => true,
	] );
}

// ─── Custom Taxonomies ────────────────────────────────────────────────────────

add_action( 'init', 'wp_starter_register_taxonomies' );

function wp_starter_register_taxonomies(): void {

	// Portfolio categories
	register_taxonomy( 'portfolio_category', 'portfolio', [
		'labels' => [
			'name'          => __( 'Portfolio Categories', 'wp-starter' ),
			'singular_name' => __( 'Portfolio Category', 'wp-starter' ),
			'menu_name'     => __( 'Categories', 'wp-starter' ),
		],
		'hierarchical' => true,
		'public'       => true,
		'rewrite'      => [ 'slug' => 'portfolio-category' ],
		'show_in_rest' => true,
	] );

	// Portfolio tags
	register_taxonomy( 'portfolio_tag', 'portfolio', [
		'labels' => [
			'name'          => __( 'Portfolio Tags', 'wp-starter' ),
			'singular_name' => __( 'Portfolio Tag', 'wp-starter' ),
			'menu_name'     => __( 'Tags', 'wp-starter' ),
		],
		'hierarchical' => false,
		'public'       => true,
		'rewrite'      => [ 'slug' => 'portfolio-tag' ],
		'show_in_rest' => true,
	] );
}
