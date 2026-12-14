<?php
/**
 * Helper umum Kitasku.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Ambil opsi bisnis (WhatsApp, email, alamat, dsb).
 */
function kitasku_opt( $key, $default = '' ) {
	static $opts = null;
	if ( null === $opts ) {
		$opts = (array) get_option( 'kitasku_biz', array() );
	}
	return isset( $opts[ $key ] ) && '' !== $opts[ $key ] ? $opts[ $key ] : $default;
}

/**
 * Tampilkan biaya resmi (PNBP) di situs? Default: TIDAK (disembunyikan).
 * Ubah di Settings → Kitasku → "Tampilkan biaya resmi".
 */
function kitasku_show_fees() {
	return (bool) apply_filters( 'kitasku_show_fees', '' !== (string) kitasku_opt( 'show_fees', '' ) );
}

/**
 * Nomor WhatsApp internasional tanpa simbol (mis. 6281234567890).
 */
function kitasku_wa_number() {
	$n = preg_replace( '/\D+/', '', (string) kitasku_opt( 'whatsapp', '' ) );
	if ( '' === $n ) {
		return '';
	}
	if ( 0 === strpos( $n, '0' ) ) {
		$n = '62' . substr( $n, 1 );
	}
	return $n;
}

function kitasku_wa_link( $text = '' ) {
	$n = kitasku_wa_number();
	if ( '' === $n ) {
		return '';
	}
	return 'https://wa.me/' . $n . ( $text ? '?text=' . rawurlencode( $text ) : '' );
}

/**
 * Data layanan terkurasi (konten editorial).
 */
function kitasku_curated() {
	static $data = null;
	if ( null === $data ) {
		$data = require KITASKU_CORE_DIR . 'data/curated.php';
		if ( ! kitasku_show_fees() ) {
			foreach ( $data['faq_global'] as $i => $f ) {
				$data['faq_global'][ $i ][0] = str_replace( 'Syarat dan biaya resmi', 'Syarat resmi', $f[0] );
				$data['faq_global'][ $i ][1] = str_replace(
					array( 'Syarat dan biaya resmi terbaru', 'Biaya, masa tinggal, dan persyaratan pada setiap halaman', 'dan seluruh biaya PNBP dibayarkan langsung ke negara sesuai tarif resmi', 'Syarat dan biaya resmi' ),
					array( 'Syarat resmi terbaru', 'Masa tinggal dan persyaratan pada setiap halaman', 'dan seluruh biaya negara dibayarkan langsung ke negara sesuai tarif resmi', 'Syarat resmi' ),
					$f[1]
				);
			}
		}
	}
	return $data;
}

/**
 * Snapshot data resmi Imigrasi (di-seed + diperbarui otomatis oleh plugin kitasku-visa-updates).
 */
function kitasku_snapshot() {
	static $snap = null;
	if ( null === $snap ) {
		$file = KITASKU_CORE_DIR . 'data/official-snapshot.json';
		$snap = array( 'visas' => array(), 'categories' => array(), 'generated_at' => '' );
		if ( is_readable( $file ) ) {
			$json = json_decode( (string) file_get_contents( $file ), true );
			if ( is_array( $json ) ) {
				$snap = array_merge( $snap, $json );
			}
		}
	}
	return $snap;
}

/**
 * Definisi kategori situs (slug => data).
 * `official` = judul kategori resmi di imigrasi.go.id
 */
