<?php
/**
 * Setup otomatis (non-destruktif) — "tanpa setting, tanpa manual".
 *
 * Tahap:
 *  1. pages    : buat halaman inti bila belum ada (slug sama = dilewati)
 *  2. cats     : buat kategori layanan
 *  3. services : buat 1 post `layanan` per kode visa/layanan (bertahap, aman untuk shared hosting)
 *  4. menus    : buat menu utama & footer bila belum ada
 *  5. options  : permalink /%postname%/, halaman depan (hanya jika belum diatur), blog_public=1
 *
 * Prinsip aman: TIDAK menimpa halaman/pos yang sudah ada, TIDAK menghapus apa pun.
 * Konten layanan dirender dinamis dari data plugin, jadi pembaruan plugin ikut memperbarui halaman.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Naikkan angka ini bila menambah artikel/konten seed baru → situs yang sudah ter-setup otomatis menambahkannya.
const KITASKU_CONTENT_V = 2;

add_action( 'kitasku_seed_tick', 'kitasku_seed_tick' );
add_action( 'admin_init', 'kitasku_seed_maybe_continue' );
add_action( 'init', 'kitasku_seed_maybe_upgrade', 20 );

function kitasku_seed_maybe_upgrade() {
	$st = get_option( 'kitasku_seed_state' );
	if ( is_array( $st ) && ! empty( $st['done'] ) && (int) get_option( 'kitasku_content_v', 0 ) < KITASKU_CONTENT_V ) {
		update_option( 'kitasku_seed_state', array( 'stage' => 'posts', 'offset' => 0, 'done' => false ), false );
		if ( ! wp_next_scheduled( 'kitasku_seed_tick' ) ) {
			wp_schedule_single_event( time() + 5, 'kitasku_seed_tick' );
		}
	}
}

function kitasku_seed_maybe_continue() {
	$st = get_option( 'kitasku_seed_state' );
	if ( is_array( $st ) && empty( $st['done'] ) && ! wp_next_scheduled( 'kitasku_seed_tick' ) ) {
		wp_schedule_single_event( time() + 2, 'kitasku_seed_tick' );
	}
}

function kitasku_core_pages() {
	return array(
		'beranda'   => array( 'Beranda', '' ),
		'layanan-visa-kitas' => array( 'Layanan Visa & KITAS', '[kitasku_catalog]' ),
		'tentang-kami' => array(
			'Tentang Kitasku',
			"<p>Kitasku adalah layanan pendamping pengurusan visa, KITAS, dan KITAP di Indonesia. Kami menyederhanakan birokrasi keimigrasian dengan cara yang transparan: semua persyaratan dan biaya resmi kami tampilkan apa adanya dari sumber pemerintah, lalu kami bantu menyiapkan, mengajukan, dan memantau prosesnya.</p>\n<h2>Cara kerja kami</h2>\n<ul><li><strong>Berbasis data resmi.</strong> Persyaratan, masa tinggal, dan biaya PNBP pada setiap halaman diambil dari imigrasi.go.id dan disinkronkan otomatis.</li><li><strong>Transparan.</strong> Kami membedakan jelas antara biaya resmi negara dan biaya jasa.</li><li><strong>Patuh hukum.</strong> Kami tidak menjanjikan hal di luar aturan, dan tidak menyarankan aktivitas yang melanggar izin tinggal.</li><li><strong>Komunikasi jelas.</strong> Anda tahu apa yang sedang terjadi di setiap tahap.</li></ul>\n<p>Kitasku adalah layanan jasa swasta dan bukan bagian dari Direktorat Jenderal Imigrasi.</p>",
		),
		'kontak' => array( 'Kontak & Konsultasi Gratis', "<p>Ceritakan kebutuhan Anda — kami balas secepatnya.</p>\n[kitasku_form title=\"Konsultasi Gratis\"]" ),
		'faq' => array( 'FAQ Visa, KITAS & KITAP Indonesia', '[kitasku_faq]' ),
		'blog' => array( 'Berita & Panduan Imigrasi', '' ),
		'kebijakan-privasi' => array(
			'Kebijakan Privasi',
			"<p>Kami menghargai privasi Anda. Halaman ini menjelaskan data apa yang kami kumpulkan dan bagaimana kami menggunakannya.</p>\n<h2>Data yang kami kumpulkan</h2>\n<p>Saat Anda mengirim formulir konsultasi, kami menyimpan nama, email, nomor telepon/WhatsApp, negara, layanan yang diminati, dan pesan Anda. Kami juga dapat mengumpulkan data teknis dasar seperti alamat IP untuk keamanan dan pembatasan spam.</p>\n<h2>Penggunaan data</h2>\n<p>Data digunakan semata-mata untuk menanggapi permintaan konsultasi dan memberikan layanan yang Anda minta. Kami tidak menjual data pribadi Anda.</p>\n<h2>Dokumen pribadi</h2>\n<p>Dokumen seperti paspor hanya kami minta ketika Anda memutuskan memakai jasa kami, dan digunakan khusus untuk pengurusan keimigrasian Anda.</p>\n<h2>Hak Anda</h2>\n<p>Anda dapat meminta akses, koreksi, atau penghapusan data Anda dengan menghubungi kami melalui halaman kontak.</p>",
		),
		'syarat-ketentuan' => array(
			'Syarat & Ketentuan',
			"<p>Dengan menggunakan situs dan layanan kami, Anda menyetujui ketentuan berikut.</p>\n<h2>Sifat layanan</h2>\n<p>Kitasku adalah penyedia jasa pendampingan keimigrasian swasta. Keputusan akhir atas penerbitan visa dan izin tinggal sepenuhnya berada pada Direktorat Jenderal Imigrasi.</p>\n<h2>Informasi di situs</h2>\n<p>Informasi bersifat umum dan bukan nasihat hukum. Persyaratan dapat berubah sewaktu-waktu; selalu periksa sumber resmi (imigrasi.go.id). Kami berupaya menjaga keakuratan data dengan sinkronisasi berkala.</p>\n<h2>Biaya</h2>\n<p>Biaya resmi negara (PNBP) dan biaya jasa dinyatakan terpisah. Biaya jasa disepakati sebelum pekerjaan dimulai.</p>\n<h2>Tanggung jawab klien</h2>\n<p>Klien wajib memberikan dokumen yang benar dan asli. Pemalsuan atau informasi tidak benar dapat menyebabkan penolakan dan sanksi hukum.</p>",
		),
		'disclaimer' => array(
			'Disclaimer',
			"<p>Kitasku bukan instansi pemerintah dan tidak berafiliasi dengan Direktorat Jenderal Imigrasi. Konten bersifat informasi umum, bukan nasihat hukum. Rincian biaya dan persyaratan pada situs ini bersumber dari halaman resmi imigrasi.go.id dan disinkronkan secara berkala; selalu verifikasi pada sumber resmi sebelum mengambil keputusan.</p>",
		),
	);
}

/**
 * Satu "tick" setup. Dibatasi waktu agar aman di shared hosting.
 */
