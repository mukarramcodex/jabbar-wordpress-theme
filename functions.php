<?php
/**
 * Theme bootstrap file.
 *
 * @package Jabber_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

define( 'JABBER_THEME_VERSION', '1.0.0' );
define( 'JABBER_THEME_DIR', get_template_directory() );
define( 'JABBER_THEME_URI', get_template_directory_uri() );

$jabber_includes = array(
	'inc/helpers.php',
	'inc/icons.php',
	'inc/setup.php',
	'inc/enqueue.php',
	'inc/customizer.php',
	'inc/post-types.php',
	'inc/seo.php',
	'inc/schema.php',
	'inc/accessibility.php',
	'inc/security.php',
);

foreach ( $jabber_includes as $jabber_file ) {
	$path = JABBER_THEME_DIR . '/' . $jabber_file;
	if ( file_exists( $path ) ) {
		require_once $path;
	}
}
