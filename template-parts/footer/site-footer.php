<?php
/**
 * Site footer.
 *
 * @package Jabbar_Electrician
 */
?>
<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div class="footer-brand">
				<span class="logo">
					<span class="logo-mark"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 2 3 14h7l-1 8 11-14h-7l1-6z"/></svg></span>
					<?php echo esc_html( jabbar_business_name() ); ?>
				</span>
				<p><?php esc_html_e( 'خدمات كهربائية متخصصة للمنازل والفلل والمحلات والمنشآت في المملكة العربية السعودية، تشمل التمديدات والإصلاح والصيانة وخدمات الطوارئ.', 'jabbar-electrician' ); ?></p>
			</div>

			<div class="footer-col">
				<h4><?php esc_html_e( 'روابط سريعة', 'jabbar-electrician' ); ?></h4>
				<?php jabbar_nav_menu( 'footer', '', 'jabbar_footer_menu_fallback' ); ?>
			</div>

			<div class="footer-col">
				<h4><?php esc_html_e( 'خدماتنا', 'jabbar-electrician' ); ?></h4>
				<ul>
					<li><a href="#services"><?php esc_html_e( 'تمديدات كهربائية', 'jabbar-electrician' ); ?></a></li>
					<li><a href="#services"><?php esc_html_e( 'إصلاح الأعطال الكهربائية', 'jabbar-electrician' ); ?></a></li>
					<li><a href="#services"><?php esc_html_e( 'تركيب وصيانة الإنارة', 'jabbar-electrician' ); ?></a></li>
					<li><a href="#services"><?php esc_html_e( 'اللوحات الكهربائية', 'jabbar-electrician' ); ?></a></li>
					<li><a href="tel:<?php echo esc_attr( jabbar_phone_raw() ); ?>"><?php esc_html_e( 'كهربائي طوارئ', 'jabbar-electrician' ); ?></a></li>
				</ul>
			</div>
		</div>

		<div class="footer-bottom">
			<span>&copy; <span id="year"><?php echo esc_html( gmdate( 'Y' ) ); ?></span> <?php echo esc_html( jabbar_business_name() ); ?>. <?php esc_html_e( 'جميع الحقوق محفوظة.', 'jabbar-electrician' ); ?></span>
			<span dir="ltr"><?php echo esc_html( jabbar_phone_display() ); ?></span>
		</div>
	</div>
</footer>
