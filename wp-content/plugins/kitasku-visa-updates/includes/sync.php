<?php
/**
 * Sinkronisasi data resmi per kode visa (bertahap, sopan terhadap server imigrasi.go.id).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const KVU_BASE_URL    = 'https://www.imigrasi.go.id/wna/daftar-visa-indonesia/';
const KVU_RECHECK_SEC = 3 * DAY_IN_SECONDS; // tiap kode dicek ulang minimal setiap 3 hari.

add_action( 'kvu_sync_batch', 'kvu_sync_batch' );

function kvu_compare_keys() {
	return array( 'masa_tinggal', 'biaya', 'penjamin', 'pengajuan', 'syarat_khusus', 'ketentuan', 'proses' );
}

/**
 * Bundel CA = bundel bawaan WordPress + sertifikat perantara DigiCert.
 * www.imigrasi.go.id tidak mengirim sertifikat perantaranya sendiri, sehingga verifikasi TLS gagal
 * di klien yang ketat. Verifikasi TIDAK dimatikan; kita hanya melengkapi rantainya.
 *
 * @return string Path bundel gabungan, atau '' bila gagal dibuat (maka memakai bundel bawaan WP).
 */
function kvu_ca_bundle() {
	$inter = dirname( __DIR__ ) . '/certs/digicert-g5-tls-rsa4096-sha384-2021-ca1.pem';
	$base  = ABSPATH . WPINC . '/certificates/ca-bundle.crt';
	if ( ! is_readable( $inter ) || ! is_readable( $base ) ) {
		return '';
	}
	$up = wp_upload_dir( null, false );
	if ( empty( $up['basedir'] ) ) {
		return '';
	}
	$dir  = trailingslashit( $up['basedir'] ) . 'kitasku';
	$file = $dir . '/ca-bundle.crt';
	if ( is_readable( $file ) && filemtime( $file ) >= max( filemtime( $inter ), filemtime( $base ) ) ) {
		return $file;
	}
	if ( ! wp_mkdir_p( $dir ) ) {
		return '';
	}
	$data = file_get_contents( $base ) . "\n" . file_get_contents( $inter );
	if ( false === file_put_contents( $file, $data, LOCK_EX ) ) {
		return '';
	}
	return $file;
}

function kvu_fetch_code( $code ) {
	$url  = KVU_BASE_URL . rawurlencode( $code );
	$args = array(
		'timeout'     => 20,
		'redirection' => 3,
		'headers'     => array(
			'User-Agent'      => 'Mozilla/5.0 (compatible; KitaskuBot/1.0; +' . home_url( '/' ) . ')',
			'Accept-Language' => 'id',
		),
	);
	$bundle = kvu_ca_bundle();
	if ( $bundle ) {
		$args['sslcertificates'] = $bundle;
	}
	$res = wp_remote_get( $url, $args );
	if ( is_wp_error( $res ) ) {
		return $res;
	}
	$status = (int) wp_remote_retrieve_response_code( $res );
	if ( 200 !== $status ) {
		return new WP_Error( 'http', 'HTTP ' . $status );
	}
	return wp_remote_retrieve_body( $res );
}

/**
 * Satu batch per jalur cron (kecil agar aman di shared hosting).
 *
 * @param int $limit Jumlah kode yang diproses.
 * @param bool $force Abaikan jeda recheck.
 * @return int Jumlah diproses.
 */
