<?php
/**
 * Empty state shown on archives/search with no results.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="no-results">
	<h2><?php esc_html_e( 'لا توجد نتائج', 'jabbar-theme' ); ?></h2>
	<p><?php esc_html_e( 'لم نعثر على محتوى مطابق. جرّب كلمات بحث أخرى أو تواصل معنا مباشرة.', 'jabbar-theme' ); ?></p>
	<?php get_search_form(); ?>
	<div class="no-results__actions">
		<a href="<?php jabbar_tel_href(); ?>" class="btn btn--primary"><?php esc_html_e( 'اتصل الآن', 'jabbar-theme' ); ?></a>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--outline"><?php esc_html_e( 'العودة للرئيسية', 'jabbar-theme' ); ?></a>
	</div>
</div>
