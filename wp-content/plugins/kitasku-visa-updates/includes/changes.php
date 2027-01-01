<?php
/**
 * Perubahan data resmi → artikel "Pembaruan" otomatis (fakta: sebelum → sesudah, dengan sumber).
 * Tidak ada karangan: seluruh isi berasal dari perbedaan nyata data Imigrasi.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'kitasku_official_updated', 'kvu_on_change', 10, 4 );

function kvu_field_labels() {
	return array(
		'masa_tinggal'  => 'Masa tinggal',
		'biaya'         => 'Biaya resmi (PNBP)',
		'penjamin'      => 'Penjamin (sponsor)',
		'pengajuan'     => 'Pengajuan & dokumen',
		'syarat_khusus' => 'Persyaratan khusus',
		'ketentuan'     => 'Ketentuan lain',
		'proses'        => 'Proses & waktu',
	);
}

function kvu_term_id( $name ) {
	$t = term_exists( $name, 'category' );
	if ( ! $t ) {
		$t = wp_insert_term( $name, 'category' );
	}
	return is_wp_error( $t ) ? 0 : (int) ( is_array( $t ) ? $t['term_id'] : $t );
}

function kvu_author_id() {
	$u = get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID', 'orderby' => 'ID' ) );
	return $u ? (int) $u[0] : 0;
}

function kvu_lines_to_list( $text ) {
	$lines = array_filter( array_map( 'trim', preg_split( '/\R/', (string) $text ) ) );
	if ( ! $lines ) {
		return '<p><em>(tidak ada keterangan)</em></p>';
	}
	return '<ul>' . implode( '', array_map( function ( $l ) {
		return '<li>' . esc_html( $l ) . '</li>';
	}, $lines ) ) . '</ul>';
}

function kvu_on_change( $post_id, $diff, $old, $new ) {
	// Batas harian agar tidak membanjiri blog saat Imigrasi merombak banyak halaman sekaligus.
	$key = 'kvu_posts_' . gmdate( 'Ymd' );
	$n   = (int) get_transient( $key );
	$log = (array) get_option( 'kvu_change_log', array() );
	$code = get_post_meta( $post_id, '_kitasku_code', true );
	$name = get_the_title( $post_id );
	array_unshift( $log, array( 't' => time(), 'code' => $code, 'fields' => array_keys( $diff ) ) );
	update_option( 'kvu_change_log', array_slice( $log, 0, 30 ), false );

	$keys = array( 'biaya', 'masa_tinggal', 'penjamin', 'syarat_khusus', 'pengajuan' );
	if ( function_exists( 'kitasku_show_fees' ) && ! kitasku_show_fees() ) {
		$keys = array_diff( $keys, array( 'biaya' ) ); // harga disembunyikan: jangan publikasikan perubahan biaya
	}
	$material = array_intersect( array_keys( $diff ), $keys );
	if ( ! $material || $n >= (int) apply_filters( 'kvu_max_change_posts_per_day', 6 ) ) {
		return;
	}
	// Anti-duplikat: perubahan bidang yang sama pada kode visa yang sama tidak diposting lagi dalam 30 hari
	// (mencegah artikel berulang bila halaman resmi bolak-balik berubah format).
	$sig = 'kvu_cp_' . md5( $code . '|' . implode( ',', $material ) );
	if ( get_transient( $sig ) ) {
		return;
	}
	set_transient( $sig, 1, 30 * DAY_IN_SECONDS );
	set_transient( $key, $n + 1, DAY_IN_SECONDS );

	$labels = kvu_field_labels();
	$short  = array( 'biaya' => 'biaya', 'masa_tinggal' => 'masa tinggal', 'penjamin' => 'penjamin', 'pengajuan' => 'dokumen', 'syarat_khusus' => 'syarat khusus' );
	$names  = array();
	foreach ( $material as $k ) {
		$names[] = $short[ $k ];
	}
	$date  = kitasku_date_id( time() );
	$src   = KVU_BASE_URL . $code;
	$html  = '<p>Kami mendeteksi perubahan pada halaman resmi Direktorat Jenderal Imigrasi untuk <strong><a href="' . esc_url( get_permalink( $post_id ) ) . '">' . esc_html( $name ) . '</a></strong>. Berikut perbandingan data resmi sebelum dan sesudah (diperiksa pada ' . esc_html( $date ) . ').</p>';
	foreach ( $material as $k ) {
		$html .= '<h2>' . esc_html( $labels[ $k ] ) . '</h2>';
		$html .= '<h3>Sebelumnya</h3>' . kvu_lines_to_list( $diff[ $k ][0] );
		$html .= '<h3>Sekarang</h3>' . kvu_lines_to_list( $diff[ $k ][1] );
	}
	$html .= '<h2>Apa yang perlu Anda lakukan?</h2><p>Jika Anda sedang atau akan mengajukan visa ini, pastikan dokumen dan anggaran mengikuti ketentuan terbaru. Tim kitasku dapat membantu mengecek dampaknya pada kasus Anda — <a href="' . esc_url( home_url( '/kontak/' ) ) . '">konsultasi gratis</a>.</p>';
	$html .= '<p><small>Sumber resmi: <a href="' . esc_url( $src ) . '" rel="noopener nofollow" target="_blank">imigrasi.go.id/wna/daftar-visa-indonesia/' . esc_html( $code ) . '</a>. Artikel ini dibuat otomatis dari perbedaan data resmi dan bukan nasihat hukum; selalu verifikasi ke sumber resmi.</small></p>';

	$title = 'Pembaruan visa ' . $code . ': ' . implode( ' & ', $names ) . ' resmi berubah — ' . $date;
	$post  = array(
		'post_type'     => 'post',
		'post_status'   => get_option( 'kvu_autopublish', 1 ) ? 'publish' : 'draft',
		'post_title'    => $title,
		'post_content'  => $html,
		'post_excerpt'  => 'Imigrasi memperbarui ketentuan ' . implode( ', ', $names ) . ' untuk ' . $name . '. Lihat perbandingan sebelum dan sesudah beserta langkah yang perlu Anda siapkan.',
		'post_author'   => kvu_author_id(),
		'post_category' => array_filter( array( kvu_term_id( 'Pembaruan Visa' ) ) ),
	);
	$new_id = wp_insert_post( $post );
	if ( $new_id && ! is_wp_error( $new_id ) && in_array( 'biaya', $material, true ) ) {
		update_post_meta( $new_id, '_kitasku_needs_fees', 1 ); // ikut saklar tampilkan/sembunyikan harga
	}
}
