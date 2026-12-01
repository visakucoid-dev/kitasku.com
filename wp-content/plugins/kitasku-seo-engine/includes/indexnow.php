<?php
/**
 * IndexNow: pemberitahuan otomatis URL baru/berubah ke Bing, Yandex, Seznam, Naver, Yep (via api.indexnow.org).
 *
 * Catatan jujur: Google TIDAK mendukung IndexNow. Untuk Google, sitemap.xml (otomatis) perlu didaftarkan
 * sekali di Google Search Console; setelah itu Google merayap sendiri.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function kseo_indexnow_key() {
	$k = get_option( 'kseo_indexnow_key' );
	if ( ! $k || ! preg_match( '/^[a-f0-9]{32}$/', $k ) ) {
		$k = bin2hex( random_bytes( 16 ) );
		update_option( 'kseo_indexnow_key', $k, false );
	}
	return $k;
}

function kseo_indexnow_enqueue( $urls ) {
	if ( ! kseo_opt( 'enable_indexnow' ) || ! get_option( 'blog_public' ) ) {
		return;
	}
	$q = (array) get_option( 'kseo_indexnow_queue', array() );
	foreach ( (array) $urls as $u ) {
		if ( $u && 0 === strpos( $u, home_url() ) ) {
			$q[ md5( $u ) ] = $u;
		}
	}
	update_option( 'kseo_indexnow_queue', $q, false );
	if ( ! wp_next_scheduled( 'kseo_indexnow_flush' ) ) {
		wp_schedule_single_event( time() + 45, 'kseo_indexnow_flush' );
	}
}

add_action(
	'transition_post_status',
	function ( $new, $old, $post ) {
		if ( 'publish' !== $new || wp_is_post_revision( $post ) || 'lead' === $post->post_type || 'nav_menu_item' === $post->post_type ) {
			return;
		}
		$pt = get_post_type_object( $post->post_type );
		if ( ! $pt || ! $pt->public || kseo_post_noindex( $post->ID ) ) {
			return;
		}
		kseo_indexnow_enqueue( array( get_permalink( $post ) ) );
	},
	10,
	3
);

add_action( 'kseo_indexnow_flush', 'kseo_indexnow_flush' );

function kseo_indexnow_flush() {
	$q = (array) get_option( 'kseo_indexnow_queue', array() );
	if ( ! $q ) {
		return;
	}
	$urls = array_values( $q );
	update_option( 'kseo_indexnow_queue', array(), false );
	foreach ( array_chunk( $urls, 1000 ) as $chunk ) {
		kseo_indexnow_submit( $chunk );
	}
}

function kseo_indexnow_submit( $urls ) {
	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	$key  = kseo_indexnow_key();
	$res  = wp_remote_post(
		'https://api.indexnow.org/indexnow',
		array(
			'timeout' => 15,
			'headers' => array( 'Content-Type' => 'application/json; charset=utf-8' ),
			'body'    => wp_json_encode(
				array(
					'host'        => $host,
					'key'         => $key,
					'keyLocation' => home_url( '/' . $key . '.txt' ),
					'urlList'     => array_values( $urls ),
				)
			),
		)
	);
	$code = is_wp_error( $res ) ? $res->get_error_message() : wp_remote_retrieve_response_code( $res );
	$log  = (array) get_option( 'kseo_indexnow_log', array() );
	array_unshift( $log, array( 't' => time(), 'n' => count( $urls ), 'code' => $code ) );
	update_option( 'kseo_indexnow_log', array_slice( $log, 0, 20 ), false );
	return $code;
}

/**
 * Kirim ulang semua URL publik (dipakai setelah setup awal & tombol di admin).
 */
function kseo_indexnow_submit_all() {
	$urls = array( home_url( '/' ), get_post_type_archive_link( 'layanan' ) );
	foreach ( array( 'page', 'layanan', 'post' ) as $pt ) {
		$ids = get_posts( array( 'post_type' => $pt, 'post_status' => 'publish', 'posts_per_page' => 2000, 'fields' => 'ids', 'no_found_rows' => true ) );
		foreach ( $ids as $id ) {
			if ( ! kseo_post_noindex( $id ) ) {
				$urls[] = get_permalink( $id );
			}
		}
	}
	$terms = get_terms( array( 'taxonomy' => 'kategori_layanan', 'hide_empty' => true ) );
	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $t ) {
			$urls[] = get_term_link( $t );
		}
	}
	$urls = array_values( array_unique( array_filter( $urls ) ) );
	kseo_indexnow_enqueue( $urls );
	return count( $urls );
}

add_action( 'kitasku_seed_complete', 'kseo_indexnow_submit_all' );

/**
 * Mingguan: kirim ulang URL yang diubah 7 hari terakhir (konten auto-update).
 */
add_action(
	'kseo_weekly',
	function () {
		$ids = get_posts(
			array(
				'post_type'      => array( 'page', 'layanan', 'post' ),
				'post_status'    => 'publish',
				'posts_per_page' => 500,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'date_query'     => array( array( 'column' => 'post_modified_gmt', 'after' => '7 days ago' ) ),
			)
		);
		$urls = array();
		foreach ( $ids as $id ) {
			if ( ! kseo_post_noindex( $id ) ) {
				$urls[] = get_permalink( $id );
			}
		}
		if ( $urls ) {
			kseo_indexnow_enqueue( $urls );
		}
	}
);

/**
 * Pembaruan data resmi (plugin kitasku-visa-updates) → beritahu mesin pencari.
 */
add_action(
	'kitasku_official_updated',
	function ( $post_id ) {
		kseo_indexnow_enqueue( array( get_permalink( $post_id ) ) );
	}
);
