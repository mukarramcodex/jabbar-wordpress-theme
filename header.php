<?php
/**
 * The header for our theme: opens <html>, <head>, <body>, and outputs the
 * emergency topbar + sticky site header + mobile nav drawer.
 *
 * @package Jabbar_Electrician
 */
?>
<!DOCTYPE html>
<html lang="<?php echo esc_attr( get_bloginfo( 'language' ) ? str_replace( '_', '-', get_bloginfo( 'language' ) ) : 'ar' ); ?>" dir="<?php echo is_rtl() ? 'rtl' : 'ltr'; ?>">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a href="#main-content" class="skip-link"><?php esc_html_e( 'تخطَّ إلى المحتوى الرئيسي', 'jabbar-electrician' ); ?></a>

<?php get_template_part( 'template-parts/header/topbar' ); ?>

<header class="site-header" id="siteHeader">
	<div class="container header-inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo" aria-label="<?php echo esc_attr( jabbar_business_name() . ' - ' . __( 'الصفحة الرئيسية', 'jabbar-electrician' ) ); ?>">
			<?php if ( has_custom_logo() ) : ?>
				<span class="logo-mark logo-mark--custom"><?php the_custom_logo(); ?></span>
			<?php else : ?>
				<span class="logo-mark">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 2 3 14h7l-1 8 11-14h-7l1-6z"/></svg>
				</span>
			<?php endif; ?>
			<span><?php echo esc_html( jabbar_business_name() ); ?><small><?php echo esc_html( jabbar_business_tagline() ); ?></small></span>
		</a>

		<nav class="main-nav" aria-label="<?php esc_attr_e( 'التنقل الرئيسي', 'jabbar-electrician' ); ?>">
			<?php jabbar_nav_menu( 'primary', '', 'jabbar_primary_menu_fallback' ); ?>
		</nav>

		<div class="header-actions">
			<a href="tel:<?php echo esc_attr( jabbar_phone_raw() ); ?>" class="phone-pill" aria-label="<?php echo esc_attr( __( 'اتصل بنا على الرقم', 'jabbar-electrician' ) . ' ' . jabbar_phone_display() ); ?>">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
				<span class="pill-text" dir="ltr"><?php echo esc_html( jabbar_phone_display() ); ?></span>
			</a>
			<button class="nav-toggle" id="navToggle" aria-expanded="false" aria-controls="mobileNav" aria-label="<?php esc_attr_e( 'فتح قائمة التنقل', 'jabbar-electrician' ); ?>">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
			</button>
		</div>
	</div>
</header>

<?php get_template_part( 'template-parts/header/mobile-nav' ); ?>

<main id="main-content">
