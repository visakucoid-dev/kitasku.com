<?php
/**
 * Ringkasan kabar imigrasi mingguan.
 *
 * Mengumpulkan JUDUL + sumber + tanggal + TAUTAN dari RSS publik (Google News). Tidak menyalin isi artikel
 * (hak cipta aman) dan tidak mengarang konten. Posting dibuat hanya bila ada >= 3 berita relevan baru.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'kvu_weekly_digest', 'kvu_build_digest' );

function kvu_feeds() {
	$q_id = 'imigrasi (visa OR KITAS OR KITAP OR "izin tinggal" OR "golden visa" OR WNA) when:14d';
	$q_en = 'Indonesia (visa OR KITAS OR "golden visa" OR "digital nomad" OR immigration) foreigners when:14d';
	return apply_filters(
		'kvu_feeds',
		array(
			array( 'label' => 'Berita berbahasa Indonesia', 'url' => 'https://news.google.com/rss/search?q=' . rawurlencode( $q_id ) . '&hl=id&gl=ID&ceid=ID:id' ),
			array( 'label' => 'English-language news', 'url' => 'https://news.google.com/rss/search?q=' . rawurlencode( $q_en ) . '&hl=en-ID&gl=ID&ceid=ID:en' ),
		)
	);
}

function kvu_relevant( $title ) {
	return (bool) preg_match( '/visa|kitas|kitap|imigrasi|immigration|izin tinggal|stay permit|golden|nomad|overstay|deport|wna|foreigner|expat|bali.*(tourist|turis)|paspor|passport/iu', $title );
}

function kvu_fetch_feed( $url ) {
	$res = wp_remote_get( $url, array( 'timeout' => 20, 'headers' => array( 'User-Agent' => 'Mozilla/5.0 (compatible; KitaskuBot/1.0; +' . home_url( '/' ) . ')' ) ) );
	if ( is_wp_error( $res ) || 200 !== (int) wp_remote_retrieve_response_code( $res ) ) {
		return array();
	}
	if ( ! function_exists( 'simplexml_load_string' ) ) {
		return array();
	}
	$prev = libxml_use_internal_errors( true );
	$xml  = simplexml_load_string( wp_remote_retrieve_body( $res ), 'SimpleXMLElement', LIBXML_NONET | LIBXML_NOCDATA );
	libxml_clear_errors();
	libxml_use_internal_errors( $prev );
	if ( ! $xml || ! isset( $xml->channel->item ) ) {
		return array();
	}
	$items = array();
	foreach ( $xml->channel->item as $it ) {
		$title  = trim( (string) $it->title );
		$link   = trim( (string) $it->link );
		$ts     = strtotime( (string) $it->pubDate );
		$source = isset( $it->source ) ? trim( (string) $it->source ) : '';
		if ( '' === $title || '' === $link || ! $ts ) {
			continue;
		}
		// Google News menambahkan " - Sumber" di akhir judul.
		if ( $source && substr( $title, -strlen( $source ) - 3 ) === ' - ' . $source ) {
			$title = substr( $title, 0, -strlen( $source ) - 3 );
		}
		$items[] = array( 'title' => wp_strip_all_tags( $title ), 'link' => esc_url_raw( $link ), 'ts' => $ts, 'source' => wp_strip_all_tags( $source ) );
	}
	return $items;
}

function kvu_build_digest( $force = false ) {
	$seen    = (array) get_option( 'kvu_seen', array() );
	$cut     = time() - 60 * DAY_IN_SECONDS;
	$seen    = array_filter( $seen, function ( $t ) use ( $cut ) {
		return $t > $cut;
	} );
	$groups  = array();
	$total   = 0;
	$newseen = array();
	foreach ( kvu_feeds() as $feed ) {
		$items = array();
		foreach ( kvu_fetch_feed( $feed['url'] ) as $it ) {
			$h = md5( $it['link'] );
			if ( isset( $seen[ $h ] ) || ! kvu_relevant( $it['title'] ) || $it['ts'] < time() - 10 * DAY_IN_SECONDS ) {
				continue;
			}
			$items[ $h ] = $it;
		}
		uasort( $items, function ( $a, $b ) {
			return $b['ts'] <=> $a['ts'];
		} );
		$items = array_slice( $items, 0, 8, true );
		if ( $items ) {
			$groups[ $feed['label'] ] = $items;
			$total                   += count( $items );
			foreach ( $items as $h => $it ) {
				$newseen[ $h ] = time();
			}
		}
	}
	if ( $total < 3 ) {
		return 0; // tidak cukup bahan → tidak membuat posting tipis.
	}

	$date  = kitasku_date_id( time() );
	$html  = '<p>Rangkuman kabar visa, KITAS, dan imigrasi Indonesia dari media dan sumber publik selama dua pekan terakhir. Setiap butir menaut ke sumber aslinya. Untuk ketentuan yang mengikat, rujuk selalu <a href="https://www.imigrasi.go.id" rel="noopener nofollow" target="_blank">imigrasi.go.id</a>.</p>';
	foreach ( $groups as $label => $items ) {
		$html .= '<h2>' . esc_html( $label ) . '</h2><ul>';
		foreach ( $items as $it ) {
			$html .= '<li><a href="' . esc_url( $it['link'] ) . '" rel="nofollow noopener" target="_blank">' . esc_html( $it['title'] ) . '</a>'
				. ( $it['source'] ? ' — <em>' . esc_html( $it['source'] ) . '</em>' : '' )
				. ' <small>(' . esc_html( kitasku_date_id( $it['ts'], true ) ) . ')</small></li>';
		}
		$html .= '</ul>';
	}
	// Tautan internal ke panduan populer (nilai nyata bagi pembaca & SEO internal link).
	if ( function_exists( 'kitasku_popular_services' ) ) {
		$pop = array();
		foreach ( kitasku_popular_services( 6 ) as $pid ) {
			$pop[] = '<li><a href="' . esc_url( get_permalink( $pid ) ) . '">' . esc_html( get_the_title( $pid ) ) . '</a></li>';
		}
		if ( $pop ) {
			$html .= '<h2>Panduan lengkap yang sering dicari</h2><ul>' . implode( '', $pop ) . '</ul>';
		}
	}
	$html .= '<p>Butuh bantuan menyesuaikan rencana tinggal Anda dengan kabar terbaru? <a href="' . esc_url( home_url( '/kontak/' ) ) . '">Konsultasi gratis dengan tim kitasku</a>.</p>';

	$id = wp_insert_post(
		array(
			'post_type'     => 'post',
			'post_status'   => get_option( 'kvu_autopublish', 1 ) ? 'publish' : 'draft',
			'post_title'    => 'Kabar Visa & Imigrasi Indonesia — Pekan ' . $date,
			'post_content'  => $html,
			'post_excerpt'  => 'Ringkasan ' . $total . ' kabar terbaru seputar visa, KITAS, KITAP, dan imigrasi Indonesia (diperbarui ' . $date . ') lengkap dengan tautan sumber.',
			'post_author'   => kvu_author_id(),
			'post_category' => array_filter( array( kvu_term_id( 'Kabar Imigrasi' ) ) ),
		)
	);
	if ( $id && ! is_wp_error( $id ) ) {
		update_option( 'kvu_seen', array_merge( $seen, $newseen ), false );
		return (int) $id;
	}
	return 0;
}
