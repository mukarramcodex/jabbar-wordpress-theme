<?php
/**
 * Branded 404 template.
 *
 * @package Jabber_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="container simple-page" style="text-align:center;">
	<h1 style="font-size:4rem;color:var(--color-accent);"><?php esc_html_e( '404', 'jabber-theme' ); ?></h1>
	<h2><?php esc_html_e( 'الصفحة غير موجودة', 'jabber-theme' ); ?></h2>
	<p style="max-width:520px;margin-inline:auto;"><?php esc_html_e( 'يبدو أن الصفحة التي تبحث عنها غير متوفرة. جرّب البحث أدناه أو تواصل معنا مباشرة.', 'jabber-theme' ); ?></p>
	<div style="max-width:420px;margin:24px auto;"><?php get_search_form(); ?></div>
	<div style="display:flex;justify-content:center;gap:14px;flex-wrap:wrap;margin-top:20px;">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-dark"><?php esc_html_e( 'العودة للرئيسية', 'jabber-theme' ); ?></a>
		<a href="<?php jabber_tel_href(); ?>" class="btn btn-primary"><?php jabber_icon( 'phone' ); ?><?php esc_html_e( 'اتصل الآن', 'jabber-theme' ); ?></a>
	</div>
</div>
<?php
get_footer();
