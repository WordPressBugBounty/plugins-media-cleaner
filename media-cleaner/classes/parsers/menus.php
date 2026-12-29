<?php

// Navigation menus (Appearance > Menus). A Custom Link can point straight at a file ("Master
// Plan (PDF)"), as a full URL or a site-relative one, and the menu is then the only place that
// uses the file: menu items are not scanned as posts. This is WordPress itself, so it always
// runs. It started as the Max Mega Menu parser (by Mike Meinz), which stores its links the same way.

add_action( 'wpmc_scan_widgets', 'wpmc_scan_widgets_menus' );

function wpmc_scan_widgets_menus() {
	global $wpmc;
	global $wpdb;
	$wpmc->run_paged_parser( 'menus', function( $cursor, $limit ) use ( $wpdb ) {
		return $wpdb->get_results( $wpdb->prepare(
			"SELECT meta_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key = '_menu_item_url' AND LENGTH(TRIM(meta_value)) > 0 AND meta_id > %d ORDER BY meta_id ASC LIMIT %d",
			$cursor,
			$limit
		) );
	}, function( $rows ) use ( $wpmc ) {
		$urls = array();
		foreach( $rows as $row ) {
			$metavalue = $row->meta_value;
			if ( ( !empty( $metavalue ) ) && $wpmc->is_url( $metavalue ) ) {
				$url = $wpmc->clean_url( $metavalue );
				if ( !empty( $url ) ) {
					array_push( $urls, $url );
				}
			}
		}
		if ( !empty( $urls ) ) $wpmc->add_reference_url( $urls, 'MENU (URL)' );
	}, 250, function( $rows, $cursor ) {
		$last = end( $rows );
		return $last ? (int) $last->meta_id : $cursor;
	} );
}

?>
