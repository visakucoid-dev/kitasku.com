<?php
/**
 * Admin: halaman status & pengaturan (Settings → Kitasku SEO) + metabox SEO per konten.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'admin_menu',
	function () {
		add_options_page( 'Kitasku SEO', 'Kitasku SEO', 'manage_options', 'kitasku-seo', 'kseo_render_admin' );
	}
);

add_action(
	'admin_init',
	function () {
		register_setting(
			'kseo_group',
			'kseo_settings',
			array(
				'type'              => 'array',
				'sanitize_callback' => function ( $in ) {
					$out = array();
					foreach ( kseo_defaults() as $k => $def ) {
						if ( is_int( $def ) ) {
							$out[ $k ] = empty( $in[ $k ] ) ? 0 : 1;
						} else {
							$out[ $k ] = isset( $in[ $k ] ) ? sanitize_text_field( wp_unslash( $in[ $k ] ) ) : $def;
						}
					}
					$out['default_og'] = isset( $in['default_og'] ) ? esc_url_raw( wp_unslash( $in['default_og'] ) ) : '';
					kseo_flush_sitemap_cache();
					return $out;
				},
			)
		);
	}
);

add_action(
	'admin_post_kseo_submit_all',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'kseo_submit_all' ) ) {
			wp_die( 'Tidak diizinkan.' );
		}
		$n = kseo_indexnow_submit_all();
		kseo_indexnow_flush();
		wp_safe_redirect( add_query_arg( array( 'page' => 'kitasku-seo', 'kseo_msg' => 'submitted-' . (int) $n ), admin_url( 'options-general.php' ) ) );
		exit;
	}
);

add_action(
	'admin_post_kseo_htaccess',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'kseo_htaccess' ) ) {
			wp_die( 'Tidak diizinkan.' );
		}
		$ok = kseo_write_htaccess();
		wp_safe_redirect( add_query_arg( array( 'page' => 'kitasku-seo', 'kseo_msg' => $ok ? 'ht-ok' : 'ht-fail' ), admin_url( 'options-general.php' ) ) );
		exit;
	}
);

function kseo_status_row( $ok, $label, $detail = '' ) {
	$icon = $ok ? '<span style="color:#0e9f6e">●</span>' : '<span style="color:#d9382f">●</span>';
	echo '<tr><td style="width:28px">' . $icon . '</td><td><strong>' . esc_html( $label ) . '</strong>' . ( $detail ? '<br><span class="description">' . wp_kses_post( $detail ) . '</span>' : '' ) . '</td></tr>';
}

function kseo_render_admin() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$msg = isset( $_GET['kseo_msg'] ) ? sanitize_text_field( wp_unslash( $_GET['kseo_msg'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	echo '<div class="wrap"><h1>Kitasku SEO Engine</h1>';
	if ( 0 === strpos( $msg, 'submitted-' ) ) {
		echo '<div class="notice notice-success"><p>' . (int) substr( $msg, 10 ) . ' URL dikirim ke IndexNow.</p></div>';
	} elseif ( 'ht-ok' === $msg ) {
		echo '<div class="notice notice-success"><p>Aturan performa & keamanan ditulis ke .htaccess.</p></div>';
	} elseif ( 'ht-fail' === $msg ) {
		echo '<div class="notice notice-warning"><p>.htaccess tidak dapat ditulis (server non-Apache/LiteSpeed atau file read-only). Tidak masalah — fitur lain tetap berjalan.</p></div>';
	}

	$key       = kseo_indexnow_key();
	$log       = (array) get_option( 'kseo_indexnow_log', array() );
	$last      = $log ? $log[0] : null;
	$robots    = file_exists( ABSPATH . 'robots.txt' );
	$sitemapok = kseo_on( 'sitemap' );

	echo '<h2>Status otomatis</h2><table class="widefat striped" style="max-width:860px"><tbody>';
	kseo_status_row( (bool) get_option( 'blog_public' ), 'Situs terbuka untuk mesin pencari', 'Pengaturan “Mencegah mesin pencari mengindeks” harus OFF.' );
	kseo_status_row( kseo_on( 'meta' ), 'Meta, canonical & Open Graph', kseo_conflict() ? 'Dinonaktifkan karena ' . esc_html( kseo_conflict() ) . ' aktif.' : 'Judul memuat tahun berjalan → otomatis segar setiap tahun.' );
	kseo_status_row( kseo_on( 'schema' ), 'Schema JSON-LD', 'Organization, WebSite, Service, Article, Breadcrumb, FAQPage.' );
	kseo_status_row( $sitemapok, 'Sitemap XML', $sitemapok ? '<a href="' . esc_url( home_url( '/sitemap.xml' ) ) . '" target="_blank">' . esc_html( home_url( '/sitemap.xml' ) ) . '</a>' : 'Nonaktif.' );
	kseo_status_row( ! $robots, 'robots.txt virtual', $robots ? 'Ada file robots.txt fisik di server yang menimpa aturan otomatis. Hapus/ganti agar sitemap & aturan Kitasku terbaca.' : '<a href="' . esc_url( home_url( '/robots.txt' ) ) . '" target="_blank">robots.txt</a> • <a href="' . esc_url( home_url( '/llms.txt' ) ) . '" target="_blank">llms.txt</a>' );
	kseo_status_row( kseo_opt( 'enable_indexnow' ), 'IndexNow (Bing, Yandex, Seznam, Naver, Yep)', $last ? 'Pengiriman terakhir: ' . esc_html( wp_date( 'j M Y H:i', $last['t'] ) ) . ' — ' . (int) $last['n'] . ' URL, respons ' . esc_html( (string) $last['code'] ) . ' (200/202 = diterima)' : 'Belum ada pengiriman. Otomatis berjalan saat konten dipublikasi.' );
	echo '</tbody></table>';

	echo '<p style="margin-top:14px"><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:inline">';
	wp_nonce_field( 'kseo_submit_all' );
	echo '<input type="hidden" name="action" value="kseo_submit_all"><button class="button button-primary">Kirim semua URL ke IndexNow sekarang</button></form> ';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:inline">';
	wp_nonce_field( 'kseo_htaccess' );
	echo '<input type="hidden" name="action" value="kseo_htaccess"><button class="button">Terapkan aturan performa (.htaccess)</button></form></p>';

	echo '<div class="notice notice-info inline" style="max-width:860px"><p><strong>Satu-satunya langkah di luar plugin (sekali saja):</strong> daftarkan <code>' . esc_html( home_url( '/sitemap.xml' ) ) . '</code> di <a href="https://search.google.com/search-console" target="_blank" rel="noopener">Google Search Console</a> dan <a href="https://www.bing.com/webmasters" target="_blank" rel="noopener">Bing Webmaster Tools</a>. Google tidak mendukung IndexNow, jadi verifikasi kepemilikan hanya dapat dilakukan pemilik situs (isi kode verifikasinya di bawah).</p></div>';

	// Pengaturan
	echo '<h2>Pengaturan</h2><form method="post" action="options.php">';
	settings_fields( 'kseo_group' );
	echo '<table class="form-table" role="presentation">';
	$toggles = array(
		'enable_meta'     => 'Meta, canonical, Open Graph',
		'enable_schema'   => 'Schema JSON-LD',
		'enable_sitemap'  => 'Sitemap XML + robots.txt',
		'enable_indexnow' => 'IndexNow otomatis',
		'enable_autolink' => 'Internal link otomatis',
		'enable_alt'      => 'Alt gambar otomatis',
		'enable_404'      => '404 monitor + redirect cerdas',
		'enable_htaccess' => 'Aturan performa & keamanan .htaccess',
		'enable_ai_bots'  => 'Izinkan crawler AI + llms.txt (GEO)',
		'title_year'      => 'Sertakan tahun berjalan di judul',
		'force_override'  => 'Paksa override plugin SEO lain (tidak disarankan)',
	);
	foreach ( $toggles as $k => $label ) {
		printf( '<tr><th scope="row">%s</th><td><label><input type="checkbox" name="kseo_settings[%s]" value="1" %s> Aktif</label></td></tr>', esc_html( $label ), esc_attr( $k ), checked( (int) kseo_opt( $k ), 1, false ) );
	}
	$texts = array(
		'home_title'       => 'Judul beranda',
		'home_desc'        => 'Deskripsi beranda',
		'twitter'          => 'Username X/Twitter (tanpa @)',
		'google_verify'    => 'Kode verifikasi Google Search Console',
		'bing_verify'      => 'Kode verifikasi Bing Webmaster',
		'yandex_verify'    => 'Kode verifikasi Yandex Webmaster',
		'baidu_verify'     => 'Kode verifikasi Baidu',
		'pinterest_verify' => 'Kode verifikasi Pinterest',
		'default_og'       => 'URL gambar OG default (1200×630)',
	);
	foreach ( $texts as $k => $label ) {
		printf( '<tr><th scope="row"><label for="kseo_%1$s">%2$s</label></th><td><input id="kseo_%1$s" class="large-text" type="text" name="kseo_settings[%1$s]" value="%3$s"></td></tr>', esc_attr( $k ), esc_html( $label ), esc_attr( kseo_opt( $k ) ) );
	}
	echo '</table>';
	submit_button();
	echo '</form>';

	// 404 log
	$log404 = (array) get_option( 'kseo_404_log', array() );
	if ( $log404 ) {
		uasort( $log404, function ( $a, $b ) {
			return $b['n'] <=> $a['n'];
		} );
		echo '<h2>URL 404 terbanyak</h2><table class="widefat striped" style="max-width:860px"><thead><tr><th>Path</th><th>Hit</th><th>Terakhir</th></tr></thead><tbody>';
		foreach ( array_slice( $log404, 0, 25 ) as $r ) {
			echo '<tr><td><code>/' . esc_html( $r['p'] ) . '</code></td><td>' . (int) $r['n'] . '</td><td>' . esc_html( wp_date( 'j M H:i', $r['t'] ) ) . '</td></tr>';
		}
		echo '</tbody></table>';
	}
	echo '</div>';
}

/* ---------------- Metabox SEO per konten ---------------- */

