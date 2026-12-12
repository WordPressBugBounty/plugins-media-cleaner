<?php

// Yoast SEO keeps images in three options and in post meta. Every image field is a URL and/or
// a Media ID whose key contains "image" or "logo", and many of those keys are built from the
// site's post types and taxonomies (social-image-url-{type}, social-image-id-tax-{taxonomy}...),
// so the keys are matched by that pattern instead of being listed.

add_action( 'wpmc_scan_once', 'wpmc_scan_once_wpseo', 10, 0 );
add_action( 'wpmc_scan_postmeta', 'wpmc_scan_postmeta_wpseo', 10, 1 );

// Only the fields named after an image are read: the same options also hold numbers which are
// not Media IDs (user IDs, SEO scores, the width and height in company_logo_meta), and taking
// those as references would silently protect unrelated media.
function wpmc_wpseo_collect( $data, &$ids, &$urls ) {
	global $wpmc;
	foreach ( (array)$data as $key => $value ) {
		if ( is_array( $value ) ) {
			wpmc_wpseo_collect( $value, $ids, $urls );
		}
		else if ( !preg_match( '/image|logo/', (string)$key ) ) {
			continue;
		}
		else if ( is_numeric( $value ) ) {
			if ( (int)$value > 0 )
				array_push( $ids, (int)$value );
		}
		else if ( $wpmc->is_url( $value ) ) {
			$url = $wpmc->clean_url( $value );
			if ( !empty( $url ) )
				array_push( $urls, $url );
		}
	}
}

// wpseo_social: site image. wpseo_titles: logos, homepage image and the defaults per content
// type, taxonomy and archive. wpseo_taxonomy_meta: the social images of each term.
function wpmc_scan_once_wpseo() {
	global $wpmc;
	$ids = array();
	$urls = array();
	foreach ( array( 'wpseo_social', 'wpseo_titles', 'wpseo_taxonomy_meta' ) as $option ) {
		wpmc_wpseo_collect( get_option( $option ), $ids, $urls );
	}
	$wpmc->add_reference_id( $ids, 'Yoast SEO' );
	$wpmc->add_reference_url( $urls, 'Yoast SEO' );
}

function wpmc_scan_postmeta_wpseo( $id ) {
	global $wpmc;
	$ids = array();
	$urls = array();
	foreach ( array( 'opengraph', 'twitter' ) as $network ) {
		wpmc_wpseo_collect( array(
			'image' => get_post_meta( $id, "_yoast_wpseo_{$network}-image", true ),
			'image-id' => get_post_meta( $id, "_yoast_wpseo_{$network}-image-id", true )
		), $ids, $urls );
	}
	$wpmc->add_reference_id( $ids, 'Yoast SEO (Post Meta)', $id );
	$wpmc->add_reference_url( $urls, 'Yoast SEO (Post Meta)', $id );
}

?>
