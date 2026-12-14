<?php
/**
 * Shortcode data hidup — angka diambil dari data resmi (snapshot + hasil sinkron otomatis),
 * sehingga artikel tidak perlu diedit saat Imigrasi mengubah biaya/syarat.
 *
 *  [kitasku_fee code="E33G"]        → biaya resmi pertama
 *  [kitasku_stay code="E33G"]       → masa tinggal ringkas
 *  [kitasku_link code="E33G" text=""] → tautan ke halaman layanan
 *  [kitasku_fact code="E33G" field="syarat_khusus"] → blok teks resmi (daftar)
 *  [kitasku_fee_table cat="rumah-kedua" match=""]    → tabel biaya/masa tinggal/penjamin
 *  [kitasku_compare codes="E33G,E28A,E31A"]          → perbandingan berdampingan
 *  [kitasku_list match="Golden Visa"]                → daftar kode berdasarkan nama
 *  [kitasku_cite]                                    → kotak "cara mengutip data ini"
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function kitasku_core_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) $text ) ) ) );
}

function kitasku_core_lines_html( $text ) {
	$lines = kitasku_core_lines( $text );
	if ( ! $lines ) {
		return '';
	}
	if ( 1 === count( $lines ) ) {
		return '<p>' . esc_html( $lines[0] ) . '</p>';
	}
	return '<ul>' . implode( '', array_map( function ( $l ) {
		return '<li>' . esc_html( $l ) . '</li>';
	}, $lines ) ) . '</ul>';
}

function kitasku_fact_duration( $text ) {
	$t = trim( preg_replace( '/\s+/u', ' ', (string) $text ) );
	if ( preg_match( '/(\d+)\s*(tahun|bulan|hari)\s*(?:atau|dan|hingga|sampai)\s*(\d+)\s*(tahun|bulan|hari)/iu', $t, $m ) ) {
		return $m[1] . ( $m[2] === $m[4] ? '' : ' ' . $m[2] ) . ' atau ' . $m[3] . ' ' . $m[4];
	}
	if ( preg_match( '/(\d+)\s*(tahun|bulan|hari)/iu', $t, $m ) ) {
		return $m[1] . ' ' . $m[2];
	}
	return '';
}

function kitasku_fact_fee( $text ) {
	$t = trim( preg_replace( '/\s+/u', ' ', (string) $text ) );
	if ( preg_match( '/Rp\.?\s*([\d.]+)/iu', $t, $m ) ) {
		return 'Rp' . rtrim( $m[1], '.' );
	}
	return '';
}

/**
 * Peta kode → ID post layanan (satu query, di-cache per request).
 */
function kitasku_code_id_map() {
	static $map = null;
	if ( null === $map ) {
		global $wpdb;
		$map  = array();
		$rows = $wpdb->get_results( "SELECT p.ID, m.meta_value AS code FROM {$wpdb->posts} p JOIN {$wpdb->postmeta} m ON m.post_id=p.ID AND m.meta_key='_kitasku_code' WHERE p.post_type='layanan' AND p.post_status='publish'" ); // phpcs:ignore WordPress.DB
		foreach ( (array) $rows as $r ) {
			$map[ $r->code ] = (int) $r->ID;
		}
	}
	return $map;
}

function kitasku_facts_for( $code ) {
	$map = kitasku_code_id_map();
	return kitasku_official_facts( $code, isset( $map[ $code ] ) ? $map[ $code ] : 0 );
}

function kitasku_link_for( $code, $text = '' ) {
	$map = kitasku_code_id_map();
	if ( empty( $map[ $code ] ) ) {
		return esc_html( $text ?: $code );
	}
	$id = $map[ $code ];
	return '<a href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( $text ?: get_the_title( $id ) ) . '</a>';
}

add_shortcode(
	'kitasku_fee',
	function ( $a ) {
		$a = shortcode_atts( array( 'code' => '' ), $a );
		if ( ! kitasku_show_fees() ) {
			return 'hubungi kami untuk rincian';
		}
		$f = kitasku_facts_for( $a['code'] );
		if ( empty( $f['biaya'] ) ) {
			return 'lihat halaman resmi';
		}
		$fee = kitasku_fact_fee( $f['biaya'] );
		return esc_html( $fee ?: kitasku_core_lines( $f['biaya'] )[0] );
	}
);

