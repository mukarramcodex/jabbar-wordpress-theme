<?php
/**
 * Footer template: closes <main>, outputs <footer>, mobile sticky bar, wp_footer.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</main><!-- #main-content -->

<footer id="colophon" class="site-footer">
	<div class="container site-footer__top">

		<div class="footer-about">
			<?php if ( has_custom_logo() ) : ?>
				<div class="footer-about__logo"><?php the_custom_logo(); ?></div>
			<?php else : ?>
				<p class="footer-about__name"><?php echo esc_html( jabbar_opt( 'jabbar_business_name', get_bloginfo( 'name' ) ) ); ?></p>
			<?php endif; ?>
			<?php if ( jabbar_opt( 'jabbar_footer_about' ) ) : ?>
				<p class="footer-about__text"><?php echo esc_html( jabbar_opt( 'jabbar_footer_about' ) ); ?></p>
			<?php endif; ?>

			<div class="footer-about__socials">
				<?php
				$socials = array(
					'jabbar_social_twitter'   => array( 'twitter', __( 'X (تويتر)', 'jabbar-theme' ) ),
					'jabbar_social_instagram' => array( 'instagram', __( 'انستغرام', 'jabbar-theme' ) ),
					'jabbar_social_snapchat'  => array( 'snapchat', __( 'سناب شات', 'jabbar-theme' ) ),
					'jabbar_social_tiktok'    => array( 'tiktok', __( 'تيك توك', 'jabbar-theme' ) ),
				);
				foreach ( $socials as $mod_key => $data ) :
					$url = jabbar_opt( $mod_key );
					if ( ! $url ) {
						continue;
					}
					list( $icon, $label ) = $data;
					?>
					<a href="<?php echo esc_url( $url ); ?>" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $label ); ?>">
						<?php echo jabbar_get_icon( $icon ); // phpcs:ignore WordPress.Security.EscapeOutput -- local trusted SVG file. ?>
					</a>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="footer-nav">
			<h3 class="footer-widget__title"><?php esc_html_e( 'روابط سريعة', 'jabbar-theme' ); ?></h3>
			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'footer-nav__list',
					)
				);
			} else {
				jabbar_default_primary_menu();
			}
			?>
		</div>

		<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
			<div class="footer-widget-area"><?php dynamic_sidebar( 'footer-2' ); ?></div>
		<?php endif; ?>

		<div class="footer-contact">
			<h3 class="footer-widget__title"><?php esc_html_e( 'تواصل معنا', 'jabbar-theme' ); ?></h3>
			<ul class="footer-contact__list">
				<li>
					<a href="<?php jabbar_tel_href(); ?>">
						<?php echo jabbar_get_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<?php echo esc_html( jabbar_phone_display() ); ?>
					</a>
				</li>
				<?php if ( jabbar_opt( 'jabbar_email' ) ) : ?>
				<li>
					<a href="<?php echo esc_attr( 'mailto:' . jabbar_opt( 'jabbar_email' ) ); ?>">
						<?php echo jabbar_get_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<?php echo esc_html( jabbar_opt( 'jabbar_email' ) ); ?>
					</a>
				</li>
				<?php endif; ?>
				<?php if ( jabbar_opt( 'jabbar_address' ) ) : ?>
				<li>
					<?php echo jabbar_get_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php echo esc_html( jabbar_opt( 'jabbar_address' ) ); ?>
				</li>
				<?php endif; ?>
			</ul>
		</div>
	</div>

	<div class="site-footer__bottom">
		<div class="container site-footer__bottom-inner">
			<p><?php echo esc_html( jabbar_opt( 'jabbar_footer_copyright', __( '© جميع الحقوق محفوظة', 'jabbar-theme' ) ) ); ?> <?php echo esc_html( jabbar_opt( 'jabbar_business_name', get_bloginfo( 'name' ) ) ); ?> — <?php echo esc_html( gmdate( 'Y' ) ); ?></p>
			<?php if ( has_nav_menu( 'footer' ) ) : ?>
			<nav aria-label="<?php esc_attr_e( 'روابط قانونية', 'jabbar-theme' ); ?>" class="footer-legal-nav">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'footer-legal-nav__list',
						'depth'          => 1,
					)
				);
				?>
			</nav>
			<?php endif; ?>
		</div>
	</div>
</footer>

<?php if ( jabbar_opt( 'jabbar_mobile_bar', true ) ) : ?>
<div class="mobile-action-bar" role="navigation" aria-label="<?php esc_attr_e( 'إجراءات سريعة', 'jabbar-theme' ); ?>">
	<a href="<?php jabbar_tel_href(); ?>" class="mobile-action-bar__btn mobile-action-bar__btn--call">
		<?php echo jabbar_get_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<span><?php esc_html_e( 'اتصال', 'jabbar-theme' ); ?></span>
	</a>
	<a href="<?php jabbar_whatsapp_href(); ?>" class="mobile-action-bar__btn mobile-action-bar__btn--whatsapp" target="_blank" rel="noopener noreferrer">
		<?php echo jabbar_get_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<span><?php esc_html_e( 'واتساب', 'jabbar-theme' ); ?></span>
	</a>
</div>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
