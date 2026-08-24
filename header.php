<?php
/**
 * Header: doctype through <main> open tag, plus the emergency top bar,
 * sticky header, and the off-canvas mobile nav panel.
 *
 * @package Jabber_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
	<meta name="theme-color" content="<?php echo esc_attr( jabber_opt( 'jabber_color_primary', '#0E1B2C' ) ); ?>" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a href="#main-content" class="skip-link"><?php esc_html_e( 'تخطَّ إلى المحتوى الرئيسي', 'jabber-theme' ); ?></a>

<?php if ( jabber_opt( 'jabber_show_topbar', true ) ) : ?>
<div class="topbar" role="note" aria-label="<?php esc_attr_e( 'خدمة طوارئ كهربائية', 'jabber-theme' ); ?>">
	<div class="container">
		<?php jabber_icon( 'bolt' ); ?>
		<span><?php echo esc_html( jabber_opt( 'jabber_topbar_text' ) ); ?> <strong><?php echo esc_html( jabber_opt( 'jabber_business_name', get_bloginfo( 'name' ) ) ); ?></strong> —</span>
		<a href="<?php jabber_tel_href(); ?>" dir="ltr"><?php echo esc_html( jabber_phone_display() ); ?></a>
	</div>
</div>
<?php endif; ?>

<header class="site-header" id="siteHeader">
	<div class="container header-inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo" aria-label="<?php echo esc_attr( jabber_opt( 'jabber_business_name', get_bloginfo( 'name' ) ) . ' - ' . __( 'الصفحة الرئيسية', 'jabber-theme' ) ); ?>">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<span class="logo-mark"><?php jabber_icon( 'bolt' ); ?></span>
				<span><?php echo esc_html( jabber_opt( 'jabber_business_name', get_bloginfo( 'name' ) ) ); ?><small><?php echo esc_html( jabber_opt( 'jabber_business_tagline' ) ); ?></small></span>
			<?php endif; ?>
		</a>

		<nav class="main-nav" aria-label="<?php esc_attr_e( 'التنقل الرئيسي', 'jabber-theme' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'items_wrap'     => '<ul class="main-nav-list">%3$s</ul>',
						'link_before'    => '<span class="nav-link">',
						'link_after'     => '</span>',
					)
				);
			} else {
				jabber_default_anchor_menu();
			}
			?>
		</nav>

		<div class="header-actions">
			<a href="<?php jabber_tel_href(); ?>" class="phone-pill">
				<?php jabber_icon( 'phone' ); ?>
				<span class="pill-text" dir="ltr"><?php echo esc_html( jabber_phone_display() ); ?></span>
			</a>
			<button class="nav-toggle" id="navToggle" aria-expanded="false" aria-controls="mobileNav" aria-label="<?php esc_attr_e( 'فتح قائمة التنقل', 'jabber-theme' ); ?>">
				<?php jabber_icon( 'menu' ); ?>
			</button>
		</div>
	</div>
</header>

<div class="mobile-nav-backdrop" id="mobileBackdrop"></div>
<nav class="mobile-nav" id="mobileNav" aria-label="<?php esc_attr_e( 'قائمة التنقل للجوال', 'jabber-theme' ); ?>">
	<div class="mobile-nav-head">
		<span class="logo">
			<span class="logo-mark"><?php jabber_icon( 'bolt' ); ?></span>
			<?php echo esc_html( jabber_opt( 'jabber_business_name', get_bloginfo( 'name' ) ) ); ?>
		</span>
		<button class="modal-close" id="navClose" aria-label="<?php esc_attr_e( 'إغلاق القائمة', 'jabber-theme' ); ?>">
			<?php jabber_icon( 'close' ); ?>
		</button>
	</div>
	<?php
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'items_wrap'     => '<ul>%3$s</ul>',
				'link_before'    => '<span class="nav-link">',
				'link_after'     => '</span>',
			)
		);
	} else {
		jabber_default_anchor_menu();
	}
	?>
	<a href="<?php jabber_tel_href(); ?>" class="btn btn-primary btn-block">
		<?php jabber_icon( 'phone' ); ?>
		<?php echo esc_html( jabber_opt( 'jabber_hero_cta_primary', __( 'اتصل الآن', 'jabber-theme' ) ) ); ?>
	</a>
</nav>

<main id="main-content">