add_shortcode(
	'kitasku_stay',
	function ( $a ) {
		$a = shortcode_atts( array( 'code' => '' ), $a );
		$f = kitasku_facts_for( $a['code'] );
		if ( empty( $f['masa_tinggal'] ) ) {
			return 'lihat halaman resmi';
		}
		$d = kitasku_fact_duration( $f['masa_tinggal'] );
		return esc_html( $d ?: kitasku_core_lines( $f['masa_tinggal'] )[0] );
	}
);

add_shortcode(
	'kitasku_link',
	function ( $a ) {
		$a = shortcode_atts( array( 'code' => '', 'text' => '' ), $a );
		return kitasku_link_for( $a['code'], $a['text'] );
	}
);

add_shortcode(
	'kitasku_fact',
	function ( $a ) {
		$a = shortcode_atts( array( 'code' => '', 'field' => 'biaya' ), $a );
		$f = kitasku_facts_for( $a['code'] );
		$k = sanitize_key( $a['field'] );
		if ( empty( $f[ $k ] ) ) {
			return '';
		}
		return '<div class="k-official">' . kitasku_core_lines_html( $f[ $k ] ) . '</div>';
	}
);

function kitasku_penjamin_short( $text ) {
	$t = strtolower( (string) $text );
	if ( false !== strpos( $t, 'tidak membutuhkan' ) ) {
		return 'Tidak';
	}
	if ( false !== strpos( $t, 'membutuhkan' ) ) {
		return 'Ya';
	}
	return '—';
}

add_shortcode(
	'kitasku_fee_table',
	function ( $a ) {
		$a      = shortcode_atts( array( 'cat' => '', 'match' => '', 'codes' => '' ), $a );
		$cats   = kitasku_categories();
		$only   = $a['codes'] ? array_map( 'trim', explode( ',', $a['codes'] ) ) : array();
		$rows   = array();
		foreach ( kitasku_services() as $code => $svc ) {
			if ( 'visa' !== $svc['type'] ) {
				continue;
			}
			if ( $only && ! in_array( $code, $only, true ) ) {
				continue;
			}
			if ( $a['cat'] && $svc['cat'] !== $a['cat'] ) {
				continue;
			}
			if ( $a['match'] && false === stripos( $svc['name'], $a['match'] ) ) {
				continue;
			}
			$f = kitasku_facts_for( $code );
			if ( empty( $f['biaya'] ) && empty( $f['masa_tinggal'] ) ) {
				continue; // kode induk tanpa rincian
			}
			if ( ! kitasku_show_fees() && empty( $f['masa_tinggal'] ) ) {
				continue;
			}
			$rows[ $svc['cat'] ][] = array( $code, $svc, $f );
		}
		if ( ! $rows ) {
			return '';
		}
		$out = '';
		foreach ( array_keys( $cats ) as $cslug ) {
			if ( empty( $rows[ $cslug ] ) ) {
				continue;
			}
			$fees = kitasku_show_fees();
			$out .= '<h3>' . esc_html( $cats[ $cslug ]['label'] ) . '</h3><div class="k-tablewrap"><table class="k-table"><thead><tr><th>Kode</th><th>Visa</th><th>Masa tinggal</th>' . ( $fees ? '<th>Biaya resmi (PNBP)</th>' : '' ) . '<th>Penjamin</th></tr></thead><tbody>';
			foreach ( $rows[ $cslug ] as $r ) {
				list( $code, $svc, $f ) = $r;
				$stay = ! empty( $f['masa_tinggal'] ) ? ( kitasku_fact_duration( $f['masa_tinggal'] ) ?: kitasku_core_lines( $f['masa_tinggal'] )[0] ) : '—';
				$fee  = ! empty( $f['biaya'] ) ? kitasku_core_lines( $f['biaya'] )[0] : '—';
				$out .= '<tr><td><strong>' . esc_html( $code ) . '</strong></td><td>' . kitasku_link_for( $code, $svc['name'] ) . '</td><td>' . esc_html( $stay ) . '</td>' . ( $fees ? '<td>' . esc_html( $fee ) . '</td>' : '' ) . '<td>' . esc_html( kitasku_penjamin_short( isset( $f['penjamin'] ) ? $f['penjamin'] : '' ) ) . '</td></tr>';
			}
			$out .= '</tbody></table></div>';
		}
		$snap = kitasku_snapshot();
		return $out . '<p class="k-fine">Sumber: imigrasi.go.id/wna/daftar-visa-indonesia — disinkronkan otomatis. Data awal: ' . esc_html( kitasku_date_id( strtotime( $snap['generated_at'] ?: 'now' ) ) ) . '.</p>';
	}
);

