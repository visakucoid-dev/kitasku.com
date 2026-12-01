<?php
/**
 * Template tags & helper tampilan.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Logo: custom logo bila diset, jika tidak → tanda "k" gradien + wordmark.
 */
function kitasku_logo( $class = '' ) {
	$name = kitasku_opt( 'brand', 'Kitasku' );
	echo '<a class="k-logo ' . esc_attr( $class ) . '" href="' . esc_url( home_url( '/' ) ) . '" aria-label="' . esc_attr( $name ) . ' — beranda">';
	if ( has_custom_logo() ) {
		echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'full', false, array( 'class' => 'k-logo__img', 'alt' => esc_attr( $name ) ) );
	} else {
		echo '<svg class="k-logo__mark" width="40" height="40" viewBox="0 0 64 64" aria-hidden="true"><use href="#k-mark"/></svg>';
		echo '<span class="k-logo__word">kitasku<span>.com</span></span>';
	}
	echo '</a>';
}

/**
 * Pecah teks bertanda baris menjadi HTML. mode: 'list' | 'p'.
 */
function kitasku_lines_html( $text, $mode = 'list' ) {
	$lines = array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) $text ) ) ) );
	if ( ! $lines ) {
		return '';
	}
	if ( 'p' === $mode || 1 === count( $lines ) ) {
		return implode( '', array_map( function ( $l ) {
			return '<p>' . esc_html( $l ) . '</p>';
		}, $lines ) );
	}
	$html = '';
	$open = false;
	foreach ( $lines as $l ) {
		// Baris berakhiran ":" dianggap sub-judul.
		if ( ':' === substr( $l, -1 ) ) {
			if ( $open ) {
				$html .= '</ul>';
				$open  = false;
			}
			$html .= '<p class="k-sub">' . esc_html( $l ) . '</p>';
			continue;
		}
		if ( ! $open ) {
			$html .= '<ul class="k-list">';
			$open  = true;
		}
		$html .= '<li>' . esc_html( $l ) . '</li>';
	}
	if ( $open ) {
		$html .= '</ul>';
	}
	return $html;
}

function kitasku_first_line( $text ) {
	$lines = array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) $text ) ) ) );
	return $lines ? $lines[0] : '';
}

/**
 * Ambil baris yang mengandung kata kunci tertentu.
 */
function kitasku_find_line( $text, $needle ) {
	foreach ( preg_split( '/\R/', (string) $text ) as $l ) {
		if ( false !== stripos( $l, $needle ) ) {
			return trim( $l );
		}
	}
	return '';
}

/**
 * Ambil data lengkap satu halaman layanan (gabungan curated + official).
 */
function kitasku_get_service_view( $post_id ) {
	$code = get_post_meta( $post_id, '_kitasku_code', true );
	$svc  = $code ? kitasku_service( $code ) : null;
	if ( ! $svc ) {
		return null;
	}
	$svc['facts'] = kitasku_official_facts( $code, $post_id );
	return $svc;
}

/**
 * FAQ otomatis dari data resmi + FAQ terkurasi.
 */
function kitasku_service_faq( $svc ) {
	$f   = $svc['facts'];
	$out = array();
	$nm  = $svc['code'] . ' ' . $svc['name'];
	if ( ! empty( $svc['faq'] ) ) {
		$out = array_merge( $out, $svc['faq'] );
	}
	if ( ! empty( $f['biaya'] ) ) {
		$out[] = array( "Berapa biaya resmi visa $nm?", 'Menurut halaman resmi Imigrasi: ' . kitasku_first_line( $f['biaya'] ) . '. Rincian komponen biaya ditampilkan di halaman ini dan diperbarui otomatis. Biaya jasa pendampingan terpisah dan disepakati sebelum proses.' );
	}
	if ( ! empty( $f['masa_tinggal'] ) ) {
		$out[] = array( "Berapa lama masa tinggal dengan visa $nm?", kitasku_first_line( $f['masa_tinggal'] ) );
	}
	if ( ! empty( $f['penjamin'] ) ) {
		$out[] = array( "Apakah visa $nm membutuhkan penjamin (sponsor)?", kitasku_first_line( $f['penjamin'] ) );
	}
	$proc = ! empty( $f['proses'] ) ? kitasku_find_line( $f['proses'], 'Waktu proses' ) : '';
	if ( $proc ) {
		$out[] = array( "Berapa lama proses visa $nm?", $proc . ' (sesuai informasi resmi Imigrasi; dapat berbeda tergantung kelengkapan dokumen).' );
	}
	$out[] = array( 'Apakah kitasku.com dapat membantu mengurus ' . $svc['name'] . '?', 'Ya. Kami membantu cek kelayakan, menyiapkan dokumen, mengajukan melalui kanal resmi, dan memantau prosesnya. Hubungi kami untuk konsultasi gratis.' );
	return $out;
}

