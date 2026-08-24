<?php
/**
 * Emergency services banner — high-contrast CTA block.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="section emergency-banner">
	<div class="container emergency-banner__inner">
		<div class="emergency-banner__icon"><?php echo jabbar_get_icon( 'siren' ); // phpcs:ignore WordPress.Security.EscapeOutput -- local trusted SVG file. ?></div>
		<div class="emergency-banner__content">
			<h2><?php echo esc_html( jabbar_opt( 'jabbar_emergency_heading', __( 'خدمة طوارئ كهرباء وسباكة على مدار الساعة', 'jabbar-theme' ) ) ); ?></h2>
			<p><?php echo esc_html( jabbar_opt( 'jabbar_emergency_text', __( 'عطل كهربائي مفاجئ أو تسرب مياه؟ فريقنا جاهز للاستجابة السريعة.', 'jabbar-theme' ) ) ); ?></p>
		</div>
		<div class="emergency-banner__actions">
			<a href="<?php jabbar_tel_href(); ?>" class="btn btn--accent btn--lg">
				<?php echo jabbar_get_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php esc_html_e( 'اتصل بنا الآن', 'jabbar-theme' ); ?>
			</a>
		</div>
	</div>
</section>
