<?php
/**
 * Small template helpers — thin wrappers around get_theme_mod() so template
 * files never repeat the default string literals.
 *
 * @package Jabbar_Electrician
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jabbar_business_name() {
	return get_theme_mod( 'jabbar_business_name', 'جبار سباك كهربائي' );
}

function jabbar_business_tagline() {
	return get_theme_mod( 'jabbar_business_tagline', 'خدمات كهربائية للمنازل والمنشآت' );
}

/** Raw phone number for tel: links, e.g. +966561716501 */
function jabbar_phone_raw() {
	return get_theme_mod( 'jabbar_phone_raw', '+966561716501' );
}

/** Phone number formatted for display */
function jabbar_phone_display() {
	return get_theme_mod( 'jabbar_phone_display', '966 56 171 6501+' );
}

function jabbar_service_area() {
	return get_theme_mod( 'jabbar_service_area', 'المملكة العربية السعودية' );
}

function jabbar_hero_image() {
	return get_theme_mod( 'jabbar_hero_image', 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?q=80&w=1000&auto=format&fit=crop' );
}

function jabbar_why_us_image() {
	return get_theme_mod( 'jabbar_why_us_image', 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?q=80&w=900&auto=format&fit=crop' );
}
