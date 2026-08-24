<?php
/**
 * Footer: closes <main>, outputs footer, floating WhatsApp + call buttons,
 * back-to-top button, and the request-service modal.
 *
 * @package Jabber_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</main><!-- #main-content -->

<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div class="footer-brand">
				<span class="logo">
					<?php if ( has_custom_logo() ) : ?>
						<?php the_custom_logo(); ?>
					<?php else : ?>
						<span class="logo-mark"><?php jabber_icon( 'bolt' ); ?></span>
						<?php echo esc_html( jabber_opt( 'jabber_business_name', get_bloginfo( 'name' ) ) ); ?>
					<?php endif; ?>
				</span>
				<p><?php echo esc_html( jabber_opt( 'jabber_footer_about' ) ); ?></p>
			</div>

			<div class="footer-col">
				<h4><?php esc_html_e( 'روابط سريعة', 'jabber-theme' ); ?></h4>
				<ul>
					<?php if ( has_nav_menu( 'footer' ) ) : ?>
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'footer',
								'container'      => false,
								'items_wrap'     => '%3$s',
							)
						);
						?>
					<?php else : ?>
						<li><a href="#home"><?php esc_html_e( 'الرئيسية', 'jabber-theme' ); ?></a></li>
						<li><a href="#services"><?php esc_html_e( 'الخدمات', 'jabber-theme' ); ?></a></li>
						<li><a href="#why-us"><?php esc_html_e( 'لماذا نحن', 'jabber-theme' ); ?></a></li>
						<li><a href="#emergency"><?php esc_html_e( 'طوارئ كهربائية', 'jabber-theme' ); ?></a></li>
						<li><a href="#contact"><?php esc_html_e( 'تواصل معنا', 'jabber-theme' ); ?></a></li>
					<?php endif; ?>
				</ul>
			</div>

			<div class="footer-col">
				<h4><?php esc_html_e( 'خدماتنا', 'jabber-theme' ); ?></h4>
				<ul>
					<?php
					$footer_services = new WP_Query(
						array(
							'post_type'      => 'service',
							'posts_per_page' => 5,
							'no_found_rows'  => true,
							'orderby'        => 'menu_order',
							'order'          => 'ASC',
						)
					);
					if ( $footer_services->have_posts() ) :
						while ( $footer_services->have_posts() ) :
							$footer_services->the_post();
							?>
							<li><a href="#services"><?php the_title(); ?></a></li>
							<?php
						endwhile;
						wp_reset_postdata();
					endif;
					?>
					<li><a href="<?php jabber_tel_href(); ?>"><?php esc_html_e( 'كهربائي طوارئ', 'jabber-theme' ); ?></a></li>
				</ul>
			</div>
		</div>

		<div class="footer-bottom">
			<span>© <span id="year"></span> <?php echo esc_html( jabber_opt( 'jabber_business_name', get_bloginfo( 'name' ) ) ); ?>. <?php echo esc_html( jabber_opt( 'jabber_footer_copyright' ) ); ?>.</span>
			<span dir="ltr"><?php echo esc_html( jabber_phone_display() ); ?></span>
		</div>
	</div>
</footer>

<?php if ( jabber_opt( 'jabber_show_float_whatsapp', true ) ) : ?>
<a
	href="<?php echo esc_url( jabber_whatsapp_url( jabber_opt( 'jabber_whatsapp_default_message' ) ) ); ?>"
	class="float-whatsapp"
	target="_blank" rel="noopener noreferrer"
	aria-label="<?php esc_attr_e( 'تواصل معنا عبر واتساب', 'jabber-theme' ); ?>"
>
	<?php jabber_icon( 'whatsapp' ); ?>
</a>
<?php endif; ?>

<?php if ( jabber_opt( 'jabber_show_float_call', true ) ) : ?>
<a href="<?php jabber_tel_href(); ?>" class="float-call" aria-label="<?php esc_attr_e( 'اتصل بنا الآن', 'jabber-theme' ); ?>">
	<?php jabber_icon( 'phone' ); ?>
</a>
<?php endif; ?>

<button class="back-to-top" id="backToTop" aria-label="<?php esc_attr_e( 'العودة إلى الأعلى', 'jabber-theme' ); ?>">
	<?php jabber_icon( 'arrow-up' ); ?>
</button>

<?php get_template_part( 'template-parts/components/request-modal' ); ?>

<?php wp_footer(); ?>
</body>
</html>
