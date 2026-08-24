<?php
/**
 * Custom search form.
 *
 * @package Jabber_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<form role="search" method="get" class="jabber-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="display:flex;border:1.5px solid var(--color-border);border-radius:var(--radius-sm);overflow:hidden;">
	<label for="search-field" class="visually-hidden"><?php esc_html_e( 'ابحث في الموقع', 'jabber-theme' ); ?></label>
	<input type="search" id="search-field" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'ابحث…', 'jabber-theme' ); ?>" style="flex:1;border:none;padding:12px 16px;background:var(--color-bg);" />
	<button type="submit" style="background:var(--color-primary);color:#fff;border:none;padding:0 18px;cursor:pointer;"><?php esc_html_e( 'بحث', 'jabber-theme' ); ?></button>
</form>
