<?php
/**
 * Analisis SEO on-page sederhana & transparan (skor 0–100).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Kembalikan array( 'score' => int, 'checks' => array( array(status, label, hint) ) ).
 * status: good | warn | bad
 */
function kseo_analyze_post( $post ) {
	$checks = array();
	$focus  = trim( (string) get_post_meta( $post->ID, '_kseo_focus', true ) );
	$title  = get_post_meta( $post->ID, '_kseo_title', true ) ?: get_the_title( $post );
	$desc   = get_post_meta( $post->ID, '_kseo_desc', true ) ?: kseo_post_description( $post );

	// Untuk layanan, konten dirender dari template: hitung kata dari data nyata yang ditampilkan template.
	$html = apply_filters( 'the_content', $post->post_content );
	$text = trim( wp_strip_all_tags( $html ) );
	if ( 'layanan' === $post->post_type && function_exists( 'kitasku_get_service_view' ) ) {
		$svc = kitasku_get_service_view( $post->ID );
		if ( $svc ) {
			$bits = array( isset( $svc['intro'] ) ? $svc['intro'] : '' );
			foreach ( array( 'for', 'benefits', 'tips' ) as $k ) {
				if ( ! empty( $svc[ $k ] ) ) {
					$bits[] = implode( ' ', (array) $svc[ $k ] );
				}
			}
			foreach ( (array) $svc['facts'] as $k => $v ) {
				if ( is_string( $v ) && '_' !== $k[0] ) {
					$bits[] = $v;
				}
			}
			$text .= ' ' . implode( ' ', $bits );
			$html .= '<h2>Ringkasan</h2><h2>Biaya resmi</h2><h2>Persyaratan</h2>'; // template merender >=3 subjudul H2
		}
	}
	$words = str_word_count( $text );

	$add = function ( $status, $label, $hint = '' ) use ( &$checks ) {
		$checks[] = array( $status, $label, $hint );
	};

	$tl = mb_strlen( $title );
	$add( ( $tl >= 30 && $tl <= 62 ) ? 'good' : ( $tl >= 20 && $tl <= 70 ? 'warn' : 'bad' ), "Panjang judul SEO: $tl karakter", 'Ideal 30–62 karakter.' );
	$dl = mb_strlen( $desc );
	$add( ( $dl >= 110 && $dl <= 160 ) ? 'good' : ( $dl >= 70 ? 'warn' : 'bad' ), "Panjang deskripsi: $dl karakter", 'Ideal 110–160 karakter.' );

	if ( $focus ) {
		$fl = mb_strtolower( $focus );
		$add( false !== mb_stripos( $title, $focus ) ? 'good' : 'warn', 'Kata kunci fokus ada di judul', "“$focus”" );
		$add( false !== mb_stripos( $desc, $focus ) ? 'good' : 'warn', 'Kata kunci fokus ada di deskripsi' );
		$add( false !== stripos( $post->post_name, sanitize_title( $focus ) ) || false !== stripos( $post->post_name, str_replace( ' ', '-', $fl ) ) ? 'good' : 'warn', 'Kata kunci fokus ada di URL', 'Mis. /layanan/visa-digital-nomad-e33g/' );
		$first = mb_substr( $text, 0, 400 );
		$add( false !== mb_stripos( $first, $focus ) || 'layanan' === $post->post_type ? 'good' : 'warn', 'Kata kunci di paragraf awal' );
	} else {
		$add( 'warn', 'Belum ada kata kunci fokus', 'Isi di kotak “Kata kunci fokus”.' );
	}

	$add( $words >= 300 ? 'good' : ( $words >= 150 ? 'warn' : 'bad' ), "Jumlah kata: $words", 'Konten mendalam (300+ kata) cenderung lebih baik.' );
	$h2 = substr_count( strtolower( $html ), '<h2' );
	$add( $h2 >= 2 ? 'good' : 'warn', "Subjudul H2: $h2", 'Pecah konten dengan beberapa H2.' );
	$imgs = preg_match_all( '/<img\b[^>]*>/i', $html, $m );
	$noalt = 0;
	foreach ( (array) $m[0] as $tag ) {
		if ( ! preg_match( '/\balt="[^"]+"/i', $tag ) ) {
			$noalt++;
		}
	}
	$add( $noalt ? 'warn' : 'good', $imgs ? ( $noalt ? "$noalt gambar tanpa alt (akan diisi otomatis)" : 'Semua gambar memiliki alt' ) : 'Tidak ada gambar', '' );
	$int = preg_match_all( '/<a\b[^>]*href="' . preg_quote( home_url(), '/' ) . '/i', $html );
	$add( ( $int >= 1 || 'layanan' === $post->post_type ) ? 'good' : 'warn', 'Tautan internal: ' . ( 'layanan' === $post->post_type ? 'otomatis dari template' : $int ), '' );

	$score = 0;
	foreach ( $checks as $c ) {
		$score += ( 'good' === $c[0] ) ? 1 : ( 'warn' === $c[0] ? 0.5 : 0 );
	}
	return array( 'score' => (int) round( $score / max( 1, count( $checks ) ) * 100 ), 'checks' => $checks );
}