function kitasku_seed_tick() {
	$st = get_option( 'kitasku_seed_state', array( 'stage' => 'pages', 'offset' => 0, 'done' => false ) );
	if ( ! is_array( $st ) || ! empty( $st['done'] ) ) {
		return;
	}
	$start = microtime( true );
	$limit = 12.0; // detik per tick

	if ( function_exists( 'wp_raise_memory_limit' ) ) {
		wp_raise_memory_limit( 'admin' );
	}

	switch ( $st['stage'] ) {
		case 'pages':
			kitasku_seed_pages();
			$st['stage'] = 'cats';
			break;

		case 'cats':
			kitasku_seed_cats();
			$st['stage']  = 'services';
			$st['offset'] = 0;
			break;

		case 'services':
			$codes = array_keys( kitasku_services() );
			$total = count( $codes );
			while ( $st['offset'] < $total && ( microtime( true ) - $start ) < $limit ) {
				kitasku_seed_service( $codes[ $st['offset'] ] );
				$st['offset']++;
			}
			if ( $st['offset'] >= $total ) {
				$st['stage']  = 'posts';
				$st['offset'] = 0;
			}
			break;

		case 'posts':
			kitasku_seed_posts();
			$st['stage'] = 'menus';
			break;

		case 'menus':
			kitasku_seed_menus();
			$st['stage'] = 'options';
			break;

		case 'options':
			kitasku_seed_options();
			update_option( 'kitasku_content_v', KITASKU_CONTENT_V, false );
			$st['done'] = true;
			flush_rewrite_rules();
			do_action( 'kitasku_seed_complete' );
			break;
	}

	update_option( 'kitasku_seed_state', $st, false );
	if ( empty( $st['done'] ) ) {
		wp_schedule_single_event( time() + 3, 'kitasku_seed_tick' );
	}
}

function kitasku_seed_pages() {
	foreach ( kitasku_core_pages() as $slug => $p ) {
		if ( get_page_by_path( $slug ) ) {
			continue;
		}
		wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => $p[0],
				'post_content' => $p[1],
			)
		);
	}
}

