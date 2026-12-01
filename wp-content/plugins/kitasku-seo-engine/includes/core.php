<?php
/**
 * Inti: opsi default (semua aktif), deteksi konflik, util teks.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function kseo_defaults() {
	return array(
		'enable_meta'     => 1,
		'enable_schema'   => 1,
		'enable_sitemap'  => 1,
		'enable_indexnow' => 1,
		'enable_autolink' => 1,
		'enable_alt'      => 1,
		'enable_404'      => 1,
		'enable_htaccess' => 1,
		'enable_ai_bots'  => 1,
		'force_override'  => 0,
		'title_year'      => 1,
		'title_sep'       => '|',
		'home_title'      => 'Jasa Visa, KITAS & KITAP Indonesia — Konsultasi Gratis',
		'home_desc'       => 'Jasa pengurusan visa, KITAS & KITAP Indonesia: digital nomad E33G, investor E28A, pasangan WNI E31A, Golden Visa, VOA. Biaya & syarat resmi imigrasi.go.id, konsultasi gratis.',
		'google_verify'   => '',
		'bing_verify'     => '',
		'yandex_verify'   => '',
		'baidu_verify'    => '',
		'pinterest_verify'=> '',
		'twitter'         => '',
		'default_og'      => '',
	);
}

function kseo_opt( $key ) {
	static $o = null;
	if ( null === $o ) {
		$o = wp_parse_args( (array) get_option( 'kseo_settings', array() ), kseo_defaults() );
	}
	return isset( $o[ $key ] ) ? $o[ $key ] : '';
}

/**
 * Plugin SEO lain yang aktif → hindari tag ganda.
 */
function kseo_conflict() {
	if ( kseo_opt( 'force_override' ) ) {
		return '';
	}
	if ( defined( 'WPSEO_VERSION' ) ) {
		return 'Yoast SEO';
	}
	if ( class_exists( 'RankMath' ) || defined( 'RANK_MATH_VERSION' ) ) {
		return 'Rank Math';
	}
	if ( defined( 'AIOSEO_VERSION' ) ) {
		return 'All in One SEO';
	}
	if ( defined( 'SEOPRESS_VERSION' ) ) {
		return 'SEOPress';
	}
	if ( defined( 'THE_SEO_FRAMEWORK_VERSION' ) ) {
		return 'The SEO Framework';
	}
	return '';
}

function kseo_on( $module ) {
	if ( ! kseo_opt( 'enable_' . $module ) ) {
		return false;
	}
	// Modul yang menghasilkan tag HTML/sitemap dimatikan bila ada plugin SEO lain.
	if ( in_array( $module, array( 'meta', 'schema', 'sitemap' ), true ) && kseo_conflict() ) {
		return false;
	}
	return true;
}

/**
 * Teks polos: buang tag HTML & decode entitas (&amp; → &) — untuk JSON-LD, llms.txt, meta.
 */
function kseo_text( $text ) {
	return trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( (string) $text ), ENT_QUOTES, 'UTF-8' ) ) );
}

function kseo_trunc( $text, $max, $ellipsis = '…' ) {
	$text = kseo_text( $text );
	if ( mb_strlen( $text ) <= $max ) {
		return $text;
	}
	$cut = mb_substr( $text, 0, $max - 1 );
	$sp  = mb_strrpos( $cut, ' ' );
	if ( false !== $sp && $sp > $max * 0.6 ) {
		$cut = mb_substr( $cut, 0, $sp );
	}
	return rtrim( $cut, " ,;:.-–—" ) . $ellipsis;
}

function kseo_post_noindex( $post_id ) {
	return (bool) get_post_meta( $post_id, '_kseo_noindex', true );
}

/**
 * Tahun berjalan: judul/deskripsi otomatis "segar" setiap tahun.
 */
function kseo_year() {
	return wp_date( 'Y' );
}

/**
 * Cek konflik di admin.
 */
add_action(
	'admin_notices',
	function () {
		$c = kseo_conflict();
		if ( $c && current_user_can( 'manage_options' ) ) {
			echo '<div class="notice notice-warning"><p><strong>Kitasku SEO Engine:</strong> terdeteksi <strong>' . esc_html( $c ) . '</strong>. Agar tidak ada tag ganda, modul meta/schema/sitemap Kitasku dinonaktifkan sementara. Modul IndexNow, auto internal link, alt gambar, 404 monitor, dan performa tetap berjalan. Untuk memakai Kitasku SEO penuh, nonaktifkan ' . esc_html( $c ) . ' atau aktifkan “Paksa override” di <a href="' . esc_url( admin_url( 'options-general.php?page=kitasku-seo' ) ) . '">pengaturan</a>.</p></div>';
		}
	}
);

add_filter(
	'cron_schedules',
	function ( $s ) {
		if ( ! isset( $s['weekly'] ) ) {
			$s['weekly'] = array( 'interval' => WEEK_IN_SECONDS, 'display' => 'Mingguan' );
		}
		return $s;
	}
);
