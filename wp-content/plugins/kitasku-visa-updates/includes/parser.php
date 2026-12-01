<?php
/**
 * Parser halaman resmi https://www.imigrasi.go.id/wna/daftar-visa-indonesia/{KODE}
 *
 * Struktur halaman resmi:
 *   <section id="slug"><h2>Judul</h2><div class="content-block">…</div></section>
 * Murni fungsi (tanpa fungsi WordPress) agar mudah diuji: lihat scripts/test-parser.php
 */
if ( ! defined( 'ABSPATH' ) && ! defined( 'KVU_TESTING' ) ) {
	exit;
}

function kvu_field_map() {
	return array(
		'dengan visa ini, anda dapat'          => 'boleh',
		'dengan izin ini, anda dapat'          => 'boleh',
		'jenis visa'                           => 'jenis',
		'masa tinggal'                         => 'masa_tinggal',
		'biaya (pnbp)'                         => 'biaya',
		'penjamin (sponsor)'                   => 'penjamin',
		'pengajuan visa'                       => 'pengajuan',
		'persyaratan khusus'                   => 'syarat_khusus',
		'ketentuan lain'                       => 'ketentuan',
		'proses pengajuan dan pemberian visa'  => 'proses',
		'dasar hukum'                          => 'dasar_hukum',
	);
}

/**
 * Ubah node HTML menjadi teks berbaris (satu baris per paragraf/list item).
 */
function kvu_node_lines( DOMNode $node ) {
	$lines = array();
	$buf   = '';
	$walk  = function ( DOMNode $n ) use ( &$walk, &$lines, &$buf ) {
		foreach ( $n->childNodes as $c ) {
			if ( XML_TEXT_NODE === $c->nodeType ) {
				$buf .= $c->nodeValue;
			} elseif ( XML_ELEMENT_NODE === $c->nodeType ) {
				$tag   = strtolower( $c->nodeName );
				$block = in_array( $tag, array( 'p', 'li', 'div', 'br', 'h3', 'h4', 'tr' ), true );
				if ( $block && '' !== trim( $buf ) ) {
					$lines[] = $buf;
					$buf     = '';
				}
				if ( 'br' !== $tag ) {
					$walk( $c );
				}
				if ( $block && '' !== trim( $buf ) ) {
					$lines[] = $buf;
					$buf     = '';
				}
			}
		}
	};
	$walk( $node );
	if ( '' !== trim( $buf ) ) {
		$lines[] = $buf;
	}
	$out = array();
	foreach ( $lines as $l ) {
		$l = trim( preg_replace( '/\s+/u', ' ', str_replace( "\xC2\xA0", ' ', $l ) ) );
		if ( '' !== $l ) {
			$out[] = $l;
		}
	}
	return implode( "\n", $out );
}

/**
 * @return array kunci field => teks. Kosong bila struktur tidak dikenali.
 */
function kvu_parse_detail( $html ) {
	if ( ! class_exists( 'DOMDocument' ) || '' === trim( (string) $html ) ) {
		return array();
	}
	$prev = libxml_use_internal_errors( true );
	$dom  = new DOMDocument();
	$dom->loadHTML( '<?xml encoding="UTF-8">' . $html );
	libxml_clear_errors();
	libxml_use_internal_errors( $prev );
	$xp   = new DOMXPath( $dom );
	$map  = kvu_field_map();
	$out  = array();
	foreach ( $xp->query( '//section[h2][div[contains(concat(" ", normalize-space(@class), " "), " content-block ")]]' ) as $sec ) {
		$h2    = $xp->query( './h2', $sec )->item( 0 );
		$block = $xp->query( './div[contains(concat(" ", normalize-space(@class), " "), " content-block ")]', $sec )->item( 0 );
		if ( ! $h2 || ! $block ) {
			continue;
		}
		$title = strtolower( trim( preg_replace( '/\s+/u', ' ', $h2->textContent ) ) );
		if ( isset( $map[ $title ] ) ) {
			$out[ $map[ $title ] ] = kvu_node_lines( $block );
		}
	}
	return $out;
}
