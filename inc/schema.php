<?php
/**
 * JSON-LD structured data — mirrors the Electrician schema from the client's
 * original HTML, but with values pulled from Customizer settings instead of
 * being hardcoded, and services pulled live from the Services CPT.
 *
 * @package Jabber_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether schema output from the theme should run at all.
 *
 * @return bool
 */
function jabber_schema_enabled() {
	return (bool) get_theme_mod( 'jabber_enable_schema', true ) && ! jabber_seo_plugin_active();
}

/**
 * Output the site-wide Electrician/LocalBusiness JSON-LD on the front page.
 */
function jabber_output_schema() {
	if ( ! jabber_schema_enabled() || ! is_front_page() ) {
		return;
	}

	$offers = array();
	$services = new WP_Query(
		array(
			'post_type'      => 'service',
			'posts_per_page' => 20,
			'no_found_rows'  => true,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
		)
	);
	if ( $services->have_posts() ) {
		while ( $services->have_posts() ) {
			$services->the_post();
			$offers[] = array(
				'@type'         => 'Offer',
				'itemOffered'   => array(
					'@type' => 'Service',
					'name'  => get_the_title(),
				),
			);
		}
		wp_reset_postdata();
	}

	$schema = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Electrician',
		'name'        => jabber_opt( 'jabber_business_name', get_bloginfo( 'name' ) ),
		'description' => jabber_opt( 'jabber_hero_lead' ),
		'telephone'   => jabber_phone_raw(),
		'url'         => home_url( '/' ),
		'areaServed'  => array(
			'@type' => 'Country',
			'name'  => jabber_opt( 'jabber_service_area', __( 'المملكة العربية السعودية', 'jabber-theme' ) ),
		),
	);

	if ( ! empty( $offers ) ) {
		$schema['makesOffer'] = $offers;
	}

	$email = jabber_opt( 'jabber_email' );
	if ( $email ) {
		$schema['email'] = $email;
	}

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";

	$website_schema = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'WebSite',
		'name'       => jabber_opt( 'jabber_business_name', get_bloginfo( 'name' ) ),
		'url'        => home_url( '/' ),
		'inLanguage' => 'ar',
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $website_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}
add_action( 'wp_head', 'jabber_output_schema', 5 );