function kitasku_seed_cats() {
	$order = 0;
	foreach ( kitasku_categories() as $slug => $c ) {
		if ( ! term_exists( $slug, 'kategori_layanan' ) ) {
			$r = wp_insert_term( $c['label'], 'kategori_layanan', array( 'slug' => $slug, 'description' => $c['desc'] ) );
			if ( ! is_wp_error( $r ) ) {
				update_term_meta( $r['term_id'], 'k_order', $order );
				update_term_meta( $r['term_id'], 'k_icon', $c['icon'] );
			}
		}
		$order++;
	}
}

/**
 * Slug URL layanan.
 */
function kitasku_service_slug( $svc ) {
	if ( ! empty( $svc['slug'] ) ) {
		return $svc['slug'];
	}
	return sanitize_title( strtolower( $svc['code'] ) . '-' . $svc['name'] );
}

function kitasku_service_title( $svc ) {
	if ( ! empty( $svc['h1'] ) ) {
		return $svc['h1'];
	}
	if ( 'visa' === $svc['type'] ) {
		return trim( $svc['name'] ) . ' (' . $svc['code'] . ')';
	}
	return $svc['name'];
}

function kitasku_service_excerpt( $svc ) {
	$base = ! empty( $svc['intro'] ) ? $svc['intro'] : '';
	if ( '' === $base ) {
		$cats = kitasku_categories();
		$cat  = isset( $cats[ $svc['cat'] ] ) ? $cats[ $svc['cat'] ]['label'] : 'Visa Indonesia';
		$base = sprintf( 'Visa %1$s — %2$s. Panduan lengkap persyaratan resmi, masa tinggal, dan pendampingan pengurusan oleh kitasku.com (%3$s).', $svc['code'], $svc['name'], $cat );
	}
	return wp_trim_words( wp_strip_all_tags( $base ), 32, '…' );
}

function kitasku_seed_service( $code ) {
	$svc = kitasku_service( $code );
	if ( ! $svc ) {
		return;
	}
	$existing = get_posts(
		array(
			'post_type'      => 'layanan',
			'post_status'    => 'any',
			'meta_key'       => '_kitasku_code',
			'meta_value'     => $code,
			'fields'         => 'ids',
			'posts_per_page' => 1,
		)
	);
	if ( $existing ) {
		return; // jangan menimpa suntingan manual
	}
	$id = wp_insert_post(
		array(
			'post_type'    => 'layanan',
			'post_status'  => 'publish',
			'post_title'   => kitasku_service_title( $svc ),
			'post_name'    => kitasku_service_slug( $svc ),
			'post_excerpt' => kitasku_service_excerpt( $svc ),
			'post_content' => '',
		)
	);
	if ( $id && ! is_wp_error( $id ) ) {
		update_post_meta( $id, '_kitasku_code', $code );
		wp_set_object_terms( $id, $svc['cat'], 'kategori_layanan' );
		if ( ! empty( $svc['kw'] ) ) {
			update_post_meta( $id, '_kseo_focus', $svc['kw'] );
		}
		if ( ! empty( $svc['popular'] ) ) {
			update_post_meta( $id, '_kitasku_popular', 1 );
		}
	}
}

function kitasku_seed_menus() {
	$loc = get_nav_menu_locations();
	if ( ! wp_get_nav_menu_object( 'Menu Utama' ) ) {
		$mid = wp_create_nav_menu( 'Menu Utama' );
		if ( ! is_wp_error( $mid ) ) {
			$items = array(
				array( 'Layanan', get_post_type_archive_link( 'layanan' ) ),
				array( 'Digital Nomad E33G', kitasku_url_by_code( 'E33G' ) ),
				array( 'KITAS Investor', kitasku_url_by_code( 'E28A' ) ),
				array( 'KITAS Pasangan WNI', kitasku_url_by_code( 'E31A' ) ),
				array( 'Berita', home_url( '/blog/' ) ),
				array( 'Kontak', home_url( '/kontak/' ) ),
			);
			foreach ( $items as $it ) {
				if ( $it[1] ) {
					wp_update_nav_menu_item( $mid, 0, array( 'menu-item-title' => $it[0], 'menu-item-url' => $it[1], 'menu-item-status' => 'publish' ) );
				}
			}
			if ( empty( $loc['primary'] ) ) {
				$loc['primary'] = $mid;
			}
		}
	}
	if ( ! wp_get_nav_menu_object( 'Menu Footer' ) ) {
		$fid = wp_create_nav_menu( 'Menu Footer' );
		if ( ! is_wp_error( $fid ) ) {
			foreach ( array( 'tentang-kami' => 'Tentang Kami', 'faq' => 'FAQ', 'kebijakan-privasi' => 'Kebijakan Privasi', 'syarat-ketentuan' => 'Syarat & Ketentuan', 'disclaimer' => 'Disclaimer' ) as $slug => $label ) {
				wp_update_nav_menu_item( $fid, 0, array( 'menu-item-title' => $label, 'menu-item-url' => home_url( '/' . $slug . '/' ), 'menu-item-status' => 'publish' ) );
			}
			if ( empty( $loc['footer'] ) ) {
				$loc['footer'] = $fid;
			}
		}
	}
	set_theme_mod( 'nav_menu_locations', $loc );
}

