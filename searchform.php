<?php
/**
 * Custom search form.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="search-field" class="screen-reader-text"><?php esc_html_e( 'ابحث في الموقع', 'jabbar-theme' ); ?></label>
	<input type="search" id="search-field" class="search-form__input" placeholder="<?php esc_attr_e( 'ابحث عن خدمة أو مقالة…', 'jabbar-theme' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" />
	<button type="submit" class="search-form__submit">
		<?php echo jabbar_get_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput -- local trusted SVG file. ?>
		<span class="screen-reader-text"><?php esc_html_e( 'بحث', 'jabbar-theme' ); ?></span>
	</button>
</form>
