<?php
/**
 * Homepage "About" section — business description with image and quick trust points.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$about_image_id  = jabbar_opt( 'jabbar_about_image' );
$about_image_url = $about_image_id ? wp_get_attachment_image_url( $about_image_id, 'jabbar-card' ) : '';
?>
<section class="section about" id="about">
	<div class="container about__inner">
		<?php if ( $about_image_url ) : ?>
		<div class="about__media reveal">
			<img
				src="<?php echo esc_url( $about_image_url ); ?>"
				alt="<?php echo esc_attr( jabbar_opt( 'jabbar_business_name', get_bloginfo( 'name' ) ) ); ?>"
				width="640" height="480" loading="lazy" decoding="async"
			/>
		</div>
		<?php endif; ?>

		<div class="about__content reveal">
			<p class="eyebrow"><?php esc_html_e( 'من نحن', 'jabbar-theme' ); ?></p>
			<h2><?php echo esc_html( jabbar_opt( 'jabbar_about_heading', __( 'من نحن', 'jabbar-theme' ) ) ); ?></h2>
			<p class="about__text"><?php echo esc_html( jabbar_opt( 'jabbar_about_text' ) ); ?></p>

			<ul class="about__points">
				<li>
					<span class="about__points-icon"><?php echo jabbar_get_icon( 'bolt-wrench' ); // phpcs:ignore WordPress.Security.EscapeOutput -- local trusted SVG file. ?></span>
					<?php esc_html_e( 'كهرباء وسباكة تحت سقف واحد', 'jabbar-theme' ); ?>
				</li>
				<li>
					<span class="about__points-icon"><?php echo jabbar_get_icon( 'siren' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<?php esc_html_e( 'استجابة سريعة لحالات الطوارئ', 'jabbar-theme' ); ?>
				</li>
				<li>
					<span class="about__points-icon"><?php echo jabbar_get_icon( 'building' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<?php esc_html_e( 'خدمات منزلية وتجارية', 'jabbar-theme' ); ?>
				</li>
			</ul>

			<div class="about__actions">
				<a href="<?php jabbar_tel_href(); ?>" class="btn btn--primary">
					<?php echo jabbar_get_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php esc_html_e( 'اتصل الآن', 'jabbar-theme' ); ?>
				</a>
			</div>
		</div>
	</div>
</section>
