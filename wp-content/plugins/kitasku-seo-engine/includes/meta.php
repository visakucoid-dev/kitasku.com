<?php
/**
 * Title, meta description, canonical, robots, Open Graph, Twitter, verifikasi webmaster.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Konteks SEO halaman saat ini (dihitung sekali per request).
 */
function kseo_context() {
	static $ctx = null;
	if ( null !== $ctx ) {
		return $ctx;
	}
	$site = get_bloginfo( 'name' );
	$year = kseo_opt( 'title_year' ) ? kseo_year() : '';
	$sep  = kseo_opt( 'title_sep' ) ?: '|';
	$ctx  = array(
		'type'    => 'website',
		'title'   => $site,
		'desc'    => '',
		'url'     => home_url( '/' ),
		'image'   => '',
		'noindex' => false,
		'post'    => null,
	);

	if ( is_front_page() ) {
		$ctx['title'] = kseo_opt( 'home_title' ) . ' ' . $sep . ' ' . $site;
		$ctx['title'] = kseo_pick_title( array( kseo_opt( 'home_title' ) . ' ' . $sep . ' ' . $site, kseo_opt( 'home_title' ) ), 66 );
		$ctx['desc']  = kseo_opt( 'home_desc' );
		$ctx['url']   = home_url( '/' );
	} elseif ( is_singular() ) {
		$post          = get_queried_object();
		$ctx['post']   = $post;
		$ctx['url']    = get_permalink( $post );
		$ctx['type']   = ( 'post' === $post->post_type ) ? 'article' : 'website';
		$ctx['noindex'] = kseo_post_noindex( $post->ID );
		$custom_t      = get_post_meta( $post->ID, '_kseo_title', true );
		$base          = get_the_title( $post );
		if ( $custom_t ) {
			$ctx['title'] = $custom_t;
		} elseif ( 'layanan' === $post->post_type ) {
			$base  = kseo_text( $base );
			$short = trim( preg_replace( '/\s*\([^)]*\)\s*/u', ' ', $base ) ); // buang keterangan dalam kurung
			$fees  = function_exists( 'kitasku_show_fees' ) ? kitasku_show_fees() : true;
			$what  = $fees ? 'Syarat, Biaya & Proses' : 'Syarat & Proses';
			$ctx['title'] = kseo_pick_title(
				array(
					$short . ' — ' . $what . ' ' . $year . ' ' . $sep . ' ' . $site,
					$short . ' — ' . $what . ' ' . $year,
					$short . ' — Syarat ' . $year . ' ' . $sep . ' ' . $site,
					$short . ' ' . $sep . ' ' . $site,
					$base . ' ' . $sep . ' ' . $site,
					$base,
				),
				64
			);
		} else {
			$ctx['title'] = kseo_pick_title( array( $base . ' ' . $sep . ' ' . $site, $base ), 62 );
		}
		$ctx['desc']  = kseo_post_description( $post );
		$ctx['image'] = kseo_post_image( $post );
	} elseif ( is_tax() || is_category() || is_tag() ) {
		$t            = get_queried_object();
		$base         = single_term_title( '', false );
		$ctx['title'] = kseo_pick_title(
			array(
				$base . ' — Panduan Lengkap ' . $year . ' ' . $sep . ' ' . $site,
				$base . ' ' . $sep . ' ' . $site,
			),
			62
		);
		$desc         = term_description( $t->term_id, $t->taxonomy );
		$ctx['desc']  = $desc ? wp_strip_all_tags( $desc ) : $base . ' — daftar layanan visa & izin tinggal Indonesia lengkap dengan syarat dan biaya resmi.';
		$ctx['url']   = get_term_link( $t );
		if ( 'post_tag' === $t->taxonomy ) {
			$ctx['noindex'] = true;
		}
	} elseif ( is_post_type_archive( 'layanan' ) ) {
		$ctx['title'] = kseo_pick_title(
			array(
				'Semua Layanan Visa, KITAS & KITAP Indonesia ' . $year . ' ' . $sep . ' ' . $site,
				'Layanan Visa & KITAS Indonesia ' . $sep . ' ' . $site,
			),
			64
		);
		$ctx['desc']  = 'Katalog lengkap 110+ jenis visa & izin tinggal Indonesia sesuai klasifikasi resmi Imigrasi: kunjungan, kerja, investor, keluarga, Golden Visa, digital nomad. Syarat & proses terbaru.';
		$ctx['url']   = get_post_type_archive_link( 'layanan' );
	} elseif ( is_home() ) {
		$ctx['title'] = kseo_pick_title( array( 'Berita & Panduan Visa, KITAS Imigrasi Indonesia ' . $year . ' ' . $sep . ' ' . $site, 'Berita & Panduan Imigrasi ' . $sep . ' ' . $site ), 64 );
		$ctx['desc']  = 'Pembaruan terbaru visa, KITAS, KITAP dan kebijakan imigrasi Indonesia dari sumber resmi, plus panduan praktis untuk ekspatriat.';
		$ctx['url']   = get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/' );
	} elseif ( is_search() ) {
		$ctx['title']   = 'Pencarian: ' . get_search_query() . ' ' . $sep . ' ' . $site;
		$ctx['noindex'] = true;
	} elseif ( is_404() ) {
		$ctx['title']   = 'Halaman tidak ditemukan ' . $sep . ' ' . $site;
		$ctx['noindex'] = true;
	} elseif ( is_archive() ) {
		$ctx['title']   = wp_strip_all_tags( get_the_archive_title() ) . ' ' . $sep . ' ' . $site;
		$ctx['noindex'] = ( is_author() || is_date() );
	}

	$ctx['desc'] = kseo_trunc( $ctx['desc'], 158 );
	if ( ! $ctx['image'] ) {
		$ctx['image'] = kseo_default_image();
	}
	if ( is_paged() ) {
		$ctx['title'] .= ' (Hal. ' . max( 1, (int) get_query_var( 'paged' ) ) . ')';
	}
	return $ctx;
}

