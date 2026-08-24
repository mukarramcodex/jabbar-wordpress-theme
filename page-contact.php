<?php
/**
 * Template Name: صفحة اتصل بنا
 * Description: Contact page — phone/WhatsApp/email/address/map + secure contact form.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="container page-wrap">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<header class="page-header">
			<h1><?php the_title(); ?></h1>
		</header>

		<?php if ( get_the_content() ) : ?>
			<div class="entry-content"><?php the_content(); ?></div>
		<?php endif; ?>

		<div class="contact-layout">
			<div class="contact-info">
				<h2><?php esc_html_e( 'تواصل معنا', 'jabbar-theme' ); ?></h2>
				<ul class="contact-info__list">
					<li>
						<strong><?php esc_html_e( 'الهاتف', 'jabbar-theme' ); ?>:</strong>
						<a href="<?php jabbar_tel_href(); ?>"><?php echo esc_html( jabbar_phone_display() ); ?></a>
					</li>
					<li>
						<strong><?php esc_html_e( 'واتساب', 'jabbar-theme' ); ?>:</strong>
						<a href="<?php jabbar_whatsapp_href(); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'تواصل عبر واتساب', 'jabbar-theme' ); ?></a>
					</li>
					<?php if ( jabbar_opt( 'jabbar_email' ) ) : ?>
					<li>
						<strong><?php esc_html_e( 'البريد الإلكتروني', 'jabbar-theme' ); ?>:</strong>
						<a href="<?php echo esc_attr( 'mailto:' . jabbar_opt( 'jabbar_email' ) ); ?>"><?php echo esc_html( jabbar_opt( 'jabbar_email' ) ); ?></a>
					</li>
					<?php endif; ?>
					<?php if ( jabbar_opt( 'jabbar_address' ) ) : ?>
					<li><strong><?php esc_html_e( 'العنوان', 'jabbar-theme' ); ?>:</strong> <?php echo esc_html( jabbar_opt( 'jabbar_address' ) ); ?></li>
					<?php endif; ?>
					<?php if ( jabbar_opt( 'jabbar_hours' ) ) : ?>
					<li><strong><?php esc_html_e( 'ساعات العمل', 'jabbar-theme' ); ?>:</strong> <?php echo esc_html( jabbar_opt( 'jabbar_hours' ) ); ?></li>
					<?php endif; ?>
				</ul>
			</div>

			<div class="contact-form-wrap">
				<?php get_template_part( 'template-parts/components/contact-form' ); ?>
			</div>
		</div>

		<?php if ( jabbar_opt( 'jabbar_maps_url' ) ) : ?>
			<div class="contact-map">
				<iframe
					src="<?php echo esc_url( jabbar_opt( 'jabbar_maps_url' ) ); ?>"
					width="100%" height="400" style="border:0;"
					loading="lazy"
					referrerpolicy="no-referrer-when-downgrade"
					title="<?php esc_attr_e( 'موقعنا على الخريطة', 'jabbar-theme' ); ?>">
				</iframe>
			</div>
		<?php endif; ?>
	<?php endwhile; ?>
</div>
<?php
get_footer();
