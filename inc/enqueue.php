<?php
/**
 * Enqueue styles/scripts and output Customizer-driven CSS variables.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register + enqueue front-end assets. Conditional loading kept minimal:
 * only comment-reply script loads conditionally; everything else is small
 * and shared across templates by design (single stylesheet, single script).
 */
function jabbar_enqueue_assets() {
	// Self-hosted-friendly Google Fonts load: Cairo, with swap to avoid render blocking / CLS.
	wp_enqueue_style(
		'jabbar-fonts',
		'https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'jabbar-style',
		JABBAR_THEME_URI . '/assets/css/style.css',
		array( 'jabbar-fonts' ),
		JABBAR_THEME_VERSION
	);

	// Customizer-driven design tokens, appended after the main stylesheet so they win the cascade.
	wp_add_inline_style( 'jabbar-style', jabbar_dynamic_css() );

	// style.css (required WP header file) has no visual rules; still enqueue for compliance/child themes.
	wp_enqueue_style( 'jabbar-theme-header', get_stylesheet_uri(), array(), JABBAR_THEME_VERSION );

	wp_enqueue_script(
		'jabbar-main',
		JABBAR_THEME_URI . '/assets/js/main.js',
		array(),
		JABBAR_THEME_VERSION,
		true
	);

	wp_localize_script(
		'jabbar-main',
		'jabbarData',
		array(
			'reduceMotion' => (bool) get_theme_mod( 'jabbar_reduce_motion', false ),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'jabbar_enqueue_assets' );

/**
 * Build the :root CSS custom properties from Customizer settings so the whole
 * design system (colors, typography, radius, spacing) is admin-editable with
 * zero CSS knowledge required.
 *
 * @return string
 */
function jabbar_dynamic_css() {
	$primary      = jabbar_opt( 'jabbar_color_primary', '#0B2D4D' );
	$secondary    = jabbar_opt( 'jabbar_color_secondary', '#1261A0' );
	$accent       = jabbar_opt( 'jabbar_color_accent', '#F5B400' );
	$electric     = jabbar_opt( 'jabbar_color_electric', '#F5B400' );
	$plumbing     = jabbar_opt( 'jabbar_color_plumbing', '#2FB6C4' );
	$emergency    = jabbar_opt( 'jabbar_color_emergency', '#D6293E' );
	$bg           = jabbar_opt( 'jabbar_color_bg', '#FFFFFF' );
	$bg_soft      = jabbar_opt( 'jabbar_color_bg_soft', '#F5F8FA' );
	$bg_dark      = jabbar_opt( 'jabbar_color_bg_dark', '#071D2F' );
	$border       = jabbar_opt( 'jabbar_color_border', '#E5EAF0' );
	$radius       = absint( jabbar_opt( 'jabbar_radius', 12 ) );
	$container    = absint( jabbar_opt( 'jabbar_container_width', 1240 ) );
	$font_heading = jabbar_opt( 'jabbar_font_heading', "'Cairo', system-ui, sans-serif" );
	$font_body    = jabbar_opt( 'jabbar_font_body', "'Cairo', system-ui, sans-serif" );

	$css = ":root{";
	$css .= '--c-primary:' . esc_attr( $primary ) . ';';
	$css .= '--c-secondary:' . esc_attr( $secondary ) . ';';
	$css .= '--c-accent:' . esc_attr( $accent ) . ';';
	$css .= '--c-electric:' . esc_attr( $electric ) . ';';
	$css .= '--c-plumbing:' . esc_attr( $plumbing ) . ';';
	$css .= '--c-emergency:' . esc_attr( $emergency ) . ';';
	$css .= '--c-bg:' . esc_attr( $bg ) . ';';
	$css .= '--c-bg-soft:' . esc_attr( $bg_soft ) . ';';
	$css .= '--c-bg-dark:' . esc_attr( $bg_dark ) . ';';
	$css .= '--c-border:' . esc_attr( $border ) . ';';
	$css .= '--radius:' . $radius . 'px;';
	$css .= '--container-width:' . $container . 'px;';
	$css .= '--font-heading:' . esc_attr( $font_heading ) . ';';
	$css .= '--font-body:' . esc_attr( $font_body ) . ';';
	$css .= '}';

	return $css;
}

/**
 * Admin editor assets (color picker enhancements etc. handled by core Customizer controls).
 */
function jabbar_admin_assets( $hook ) {
	wp_enqueue_style( 'jabbar-admin', JABBAR_THEME_URI . '/assets/css/admin.css', array(), JABBAR_THEME_VERSION );
}
add_action( 'admin_enqueue_scripts', 'jabbar_admin_assets' );