function kseo_pick_title( $candidates, $max ) {
	$candidates = array_map( function ( $c ) {
		return trim( preg_replace( '/\s+/', ' ', $c ) );
	}, $candidates );
	foreach ( $candidates as $c ) {
		if ( mb_strlen( $c ) <= $max ) {
			return $c;
		}
	}
	return kseo_trunc( end( $candidates ), $max );
}

/**
 * Deskripsi otomatis berbasis data resmi (layanan) atau excerpt/konten.
 */
function kseo_post_description( $post ) {
	$custom = get_post_meta( $post->ID, '_kseo_desc', true );
	if ( $custom ) {
		return $custom;
	}
	if ( 'layanan' === $post->post_type && function_exists( 'kitasku_get_service_view' ) ) {
		$svc = kitasku_get_service_view( $post->ID );
		if ( $svc ) {
			$f     = $svc['facts'];
			$name  = trim( preg_replace( '/\s*\([^)]*\)\s*/u', ' ', kseo_text( get_the_title( $post ) ) ) );
			$dur   = ! empty( $f['masa_tinggal'] ) ? kseo_fact_duration( $f['masa_tinggal'] ) : '';
			$fee   = ! empty( $f['biaya'] ) ? kseo_fact_fee( $f['biaya'] ) : '';
			if ( $dur || $fee ) {
				$bits = array();
				if ( $dur ) {
					$bits[] = 'masa tinggal ' . $dur;
				}
				if ( $fee ) {
					$bits[] = 'biaya resmi ' . $fee;
				}
				return $name . ': ' . implode( ', ', $bits ) . '. Syarat, dokumen & proses terbaru ' . kseo_year() . ' dari imigrasi.go.id + pendampingan Kitasku. Konsultasi gratis.';
			}
			if ( ! empty( $svc['intro'] ) ) {
				return $svc['intro'];
			}
		}
	}
	if ( has_excerpt( $post ) ) {
		return get_the_excerpt( $post );
	}
	$map = kseo_page_descriptions();
	if ( 'page' === $post->post_type && isset( $map[ $post->post_name ] ) ) {
		return $map[ $post->post_name ];
	}
	$from_content = wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 30, '…' );
	return $from_content ?: kseo_text( get_bloginfo( 'description' ) );
}

function kseo_page_descriptions() {
	return array(
		'faq'           => 'Jawaban pertanyaan umum soal visa, KITAS, KITAP Indonesia: beda visa & KITAS, digital nomad E33G, lama proses, overstay, dan dokumen yang diperlukan.',
		'kontak'        => 'Hubungi Kitasku untuk konsultasi gratis soal visa, KITAS & KITAP Indonesia. Isi formulir atau chat WhatsApp — kami balas secepatnya.',
		'tentang-kami'  => 'Kitasku: pendamping pengurusan visa, KITAS & KITAP Indonesia yang transparan dan berbasis data resmi Imigrasi.',
		'blog'          => 'Berita dan panduan terbaru visa, KITAS, KITAP, dan kebijakan imigrasi Indonesia untuk ekspatriat, investor, dan keluarga campuran.',
	);
}

/**
 * Ambil durasi ringkas (mis. "1 tahun" / "1 atau 2 tahun" / "60 hari") dari teks resmi masa tinggal.
 */
function kseo_fact_duration( $text ) {
	$t = kseo_text( $text );
	if ( preg_match( '/(\d+)\s*(tahun|bulan|hari)\s*(?:atau|dan|hingga|sampai)\s*(\d+)\s*(tahun|bulan|hari)/iu', $t, $m ) ) {
		return $m[1] . ( $m[2] === $m[4] ? '' : ' ' . $m[2] ) . ' atau ' . $m[3] . ' ' . $m[4];
	}
	if ( preg_match( '/(\d+)\s*(tahun|bulan|hari)/iu', $t, $m ) ) {
		return $m[1] . ' ' . $m[2];
	}
	return '';
}

/**
 * Nominal biaya pertama (Rp) dari teks resmi biaya, diformat "Rp7.000.000".
 */
