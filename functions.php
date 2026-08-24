<?php
/**
 * Theme bootstrap file.
 *
 * Keeps functions.php thin: every concern lives in its own file under /inc.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

define( 'JABBAR_THEME_VERSION', '1.0.0' );
define( 'JABBAR_THEME_DIR', get_template_directory() );
define( 'JABBAR_THEME_URI', get_template_directory_uri() );

/**
 * Ordered include list. Order matters: setup before enqueue, post-types before schema, etc.
 */
$jabbar_includes = array(
	'inc/helpers.php',        // Small utility functions used everywhere else.
	'inc/setup.php',          // Theme supports, menus, image sizes, sidebars.
	'inc/enqueue.php',        // CSS/JS registration + Customizer -> CSS variables.
	'inc/customizer.php',     // WordPress Customizer: Theme Settings (dashboard-first).
	'inc/post-types.php',     // Service CPT + service_category taxonomy.
	'inc/seo.php',            // Meta description/canonical fallbacks (SEO-plugin aware).
	'inc/schema.php',         // LocalBusiness / Organization / Service JSON-LD.
	'inc/accessibility.php',  // Skip links, nav ARIA, reduced-motion helpers.
	'inc/security.php',       // Hardening: disable file editing, clean up head, etc.
);

foreach ( $jabbar_includes as $jabbar_file ) {
	$path = JABBAR_THEME_DIR . '/' . $jabbar_file;
	if ( file_exists( $path ) ) {
		require_once $path;
	}
}
