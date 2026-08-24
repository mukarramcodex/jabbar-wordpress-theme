<?php
/**
 * Core theme setup: supports, menus, image sizes, widget areas.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports and navigation menus.
 */
function jabbar_theme_setup() {
	// Translation ready.
	load_theme_textdomain( 'jabbar-theme', JABBAR_THEME_DIR . '/languages' );

	// Core supports.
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

	// Custom logo (sticky/mobile logo handled separately in Customizer).
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 200,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Site icon (favicon) is core since WP 4.3 — no extra support call needed.

	// Image sizes.
	add_image_size( 'jabbar-hero', 1600, 900, true );
	add_image_size( 'jabbar-card', 640, 480, true );
	add_image_size( 'jabbar-service-thumb', 480, 360, true );

	// Navigation menus.
	register_nav_menus(
		array(
			'primary' => __( 'القائمة الرئيسية', 'jabbar-theme' ),
			'mobile'  => __( 'قائمة الجوال', 'jabbar-theme' ),
			'footer'  => __( 'قائمة الفوتر', 'jabbar-theme' ),
		)
	);
}
add_action( 'after_setup_theme', 'jabbar_theme_setup' );

/**
 * Register widget areas (footer columns).
 */
function jabbar_widgets_init() {
	$footer_columns = 3;
	for ( $i = 1; $i <= $footer_columns; $i++ ) {
		register_sidebar(
			array(
				'name'          => sprintf(
					/* translators: %d: footer column number. */
					__( 'الفوتر - عمود %d', 'jabbar-theme' ),
					$i
				),
				'id'            => 'footer-' . $i,
				'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<h3 class="footer-widget__title">',
				'after_title'   => '</h3>',
			)
		);
	}

	register_sidebar(
		array(
			'name'          => __( 'الشريط الجانبي - المدونة', 'jabbar-theme' ),
			'id'            => 'blog-sidebar',
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="widget__title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'jabbar_widgets_init' );

/**
 * Set the RTL/lang html attributes safely (Arabic is default, but respect WP locale).
 *
 * @param string $output Existing language_attributes output.
 * @return string
 */
function jabbar_language_attributes( $output ) {
	if ( is_rtl() && false === strpos( $output, 'dir=' ) ) {
		$output .= ' dir="rtl"';
	}
	return $output;
}
add_filter( 'language_attributes', 'jabbar_language_attributes' );

/**
 * Fallback menu if no menu has been assigned yet, so the header never breaks
 * before the business owner sets up navigation in the dashboard.
 */
function jabbar_default_primary_menu() {
	echo '<ul class="primary-nav__list">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'الرئيسية', 'jabbar-theme' ) . '</a></li>';

	$terms = get_terms( array( 'taxonomy' => 'service_category', 'hide_empty' => false ) );
	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			echo '<li><a href="' . esc_url( get_term_link( $term ) ) . '">' . esc_html( $term->name ) . '</a></li>';
		}
	}
	echo '</ul>';
}

/**
 * Custom excerpt length + "more" string.
 */
add_filter( 'excerpt_length', function( $length ) { return 25; }, 999 );
add_filter( 'excerpt_more', function( $more ) { return '…'; } );
