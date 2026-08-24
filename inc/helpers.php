<?php
/**
 * Small reusable helpers.
 *
 * @package Jabber_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get a theme mod with a fallback.
 *
 * @param string $key     Customizer setting id.
 * @param mixed  $default Fallback value.
 * @return mixed
 */
function jabber_opt( $key, $default = '' ) {
	return get_theme_mod( $key, $default );
}

/**
 * Business phone number, digits + plus only, for tel: links.
 *
 * @return string
 */
function jabber_phone_raw() {
	$phone = jabber_opt( 'jabber_phone', '+966561716501' );
	return preg_replace( '/[^0-9+]/', '', $phone );
}

/**
 * Business phone number formatted for display (LTR digits inside RTL page).
 *
 * @return string
 */
function jabber_phone_display() {
	return jabber_opt( 'jabber_phone_display', '966 56 171 6501+' );
}

/**
 * WhatsApp number, digits only (no plus), for wa.me links.
 *
 * @return string
 */
function jabber_whatsapp_number() {
	$number = jabber_opt( 'jabber_whatsapp', jabber_phone_raw() );
	return preg_replace( '/[^0-9]/', '', $number );
}

/**
 * Build a wa.me link with a prefilled message.
 *
 * @param string $message Prefilled message text.
 * @return string Escaped URL.
 */
function jabber_whatsapp_url( $message = '' ) {
	if ( '' === $message ) {
		$message = __( 'مرحباً، أحتاج إلى خدمة كهربائية.', 'jabber-theme' );
	}
	$url = 'https://wa.me/' . jabber_whatsapp_number() . '?text=' . rawurlencode( $message );
	return esc_url( $url );
}

/**
 * Echo a tel: href for the primary phone number.
 */
function jabber_tel_href() {
	echo esc_attr( 'tel:' . jabber_phone_raw() );
}

/**
 * Truncate text safely to a word boundary.
 *
 * @param string $text  Source text.
 * @param int    $words Word count limit.
 * @return string
 */
function jabber_excerpt( $text, $words = 20 ) {
	$text = wp_strip_all_tags( $text );
	return wp_trim_words( $text, $words, '…' );
}

/**
 * Split a Customizer textarea into a clean array of non-empty lines.
 * Used for the small repeatable lists (audience card bullet points, etc.)
 * so the admin can edit them as one text box instead of many separate fields.
 *
 * @param string $text Raw textarea value, one item per line.
 * @return array
 */
function jabber_lines_to_array( $text ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) $text );
	$lines = array_map( 'trim', $lines );
	return array_values( array_filter( $lines, 'strlen' ) );
}

/**
 * Whether an active SEO plugin is handling meta/schema output already.
 *
 * @return bool
 */
function jabber_seo_plugin_active() {
	return (
		defined( 'WPSEO_VERSION' ) ||
		class_exists( 'RankMath' ) ||
		defined( 'AIOSEO_VERSION' ) ||
		defined( 'SEOPRESS_VERSION' )
	);
}
