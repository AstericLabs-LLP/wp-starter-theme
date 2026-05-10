<?php
/**
 * Helper / utility functions.
 *
 * @package WPStarterTheme
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Get ACF field with fallback when ACF is not active.
 */
function starter_get_field( string $field, int|bool $post_id = false ): mixed {
	if ( function_exists( 'get_field' ) ) {
		return get_field( $field, $post_id );
	}
	return get_post_meta( $post_id ?: get_the_ID(), $field, true ) ?: null;
}

/**
 * Render a template part with data context.
 */
function starter_get_template_part( string $slug, string $name = '', array $args = [] ): void {
	if ( $args ) {
		set_query_var( 'starter_template_args', $args );
	}
	get_template_part( $slug, $name ?: null, $args );
}

/**
 * Return SVG icon markup safely.
 */
function starter_icon( string $name, string $class = '' ): string {
	$icons = [
		'arrow-right' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>',
		'check'       => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>',
		'star'        => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>',
		'cart'        => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.5 6H19"/>',
		'search'      => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>',
		'menu'        => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>',
		'x'           => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>',
	];

	$path  = $icons[ $name ] ?? '';
	$attrs = $class ? sprintf( ' class="%s"', esc_attr( $class ) ) : '';

	return sprintf(
		'<svg%s xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">%s</svg>',
		$attrs,
		$path
	);
}

/**
 * Truncate text to a given word count.
 */
function starter_truncate( string $text, int $words = 20 ): string {
	return wp_trim_words( $text, $words, '&hellip;' );
}

/**
 * Get star rating HTML.
 */
function starter_star_rating( int $rating, int $max = 5 ): string {
	$output = '<div class="star-rating" aria-label="' . esc_attr( sprintf( '%d out of %d stars', $rating, $max ) ) . '">';
	for ( $i = 1; $i <= $max; $i++ ) {
		$class = $i <= $rating ? 'star star--filled' : 'star star--empty';
		$output .= '<span class="' . $class . '">★</span>';
	}
	$output .= '</div>';
	return $output;
}

/**
 * Check if the current page is a WooCommerce page.
 */
function starter_is_woo_page(): bool {
	return function_exists( 'is_woocommerce' ) &&
		( is_woocommerce() || is_cart() || is_checkout() || is_account_page() );
}
