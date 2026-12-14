<?php
/**
 * Sitemap XML (index + per tipe), robots.txt, llms.txt.
 * Dilayani lewat hook `init` (tanpa rewrite rules → tidak perlu flush permalink, aman di hosting mana pun).
 * Syarat: server mengarahkan URL yang tidak ada ke index.php (default WordPress).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Path permintaan relatif terhadap home_url().
 */
function kseo_request_path() {
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore WordPress.Security
	$path = (string) wp_parse_url( $uri, PHP_URL_PATH );
	$base = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	$path = '/' . ltrim( $path, '/' );
	if ( '/' !== $base && 0 === strpos( $path, $base ) ) {
		$path = '/' . ltrim( substr( $path, strlen( $base ) ), '/' );
	}
	return trim( $path, '/' );
}

// wp_loaded: setelah semua CPT/taksonomi terdaftar (init), sebelum query utama.
add_action( 'wp_loaded', 'kseo_route', 1 );

function kseo_route() {
	if ( is_admin() || wp_doing_ajax() || wp_doing_cron() ) {
		return;
	}
	$p = kseo_request_path();

	// IndexNow key file: /{key}.txt
	if ( preg_match( '/^([a-f0-9]{32})\.txt$/', $p, $m ) && kseo_on( 'indexnow' ) && hash_equals( kseo_indexnow_key(), $m[1] ) ) {
		status_header( 200 );
		header( 'Content-Type: text/plain; charset=utf-8' );
		echo esc_html( $m[1] );
		exit;
	}

	if ( 'llms.txt' === $p && kseo_opt( 'enable_ai_bots' ) ) {
		kseo_serve_llms();
	}

	if ( ! kseo_on( 'sitemap' ) ) {
		return;
	}
	if ( 'wp-sitemap.xml' === $p ) {
		wp_safe_redirect( home_url( '/sitemap.xml' ), 301 );
		exit;
	}
	if ( 'sitemap.xml' === $p || 'sitemap_index.xml' === $p ) {
		kseo_serve_sitemap( 'index' );
	}
	if ( preg_match( '/^sitemap-([a-z0-9_]+)\.xml$/', $p, $m ) ) {
		kseo_serve_sitemap( $m[1] );
	}
}

add_filter(
	'wp_sitemaps_enabled',
	function ( $on ) {
		return kseo_on( 'sitemap' ) ? false : $on;
	}
);

function kseo_xml_head() {
	status_header( 200 );
	header( 'Content-Type: application/xml; charset=UTF-8' );
	header( 'X-Robots-Tag: noindex, follow' );
	header( 'Cache-Control: public, max-age=3600' );
	echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
}

function kseo_lastmod( $mysql_gmt ) {
	$t = strtotime( $mysql_gmt . ' UTC' );
	return $t ? gmdate( 'c', $t ) : gmdate( 'c' );
}

function kseo_sitemap_types() {
	return array( 'pages', 'layanan', 'posts', 'kategori' );
}

function kseo_serve_sitemap( $type ) {
	$cache_key = 'kseo_sm_' . $type;
	$xml       = get_transient( $cache_key );
	if ( false === $xml ) {
		$xml = ( 'index' === $type ) ? kseo_build_index() : kseo_build_urlset( $type );
		if ( null === $xml ) {
			status_header( 404 );
			exit;
		}
		set_transient( $cache_key, $xml, HOUR_IN_SECONDS );
	}
	kseo_xml_head();
	echo $xml; // phpcs:ignore WordPress.Security.EscapeOutput
	exit;
}

function kseo_build_index() {
	$out = '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
	foreach ( kseo_sitemap_types() as $t ) {
		$last = kseo_sitemap_lastmod( $t );
		$out .= '<sitemap><loc>' . esc_url( home_url( '/sitemap-' . $t . '.xml' ) ) . '</loc>' . ( $last ? '<lastmod>' . $last . '</lastmod>' : '' ) . '</sitemap>' . "\n";
	}
	return $out . '</sitemapindex>';
}

function kseo_sitemap_post_type( $type ) {
	return array( 'pages' => 'page', 'layanan' => 'layanan', 'posts' => 'post' )[ $type ] ?? '';
}

function kseo_sitemap_lastmod( $type ) {
	global $wpdb;
	if ( 'kategori' === $type ) {
		$pt = 'layanan';
	} else {
		$pt = kseo_sitemap_post_type( $type );
	}
	if ( ! $pt ) {
		return '';
	}
	$d = $wpdb->get_var( $wpdb->prepare( "SELECT MAX(post_modified_gmt) FROM {$wpdb->posts} WHERE post_type=%s AND post_status='publish'", $pt ) ); // phpcs:ignore WordPress.DB
	return $d ? kseo_lastmod( $d ) : '';
}