function kseo_fact_fee( $text ) {
	$t = kseo_text( $text );
	if ( preg_match( '/Rp\.?\s*([\d.]+)/iu', $t, $m ) ) {
		return 'Rp' . rtrim( $m[1], '.' );
	}
	return '';
}

function kseo_first_line( $text ) {
	foreach ( preg_split( '/\R/', (string) $text ) as $l ) {
		$l = trim( $l );
		if ( '' !== $l ) {
			return $l;
		}
	}
	return '';
}

function kseo_post_image( $post ) {
	if ( has_post_thumbnail( $post ) ) {
		$img = wp_get_attachment_image_src( get_post_thumbnail_id( $post ), 'full' );
		if ( $img ) {
			return $img[0];
		}
	}
	return '';
}

function kseo_default_image() {
	$custom = kseo_opt( 'default_og' );
	if ( $custom ) {
		return $custom;
	}
	$theme = get_template_directory() . '/assets/img/og-default.png';
	if ( file_exists( $theme ) ) {
		return get_template_directory_uri() . '/assets/img/og-default.png';
	}
	return '';
}

/* ------------------------------------------------------------------ */
/* Hook                                                                 */
/* ------------------------------------------------------------------ */

add_action(
	'wp',
	function () {
		if ( ! kseo_on( 'meta' ) ) {
			return;
		}
		remove_action( 'wp_head', 'rel_canonical' );
		remove_action( 'wp_head', 'wp_robots', 1 );
		add_filter( 'pre_get_document_title', 'kseo_filter_title', 20 );
		add_action( 'wp_head', 'kseo_head', 1 );
	}
);

function kseo_filter_title( $t ) {
	$c = kseo_context();
	return $c['title'] ?: $t;
}

function kseo_robots_string() {
	$c = kseo_context();
	if ( $c['noindex'] ) {
		return 'noindex, follow';
	}
	return 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
}

function kseo_head() {
	$c    = kseo_context();
	$site = get_bloginfo( 'name' );
	echo "\n<!-- Kitasku SEO Engine " . esc_html( KSEO_VERSION ) . " -->\n";
	echo '<meta name="robots" content="' . esc_attr( kseo_robots_string() ) . '">' . "\n";
	if ( $c['desc'] ) {
		echo '<meta name="description" content="' . esc_attr( $c['desc'] ) . '">' . "\n";
	}
	if ( $c['url'] && ! is_search() && ! is_404() ) {
		$canon = $c['url'];
		if ( is_paged() ) {
			$canon = get_pagenum_link( max( 1, (int) get_query_var( 'paged' ) ) );
		}
		echo '<link rel="canonical" href="' . esc_url( $canon ) . '">' . "\n";
		echo '<link rel="alternate" hreflang="id-ID" href="' . esc_url( $canon ) . '">' . "\n";
		echo '<link rel="alternate" hreflang="x-default" href="' . esc_url( $canon ) . '">' . "\n";
	}
	// Open Graph
	echo '<meta property="og:locale" content="id_ID">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( $c['type'] ) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( $site ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( preg_replace( '/\s*[|—-]\s*' . preg_quote( $site, '/' ) . '$/u', '', $c['title'] ) ) . '">' . "\n";
	if ( $c['desc'] ) {
		echo '<meta property="og:description" content="' . esc_attr( $c['desc'] ) . '">' . "\n";
	}
	echo '<meta property="og:url" content="' . esc_url( $c['url'] ) . '">' . "\n";
	if ( $c['image'] ) {
		echo '<meta property="og:image" content="' . esc_url( $c['image'] ) . '">' . "\n";
		echo '<meta property="og:image:width" content="1200"><meta property="og:image:height" content="630">' . "\n";
	}
	if ( $c['post'] && 'article' === $c['type'] ) {
		echo '<meta property="article:published_time" content="' . esc_attr( get_the_date( 'c', $c['post'] ) ) . '">' . "\n";
		echo '<meta property="article:modified_time" content="' . esc_attr( get_the_modified_date( 'c', $c['post'] ) ) . '">' . "\n";
	}
	// Twitter / X
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	if ( kseo_opt( 'twitter' ) ) {
		echo '<meta name="twitter:site" content="@' . esc_attr( ltrim( kseo_opt( 'twitter' ), '@' ) ) . '">' . "\n";
	}
	// Verifikasi webmaster (Google, Bing, Yandex, Baidu, Pinterest)
	$ver = array(
		'google-site-verification'   => 'google_verify',
		'msvalidate.01'              => 'bing_verify',
		'yandex-verification'        => 'yandex_verify',
		'baidu-site-verification'    => 'baidu_verify',
		'p:domain_verify'            => 'pinterest_verify',
	);
	foreach ( $ver as $name => $opt ) {
		if ( kseo_opt( $opt ) ) {
			echo '<meta name="' . esc_attr( $name ) . '" content="' . esc_attr( kseo_opt( $opt ) ) . '">' . "\n";
		}
	}
	echo "<!-- /Kitasku SEO Engine -->\n";
}
