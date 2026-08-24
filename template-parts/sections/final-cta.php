<?php
/**
 * Closing conversion section before the footer.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="section final-cta">
	<div class="container final-cta__inner">
		<h2><?php esc_html_e( 'محتاج كهربائي أو سباك الآن؟', 'jabbar-theme' ); ?></h2>
		<p><?php esc_html_e( 'اتصل بنا أو راسلنا على واتساب، وسيتواصل معك فريقنا فوراً.', 'jabbar-theme' ); ?></p>
		<div class="final-cta__actions">
			<a href="<?php jabbar_tel_href(); ?>" class="btn btn--accent btn--lg">
				<?php echo jabbar_get_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput -- local trusted SVG file. ?>
				<?php esc_html_e( 'اتصل الآن', 'jabbar-theme' ); ?>
			</a>
			<a href="<?php jabbar_whatsapp_href(); ?>" class="btn btn--outline-light btn--lg" target="_blank" rel="noopener noreferrer">
				<?php echo jabbar_get_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php esc_html_e( 'تواصل عبر واتساب', 'jabbar-theme' ); ?>
			</a>
		</div>
	</div>
</section>
