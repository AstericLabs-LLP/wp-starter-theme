<?php
/**
 * Custom Nav Menu Walker for adding CSS classes to menu items.
 *
 * @package WPStarterTheme
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class WP_Starter_Walker_Nav_Menu extends Walker_Nav_Menu {

	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ): void {
		$item   = $data_object;
		$indent = str_repeat( "\t", $depth );

		$classes   = empty( $item->classes ) ? [] : (array) $item->classes;
		$classes[] = 'menu-item-' . $item->ID;

		$class_names = implode( ' ', array_filter( array_map( 'trim', $classes ) ) );

		$atts           = [];
		$atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
		$atts['target'] = ! empty( $item->target ) ? $item->target : '';
		$atts['rel']    = ! empty( $item->xfn ) ? $item->xfn : '';
		$atts['href']   = ! empty( $item->url ) ? $item->url : '';
		$atts['class']  = 'primary-nav__link' . ( in_array( 'current-menu-item', $classes, true ) ? ' current-menu-item' : '' );

		$attributes = '';
		foreach ( $atts as $attr => $value ) {
			if ( '' !== $value ) {
				$attributes .= ' ' . $attr . '="' . esc_attr( $value ) . '"';
			}
		}

		$output .= $indent . '<li class="' . esc_attr( $class_names ) . '">';
		$output .= '<a' . $attributes . '>';
		$output .= esc_html( $item->title );
		$output .= '</a>';
	}
}