/**
 * Daftarkan FAQ halaman agar SEO Engine bisa membuat schema FAQPage.
 */
function kitasku_register_faq( $items ) {
	global $kitasku_faq_items;
	$kitasku_faq_items = is_array( $items ) ? $items : array();
}

/**
 * Layanan populer (cache singkat).
 */
function kitasku_popular_services( $limit = 8 ) {
	$key = 'kitasku_popular_v2_' . (int) $limit;
	$ids = get_transient( $key );
	if ( false === $ids ) {
		$all  = get_posts(
			array(
				'post_type'      => 'layanan',
				'posts_per_page' => 60,
				'meta_key'       => '_kitasku_popular',
				'meta_value'     => 1,
				'orderby'        => 'title',
				'order'          => 'ASC',
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);
		// Urutan prioritas (yang paling dicari ekspatriat lebih dulu).
		$prio = array( 'E33G', 'E28A', 'E31A', 'E23', 'B1', 'E33F', 'E33', 'C1', 'PERPANJANGAN-ITAS', 'ALIH-STATUS-ITAP', 'PT-PMA', 'D2', 'C2', 'RPTKA', 'C5A' );
		$rank = array();
		foreach ( $all as $id ) {
			$i            = array_search( get_post_meta( $id, '_kitasku_code', true ), $prio, true );
			$rank[ $id ] = ( false === $i ) ? 999 : $i;
		}
		asort( $rank );
		$ids = array_slice( array_keys( $rank ), 0, $limit );
		set_transient( $key, $ids, HOUR_IN_SECONDS );
	}
	return $ids;
}

function kitasku_post_by_code( $code ) {
	static $cache = array();
	if ( isset( $cache[ $code ] ) ) {
		return $cache[ $code ];
	}
	$q             = get_posts(
		array(
			'post_type'      => 'layanan',
			'meta_key'       => '_kitasku_code',
			'meta_value'     => $code,
			'fields'         => 'ids',
			'posts_per_page' => 1,
			'no_found_rows'  => true,
		)
	);
	$cache[ $code ] = $q ? (int) $q[0] : 0;
	return $cache[ $code ];
}

/**
 * Peta "Visa Finder": tujuan → kode.
 */
function kitasku_finder_map() {
	return array(
		array( 'Liburan / wisata', array( 'B1', 'C1', 'D1' ) ),
		array( 'Pertemuan bisnis singkat', array( 'C2', 'D2' ) ),
		array( 'Bekerja di perusahaan Indonesia', array( 'E23', 'E25', 'RPTKA' ) ),
		array( 'Kerja remote untuk perusahaan luar negeri', array( 'E33G', 'C5A' ) ),
		array( 'Investasi / membuka PT PMA', array( 'E28A', 'E28B', 'PT-PMA' ) ),
		array( 'Menikah / keluarga WNI', array( 'E31A', 'E31B', 'E31C' ) ),
		array( 'Pensiun / rumah kedua', array( 'E33F', 'E33E', 'E33' ) ),
		array( 'Kuliah / sekolah', array( 'E30B' ) ),
		array( 'Konten kreator / produksi film', array( 'C5A', 'C14' ) ),
		array( 'Perpanjang / alih status tinggal', array( 'PERPANJANGAN-ITAS', 'ALIH-STATUS-ITAP' ) ),
	);
}

function kitasku_finder_json() {
	$out = array();
	foreach ( kitasku_finder_map() as $row ) {
		$items = array();
		foreach ( $row[1] as $code ) {
			$pid = kitasku_post_by_code( $code );
			if ( $pid ) {
				$items[] = array( 'code' => $code, 'title' => get_the_title( $pid ), 'url' => get_permalink( $pid ) );
			}
		}
		if ( $items ) {
			$out[] = array( 'label' => $row[0], 'items' => $items );
		}
	}
	return wp_json_encode( $out );
}

function kitasku_breadcrumbs() {
	$crumbs = array( array( 'Beranda', home_url( '/' ) ) );
	if ( is_singular( 'layanan' ) ) {
		$crumbs[] = array( 'Layanan', get_post_type_archive_link( 'layanan' ) );
		$terms    = get_the_terms( get_the_ID(), 'kategori_layanan' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$crumbs[] = array( $terms[0]->name, get_term_link( $terms[0] ) );
		}
		$crumbs[] = array( get_the_title(), '' );
	} elseif ( is_post_type_archive( 'layanan' ) ) {
		$crumbs[] = array( 'Layanan', '' );
	} elseif ( is_tax( 'kategori_layanan' ) ) {
		$crumbs[] = array( 'Layanan', get_post_type_archive_link( 'layanan' ) );
		$crumbs[] = array( single_term_title( '', false ), '' );
	} elseif ( is_singular( 'post' ) ) {
		$crumbs[] = array( 'Berita', get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/blog/' ) );
		$crumbs[] = array( get_the_title(), '' );
	} elseif ( is_page() ) {
		$crumbs[] = array( get_the_title(), '' );
	} elseif ( is_home() ) {
		$crumbs[] = array( 'Berita & Panduan', '' );
	}
	if ( count( $crumbs ) < 2 ) {
		return;
	}
	echo '<nav class="k-crumbs" aria-label="Breadcrumb"><ol>';
	foreach ( $crumbs as $i => $c ) {
		$last = ( $i === count( $crumbs ) - 1 );
		echo '<li' . ( $last ? ' aria-current="page"' : '' ) . '>';
		echo ( $c[1] && ! $last ) ? '<a href="' . esc_url( $c[1] ) . '">' . esc_html( $c[0] ) . '</a>' : '<span>' . esc_html( $c[0] ) . '</span>';
		echo '</li>';
	}
	echo '</ol></nav>';
}

function kitasku_cta_buttons( $topic = '' ) {
	$wa = kitasku_wa_link( $topic ? 'Halo kitasku, saya ingin konsultasi tentang ' . $topic : 'Halo kitasku, saya ingin konsultasi tentang visa/KITAS.' );
	echo '<a class="k-btn k-btn--primary" href="' . esc_url( home_url( '/kontak/' ) ) . '">Konsultasi gratis ' . kitasku_icon( 'arrow', 18 ) . '</a>';
	if ( $wa ) {
		echo '<a class="k-btn k-btn--ghost" href="' . esc_url( $wa ) . '" rel="noopener" target="_blank">' . kitasku_icon( 'chat', 18 ) . ' WhatsApp</a>';
	}
}

/**
 * Render FAQ (details/summary, tanpa JS) dan daftarkan untuk schema.
 */
function kitasku_render_faq( $items ) {
	if ( ! $items ) {
		return;
	}
	kitasku_register_faq( $items );
	echo '<div class="k-faq">';
	foreach ( $items as $f ) {
		echo '<details class="k-faq__item"><summary>' . esc_html( $f[0] ) . '</summary><div class="k-faq__a">' . wp_kses_post( wpautop( $f[1] ) ) . '</div></details>';
	}
	echo '</div>';
}

function kitasku_format_date_id( $iso ) {
	if ( ! $iso ) {
		return '';
	}
	$t = strtotime( $iso );
	return $t ? kitasku_date_id( $t ) : '';
}

/**
 * Foto tema (WebP + JPG fallback). $name = nama berkas tanpa ekstensi di assets/img/photos.
 */
function kitasku_photo( $name, $alt, $w, $h, $class = '', $eager = false ) {
	$base = KITASKU_THEME_URI . '/assets/img/photos/' . $name;
	$img  = '<img src="' . esc_url( $base . '.jpg' ) . '" width="' . (int) $w . '" height="' . (int) $h . '" alt="' . esc_attr( $alt ) . '" decoding="async"' . ( $eager ? ' fetchpriority="high"' : ' loading="lazy"' ) . '>';
	return '<picture class="k-photo ' . esc_attr( $class ) . '"><source type="image/webp" srcset="' . esc_url( $base . '.webp' ) . '">' . $img . '</picture>';
}

/**
 * Foto cadangan untuk artikel tanpa gambar unggulan (berputar menurut ID).
 */
function kitasku_fallback_photo_name( $post_id ) {
	$set = array( 'rapat-tim', 'konsultasi-hero', 'dokumen-luar' );
	return $set[ (int) $post_id % count( $set ) ];
}
