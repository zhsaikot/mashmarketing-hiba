<?php
/**
 * Plugin Name: Mash Marketers SEO Meta & Custom Schema
 * Description: Outputs stored SEO title, meta description (when Rank Math or Yoast is inactive), and custom JSON-LD schema on pages.
 * Version: 1.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'RANK_MATH_VERSION' ) && ! defined( 'WPSEO_VERSION' ) ) {
	add_filter( 'pre_get_document_title', function ( $title ) {
		if ( is_singular() ) {
			$custom = get_post_meta( get_queried_object_id(), 'rank_math_title', true );
			if ( ! empty( $custom ) ) {
				return $custom;
			}
		}
		return $title;
	}, 20 );

	add_action( 'wp_head', function () {
		if ( is_singular() ) {
			$desc = get_post_meta( get_queried_object_id(), 'rank_math_description', true );
			if ( ! empty( $desc ) ) {
				echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
			}
		}
	}, 2 );
}

// Output custom JSON-LD schema when stored on a page, and suppress plugin auto-schema if present.
add_action( 'wp_head', function () {
	if ( is_singular() ) {
		$schema = get_post_meta( get_queried_object_id(), '_mash_custom_schema', true );
		if ( ! empty( $schema ) ) {
			echo '<script type="application/ld+json">' . $schema . '</script>' . "\n";
		}
	}
}, 5 );

add_filter( 'rank_math/json_ld', function ( $data ) {
	if ( is_singular() && get_post_meta( get_queried_object_id(), '_mash_custom_schema', true ) ) {
		return array();
	}
	return $data;
}, 99 );

add_filter( 'wpseo_json_ld_output', function ( $data ) {
	if ( is_singular() && get_post_meta( get_queried_object_id(), '_mash_custom_schema', true ) ) {
		return false;
	}
	return $data;
}, 99 );
