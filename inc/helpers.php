<?php
/**
 * Small reusable helpers.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get a theme mod with a fallback, always run through the right escaper by the caller.
 *
 * @param string $key     Customizer setting id.
 * @param mixed  $default Fallback value.
 * @return mixed
 */
function jabbar_opt( $key, $default = '' ) {
	return get_theme_mod( $key, $default );
}

/**
 * Return the business phone number in raw (digits + plus) form, for tel: links.
 *
 * @return string
 */
function jabbar_phone_raw() {
	$phone = jabbar_opt( 'jabbar_phone', '+966561716501' );
	return preg_replace( '/[^0-9+]/', '', $phone );
}

/**
 * Return the business phone number formatted for display.
 *
 * @return string
 */
function jabbar_phone_display() {
	return jabbar_opt( 'jabbar_phone', '+966 56 171 6501' );
}

/**
 * Build a wa.me link from the stored WhatsApp number and an optional prefilled message.
 *
 * @param string $message Optional prefilled message.
 * @return string Escaped URL.
 */
function jabbar_whatsapp_url( $message = '' ) {
	$number = jabbar_opt( 'jabbar_whatsapp', jabbar_phone_raw() );
	$number = preg_replace( '/[^0-9]/', '', $number );

	if ( '' === $message ) {
		$message = __( 'مرحباً، أحتاج إلى خدمة كهرباء أو سباكة.', 'jabbar-theme' );
	}

	$url = 'https://wa.me/' . $number . '?text=' . rawurlencode( $message );
	return esc_url( $url );
}

/**
 * Echo the "تواصل عبر واتساب" href attribute value safely.
 */
function jabbar_whatsapp_href() {
	echo esc_url( jabbar_whatsapp_url() );
}

/**
 * Echo tel: href for the primary phone number.
 */
function jabbar_tel_href() {
	echo esc_attr( 'tel:' . jabbar_phone_raw() );
}

/**
 * Get an SVG icon by name from assets/images/icons (inline, so it can inherit currentColor).
 *
 * @param string $name Icon file name without extension.
 * @return string Raw SVG markup (already trusted/local, safe to echo directly).
 */
function jabbar_get_icon( $name ) {
	$path = JABBAR_THEME_DIR . '/assets/images/icons/' . sanitize_file_name( $name ) . '.svg';
	if ( ! file_exists( $path ) ) {
		return '';
	}
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local trusted theme file only.
	return file_get_contents( $path );
}

/**
 * Truncate text safely to a word boundary.
 *
 * @param string $text  Source text.
 * @param int    $words Word count limit.
 * @return string
 */
function jabbar_excerpt( $text, $words = 20 ) {
	$text = wp_strip_all_tags( $text );
	return wp_trim_words( $text, $words, '…' );
}

/**
 * Whether an active SEO plugin (Yoast, Rank Math, AIOSEO, SEOPress) is handling
 * meta description / canonical / schema output, so this theme doesn't duplicate it.
 *
 * @return bool
 */
function jabbar_seo_plugin_active() {
	return (
		defined( 'WPSEO_VERSION' ) ||          // Yoast SEO.
		class_exists( 'RankMath' ) ||          // Rank Math.
		defined( 'AIOSEO_VERSION' ) ||         // All in One SEO.
		defined( 'SEOPRESS_VERSION' )          // SEOPress.
	);
}