add_shortcode(
	'kitasku_compare',
	function ( $a ) {
		$a     = shortcode_atts( array( 'codes' => '' ), $a );
		$codes = array_filter( array_map( 'trim', explode( ',', $a['codes'] ) ) );
		if ( ! $codes ) {
			return '';
		}
		$rows = array( 'Masa tinggal' => 'masa_tinggal' );
		if ( kitasku_show_fees() ) {
			$rows['Biaya resmi'] = 'biaya';
		}
		$rows['Penjamin']           = 'penjamin';
		$rows['Persyaratan khusus'] = 'syarat_khusus';
		$out = '<div class="k-tablewrap"><table class="k-table k-table--compare"><thead><tr><th></th>';
		foreach ( $codes as $c ) {
			$s    = kitasku_service( $c );
			$out .= '<th>' . kitasku_link_for( $c, $c . ( $s ? ' — ' . preg_replace( '/\s*\([^)]*\)/', '', $s['name'] ) : '' ) ) . '</th>';
		}
		$out .= '</tr></thead><tbody>';
		foreach ( $rows as $label => $field ) {
			$out .= '<tr><th scope="row">' . esc_html( $label ) . '</th>';
			foreach ( $codes as $c ) {
				$f   = kitasku_facts_for( $c );
				$txt = '—';
				if ( ! empty( $f[ $field ] ) ) {
					$lines = kitasku_core_lines( $f[ $field ] );
					$txt   = 'penjamin' === $field ? $lines[0] : implode( ' • ', array_slice( $lines, 0, 3 ) );
				}
				$out .= '<td>' . esc_html( $txt ) . '</td>';
			}
			$out .= '</tr>';
		}
		return $out . '</tbody></table></div><p class="k-fine">Data resmi dari imigrasi.go.id, diperbarui otomatis.</p>';
	}
);

add_shortcode(
	'kitasku_list',
	function ( $a ) {
		$a   = shortcode_atts( array( 'match' => '' ), $a );
		$out = '<ul>';
		foreach ( kitasku_services() as $code => $svc ) {
			if ( 'visa' === $svc['type'] && $a['match'] && false !== stripos( $svc['name'], $a['match'] ) ) {
				$out .= '<li><strong>' . esc_html( $code ) . '</strong> — ' . kitasku_link_for( $code, $svc['name'] ) . '</li>';
			}
		}
		return $out . '</ul>';
	}
);

add_shortcode(
	'kitasku_cite',
	function () {
		$url = home_url( '/' );
		return '<aside class="k-callout"><div><strong>Ingin mengutip data ini?</strong> Silakan, gratis. Mohon cantumkan sumber dengan tautan: <code>' . esc_html( '<a href="' . esc_url( get_permalink() ) . '">Kitasku.com — ' . get_the_title() . '</a>' ) . '</code>. Data asli bersumber dari <a href="https://www.imigrasi.go.id/wna/daftar-visa-indonesia" rel="noopener nofollow" target="_blank">imigrasi.go.id</a>; <a href="' . esc_url( $url ) . '">Kitasku</a> menyinkronkannya otomatis dan menampilkan tanggal pemeriksaan.</div></aside>';
	}
);

/**
 * [kitasku_fees]…[/kitasku_fees] — isi hanya tampil bila biaya diizinkan tampil.
 */
add_shortcode(
	'kitasku_fees',
	function ( $a, $content = '' ) {
		return kitasku_show_fees() ? do_shortcode( $content ) : '';
	}
);
