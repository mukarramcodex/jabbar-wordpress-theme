<?php
/**
 * Blog sidebar.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! is_active_sidebar( 'blog-sidebar' ) ) {
	return;
}
?>
<aside class="secondary-sidebar" aria-label="<?php esc_attr_e( 'الشريط الجانبي', 'jabbar-theme' ); ?>">
	<?php dynamic_sidebar( 'blog-sidebar' ); ?>
</aside>