function kvu_sync_batch( $limit = 0, $force = false ) {
	if ( ! function_exists( 'kitasku_services' ) ) {
		return 0;
	}
	if ( get_transient( 'kvu_lock' ) ) {
		return 0;
	}
	set_transient( 'kvu_lock', 1, 8 * MINUTE_IN_SECONDS );
	if ( ! $limit ) {
		$limit = (int) apply_filters( 'kvu_batch_size', 4 );
	}
	$start = microtime( true );

	$ids = get_posts(
		array(
			'post_type'      => 'layanan',
			'post_status'    => 'publish',
			'posts_per_page' => 400,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_key'       => '_kitasku_code', // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	$queue = array();
	foreach ( $ids as $id ) {
		$code = get_post_meta( $id, '_kitasku_code', true );
		$svc  = kitasku_service( $code );
		if ( ! $svc || 'visa' !== $svc['type'] ) {
			continue;
		}
		$checked = (int) get_post_meta( $id, '_kitasku_official_checked', true );
		if ( $force || ( time() - $checked ) >= KVU_RECHECK_SEC ) {
			$queue[ $id ] = array( $checked, $code );
		}
	}
	uasort( $queue, function ( $a, $b ) {
		return $a[0] <=> $b[0];
	} );

	$done = 0;
	foreach ( $queue as $id => $row ) {
		if ( $done >= $limit || ( microtime( true ) - $start ) > 40 ) {
			break;
		}
		kvu_sync_one( $id, $row[1] );
		$done++;
		if ( $done < $limit ) {
			sleep( 1 ); // jeda sopan antar-permintaan
		}
	}
	update_option( 'kvu_last_run', array( 't' => time(), 'n' => $done ), false );
	delete_transient( 'kvu_lock' );
	return $done;
}

/**
 * Sinkron satu kode. Mengembalikan 'changed' | 'same' | 'skip' | 'error'.
 */
function kvu_sync_one( $post_id, $code ) {
	$body = kvu_fetch_code( $code );
	update_post_meta( $post_id, '_kitasku_official_checked', time() );
	if ( is_wp_error( $body ) ) {
		update_post_meta( $post_id, '_kitasku_official_error', $body->get_error_message() );
		return 'error';
	}
	$new = kvu_parse_detail( $body );

	// Kode induk (tanpa rincian) → tidak ada yang disimpan.
	$snap = kitasku_snapshot();
	$base = isset( $snap['visas'][ $code ] ) ? $snap['visas'][ $code ] : array();
	$old  = get_post_meta( $post_id, '_kitasku_official', true );
	if ( ! is_array( $old ) || ! $old ) {
		$old = $base;
	}
	if ( ! $new ) {
		return 'skip';
	}
	// Pengaman: halaman error/struktur berubah → jangan timpa data baik.
	$had = ! empty( $old['masa_tinggal'] ) || ! empty( $old['biaya'] );
	if ( $had && empty( $new['masa_tinggal'] ) && empty( $new['biaya'] ) ) {
		update_post_meta( $post_id, '_kitasku_official_error', 'Struktur halaman resmi tidak dikenali' );
		return 'error';
	}
	delete_post_meta( $post_id, '_kitasku_official_error' );

	$diff = kvu_diff( $old, $new );
	update_post_meta( $post_id, '_kitasku_official', $new );
	update_post_meta( $post_id, '_kitasku_official_at', time() );

	if ( $diff ) {
		// Perbarui tanggal modifikasi → lastmod sitemap & sinyal kesegaran.
		wp_update_post( array( 'ID' => $post_id ) );
		do_action( 'kitasku_official_updated', $post_id, $diff, $old, $new );
		return 'changed';
	}
	return 'same';
}

function kvu_norm( $s ) {
	return trim( preg_replace( '/\s+/u', ' ', (string) $s ) );
}

function kvu_diff( $old, $new ) {
	$diff = array();
	foreach ( kvu_compare_keys() as $k ) {
		$o = isset( $old[ $k ] ) ? kvu_norm( $old[ $k ] ) : '';
		$n = isset( $new[ $k ] ) ? kvu_norm( $new[ $k ] ) : '';
		if ( $o !== $n && ( '' !== $o || '' !== $n ) ) {
			$diff[ $k ] = array( isset( $old[ $k ] ) ? $old[ $k ] : '', isset( $new[ $k ] ) ? $new[ $k ] : '' );
		}
	}
	return $diff;
}
