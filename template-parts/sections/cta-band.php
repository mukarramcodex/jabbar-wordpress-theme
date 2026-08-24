<?php
/**
 * CTA band between Process and Contact.
 *
 * @package Jabbar_Electrician
 */
?>
<section class="cta-band" aria-labelledby="cta-heading">
	<div class="container">
		<div>
			<h2 id="cta-heading"><?php esc_html_e( 'تحتاج إلى كهربائي؟', 'jabbar-electrician' ); ?></h2>
			<p><?php esc_html_e( 'اتصل بنا الآن وسنكون على استعداد لمساعدتك في أي عمل أو عطل كهربائي.', 'jabbar-electrician' ); ?></p>
		</div>
		<div class="cta-band-actions">
			<a href="tel:<?php echo esc_attr( jabbar_phone_raw() ); ?>" class="btn btn-primary">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
				<?php echo esc_html( __( 'اتصل الآن —', 'jabbar-electrician' ) . ' ' . jabbar_phone_display() ); ?>
			</a>
			<button type="button" class="btn btn-outline" data-open-modal><?php esc_html_e( 'اطلب خدمة كهربائية', 'jabbar-electrician' ); ?></button>
		</div>
	</div>
</section>
