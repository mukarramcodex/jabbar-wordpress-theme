<?php
/**
 * Theme Customizer.
 *
 * Centralizes the handful of values that were hard-coded many times in the
 * original HTML (phone number, business name, hero/why-us photos) so a
 * WordPress admin can change them in one place: Appearance → Customize.
 *
 * @package Jabbar_Electrician
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'jabbar_customize_register' ) ) {
	function jabbar_customize_register( $wp_customize ) {

		$wp_customize->add_section(
			'jabbar_business_info',
			array(
				'title'    => __( 'Business Info', 'jabbar-electrician' ),
				'priority' => 30,
			)
		);

		// Business name.
		$wp_customize->add_setting(
			'jabbar_business_name',
			array(
				'default'           => 'جبار سباك كهربائي',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'jabbar_business_name',
			array(
				'label'   => __( 'Business Name', 'jabbar-electrician' ),
				'section' => 'jabbar_business_info',
				'type'    => 'text',
			)
		);

		// Tagline shown under the logo.
		$wp_customize->add_setting(
			'jabbar_business_tagline',
			array(
				'default'           => 'خدمات كهربائية للمنازل والمنشآت',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'jabbar_business_tagline',
			array(
				'label'   => __( 'Logo Tagline', 'jabbar-electrician' ),
				'section' => 'jabbar_business_info',
				'type'    => 'text',
			)
		);

		// Phone number, digits only with country code, used for tel: links.
		$wp_customize->add_setting(
			'jabbar_phone_raw',
			array(
				'default'           => '+966561716501',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'jabbar_phone_raw',
			array(
				'label'       => __( 'Phone Number (for tel: links, e.g. +966561716501)', 'jabbar-electrician' ),
				'section'     => 'jabbar_business_info',
				'type'        => 'text',
			)
		);

		// Phone number, formatted for display.
		$wp_customize->add_setting(
			'jabbar_phone_display',
			array(
				'default'           => '966 56 171 6501+',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'jabbar_phone_display',
			array(
				'label'   => __( 'Phone Number (display format)', 'jabbar-electrician' ),
				'section' => 'jabbar_business_info',
				'type'    => 'text',
			)
		);

		// Service area text (used in Contact section).
		$wp_customize->add_setting(
			'jabbar_service_area',
			array(
				'default'           => 'المملكة العربية السعودية',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'jabbar_service_area',
			array(
				'label'   => __( 'Service Area', 'jabbar-electrician' ),
				'section' => 'jabbar_business_info',
				'type'    => 'text',
			)
		);

		// Hero photo.
		$wp_customize->add_setting(
			'jabbar_hero_image',
			array(
				'default'           => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?q=80&w=1000&auto=format&fit=crop',
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				'jabbar_hero_image',
				array(
					'label'   => __( 'Hero Section Photo', 'jabbar-electrician' ),
					'section' => 'jabbar_business_info',
				)
			)
		);

		// Why-us photo.
		$wp_customize->add_setting(
			'jabbar_why_us_image',
			array(
				'default'           => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?q=80&w=900&auto=format&fit=crop',
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				'jabbar_why_us_image',
				array(
					'label'   => __( '"Why Choose Us" Photo', 'jabbar-electrician' ),
					'section' => 'jabbar_business_info',
				)
			)
		);
	}
}
add_action( 'customize_register', 'jabbar_customize_register' );
