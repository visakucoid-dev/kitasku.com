<?php
/**
 * 404 monitor + redirect cerdas.
 *
 * - Mencatat URL 404 (maks 200) agar bisa diperbaiki.
 * - Jika ada tepat satu konten yang sangat mirip dengan slug yang diminta (>= 82% kemiripan),
 *   lakukan 301 ke konten tersebut. Menjaga "link equity" saat slug berubah/typo.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'template_redirect', 'kseo_handle_404', 1 );

function kseo_handle_404() {
	if ( ! is_404() || ! kseo_opt( 'enable_404' ) || is_admin() ) {
		return;
	}
	$path = kseo_request_path();
	if ( '' === $path || preg_match( '#\.(css|js|map|png|jpe?g|gif|webp|svg|ico|woff2?|ttf|xml|txt)$#i', $path ) ) {
		// Aset/berkas: catat saja tanpa redirect.
		kseo_log_404( $path );
		return;
	}
	$slug = sanitize_title( basename( $path ) );
	if ( $slug ) {
		$target = kseo_fuzzy_match( $slug );
		if ( $target ) {
			wp_safe_redirect( $target, 301 );
			exit;
		}
	}
	kseo_log_404( $path );
}

function kseo_fuzzy_match( $slug ) {
	global $wpdb;
	$like = $wpdb->esc_like( substr( $slug, 0, 6 ) ) . '%';
	$rows = $wpdb->get_results( // phpcs:ignore WordPress.DB
		$wpdb->prepare(
			"SELECT ID, post_name FROM {$wpdb->posts} WHERE post_status='publish' AND post_type IN ('page','layanan','post') AND post_name LIKE %s LIMIT 200",
			$like
		)
	);
	$best  = null;
	$bestp = 0;
	$tie   = false;
	foreach ( (array) $rows as $r ) {
		$pct = 0;
		similar_text( $slug, $r->post_name, $pct );
		if ( $pct >= 82 ) {
			if ( $pct > $bestp ) {
				$best  = $r;
				$bestp = $pct;
				$tie   = false;
			} elseif ( abs( $pct - $bestp ) < 0.01 ) {
				$tie = true;
			}
		}
	}
	if ( $best && ! $tie ) {
		return get_permalink( $best->ID );
	}
	return '';
}

function kseo_log_404( $path ) {
	$log = (array) get_option( 'kseo_404_log', array() );
	$key = md5( $path );
	if ( isset( $log[ $key ] ) ) {
		$log[ $key ]['n']++;
		$log[ $key ]['t'] = time();
	} else {
		if ( count( $log ) >= 200 ) {
			uasort( $log, function ( $a, $b ) {
				return $a['t'] <=> $b['t'];
			} );
			array_shift( $log );
		}
		$log[ $key ] = array( 'p' => substr( $path, 0, 190 ), 'n' => 1, 't' => time() );
	}
	update_option( 'kseo_404_log', $log, false );
}