function kitasku_categories() {
	return array(
		'bebas-visa'       => array(
			'label'    => 'Bebas Visa Kunjungan',
			'official' => 'Bebas Visa Kunjungan',
			'icon'     => 'plane',
			'desc'     => 'Fasilitas masuk tanpa visa untuk kegiatan tertentu.',
		),
		'voa'              => array(
			'label'    => 'Visa Kunjungan Saat Kedatangan (VOA)',
			'official' => 'Visa Kunjungan Saat Kedatangan',
			'icon'     => 'ticket',
			'desc'     => 'Visa on Arrival (VOA) untuk wisata dan penugasan, diurus saat tiba di Indonesia.',
		),
		'kunjungan'        => array(
			'label'    => 'Visa Kunjungan Satu Kali (C)',
			'official' => 'Visa Kunjungan Satu Kali Perjalanan',
			'icon'     => 'map',
			'desc'     => 'Visa kunjungan single entry: wisata, bisnis, media, film, olahraga, pra-investasi, dan lainnya.',
		),
		'kunjungan-multi'  => array(
			'label'    => 'Visa Kunjungan Berkali-kali (D)',
			'official' => 'Visa Kunjungan Beberapa Kali Perjalanan',
			'icon'     => 'repeat',
			'desc'     => 'Visa kunjungan multiple entry untuk Anda yang sering bolak-balik ke Indonesia.',
		),
		'kerja'            => array(
			'label'    => 'Visa & KITAS Kerja',
			'official' => 'Visa Kerja',
			'icon'     => 'briefcase',
			'desc'     => 'Izin tinggal untuk bekerja: profesional, direksi/komisaris, peneliti, rohaniwan, hingga tenaga ahli digital.',
		),
		'investor'         => array(
			'label'    => 'Visa & KITAS Investor',
			'official' => 'Visa Investor',
			'icon'     => 'chart',
			'desc'     => 'Untuk pemegang saham PT PMA dan Golden Visa investor.',
		),
		'pendidikan'       => array(
			'label'    => 'Visa & KITAS Pendidikan',
			'official' => 'Visa Pendidikan',
			'icon'     => 'cap',
			'desc'     => 'Belajar di sekolah, universitas, atau program pertukaran pelajar di Indonesia.',
		),
		'keluarga'         => array(
			'label'    => 'Visa & KITAS Keluarga',
			'official' => 'Visa Keluarga',
			'icon'     => 'heart',
			'desc'     => 'Menikah dengan WNI, ikut pasangan/orang tua pemegang KITAS, dan keluarga WNI.',
		),
		'repatriasi'       => array(
			'label'    => 'Repatriasi & Keturunan WNI',
			'official' => 'Visa Repatriasi dan Keturunan Ex-WNI',
			'icon'     => 'home',
			'desc'     => 'Mantan WNI & keturunannya, termasuk Global Citizen of Indonesia (GCI).',
		),
		'rumah-kedua'      => array(
			'label'    => 'Second Home, Golden Visa & Nomad',
			'official' => 'Visa Rumah Kedua',
			'icon'     => 'star',
			'desc'     => 'Second Home Visa, Golden Visa, visa lansia, pekerja jarak jauh (digital nomad), dan perawatan kesehatan.',
		),
		'bekerja-berlibur' => array(
			'label'    => 'Working Holiday',
			'official' => 'Visa Kemudahan Bekerja Saat Berlibur',
			'icon'     => 'sun',
			'desc'     => 'Visa kemudahan bekerja saat berlibur berdasarkan perjanjian antarnegara.',
		),
		'layanan-izin'     => array(
			'label'    => 'Layanan Izin Tinggal & Dokumen',
			'official' => '',
			'icon'     => 'doc',
			'desc'     => 'Perpanjangan, alih status, KITAP, EPO, izin masuk kembali, pelaporan, dan dokumen pendukung.',
		),
		'layanan-bisnis'   => array(
			'label'    => 'Legalitas Bisnis & Tenaga Kerja Asing',
			'official' => '',
			'icon'     => 'building',
			'desc'     => 'PT PMA, NIB/OSS, RPTKA, sponsor perusahaan, dan kepatuhan bagi perusahaan pengguna WNA.',
		),
	);
}

function kitasku_category_slug_from_official( $title ) {
	foreach ( kitasku_categories() as $slug => $c ) {
		if ( $c['official'] && 0 === strcasecmp( $c['official'], trim( $title ) ) ) {
			return $slug;
		}
	}
	return 'layanan-izin';
}

/**
 * Daftar lengkap layanan: gabungan snapshot resmi + data terkurasi + layanan non-visa.
 * Struktur: code => array(...)
 */