function kitasku_url_by_code( $code ) {
	$q = get_posts(
		array(
			'post_type'      => 'layanan',
			'meta_key'       => '_kitasku_code',
			'meta_value'     => $code,
			'fields'         => 'ids',
			'posts_per_page' => 1,
		)
	);
	return $q ? get_permalink( $q[0] ) : '';
}

function kitasku_seed_options() {
	// Permalink rapi hanya jika masih default.
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	// Halaman depan: hanya jika masih "latest posts".
	if ( 'posts' === get_option( 'show_on_front' ) ) {
		$home = get_page_by_path( 'beranda' );
		$blog = get_page_by_path( 'blog' );
		if ( $home ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $home->ID );
			if ( $blog ) {
				update_option( 'page_for_posts', $blog->ID );
			}
		}
	}
	// Pastikan situs boleh diindeks mesin pencari.
	update_option( 'blog_public', 1 );
	$name = get_option( 'blogname' );
	if ( ! $name || 'Just another WordPress site' === get_option( 'blogdescription' ) || ! get_option( 'blogdescription' ) ) {
		update_option( 'blogdescription', 'Jasa Visa, KITAS & KITAP Indonesia — transparan, resmi, terpercaya' );
	}
	if ( ! $name || in_array( $name, array( 'WordPress', 'My Blog' ), true ) ) {
		update_option( 'blogname', 'Kitasku' );
	}
}

/**
 * Shortcode katalog & FAQ (dipakai oleh halaman otomatis).
 */
add_shortcode(
	'kitasku_faq',
	function () {
		$cur = kitasku_curated();
		$out = '<div class="k-faq">';
		foreach ( $cur['faq_global'] as $f ) {
			$out .= '<details class="k-faq__item"><summary>' . esc_html( $f[0] ) . '</summary><div>' . wp_kses_post( wpautop( $f[1] ) ) . '</div></details>';
		}
		return $out . '</div>';
	}
);

add_shortcode(
	'kitasku_catalog',
	function () {
		return '<p>Telusuri seluruh <a href="' . esc_url( get_post_type_archive_link( 'layanan' ) ) . '">katalog layanan visa &amp; izin tinggal</a>.</p>';
	}
);


/**
 * Artikel panduan (create-if-missing berdasarkan slug) + perbaikan tautan internal /blog/slug/.
 */
function kitasku_term_id( $name, $tax = 'category' ) {
	$t = term_exists( $name, $tax );
	if ( ! $t ) {
		$t = wp_insert_term( $name, $tax );
	}
	return is_wp_error( $t ) ? 0 : (int) ( is_array( $t ) ? $t['term_id'] : $t );
}

function kitasku_seed_posts() {
	$arts = require KITASKU_CORE_DIR . 'data/articles.php';
	$admin = get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID', 'orderby' => 'ID' ) );
	$new   = array();
	foreach ( $arts as $a ) {
		if ( get_page_by_path( $a['slug'], OBJECT, 'post' ) ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'     => 'post',
				'post_status'   => ( ! empty( $a['needs_fees'] ) && ! kitasku_show_fees() ) ? 'draft' : 'publish',
				'post_name'     => $a['slug'],
				'post_title'    => $a['title'],
				'post_excerpt'  => $a['excerpt'],
				'post_content'  => $a['content'],
				'post_author'   => $admin ? (int) $admin[0] : 0,
				'post_category' => array_filter( array( kitasku_term_id( $a['cat'] ) ) ),
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			$new[] = $id;
			if ( ! empty( $a['needs_fees'] ) ) {
				update_post_meta( $id, '_kitasku_needs_fees', 1 );
			}
			if ( ! empty( $a['kw'] ) ) {
				update_post_meta( $id, '_kseo_focus', $a['kw'] );
			}
		}
	}
	// Pass kedua: ubah /blog/slug/ menjadi permalink asli (aman untuk struktur permalink apa pun).
	foreach ( $new as $id ) {
		$c = get_post_field( 'post_content', $id );
		$c = preg_replace_callback(
			'#href="/blog/([a-z0-9-]+)/"#',
			function ( $m ) {
				$p = get_page_by_path( $m[1], OBJECT, 'post' );
				return 'href="' . esc_url( $p ? get_permalink( $p ) : home_url( '/blog/' ) ) . '"';
			},
			$c
		);
		wp_update_post( array( 'ID' => $id, 'post_content' => $c ) );
	}
}
