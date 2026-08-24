<?php
/**
 * Homepage template. Assembles sections in a fixed, conversion-optimized order;
 * each section is independently toggleable from the Customizer and pulls its
 * own content, so the business owner never has to touch this file.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * Homepage section order, per the site's conversion flow:
 * Hero -> About -> Services -> USPs -> How We Work -> Gallery -> Emergency
 * -> Reviews -> Questions (FAQ) -> Book Now -> Final CTA.
 */

get_header();
?>
<?php get_template_part( 'template-parts/hero/hero' ); ?>

<?php if ( jabbar_opt( 'jabbar_show_about', true ) ) : ?>
	<?php get_template_part( 'template-parts/sections/about' ); ?>
<?php endif; ?>

<?php if ( jabbar_opt( 'jabbar_show_categories', true ) ) : ?>
	<?php get_template_part( 'template-parts/sections/service-categories' ); ?>
<?php endif; ?>

<?php if ( jabbar_opt( 'jabbar_show_usps', true ) ) : ?>
	<?php get_template_part( 'template-parts/sections/usps' ); ?>
<?php endif; ?>

<?php if ( jabbar_opt( 'jabbar_show_process', true ) ) : ?>
	<?php get_template_part( 'template-parts/sections/process' ); ?>
<?php endif; ?>

<?php if ( jabbar_opt( 'jabbar_show_gallery', true ) ) : ?>
	<?php get_template_part( 'template-parts/sections/gallery' ); ?>
<?php endif; ?>

<?php if ( jabbar_opt( 'jabbar_show_emergency', true ) ) : ?>
	<?php get_template_part( 'template-parts/sections/emergency-banner' ); ?>
<?php endif; ?>

<?php if ( jabbar_opt( 'jabbar_show_testimonials', true ) ) : ?>
	<?php get_template_part( 'template-parts/sections/testimonials' ); ?>
<?php endif; ?>

<?php if ( jabbar_opt( 'jabbar_show_faq', true ) ) : ?>
	<?php get_template_part( 'template-parts/sections/faq-preview' ); ?>
<?php endif; ?>

<?php if ( jabbar_opt( 'jabbar_show_booking', true ) ) : ?>
	<?php get_template_part( 'template-parts/sections/booking' ); ?>
<?php endif; ?>

<?php if ( jabbar_opt( 'jabbar_show_cta', true ) ) : ?>
	<?php get_template_part( 'template-parts/sections/final-cta' ); ?>
<?php endif; ?>

<?php get_footer(); ?>