function kitasku_services() {
	static $all = null;
	if ( null !== $all ) {
		return $all;
	}
	$all     = array();
	$snap    = kitasku_snapshot();
	$curated = kitasku_curated();

	foreach ( (array) $snap['visas'] as $code => $v ) {
		$cur         = isset( $curated['visa'][ $code ] ) ? $curated['visa'][ $code ] : array();
		$all[ $code ] = array_merge(
			array(
				'code'     => $code,
				'type'     => 'visa',
				'name'     => $v['name'],
				'cat'      => kitasku_category_slug_from_official( isset( $v['category'] ) ? $v['category'] : '' ),
				'official' => isset( $v['url'] ) ? $v['url'] : 'https://www.imigrasi.go.id/wna/daftar-visa-indonesia/' . $code,
			),
			$cur
		);
	}
	// Layanan non-visa (selalu ada).
	foreach ( $curated['layanan'] as $code => $row ) {
		$all[ $code ] = array_merge( array( 'code' => $code, 'type' => 'layanan' ), $row );
	}
	return $all;
}

function kitasku_service( $code ) {
	$all = kitasku_services();
	return isset( $all[ $code ] ) ? $all[ $code ] : null;
}

/**
 * Fakta resmi untuk satu kode (post meta hasil auto-update > snapshot).
 */
function kitasku_official_facts( $code, $post_id = 0 ) {
	$snap  = kitasku_snapshot();
	$facts = isset( $snap['visas'][ $code ] ) ? $snap['visas'][ $code ] : array();
	$at    = isset( $snap['generated_at'] ) ? $snap['generated_at'] : '';
	if ( $post_id ) {
		$live = get_post_meta( $post_id, '_kitasku_official', true );
		if ( is_array( $live ) && ! empty( $live ) ) {
			$facts = array_merge( $facts, $live );
			$t     = get_post_meta( $post_id, '_kitasku_official_at', true );
			if ( $t ) {
				$at = gmdate( 'c', (int) $t );
			}
		}
	}
	// Biaya disembunyikan: hapus dari seluruh tampilan (halaman, tabel, FAQ, meta SEO, schema).
	if ( ! kitasku_show_fees() ) {
		unset( $facts['biaya'] );
	}
	$facts['_checked_at'] = $at;
	return $facts;
}

/**
 * Ikon SVG inline sederhana (tanpa dependensi).
 */
