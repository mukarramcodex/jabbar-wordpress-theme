<?php
/**
 * Mobile navigation drawer + backdrop.
 *
 * @package Jabbar_Electrician
 */
?>
<div class="mobile-nav-backdrop" id="mobileBackdrop"></div>
<nav class="mobile-nav" id="mobileNav" aria-label="<?php esc_attr_e( 'قائمة التنقل للجوال', 'jabbar-electrician' ); ?>">
	<div class="mobile-nav-head">
		<span class="logo">
			<span class="logo-mark"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 2 3 14h7l-1 8 11-14h-7l1-6z"/></svg></span>
			<?php echo esc_html( jabbar_business_name() ); ?>
		</span>
		<button class="modal-close" id="navClose" aria-label="<?php esc_attr_e( 'إغلاق القائمة', 'jabbar-electrician' ); ?>">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
		</button>
	</div>

	<?php jabbar_nav_menu( 'mobile', '', 'jabbar_primary_menu_fallback' ); ?>

	<a href="tel:<?php echo esc_attr( jabbar_phone_raw() ); ?>" class="btn btn-primary btn-block">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
		<?php esc_html_e( 'اتصل الآن', 'jabbar-electrician' ); ?>
	</a>
</nav>
