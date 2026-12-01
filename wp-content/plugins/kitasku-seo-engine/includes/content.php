<?php
/**
 * Optimasi konten otomatis: internal link otomatis, alt gambar otomatis, rel link keluar.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Peta kata kunci → URL layanan (cache 12 jam). Diambil dari layanan yang ada.
 * Frasa: kode visa, fokus keyword, dan judul pendek.
 */
function kseo_link_map() {
	$map = get_transient( 'kseo_link_map' );
	if ( false !== $map ) {
		return $map;
	}
	$map   = array();
	$posts = get_posts(
		array(
			'post_type'      => 'layanan',
			'post_status'    => 'publish',
			'posts_per_page' => 400,
			'no_found_rows'  => true,
			'fields'         => 'ids',
		)
	);
	foreach ( $posts as $id ) {
		$url  = get_permalink( $id );
		$code = get_post_meta( $id, '_kitasku_code', true );
		$kw   = get_post_meta( $id, '_kseo_focus', true );
		$pops = (bool) get_post_meta( $id, '_kitasku_popular', true );
		$phr  = array();
		if ( $kw && mb_strlen( $kw ) >= 8 ) {
			$phr[] = $kw;
		}
		// Kode visa (E33G, E28A…) hanya untuk layanan populer agar tidak terlalu agresif.
		if ( $code && $pops && preg_match( '/^[A-F]\d{1,2}[A-Z]?$/', $code ) ) {
			$phr[] = $code;
		}
		foreach ( $phr as $p ) {
			$k = mb_strtolower( $p );
			if ( ! isset( $map[ $k ] ) ) {
				$map[ $k ] = array( 'url' => $url, 'id' => $id, 'text' => $p );
			}
		}
	}
	// Frasa umum → halaman populer.
	$extra = array(
		'visa digital nomad'  => 'E33G',
		'kitas investor'      => 'E28A',
		'second home visa'    => 'E33',
		'golden visa'         => 'E33',
		'visa on arrival'     => 'B1',
		'kitas pasangan'      => 'E31A',
		'kitas kerja'         => 'E23',
	);
	foreach ( $extra as $phrase => $code ) {
		$found = get_posts( array( 'post_type' => 'layanan', 'meta_key' => '_kitasku_code', 'meta_value' => $code, 'fields' => 'ids', 'posts_per_page' => 1, 'no_found_rows' => true ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		if ( $found ) {
			$map[ $phrase ] = array( 'url' => get_permalink( $found[0] ), 'id' => $found[0], 'text' => $phrase );
		}
	}
	// Frasa terpanjang lebih dulu agar tidak tumpang tindih.
	uksort(
		$map,
		function ( $a, $b ) {
			return mb_strlen( $b ) - mb_strlen( $a );
		}
	);
	set_transient( 'kseo_link_map', $map, 12 * HOUR_IN_SECONDS );
	return $map;
}

add_action(
	'save_post_layanan',
	function () {
		delete_transient( 'kseo_link_map' );
	}
);

add_filter( 'the_content', 'kseo_autolink', 25 );

function kseo_autolink( $content ) {
	if ( ! kseo_opt( 'enable_autolink' ) || is_admin() || ! is_singular( array( 'post', 'page' ) ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	if ( is_front_page() || false === stripos( $content, '<p' ) || ! class_exists( 'DOMDocument' ) ) {
		return $content;
	}
	if ( get_post_meta( get_the_ID(), '_kseo_nolink', true ) ) {
		return $content;
	}
	$map = kseo_link_map();
	if ( ! $map ) {
		return $content;
	}
	$max      = 4;
	$used     = array();
	$count    = 0;
	$self_url = get_permalink();

	$prev = libxml_use_internal_errors( true );
	$dom  = new DOMDocument( '1.0', 'UTF-8' );
	$dom->loadHTML( '<?xml encoding="UTF-8"><div id="kseo-root">' . $content . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD );
	libxml_clear_errors();
	libxml_use_internal_errors( $prev );
	$xp    = new DOMXPath( $dom );
	// Hanya teks di dalam <p> / <li>, bukan di dalam <a>, heading, tombol, kode.
	$nodes = $xp->query( '//div[@id="kseo-root"]//*[self::p or self::li]//text()[not(ancestor::a) and not(ancestor::h1) and not(ancestor::h2) and not(ancestor::h3) and not(ancestor::button) and not(ancestor::code) and not(ancestor::pre)]' );
	$todo  = array();
	foreach ( $nodes as $n ) {
		$todo[] = $n;
	}
	foreach ( $todo as $textNode ) {
		if ( $count >= $max ) {
			break;
		}
		$text = $textNode->nodeValue;
		foreach ( $map as $phrase => $info ) {
			if ( isset( $used[ $info['url'] ] ) || $info['url'] === $self_url ) {
				continue;
			}
			if ( ! preg_match( '/(?<![\p{L}\p{N}])(' . preg_quote( $phrase, '/' ) . ')(?![\p{L}\p{N}])/iu', $text, $m, PREG_OFFSET_CAPTURE ) ) {
				continue;
			}
			$before = substr( $text, 0, $m[1][1] );
			$match  = $m[1][0];
			$after  = substr( $text, $m[1][1] + strlen( $match ) );
			$frag   = $dom->createDocumentFragment();
			if ( '' !== $before ) {
				$frag->appendChild( $dom->createTextNode( $before ) );
			}
			$a = $dom->createElement( 'a' );
			$a->setAttribute( 'href', $info['url'] );
			$a->setAttribute( 'title', 'Panduan: ' . $info['text'] );
			$a->appendChild( $dom->createTextNode( $match ) );
			$frag->appendChild( $a );
			if ( '' !== $after ) {
				$frag->appendChild( $dom->createTextNode( $after ) );
			}
			$textNode->parentNode->replaceChild( $frag, $textNode );
			$used[ $info['url'] ] = true;
			$count++;
			break; // satu tautan per node teks agar node lama tidak dipakai ulang
		}
	}
	if ( ! $count ) {
		return $content;
	}
	$root = $dom->getElementById( 'kseo-root' );
	if ( ! $root ) {
		$list = $dom->getElementsByTagName( 'div' );
		$root = $list->length ? $list->item( 0 ) : null;
	}
	if ( ! $root ) {
		return $content;
	}
	$html = '';
	foreach ( $root->childNodes as $child ) {
		$html .= $dom->saveHTML( $child );
	}
	return $html ?: $content;
}

/**
 * Alt gambar otomatis bila kosong.
 */
add_filter(
	'wp_get_attachment_image_attributes',
	function ( $attr, $attachment ) {
		if ( ! kseo_opt( 'enable_alt' ) ) {
			return $attr;
		}
		if ( empty( $attr['alt'] ) ) {
			$alt = get_post_meta( $attachment->ID, '_wp_attachment_image_alt', true );
			if ( ! $alt ) {
				$parent = $attachment->post_parent ? get_the_title( $attachment->post_parent ) : '';
				$alt    = $parent ?: ucwords( str_replace( array( '-', '_' ), ' ', pathinfo( $attachment->post_name, PATHINFO_FILENAME ) ) );
			}
			$attr['alt'] = wp_strip_all_tags( $alt );
		}
		$attr['decoding'] = 'async';
		return $attr;
	},
	10,
	2
);

add_action(
	'add_attachment',
	function ( $id ) {
		if ( ! kseo_opt( 'enable_alt' ) || ! wp_attachment_is_image( $id ) ) {
			return;
		}
		if ( ! get_post_meta( $id, '_wp_attachment_image_alt', true ) ) {
			$title = get_the_title( $id );
			update_post_meta( $id, '_wp_attachment_image_alt', ucwords( str_replace( array( '-', '_' ), ' ', $title ) ) );
		}
	}
);

/**
 * Tautan keluar: noopener (keamanan); target _blank dibiarkan sesuai penulis.
 */
add_filter(
	'the_content',
	function ( $c ) {
		if ( is_admin() || false === strpos( $c, 'target="_blank"' ) ) {
			return $c;
		}
		return preg_replace_callback(
			'/<a\s[^>]*target="_blank"[^>]*>/i',
			function ( $m ) {
				if ( false !== stripos( $m[0], 'rel=' ) ) {
					return $m[0];
				}
				return rtrim( $m[0], '>' ) . ' rel="noopener">';
			},
			$c
		);
	},
	30
);