function kitasku_icon( $name, $size = 24 ) {
	$paths = array(
		'plane'    => 'M2 16l20-8-8 20-3-9-9-3zM11 19l11-11',
		'ticket'   => 'M3 8a2 2 0 002-2h14a2 2 0 002 2v2a2 2 0 000 4v2a2 2 0 00-2 2H5a2 2 0 00-2-2v-2a2 2 0 000-4V8zM14 6v12',
		'map'      => 'M9 4L3 6v14l6-2 6 2 6-2V4l-6 2-6-2zM9 4v14M15 6v14',
		'repeat'   => 'M17 2l4 4-4 4M3 11V9a3 3 0 013-3h15M7 22l-4-4 4-4M21 13v2a3 3 0 01-3 3H3',
		'briefcase'=> 'M3 8h18v12H3zM8 8V5a1 1 0 011-1h6a1 1 0 011 1v3M3 13h18',
		'chart'    => 'M4 20V10M10 20V4M16 20v-8M22 20H2',
		'cap'      => 'M2 9l10-5 10 5-10 5-10-5zM6 11.5V16c0 1.5 3 3 6 3s6-1.500 6-3v-4.500',
		'heart'    => 'M12 21s-8-5.500-8-11a4.500 4.500 0 018-2.800A4.500 4.500 0 0120 10c0 5.500-8 11-8 11z',
		'home'     => 'M3 11l9-8 9 8v9a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9z',
		'star'     => 'M12 2l3 6.500 7 .8-5.200 4.800 1.500 7L12 17.500 5.700 21l1.500-7L2 9.300l7-.8L12 2z',
		'sun'      => 'M12 17a5 5 0 100-10 5 5 0 000 10zM12 1v2M12 21v2M4.200 4.200l1.400 1.400M18.400 18.400l1.400 1.400M1 12h2M21 12h2M4.200 19.800l1.400-1.400M18.400 5.600l1.400-1.400',
		'doc'      => 'M6 2h9l5 5v15H6zM14 2v6h6M9 13h8M9 17h8',
		'building' => 'M4 22V4a1 1 0 011-1h9a1 1 0 011 1v18M15 9h4a1 1 0 011 1v12M8 7h3M8 11h3M8 15h3M2 22h20',
		'check'    => 'M20 6L9 17l-5-5',
		'arrow'    => 'M5 12h14M13 5l7 7-7 7',
		'shield'   => 'M12 2l8 3v6c0 5-3.500 9-8 11-4.500-2-8-6-8-11V5l8-3zM9 12l2 2 4-4',
		'clock'    => 'M12 22a10 10 0 100-20 10 10 0 000 20zM12 6v6l4 2',
		'chat'     => 'M21 12a8 8 0 01-11.800 7L3 21l2-5.200A8 8 0 1121 12z',
		'search'   => 'M11 19a8 8 0 100-16 8 8 0 000 16zM21 21l-4.300-4.300',
		'phone'    => 'M5 3h4l2 5-2.500 1.500a11 11 0 006 6L16 13l5 2v4a2 2 0 01-2 2A16 16 0 013 5a2 2 0 012-2z',
		'mail'     => 'M3 5h18v14H3zM3 7l9 6 9-6',
		'pin'      => 'M12 22s7-6.500 7-12a7 7 0 10-14 0c0 5.500 7 12 7 12zM12 12.500a2.500 2.500 0 100-5 2.500 2.500 0 000 5z',
		'user'     => 'M12 12a4 4 0 100-8 4 4 0 000 8zM4 21a8 8 0 0116 0',
		'globe'    => 'M12 22a10 10 0 100-20 10 10 0 000 20zM2 12h20M12 2a15 15 0 010 20M12 2a15 15 0 000 20',
		'menu'     => 'M3 6h18M3 12h18M3 18h18',
		'x'        => 'M6 6l12 12M18 6L6 18',
		'plus'     => 'M12 5v14M5 12h14',
		'info'     => 'M12 22a10 10 0 100-20 10 10 0 000 20zM12 16v-5M12 8h.01',
		'refresh'  => 'M21 12a9 9 0 01-15 6.700L3 16M3 12a9 9 0 0115-6.700L21 8M21 3v5h-5M3 21v-5h5',
		'link'     => 'M10 14a5 5 0 007 0l3-3a5 5 0 00-7-7l-1 1M14 10a5 5 0 00-7 0l-3 3a5 5 0 007 7l1-1',
	);
	$d = isset( $paths[ $name ] ) ? $paths[ $name ] : $paths['doc'];
	return sprintf(
		'<svg class="ic ic-%1$s" width="%2$d" height="%2$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="%3$s"/></svg>',
		esc_attr( $name ),
		(int) $size,
		esc_attr( $d )
	);
}

/**
 * Tanggal berbahasa Indonesia, independen dari locale WordPress.
 */
function kitasku_date_id( $ts, $short = false ) {
	$long  = array( 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember' );
	$abbr  = array( 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des' );
	$ts    = (int) $ts;
	$month = (int) wp_date( 'n', $ts ) - 1;
	return (int) wp_date( 'j', $ts ) . ' ' . ( $short ? $abbr[ $month ] : $long[ $month ] ) . ' ' . wp_date( 'Y', $ts );
}

/**
 * Saat biaya disembunyikan, bersihkan penyebutan "biaya PNBP" pada excerpt layanan yang sudah tersimpan.
 */
add_filter(
	'get_the_excerpt',
	function ( $ex ) {
		if ( kitasku_show_fees() || false === stripos( $ex, 'biaya PNBP' ) ) {
			return $ex;
		}
		return str_ireplace( array( 'biaya PNBP, ', 'biaya PNBP' ), '', $ex );
	},
	20
);
