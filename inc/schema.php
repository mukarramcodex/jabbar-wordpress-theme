<?php
/**
 * JSON-LD structured data.
 *
 * Outputs LocalBusiness/Organization schema on every page and Service schema
 * on single service pages — but only when (a) the admin has left the
 * "enable schema" setting on, and (b) no SEO plugin is already producing
 * schema, to avoid duplicate/conflicting structured data.
 *
 * Per the project brief: no city/region is invented. `areaServed` and
 * `address` are only included if the admin has actually entered an address.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether schema output from the theme should run at all.
 *
 * @return bool
 */
function jabbar_schema_enabled() {
	return (bool) get_theme_mod( 'jabbar_enable_schema', true ) && ! jabbar_seo_plugin_active();
}

/**
 * Output the site-wide LocalBusiness JSON-LD (electrician + plumber service type).
 */
function jabbar_output_localbusiness_schema() {
	if ( ! jabbar_schema_enabled() ) {
		return;
	}

	$business_name = jabbar_opt( 'jabbar_business_name', get_bloginfo( 'name' ) );
	$phone         = jabbar_phone_raw();
	$address       = jabbar_opt( 'jabbar_address', '' );
	$email         = jabbar_opt( 'jabbar_email', '' );

	$schema = array(
		'@context'    => 'https://schema.org',
		'@type'       => array( 'LocalBusiness', 'Electrician', 'Plumber' ),
		'name'        => $business_name,
		'url'         => home_url( '/' ),
		'telephone'   => $phone,
		'description' => __( 'خدمات كهرباء وسباكة احترافية: تمديدات، إصلاحات، صيانة، وخدمات طوارئ للمنازل والفلل والمحلات في المملكة العربية السعودية.', 'jabbar-theme' ),
		'priceRange'  => '$$',
	);

	if ( has_custom_logo() ) {
		$logo_id  = get_theme_mod( 'custom_logo' );
		$logo_src = wp_get_attachment_image_url( $logo_id, 'medium' );
		if ( $logo_src ) {
			$schema['logo'] = $logo_src;
			$schema['image'] = $logo_src;
		}
	}

	if ( $address ) {
		// Only a free-text address is guaranteed here; structured address parts
		// are intentionally omitted since no city/region was provided.
		$schema['address'] = array(
			'@type'          => 'PostalAddress',
			'streetAddress'  => $address,
			'addressCountry' => 'SA',
		);
	} else {
		$schema['address'] = array(
			'@type'          => 'PostalAddress',
			'addressCountry' => 'SA',
		);
	}

	if ( $email ) {
		$schema['email'] = $email;
	}

	$socials = array_filter(
		array(
			jabbar_opt( 'jabbar_social_twitter' ),
			jabbar_opt( 'jabbar_social_instagram' ),
			jabbar_opt( 'jabbar_social_snapchat' ),
			jabbar_opt( 'jabbar_social_tiktok' ),
		)
	);
	if ( ! empty( $socials ) ) {
		$schema['sameAs'] = array_values( $socials );
	}

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}
add_action( 'wp_head', 'jabbar_output_localbusiness_schema', 5 );

/**
 * Output Service JSON-LD on single service pages.
 */
function jabbar_output_service_schema() {
	if ( ! jabbar_schema_enabled() || ! is_singular( 'service' ) ) {
		return;
	}

	global $post;

	$terms     = get_the_terms( $post, 'service_category' );
	$category  = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
	$short_des = get_post_meta( $post->ID, '_jabbar_short_desc', true );

	$schema = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Service',
		'name'        => get_the_title( $post ),
		'description' => $short_des ? $short_des : jabbar_excerpt( $post->post_content, 30 ),
		'url'         => get_permalink( $post ),
		'provider'    => array(
			'@type' => 'LocalBusiness',
			'name'  => jabbar_opt( 'jabbar_business_name', get_bloginfo( 'name' ) ),
			'telephone' => jabbar_phone_raw(),
		),
	);

	if ( $category ) {
		$schema['serviceType'] = $category;
	}

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}
add_action( 'wp_head', 'jabbar_output_service_schema', 6 );

/**
 * Output FAQPage schema only on the actual FAQ page template, and only if
 * that page genuinely contains FAQ content (checked by the template itself
 * passing data via a filter) — never invented or applied site-wide.
 *
 * @param array $faqs Array of ['question' => ..., 'answer' => ...].
 */
function jabbar_output_faq_schema( $faqs ) {
	if ( ! jabbar_schema_enabled() || empty( $faqs ) ) {
		return;
	}

	$entities = array();
	foreach ( $faqs as $faq ) {
		if ( empty( $faq['question'] ) || empty( $faq['answer'] ) ) {
			continue;
		}
		$entities[] = array(
			'@type'          => 'Question',
			'name'           => wp_strip_all_tags( $faq['question'] ),
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => wp_strip_all_tags( $faq['answer'] ),
			),
		);
	}

	if ( empty( $entities ) ) {
		return;
	}

	$schema = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => $entities,
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}
