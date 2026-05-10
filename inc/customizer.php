<?php
/**
 * Theme Customizer settings.
 *
 * @package WPStarterTheme
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'customize_register', 'wp_starter_customize_register' );

function wp_starter_customize_register( WP_Customize_Manager $wp_customize ): void {

	// ── Colors panel ──────────────────────────────────────────────────────────
	$wp_customize->add_panel( 'wp_starter_colors', [
		'title'    => __( 'Theme Colors', 'wp-starter' ),
		'priority' => 30,
	] );

	$wp_customize->add_section( 'wp_starter_brand_colors', [
		'title'    => __( 'Brand Colors', 'wp-starter' ),
		'panel'    => 'wp_starter_colors',
	] );

	$colors = [
		'primary_color'   => [ __( 'Primary Color', 'wp-starter' ),   '#4f46e5' ],
		'secondary_color' => [ __( 'Secondary Color', 'wp-starter' ),  '#0f172a' ],
		'accent_color'    => [ __( 'Accent Color', 'wp-starter' ),     '#f59e0b' ],
	];

	foreach ( $colors as $key => [ $label, $default ] ) {
		$wp_customize->add_setting( "wp_starter_{$key}", [
			'default'           => $default,
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		] );
		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, "wp_starter_{$key}", [
			'label'   => $label,
			'section' => 'wp_starter_brand_colors',
		] ) );
	}

	// ── Footer panel ──────────────────────────────────────────────────────────
	$wp_customize->add_section( 'wp_starter_footer', [
		'title'    => __( 'Footer', 'wp-starter' ),
		'priority' => 120,
	] );

	$wp_customize->add_setting( 'wp_starter_footer_text', [
		'default'           => sprintf( '&copy; %d %s', date('Y'), get_bloginfo('name') ),
		'sanitize_callback' => 'wp_kses_post',
	] );

	$wp_customize->add_control( 'wp_starter_footer_text', [
		'label'   => __( 'Footer Copyright Text', 'wp-starter' ),
		'section' => 'wp_starter_footer',
		'type'    => 'textarea',
	] );

	// ── Social Links ──────────────────────────────────────────────────────────
	$wp_customize->add_section( 'wp_starter_social', [
		'title'    => __( 'Social Links', 'wp-starter' ),
		'priority' => 130,
	] );

	$socials = [
		'facebook'  => __( 'Facebook URL', 'wp-starter' ),
		'instagram' => __( 'Instagram URL', 'wp-starter' ),
		'twitter'   => __( 'Twitter / X URL', 'wp-starter' ),
		'linkedin'  => __( 'LinkedIn URL', 'wp-starter' ),
		'youtube'   => __( 'YouTube URL', 'wp-starter' ),
	];

	foreach ( $socials as $key => $label ) {
		$wp_customize->add_setting( "wp_starter_social_{$key}", [
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		] );
		$wp_customize->add_control( "wp_starter_social_{$key}", [
			'label'       => $label,
			'section'     => 'wp_starter_social',
			'type'        => 'url',
		] );
	}
}

// ─── Output customizer CSS ────────────────────────────────────────────────────

add_action( 'wp_head', 'wp_starter_customizer_css' );

function wp_starter_customizer_css(): void {
	$primary   = get_theme_mod( 'wp_starter_primary_color',   '#4f46e5' );
	$secondary = get_theme_mod( 'wp_starter_secondary_color', '#0f172a' );
	$accent    = get_theme_mod( 'wp_starter_accent_color',    '#f59e0b' );

	if ( $primary === '#4f46e5' && $secondary === '#0f172a' && $accent === '#f59e0b' ) {
		return; // All defaults — no need to output
	}

	printf(
		'<style id="wp-starter-customizer-css">:root{--color-primary:%s;--color-secondary:%s;--color-accent:%s;}</style>',
		esc_attr( $primary ),
		esc_attr( $secondary ),
		esc_attr( $accent )
	);
}
