<?php
/**
 * Jabbar Electrician theme bootstrap.
 *
 * This file only defines the theme version constant and loads the
 * modular files inside /inc/. Keep it thin — real logic lives in inc/.
 *
 * @package Jabbar_Electrician
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'JABBAR_THEME_VERSION', '1.0.0' );
define( 'JABBAR_THEME_DIR', get_template_directory() );
define( 'JABBAR_THEME_URI', get_template_directory_uri() );

/** Default business info used across the theme (phone, name...). Overridable via Customizer. */
require_once JABBAR_THEME_DIR . '/inc/theme-setup.php';
require_once JABBAR_THEME_DIR . '/inc/enqueue.php';
require_once JABBAR_THEME_DIR . '/inc/template-functions.php';
require_once JABBAR_THEME_DIR . '/inc/customizer.php';
require_once JABBAR_THEME_DIR . '/inc/helpers.php';
