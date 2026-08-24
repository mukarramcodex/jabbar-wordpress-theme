<?php
/**
 * Enqueue styles/scripts and output Customizer-driven CSS variables.
 *
 * @package Jabber_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register + enqueue front-end assets.
 */
function jabber_enqueue_assets() {
	wp_enqueue_style(
		'jabber-fonts',
		'https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700;800&family=Tajawal:wght@300;400;500;700;900&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'jabber-style',
		JABBER_THEME_URI . '/assets/css/style.css',
		array( 'jabber-fonts' ),
		JABBER_THEME_VERSION
	);

	wp_add_inline_style( 'jabber-style', jabber_dynamic_css() );

	wp_enqueue_style( 'jabber-theme-header', get_stylesheet_uri(), array(), JABBER_THEME_VERSION );

	wp_enqueue_script(
		'jabber-main',
		JABBER_THEME_URI . '/assets/js/main.js',
		array(),
		JABBER_THEME_VERSION,
		true
	);

	// All form inquiries are sent to WhatsApp client-side, so main.js needs
	// the WhatsApp number and the message templates for each form.
	wp_localize_script(
		'jabber-main',
		'jabberData',
		array(
			'whatsappNumber'   => jabber_whatsapp_number(),
			'requestFormLabel' => __( 'طلب خدمة من نموذج الموقع', 'jabber-theme' ),
			'messageTemplate'  => __( "طلب خدمة جديد من الموقع:\nالاسم: {name}\nرقم الجوال: {phone}\nنوع الخدمة: {service}\nتفاصيل الطلب: {message}", 'jabber-theme' ),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'jabber_enqueue_assets' );

/**
 * Build the :root CSS custom properties from Customizer settings.
 *
 * @return string
 */
function jabber_dynamic_css() {
	$vars = array(
		'--color-bg'            => jabber_opt( 'jabber_color_bg', '#FAF9F5' ),
		'--color-surface'       => jabber_opt( 'jabber_color_surface', '#FFFFFF' ),
		'--color-primary'       => jabber_opt( 'jabber_color_primary', '#0E1B2C' ),
		'--color-primary-2'     => jabber_opt( 'jabber_color_primary_2', '#16293F' ),
		'--color-primary-tint'  => jabber_opt( 'jabber_color_primary_tint', '#EAF0F6' ),
		'--color-accent'        => jabber_opt( 'jabber_color_accent', '#F6B70C' ),
		'--color-accent-dark'   => jabber_opt( 'jabber_color_accent_dark', '#D89A00' ),
		'--color-emergency'     => jabber_opt( 'jabber_color_emergency', '#D8342A' ),
		'--color-emergency-dark' => jabber_opt( 'jabber_color_emergency_dark', '#B3271F' ),
		'--color-text'          => jabber_opt( 'jabber_color_text', '#191E26' ),
		'--color-muted'         => jabber_opt( 'jabber_color_muted', '#5B6472' ),
		'--color-border'        => jabber_opt( 'jabber_color_border', '#E6E4DC' ),
		'--font-display'        => jabber_opt( 'jabber_font_display', "'Almarai', 'Tajawal', sans-serif" ),
		'--font-body'           => jabber_opt( 'jabber_font_body', "'Tajawal', 'Almarai', sans-serif" ),
		'--container-width'     => absint( jabber_opt( 'jabber_container_width', 1200 ) ) . 'px',
	);

	$css = ':root{';
	foreach ( $vars as $prop => $value ) {
		$css .= esc_attr( $prop ) . ':' . esc_attr( $value ) . ';';
	}
	$css .= '}';

	return $css;
}

/**
 * Admin-area styling for meta boxes / Customizer readability.
 */
function jabber_admin_assets() {
	wp_enqueue_style( 'jabber-admin', JABBER_THEME_URI . '/assets/css/admin.css', array(), JABBER_THEME_VERSION );
}
add_action( 'admin_enqueue_scripts', 'jabber_admin_assets' );
