<?php
/**
 * "Book Now" homepage section — booking form alongside quick-contact fallback.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="section booking" id="book-now">
	<div class="container booking__inner">
		<div class="booking__intro reveal">
			<p class="eyebrow"><?php esc_html_e( 'احجز الآن', 'jabbar-theme' ); ?></p>
			<h2><?php echo esc_html( jabbar_opt( 'jabbar_booking_heading', __( 'احجز موعدك الآن', 'jabbar-theme' ) ) ); ?></h2>
			<p><?php echo esc_html( jabbar_opt( 'jabbar_booking_text', __( 'عبّئ النموذج وسيتواصل معك فريقنا لتأكيد الموعد المناسب.', 'jabbar-theme' ) ) ); ?></p>

			<ul class="booking__quick-contact">
				<li>
					<a href="<?php jabbar_tel_href(); ?>">
						<?php echo jabbar_get_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput -- local trusted SVG file. ?>
						<?php echo esc_html( jabbar_phone_display() ); ?>
					</a>
				</li>
				<li>
					<a href="<?php jabbar_whatsapp_href(); ?>" target="_blank" rel="noopener noreferrer">
						<?php echo jabbar_get_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<?php esc_html_e( 'أو راسلنا عبر واتساب', 'jabbar-theme' ); ?>
					</a>
				</li>
			</ul>
		</div>

		<div class="booking__form-wrap reveal">
			<?php get_template_part( 'template-parts/components/booking-form' ); ?>
		</div>
	</div>
</section>
