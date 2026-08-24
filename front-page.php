<?php
/**
 * Homepage template. Section order matches the client-supplied design
 * exactly: Hero -> Trust strip -> Services -> Why Us -> Audience ->
 * Emergency -> Process -> CTA band -> Contact/form. Each section is
 * Customizer-editable and independently toggleable (except Hero, which
 * always shows), so the layout itself never has to be touched.
 *
 * @package Jabber_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<?php get_template_part( 'template-parts/home/hero' ); ?>

<?php if ( jabber_opt( 'jabber_show_trust', true ) ) : ?>
	<?php get_template_part( 'template-parts/home/trust-strip' ); ?>
<?php endif; ?>

<?php if ( jabber_opt( 'jabber_show_services', true ) ) : ?>
	<?php get_template_part( 'template-parts/home/services' ); ?>
<?php endif; ?>

<?php if ( jabber_opt( 'jabber_show_whyus', true ) ) : ?>
	<?php get_template_part( 'template-parts/home/why-us' ); ?>
<?php endif; ?>

<?php if ( jabber_opt( 'jabber_show_audience', true ) ) : ?>
	<?php get_template_part( 'template-parts/home/audience' ); ?>
<?php endif; ?>

<?php if ( jabber_opt( 'jabber_show_emergency', true ) ) : ?>
	<?php get_template_part( 'template-parts/home/emergency' ); ?>
<?php endif; ?>

<?php if ( jabber_opt( 'jabber_show_process', true ) ) : ?>
	<?php get_template_part( 'template-parts/home/process' ); ?>
<?php endif; ?>

<?php if ( jabber_opt( 'jabber_show_ctaband', true ) ) : ?>
	<?php get_template_part( 'template-parts/home/cta-band' ); ?>
<?php endif; ?>

<?php if ( jabber_opt( 'jabber_show_contact', true ) ) : ?>
	<?php get_template_part( 'template-parts/home/contact' ); ?>
<?php endif; ?>

<?php get_footer(); ?>
