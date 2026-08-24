<?php
/**
 * Accessibility helpers (WCAG 2.2 AA oriented).
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add a reduced-motion body class driven by the Customizer toggle, in addition
 * to always respecting the OS-level prefers-reduced-motion media query in CSS.
 *
 * @param array $classes Existing body classes.
 * @return array
 */
function jabbar_body_classes( $classes ) {
	if ( get_theme_mod( 'jabbar_reduce_motion', false ) ) {
		$classes[] = 'reduce-motion';
	}
	if ( ! get_theme_mod( 'jabbar_header_sticky', true ) ) {
		$classes[] = 'header-not-sticky';
	}
	return $classes;
}
add_filter( 'body_class', 'jabbar_body_classes' );

/**
 * Add descriptive ARIA attributes to nav menu links that open external destinations
 * (tel:, wa.me) so screen reader users understand the link opens a call/chat.
 *
 * @param string $atts       Existing attributes.
 * @param object $item       Menu item.
 * @param object $args       Menu args.
 * @return array
 */
function jabbar_nav_menu_link_attributes( $atts, $item, $args ) {
	if ( isset( $atts['href'] ) && 0 === strpos( $atts['href'], 'tel:' ) ) {
		$atts['aria-label'] = __( 'اتصل بنا هاتفياً', 'jabbar-theme' );
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'jabbar_nav_menu_link_attributes', 10, 3 );