add_action(
	'add_meta_boxes',
	function () {
		foreach ( array( 'post', 'page', 'layanan' ) as $pt ) {
			add_meta_box( 'kseo_box', 'Kitasku SEO', 'kseo_render_metabox', $pt, 'normal', 'high' );
		}
	}
);

function kseo_render_metabox( $post ) {
	wp_nonce_field( 'kseo_save', 'kseo_nonce' );
	$f   = get_post_meta( $post->ID, '_kseo_focus', true );
	$t   = get_post_meta( $post->ID, '_kseo_title', true );
	$d   = get_post_meta( $post->ID, '_kseo_desc', true );
	$ni  = get_post_meta( $post->ID, '_kseo_noindex', true );
	$nl  = get_post_meta( $post->ID, '_kseo_nolink', true );
	$an  = ( 'auto-draft' !== $post->post_status ) ? kseo_analyze_post( $post ) : null;
	echo '<p><label><strong>Kata kunci fokus</strong><br><input type="text" class="widefat" name="kseo_focus" value="' . esc_attr( $f ) . '" placeholder="mis. visa digital nomad indonesia"></label></p>';
	echo '<p><label><strong>Judul SEO</strong> <span class="description">(kosong = otomatis)</span><br><input type="text" class="widefat" name="kseo_title" value="' . esc_attr( $t ) . '" data-kseo-count="62"></label> <span class="description" data-kseo-out></span></p>';
	echo '<p><label><strong>Deskripsi meta</strong> <span class="description">(kosong = otomatis)</span><br><textarea class="widefat" rows="3" name="kseo_desc" data-kseo-count="160">' . esc_textarea( $d ) . '</textarea></label> <span class="description" data-kseo-out></span></p>';
	echo '<p><label><input type="checkbox" name="kseo_noindex" value="1" ' . checked( $ni, '1', false ) . '> Jangan indeks halaman ini (noindex, keluar dari sitemap)</label><br><label><input type="checkbox" name="kseo_nolink" value="1" ' . checked( $nl, '1', false ) . '> Matikan internal link otomatis pada konten ini</label></p>';
	if ( $an ) {
		echo '<hr><p><strong>Skor SEO: ' . (int) $an['score'] . '/100</strong></p><ul style="margin:0">';
		$col = array( 'good' => '#0e9f6e', 'warn' => '#d98a00', 'bad' => '#d9382f' );
		foreach ( $an['checks'] as $c ) {
			echo '<li><span style="color:' . esc_attr( $col[ $c[0] ] ) . '">●</span> ' . esc_html( $c[1] ) . ( $c[2] ? ' <span class="description">— ' . esc_html( $c[2] ) . '</span>' : '' ) . '</li>';
		}
		echo '</ul>';
	}
	?>
	<script>
	(function(){
		document.querySelectorAll('[data-kseo-count]').forEach(function(el){
			var out=el.closest('p').querySelector('[data-kseo-out]');var max=+el.getAttribute('data-kseo-count');
			function u(){var n=el.value.length;out.textContent=n+' / '+max;out.style.color=n>max?'#d9382f':'#646970';}
			el.addEventListener('input',u);u();
		});
	})();
	</script>
	<?php
}

add_action(
	'save_post',
	function ( $post_id ) {
		if ( ! isset( $_POST['kseo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kseo_nonce'] ) ), 'kseo_save' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$map = array(
			'_kseo_focus' => 'kseo_focus',
			'_kseo_title' => 'kseo_title',
			'_kseo_desc'  => 'kseo_desc',
		);
		foreach ( $map as $meta => $field ) {
			$v = isset( $_POST[ $field ] ) ? sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) : '';
			if ( '' === $v ) {
				delete_post_meta( $post_id, $meta );
			} else {
				update_post_meta( $post_id, $meta, $v );
			}
		}
		foreach ( array( '_kseo_noindex' => 'kseo_noindex', '_kseo_nolink' => 'kseo_nolink' ) as $meta => $field ) {
			if ( ! empty( $_POST[ $field ] ) ) {
				update_post_meta( $post_id, $meta, '1' );
			} else {
				delete_post_meta( $post_id, $meta );
			}
		}
	}
);

// Tautan cepat ke pengaturan di daftar plugin.
add_filter(
	'plugin_action_links_' . plugin_basename( KSEO_FILE ),
	function ( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=kitasku-seo' ) ) . '">Status &amp; Pengaturan</a>' );
		return $links;
	}
);
