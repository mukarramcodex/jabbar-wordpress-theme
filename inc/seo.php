<?php
/**
 * Lightweight SEO fallbacks — stand down automatically if an SEO plugin is active.
 *
 * @package Jabber_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Output a meta description tag when no SEO plugin handles it.
 */
function jabber_meta_description() {
	if ( jabber_seo_plugin_active() ) {
		return;
	}

	$description = get_bloginfo( 'description' );
	if ( is_front_page() && '' === $description ) {
		$description = jabber_opt( 'jabber_hero_lead' );
	} elseif ( is_singular() ) {
		global $post;
		$description = has_excerpt( $post ) ? get_the_excerpt( $post ) : jabber_excerpt( $post->post_content, 30 );
	}

	if ( '' !== $description ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '" />' . "\n";
	}
}
add_action( 'wp_head', 'jabber_meta_description', 1 );

/**
 * Output a canonical URL tag when no SEO plugin handles it.
 */
function jabber_canonical_url() {
	if ( jabber_seo_plugin_active() ) {
		return;
	}

	$url = '';
	if ( is_singular() ) {
		$url = get_permalink();
	} elseif ( is_home() || is_front_page() ) {
		$url = home_url( '/' );
	}

	if ( $url && ! is_wp_error( $url ) ) {
		echo '<link rel="canonical" href="' . esc_url( $url ) . '" />' . "\n";
	}
}
add_action( 'wp_head', 'jabber_canonical_url', 1 );

/**
 * Basic Open Graph tags when no SEO plugin handles it.
 */
function jabber_open_graph_tags() {
	if ( jabber_seo_plugin_active() ) {
		return;
	}

	$title = is_front_page() ? get_bloginfo( 'name' ) . ' — ' . jabber_opt( 'jabber_hero_badge' ) : wp_get_document_title();
	$image_id = jabber_opt( 'jabber_hero_image' );
	$image    = $image_id ? wp_get_attachment_image_url( $image_id, 'jabber-hero' ) : '';

	echo '<meta property="og:type" content="website" />' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '" />' . "\n";
	echo '<meta property="og:url" content="' . esc_url( is_front_page() ? home_url( '/' ) : get_permalink() ) . '" />' . "\n";
	if ( $image ) {
		echo '<meta property="og:image" content="' . esc_url( $image ) . '" />' . "\n";
	}
	echo '<meta property="og:locale" content="ar_SA" />' . "\n";
}
add_action( 'wp_head', 'jabber_open_graph_tags', 2 );
