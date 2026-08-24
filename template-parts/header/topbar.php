<?php
/**
 * Emergency top bar.
 *
 * @package Jabbar_Electrician
 */
?>
<div class="topbar" role="note" aria-label="<?php esc_attr_e( 'خدمة طوارئ كهربائية', 'jabbar-electrician' ); ?>">
	<div class="container">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 2 3 14h7l-1 8 11-14h-7l1-6z"/></svg>
		<span><?php esc_html_e( 'عطل كهربائي طارئ؟', 'jabbar-electrician' ); ?> <strong><?php echo esc_html( jabbar_business_name() ); ?></strong> <?php esc_html_e( 'جاهز لخدمتك —', 'jabbar-electrician' ); ?></span>
		<a href="tel:<?php echo esc_attr( jabbar_phone_raw() ); ?>" dir="ltr"><?php echo esc_html( jabbar_phone_display() ); ?></a>
	</div>
</div>
