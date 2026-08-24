<?php
/**
 * Contact section — info column + the main request form.
 *
 * @package Jabbar_Electrician
 */
?>
<section class="contact" id="contact" aria-labelledby="contact-heading">
	<div class="container contact-grid">
		<div class="contact-col">
			<div class="section-head reveal">
				<span class="eyebrow"><?php esc_html_e( 'تواصل معنا', 'jabbar-electrician' ); ?></span>
				<h2 id="contact-heading"><?php esc_html_e( 'نحن في خدمتك', 'jabbar-electrician' ); ?></h2>
				<p><?php esc_html_e( 'تواصل معنا مباشرة عبر الهاتف أو أرسل طلبك عبر النموذج وسنعاود التواصل معك.', 'jabbar-electrician' ); ?></p>
			</div>
			<div class="contact-info">
				<div class="contact-item reveal">
					<span class="icon-circle"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg></span>
					<div><strong><?php esc_html_e( 'اتصل بنا', 'jabbar-electrician' ); ?></strong><a href="tel:<?php echo esc_attr( jabbar_phone_raw() ); ?>" dir="ltr"><?php echo esc_html( jabbar_phone_display() ); ?></a></div>
				</div>
				<div class="contact-item reveal">
					<span class="icon-circle"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></span>
					<div><strong><?php esc_html_e( 'منطقة الخدمة', 'jabbar-electrician' ); ?></strong><span><?php echo esc_html( jabbar_service_area() ); ?></span></div>
				</div>
				<div class="contact-item reveal">
					<span class="icon-circle"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></span>
					<div><strong><?php esc_html_e( 'خدمة الطوارئ', 'jabbar-electrician' ); ?></strong><span><?php esc_html_e( 'متاحة عبر الاتصال المباشر', 'jabbar-electrician' ); ?></span></div>
				</div>
			</div>
		</div>

		<div class="contact-col reveal">
			<?php
			get_template_part(
				'template-parts/components/service-form',
				null,
				array(
					'form_id'      => 'requestForm',
					'success_id'   => 'formSuccess',
					'prefix'       => '',
					'show_heading' => true,
				)
			);
			?>
		</div>
	</div>
</section>
