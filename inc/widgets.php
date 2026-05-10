<?php
/**
 * Register widget areas.
 *
 * @package WPStarterTheme
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'widgets_init', 'wp_starter_widgets_init' );

function wp_starter_widgets_init(): void {
	$sidebars = [
		[
			'name'          => __( 'Blog Sidebar', 'wp-starter' ),
			'id'            => 'sidebar-blog',
			'description'   => __( 'Add widgets to the blog sidebar.', 'wp-starter' ),
		],
		[
			'name'          => __( 'Footer Column 1', 'wp-starter' ),
			'id'            => 'footer-1',
			'description'   => __( 'First footer column.', 'wp-starter' ),
		],
		[
			'name'          => __( 'Footer Column 2', 'wp-starter' ),
			'id'            => 'footer-2',
			'description'   => __( 'Second footer column.', 'wp-starter' ),
		],
		[
			'name'          => __( 'Footer Column 3', 'wp-starter' ),
			'id'            => 'footer-3',
			'description'   => __( 'Third footer column.', 'wp-starter' ),
		],
		[
			'name'          => __( 'Shop Filters', 'wp-starter' ),
			'id'            => 'sidebar-shop',
			'description'   => __( 'WooCommerce shop sidebar.', 'wp-starter' ),
		],
	];

	foreach ( $sidebars as $sidebar ) {
		register_sidebar( array_merge( $sidebar, [
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		] ) );
	}
}
