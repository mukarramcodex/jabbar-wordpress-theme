<?php
/**
 * Enqueue styles and scripts.
 *
 * @package Jabbar_Electrician
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'jabbar_enqueue_assets' ) ) {
	function jabbar_enqueue_assets() {

		// Google Fonts (Almarai + Tajawal), preconnected exactly like the original <head>.
		wp_enqueue_style(
			'jabbar-google-fonts',
			'https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700;800&family=Tajawal:wght@300;400;500;700;900&display=swap',
			array(),
			null
		);

		// Required WP stylesheet header (kept intentionally empty of rules).
		wp_enqueue_style( 'jabbar-style', get_stylesheet_uri(), array(), JABBAR_THEME_VERSION );

		// The real design CSS, extracted 1:1 from the original static site.
		wp_enqueue_style(
			'jabbar-main',
			JABBAR_THEME_URI . '/assets/css/style.css',
			array( 'jabbar-style' ),
			JABBAR_THEME_VERSION
		);

		// Main interactions: sticky header, mobile nav, reveal-on-scroll, modal, form validation.
		wp_enqueue_script(
			'jabbar-main',
			JABBAR_THEME_URI . '/assets/js/main.js',
			array(),
			JABBAR_THEME_VERSION,
			true
		);

		// Comment reply script only where actually needed.
		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'jabbar_enqueue_assets' );

/**
 * Editor style so Gutenberg content (if used on secondary pages) roughly
 * matches the front-end typography.
 */
if ( ! function_exists( 'jabbar_editor_styles' ) ) {
	function jabbar_editor_styles() {
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/css/style.css' );
	}
}
add_action( 'after_setup_theme', 'jabbar_editor_styles' );
