<?php
/**
 * Header template: doctype through <header>, including the mobile sticky action bar.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<meta name="theme-color" content="<?php echo esc_attr( jabbar_opt( 'jabbar_color_primary', '#0B2D4D' ) ); ?>" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main-content"><?php esc_html_e( 'الانتقال إلى المحتوى الرئيسي', 'jabbar-theme' ); ?></a>

<?php if ( jabbar_opt( 'jabbar_header_topbar', true ) ) : ?>
<div class="topbar">
	<div class="container topbar__inner">
		<div class="topbar__info">
			<?php if ( jabbar_opt( 'jabbar_hours' ) ) : ?>
			<span class="topbar__item">
				<?php echo jabbar_get_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput -- local trusted SVG file. ?>
				<?php echo esc_html( jabbar_opt( 'jabbar_hours' ) ); ?>
			</span>
			<?php endif; ?>
		</div>
		<div class="topbar__contact">
			<a href="<?php jabbar_tel_href(); ?>" class="topbar__link">
				<?php echo jabbar_get_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php echo esc_html( jabbar_phone_display() ); ?>
			</a>
			<a href="<?php jabbar_whatsapp_href(); ?>" class="topbar__link topbar__link--whatsapp" target="_blank" rel="noopener noreferrer">
				<?php echo jabbar_get_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php esc_html_e( 'واتساب', 'jabbar-theme' ); ?>
			</a>
		</div>
	</div>
</div>
<?php endif; ?>

<header id="masthead" class="site-header<?php echo jabbar_opt( 'jabbar_header_sticky', true ) ? ' site-header--sticky' : ''; ?>">
	<div class="container site-header__inner">

		<div class="site-branding">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-branding__text-logo">
					<?php echo esc_html( jabbar_opt( 'jabbar_business_name', get_bloginfo( 'name' ) ) ); ?>
				</a>
			<?php endif; ?>
		</div>

		<nav id="primary-navigation" class="primary-nav" aria-label="<?php esc_attr_e( 'القائمة الرئيسية', 'jabbar-theme' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'primary-nav__list',
					'fallback_cb'    => 'jabbar_default_primary_menu',
				)
			);
			?>
		</nav>

		<div class="site-header__actions">
			<a href="<?php jabbar_tel_href(); ?>" class="btn btn--primary btn--sm site-header__cta">
				<?php echo jabbar_get_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php echo esc_html( jabbar_opt( 'jabbar_header_cta_text', __( 'اتصل الآن', 'jabbar-theme' ) ) ); ?>
			</a>

			<button type="button" class="mobile-menu-toggle" aria-expanded="false" aria-controls="mobile-navigation">
				<span class="screen-reader-text"><?php esc_html_e( 'فتح القائمة', 'jabbar-theme' ); ?></span>
				<span class="mobile-menu-toggle__bar"></span>
				<span class="mobile-menu-toggle__bar"></span>
				<span class="mobile-menu-toggle__bar"></span>
			</button>
		</div>
	</div>

	<div id="mobile-navigation" class="mobile-nav" hidden>
		<nav aria-label="<?php esc_attr_e( 'قائمة الجوال', 'jabbar-theme' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'mobile',
					'container'      => false,
					'menu_class'     => 'mobile-nav__list',
					'fallback_cb'    => 'jabbar_default_primary_menu',
				)
			);
			?>
		</nav>
		<div class="mobile-nav__actions">
			<a href="<?php jabbar_tel_href(); ?>" class="btn btn--primary btn--block"><?php esc_html_e( 'اتصل الآن', 'jabbar-theme' ); ?></a>
			<a href="<?php jabbar_whatsapp_href(); ?>" class="btn btn--whatsapp btn--block" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'تواصل عبر واتساب', 'jabbar-theme' ); ?></a>
		</div>
	</div>
</header>

<main id="main-content" class="site-main">
