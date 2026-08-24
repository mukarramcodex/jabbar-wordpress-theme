<?php
/**
 * Security hardening within theme scope.
 *
 * @package Jabber_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Remove the WordPress version number from head/RSS to reduce fingerprinting.
 *
 * @return string
 */
function jabber_remove_wp_version() {
	return '';
}
add_filter( 'the_generator', 'jabber_remove_wp_version' );

/**
 * Clean up unnecessary head output the theme doesn't need.
 */
function jabber_cleanup_head() {
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
}
add_action( 'init', 'jabber_cleanup_head' );
