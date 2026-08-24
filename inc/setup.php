<?php
/**
 * Core theme setup.
 *
 * @package Jabber_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports and navigation menus.
 */
function jabber_theme_setup() {
	load_theme_textdomain( 'jabber-theme', JABBER_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor-style.css' );

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 48,
			'width'       => 180,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_image_size( 'jabber-hero', 1000, 800, true );
	add_image_size( 'jabber-square', 900, 990, true );
	add_image_size( 'jabber-card', 640, 480, true );

	register_nav_menus(
		array(
			'primary' => __( 'القائمة الرئيسية (روابط تنقل داخل الصفحة)', 'jabber-theme' ),
			'footer'  => __( 'قائمة الفوتر', 'jabber-theme' ),
		)
	);
}
add_action( 'after_setup_theme', 'jabber_theme_setup' );

/**
 * RTL html attribute.
 *
 * @param string $output Existing language_attributes output.
 * @return string
 */
function jabber_language_attributes( $output ) {
	if ( is_rtl() && false === strpos( $output, 'dir=' ) ) {
		$output .= ' dir="rtl"';
	}
	return $output;
}
add_filter( 'language_attributes', 'jabber_language_attributes' );

/**
 * Fallback one-page anchor menu, used only if the admin hasn't assigned a
 * menu yet — keeps the header functional out of the box.
 */
function jabber_default_anchor_menu() {
	$items = array(
		'#home'       => __( 'الرئيسية', 'jabber-theme' ),
		'#services'   => __( 'الخدمات', 'jabber-theme' ),
		'#why-us'     => __( 'لماذا نحن', 'jabber-theme' ),
		'#emergency'  => __( 'طوارئ كهربائية', 'jabber-theme' ),
		'#process'    => __( 'آلية العمل', 'jabber-theme' ),
		'#contact'    => __( 'تواصل معنا', 'jabber-theme' ),
	);
	echo '<ul class="main-nav-list">';
	foreach ( $items as $href => $label ) {
		echo '<li><a href="' . esc_url( $href ) . '" class="nav-link">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}
