<?php
/**
 * Template functions: nav-menu fallbacks so the site still shows the
 * original anchor-link navigation if the admin hasn't built a menu yet
 * under Appearance → Menus.
 *
 * @package Jabbar_Electrician
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fallback for the desktop/header primary menu.
 * Renders the original one-page anchor links (#home, #services, ...).
 */
if ( ! function_exists( 'jabbar_primary_menu_fallback' ) ) {
	function jabbar_primary_menu_fallback() {
		$links = array(
			'#home'      => __( 'الرئيسية', 'jabbar-electrician' ),
			'#services'  => __( 'الخدمات', 'jabbar-electrician' ),
			'#why-us'    => __( 'لماذا نحن', 'jabbar-electrician' ),
			'#emergency' => __( 'طوارئ كهربائية', 'jabbar-electrician' ),
			'#process'   => __( 'آلية العمل', 'jabbar-electrician' ),
			'#contact'   => __( 'تواصل معنا', 'jabbar-electrician' ),
		);
		echo '<ul>';
		foreach ( $links as $href => $label ) {
			printf(
				'<li><a href="%1$s" class="nav-link">%2$s</a></li>',
				esc_url( $href ),
				esc_html( $label )
			);
		}
		echo '</ul>';
	}
}

/**
 * Fallback for the footer "quick links" column.
 */
if ( ! function_exists( 'jabbar_footer_menu_fallback' ) ) {
	function jabbar_footer_menu_fallback() {
		$links = array(
			'#home'      => __( 'الرئيسية', 'jabbar-electrician' ),
			'#services'  => __( 'الخدمات', 'jabbar-electrician' ),
			'#why-us'    => __( 'لماذا نحن', 'jabbar-electrician' ),
			'#emergency' => __( 'طوارئ كهربائية', 'jabbar-electrician' ),
			'#contact'   => __( 'تواصل معنا', 'jabbar-electrician' ),
		);
		echo '<ul>';
		foreach ( $links as $href => $label ) {
			printf(
				'<li><a href="%1$s">%2$s</a></li>',
				esc_url( $href ),
				esc_html( $label )
			);
		}
		echo '</ul>';
	}
}

/**
 * Prints a wp_nav_menu() for a given theme_location, always with a fallback
 * so the header never breaks before menus are configured.
 *
 * @param string $location  Registered nav menu location.
 * @param string $menu_class Wrapper <ul> class expected by the CSS.
 * @param callable $fallback Fallback callback for when no menu is assigned.
 */
if ( ! function_exists( 'jabbar_nav_menu' ) ) {
	function jabbar_nav_menu( $location, $menu_class, $fallback ) {
		if ( has_nav_menu( $location ) ) {
			wp_nav_menu(
				array(
					'theme_location' => $location,
					'container'      => false,
					'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
					'menu_class'     => $menu_class,
					'fallback_cb'    => $fallback,
					'link_before'    => '',
					'link_after'     => '',
					'depth'          => 2,
				)
			);
		} else {
			call_user_func( $fallback );
		}
	}
}

/**
 * The original markup puts class="nav-link" directly on each <a>, and
 * assets/js/main.js relies on that (querySelectorAll('.nav-link')) for
 * scroll-spy highlighting and for auto-closing the mobile drawer on click.
 * wp_nav_menu() classes the <li>, not the <a>, so add it to the link's
 * own attributes here for the primary/mobile menus.
 */
if ( ! function_exists( 'jabbar_nav_link_attributes' ) ) {
	function jabbar_nav_link_attributes( $atts, $item, $args ) {
		if ( isset( $args->theme_location ) && in_array( $args->theme_location, array( 'primary', 'mobile' ), true ) ) {
			$atts['class'] = isset( $atts['class'] ) ? $atts['class'] . ' nav-link' : 'nav-link';
		}
		return $atts;
	}
}
add_filter( 'nav_menu_link_attributes', 'jabbar_nav_link_attributes', 10, 3 );