function kseo_build_urlset( $type ) {
	if ( ! in_array( $type, kseo_sitemap_types(), true ) ) {
		return null;
	}
	$ns  = 'xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"';
	$out = '<urlset ' . $ns . '>' . "\n";

	if ( 'kategori' === $type ) {
		$terms = get_terms( array( 'taxonomy' => 'kategori_layanan', 'hide_empty' => true ) );
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $t ) {
				$out .= '<url><loc>' . esc_url( get_term_link( $t ) ) . '</loc></url>' . "\n";
			}
		}
		$arch = get_post_type_archive_link( 'layanan' );
		if ( $arch ) {
			$out .= '<url><loc>' . esc_url( $arch ) . '</loc></url>' . "\n";
		}
		return $out . '</urlset>';
	}

	$pt    = kseo_sitemap_post_type( $type );
	$posts = get_posts(
		array(
			'post_type'      => $pt,
			'post_status'    => 'publish',
			'posts_per_page' => 2000,
			'orderby'        => 'modified',
			'order'          => 'DESC',
			'no_found_rows'  => true,
			'has_password'   => false,
		)
	);
	$home_id = (int) get_option( 'page_on_front' );
	foreach ( $posts as $p ) {
		if ( kseo_post_noindex( $p->ID ) ) {
			continue;
		}
		$loc  = ( $home_id && (int) $p->ID === $home_id ) ? home_url( '/' ) : get_permalink( $p );
		$out .= '<url><loc>' . esc_url( $loc ) . '</loc><lastmod>' . kseo_lastmod( $p->post_modified_gmt ) . '</lastmod>';
		if ( has_post_thumbnail( $p ) ) {
			$img = wp_get_attachment_image_url( get_post_thumbnail_id( $p ), 'full' );
			if ( $img ) {
				$out .= '<image:image><image:loc>' . esc_url( $img ) . '</image:loc></image:image>';
			}
		}
		$out .= '</url>' . "\n";
	}
	return $out . '</urlset>';
}

function kseo_flush_sitemap_cache() {
	foreach ( array_merge( array( 'index' ), kseo_sitemap_types() ) as $t ) {
		delete_transient( 'kseo_sm_' . $t );
	}
}
add_action( 'save_post', 'kseo_flush_sitemap_cache' );
add_action( 'deleted_post', 'kseo_flush_sitemap_cache' );
add_action( 'edited_term', 'kseo_flush_sitemap_cache' );

/**
 * robots.txt virtual (jika tidak ada file robots.txt fisik).
 */
add_filter(
	'robots_txt',
	function ( $output, $public ) {
		if ( ! $public ) {
			return $output;
		}
		$lines   = array();
		$lines[] = 'User-agent: *';
		$lines[] = 'Disallow: /wp-admin/';
		$lines[] = 'Allow: /wp-admin/admin-ajax.php';
		$lines[] = 'Disallow: /?s=';
		$lines[] = 'Disallow: /search/';
		$lines[] = 'Disallow: /*?replytocom=';
		$lines[] = '';
		if ( kseo_opt( 'enable_ai_bots' ) ) {
			// Izinkan crawler AI agar konten dapat dikutip di jawaban AI (GEO).
			foreach ( array( 'GPTBot', 'ChatGPT-User', 'OAI-SearchBot', 'ClaudeBot', 'Claude-User', 'Claude-SearchBot', 'PerplexityBot', 'Perplexity-User', 'Google-Extended', 'Applebot-Extended', 'Bingbot', 'YandexBot', 'DuckDuckBot' ) as $bot ) {
				$lines[] = 'User-agent: ' . $bot;
				$lines[] = 'Allow: /';
				$lines[] = '';
			}
		}
		if ( kseo_on( 'sitemap' ) ) {
			$lines[] = 'Sitemap: ' . home_url( '/sitemap.xml' );
		}
		if ( kseo_opt( 'enable_ai_bots' ) ) {
			$lines[] = '# llms: ' . home_url( '/llms.txt' );
		}
		return implode( "\n", $lines ) . "\n";
	},
	20,
	2
);

/**
 * llms.txt — ringkasan situs untuk agen/LLM (Generative Engine Optimization).
 */
function kseo_serve_llms() {
	$name = kseo_text( get_bloginfo( 'name' ) );
	$out  = '# ' . $name . "\n\n";
	$out .= '> ' . kseo_text( get_bloginfo( 'description' ) ) . "\n\n";
	$fees = function_exists( 'kitasku_show_fees' ) && kitasku_show_fees();
	$out .= 'Kitasku adalah layanan pendamping pengurusan visa, KITAS dan KITAP di Indonesia. Setiap halaman visa memuat data resmi (masa tinggal, ' . ( $fees ? 'biaya PNBP, ' : '' ) . "penjamin, proses) yang disinkronkan otomatis dari imigrasi.go.id beserta tanggal pemeriksaan terakhir dan tautan sumber. Situs bukan bagian dari Direktorat Jenderal Imigrasi.\n\n";
	$out .= "## Halaman utama\n";
	$out .= '- [Katalog layanan](' . get_post_type_archive_link( 'layanan' ) . "): seluruh visa & izin tinggal Indonesia\n";
	$out .= '- [FAQ](' . home_url( '/faq/' ) . "): pertanyaan umum visa, KITAS, KITAP\n";
	$out .= '- [Berita imigrasi](' . ( get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/blog/' ) ) . "): pembaruan terbaru\n";
	$out .= '- [Kontak](' . home_url( '/kontak/' ) . "): konsultasi gratis\n\n";
	$pop  = get_posts( array( 'post_type' => 'layanan', 'posts_per_page' => 40, 'meta_key' => '_kitasku_popular', 'meta_value' => 1, 'orderby' => 'title', 'order' => 'ASC', 'no_found_rows' => true ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $pop ) {
		$out .= "## Visa & layanan populer\n";
		foreach ( $pop as $p ) {
			$out .= '- [' . wp_strip_all_tags( get_the_title( $p ) ) . '](' . get_permalink( $p ) . ")\n";
		}
		$out .= "\n";
	}
	$out .= "## Catatan\n- Bahasa: Indonesia (dengan ringkasan English di halaman visa).\n" . ( $fees ? "- Biaya resmi negara (PNBP) dinyatakan terpisah dari biaya jasa.\n" : "- Rincian biaya diberikan saat konsultasi.\n" ) . "- Sumber utama: https://www.imigrasi.go.id/wna/daftar-visa-indonesia\n";
	status_header( 200 );
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'Cache-Control: public, max-age=3600' );
	echo $out; // phpcs:ignore WordPress.Security.EscapeOutput
	exit;
}
