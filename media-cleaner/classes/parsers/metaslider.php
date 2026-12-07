<?php

add_action( 'wpmc_scan_widgets', 'wpmc_scan_widgets_metaslider' );

// MetaSlider links its slides to a slideshow through the 'ml-slider' taxonomy. Since MetaSlider 3,
// a slide is a post of its own ('ml-slide') and its image is that post's featured image: recording
// the slide's ID, as this parser used to, protected nothing, and the posts scan skips 'ml-slide'.
// Older versions linked the attachments themselves, so both shapes are read.
function wpmc_scan_widgets_metaslider() {
	global $wpdb;
	global $wpmc;
	$wpmc->run_paged_parser( 'metaslider-images', function( $cursor, $limit ) use ( $wpdb ) {
		return $wpdb->get_results( $wpdb->prepare( "SELECT tr.object_id, p.post_type, MAX(pm.meta_value) AS thumbnail_id
		FROM {$wpdb->term_relationships} tr
		INNER JOIN {$wpdb->posts} p ON p.ID = tr.object_id
		LEFT JOIN {$wpdb->postmeta} pm ON pm.post_id = tr.object_id AND pm.meta_key = '_thumbnail_id'
		WHERE tr.object_id > %d
		AND tr.term_taxonomy_id
		IN (SELECT term_taxonomy_id FROM {$wpdb->term_taxonomy} WHERE taxonomy = 'ml-slider')
		GROUP BY tr.object_id, p.post_type
		ORDER BY tr.object_id ASC LIMIT %d", $cursor, $limit ) );
	}, function( $rows ) use ( $wpmc ) {
		$imageIds = array();
		foreach ( $rows as $row ) {
			if ( $row->post_type === 'attachment' ) $imageIds[] = (int) $row->object_id;
			else if ( (int) $row->thumbnail_id > 0 ) $imageIds[] = (int) $row->thumbnail_id;
		}
		if ( !empty( $imageIds ) ) {
			$wpmc->add_reference_id( $imageIds, 'SLIDER (ID)' );
		}
	}, 250, function( $rows, $cursor ) {
		$last = end( $rows );
		return $last ? (int) $last->object_id : $cursor;
	} );
}
?>
