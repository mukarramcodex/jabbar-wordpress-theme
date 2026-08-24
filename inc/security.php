<?php
/**
 * Security hardening within theme scope (does not touch WP core/plugin files).
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Remove the WordPress version number from head/RSS to reduce fingerprinting.
 *
 * @return string
 */
function jabbar_remove_wp_version() {
	return '';
}
add_filter( 'the_generator', 'jabbar_remove_wp_version' );

/**
 * Clean up unnecessary head output the theme doesn't need.
 */
function jabbar_cleanup_head() {
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
}
add_action( 'init', 'jabbar_cleanup_head' );

/**
 * Ensure the contact form handler (template-parts/components/contact-form.php)
 * validates its nonce before processing. Central place so every form on the
 * site uses the same nonce action/name.
 */
define( 'JABBAR_CONTACT_NONCE_ACTION', 'jabbar_contact_form' );
define( 'JABBAR_CONTACT_NONCE_NAME', 'jabbar_contact_nonce' );

/**
 * Verify the contact form nonce. Returns false silently (never leaks details)
 * if verification fails.
 *
 * @return bool
 */
function jabbar_verify_contact_nonce() {
	if ( ! isset( $_POST[ JABBAR_CONTACT_NONCE_NAME ] ) ) {
		return false;
	}
	return (bool) wp_verify_nonce( sanitize_key( wp_unslash( $_POST[ JABBAR_CONTACT_NONCE_NAME ] ) ), JABBAR_CONTACT_NONCE_ACTION );
}

/**
 * Same pattern as the contact form, for the homepage booking form
 * (template-parts/components/booking-form.php).
 */
define( 'JABBAR_BOOKING_NONCE_ACTION', 'jabbar_booking_form' );
define( 'JABBAR_BOOKING_NONCE_NAME', 'jabbar_booking_nonce' );

/**
 * Verify the booking form nonce.
 *
 * @return bool
 */
function jabbar_verify_booking_nonce() {
	if ( ! isset( $_POST[ JABBAR_BOOKING_NONCE_NAME ] ) ) {
		return false;
	}
	return (bool) wp_verify_nonce( sanitize_key( wp_unslash( $_POST[ JABBAR_BOOKING_NONCE_NAME ] ) ), JABBAR_BOOKING_NONCE_ACTION );
}
