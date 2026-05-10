<?php
/**
 * Template functions called from template files.
 *
 * @package WPStarterTheme
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Output the site logo or name.
 */
function wp_starter_the_logo(): void {
	if ( has_custom_logo() ) {
		the_custom_logo();
	} else {
		echo '<a href="' . esc_url( home_url( '/' ) ) . '" class="site-logo__text">' . esc_html( get_bloginfo( 'name' ) ) . '</a>';
	}
}

/**
 * Display post meta (date, author, categories).
 */
function wp_starter_post_meta(): void {
	echo '<div class="post-meta">';
	echo '<time datetime="' . esc_attr( get_the_date( 'c' ) ) . '">' . esc_html( get_the_date() ) . '</time>';
	echo '<span class="post-meta__sep">·</span>';
	echo '<span class="post-meta__author">' . esc_html( get_the_author() ) . '</span>';

	$cats = get_the_category_list( ', ' );
	if ( $cats ) {
		echo '<span class="post-meta__sep">·</span>';
		echo '<span class="post-meta__cats">' . wp_kses_post( $cats ) . '</span>';
	}
	echo '</div>';
}

/**
 * Display pagination.
 */
function wp_starter_pagination(): void {
	$pagination = paginate_links( [
		'prev_text' => '&larr; ' . __( 'Previous', 'wp-starter' ),
		'next_text' => __( 'Next', 'wp-starter' ) . ' &rarr;',
		'type'      => 'array',
	] );

	if ( ! $pagination ) return;

	echo '<nav class="pagination" aria-label="' . esc_attr__( 'Pagination', 'wp-starter' ) . '"><div class="pagination__inner">';
	foreach ( $pagination as $link ) {
		echo $link; // phpcs:ignore
	}
	echo '</div></nav>';
}

/**
 * Display breadcrumbs (basic, without plugin).
 */
function wp_starter_breadcrumbs(): void {
	if ( is_front_page() ) return;

	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumbs', 'wp-starter' ) . '">';
	echo '<a href="' . esc_url( home_url() ) . '">' . esc_html__( 'Home', 'wp-starter' ) . '</a>';

	if ( is_singular() ) {
		$cats = get_the_category();
		if ( $cats ) {
			echo '<span aria-hidden="true"> / </span>';
			echo '<a href="' . esc_url( get_category_link( $cats[0]->term_id ) ) . '">' . esc_html( $cats[0]->name ) . '</a>';
		}
		echo '<span aria-hidden="true"> / </span>';
		echo '<span aria-current="page">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_archive() ) {
		echo '<span aria-hidden="true"> / </span>';
		echo '<span aria-current="page">' . esc_html( get_the_archive_title() ) . '</span>';
	} elseif ( is_search() ) {
		echo '<span aria-hidden="true"> / </span>';
		echo '<span aria-current="page">' . esc_html__( 'Search results', 'wp-starter' ) . '</span>';
	}

	echo '</nav>';
}

/**
 * Social sharing links for single posts.
 */
function wp_starter_sharing_links(): void {
	$url   = urlencode( get_permalink() );
	$title = urlencode( get_the_title() );

	$links = [
		'Twitter'   => "https://twitter.com/intent/tweet?url={$url}&text={$title}",
		'Facebook'  => "https://www.facebook.com/sharer/sharer.php?u={$url}",
		'LinkedIn'  => "https://www.linkedin.com/sharing/share-offsite/?url={$url}",
	];

	echo '<div class="sharing-links">';
	echo '<span class="sharing-links__label">' . esc_html__( 'Share:', 'wp-starter' ) . '</span>';
	foreach ( $links as $name => $link ) {
		printf(
			'<a href="%s" class="sharing-link" target="_blank" rel="noopener noreferrer" aria-label="%s">%s</a>',
			esc_url( $link ),
			esc_attr( sprintf( __( 'Share on %s', 'wp-starter' ), $name ) ),
			esc_html( $name )
		);
	}
	echo '</div>';
}
