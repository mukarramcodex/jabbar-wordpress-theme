<?php
/**
 * Emergency call-out band.
 *
 * @package Jabbar_Electrician
 */
?>
<section class="emergency" id="emergency" aria-labelledby="emergency-heading">
	<div class="container emergency-inner">
		<span class="icon-badge">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 2 3 14h7l-1 8 11-14h-7l1-6z"/></svg>
		</span>
		<h2 id="emergency-heading"><?php esc_html_e( 'هل لديك عطل كهربائي طارئ؟', 'jabbar-electrician' ); ?></h2>
		<p><?php esc_html_e( 'لا تنتظر — الأعطال الكهربائية قد تشكل خطورة على السلامة. اتصل بنا الآن وسنساعدك في تحديد المشكلة والتعامل معها.', 'jabbar-electrician' ); ?></p>
		<a href="tel:<?php echo esc_attr( jabbar_phone_raw() ); ?>" class="emergency-phone">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
			<?php echo esc_html( jabbar_phone_display() ); ?>
		</a>
	</div>
</section>
