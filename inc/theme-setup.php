<?php
/**
 * Core theme supports, nav menus, and image sizes.
 *
 * @package Jabbar_Electrician
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'jabbar_theme_setup' ) ) {
	function jabbar_theme_setup() {

		// Translation ready.
		load_theme_textdomain( 'jabbar-electrician', JABBAR_THEME_DIR . '/languages' );

		// Let WordPress manage the document <title>.
		add_theme_support( 'title-tag' );

		// Featured images (useful later for blog posts / archive pages).
		add_theme_support( 'post-thumbnails' );

		// Custom logo (falls back to the original inline SVG mark + text if none is set).
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 84,
				'width'       => 84,
				'flex-height' => true,
				'flex-width'  => true,
				'header-text' => array( 'site-title', 'site-description' ),
			)
		);

		// HTML5 markup for common template output.
		add_theme_support(
			'html5',
			array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
		);

		// The original design has one background gradient hero, no custom-background needed.
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'automatic-feed-links' );

		// Site is Arabic / RTL by default (original markup is dir="rtl", lang="ar").
		// WordPress handles RTL automatically via style-rtl.css if present; our layout
		// already uses logical CSS properties (inset-inline, margin-inline, etc.)
		// so no separate RTL stylesheet is required.

		// Navigation menus — mirrors the original header + mobile-nav + footer links.
		register_nav_menus(
			array(
				'primary' => __( 'Primary Menu (header)', 'jabbar-electrician' ),
				'mobile'  => __( 'Mobile Menu (optional — falls back to Primary Menu)', 'jabbar-electrician' ),
				'footer'  => __( 'Footer Quick Links', 'jabbar-electrician' ),
			)
		);
	}
}
add_action( 'after_setup_theme', 'jabbar_theme_setup' );

/**
 * Register a small "Business Info" widget area is intentionally NOT added —
 * the original design has no widget-driven sidebar. Contact/footer info is
 * managed through the Customizer instead (see inc/customizer.php).
 */
