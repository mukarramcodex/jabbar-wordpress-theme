<?php
/**
 * Accessibility helpers (WCAG 2.2 AA oriented).
 *
 * @package Jabber_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add descriptive ARIA attributes to tel: links across the site.
 *
 * @param string $atts Existing attributes.
 * @param object $item Menu item.
 * @return array
 */
function jabber_nav_menu_link_attributes( $atts, $item ) {
	if ( isset( $atts['href'] ) && 0 === strpos( $atts['href'], 'tel:' ) ) {
		$atts['aria-label'] = __( 'اتصل بنا هاتفياً', 'jabber-theme' );
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'jabber_nav_menu_link_attributes', 10, 2 );
