<?php
/**
 * 404 error page.
 *
 * @package Jabbar_Electrician
 */

get_header();
?>

<section class="emergency" aria-labelledby="error-heading" style="min-height: 50vh; display:flex; align-items:center;">
	<div class="container emergency-inner">
		<span class="icon-badge">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
		</span>
		<h2 id="error-heading"><?php esc_html_e( '404 — الصفحة غير موجودة', 'jabbar-electrician' ); ?></h2>
		<p><?php esc_html_e( 'الصفحة التي تبحث عنها غير متوفرة أو تم نقلها. يمكنك العودة إلى الصفحة الرئيسية أو التواصل معنا مباشرة.', 'jabbar-electrician' ); ?></p>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="emergency-phone">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
			<?php esc_html_e( 'العودة إلى الرئيسية', 'jabbar-electrician' ); ?>
		</a>
	</div>
</section>

<?php get_footer(); ?>
