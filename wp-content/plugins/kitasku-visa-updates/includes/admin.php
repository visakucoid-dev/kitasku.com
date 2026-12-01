<?php
/**
 * Admin: Alat → Update Visa Kitasku (status & tombol manual opsional).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'admin_menu',
	function () {
		add_management_page( 'Update Visa Kitasku', 'Update Visa Kitasku', 'manage_options', 'kitasku-updates', 'kvu_render_admin' );
	}
);

add_action(
	'admin_init',
	function () {
		register_setting( 'kvu_group', 'kvu_autopublish', array( 'type' => 'integer', 'sanitize_callback' => function ( $v ) {
			return empty( $v ) ? 0 : 1;
		}, 'default' => 1 ) );
	}
);

add_action(
	'admin_post_kvu_run',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'kvu_run' ) ) {
			wp_die( 'Tidak diizinkan.' );
		}
		$what = isset( $_POST['what'] ) ? sanitize_key( wp_unslash( $_POST['what'] ) ) : '';
		$msg  = '';
		if ( 'sync' === $what ) {
			delete_transient( 'kvu_lock' );
			$n   = kvu_sync_batch( 6, true );
			$msg = 'sync-' . $n;
		} elseif ( 'digest' === $what ) {
			$id  = kvu_build_digest( true );
			$msg = $id ? 'digest-ok' : 'digest-none';
		}
		wp_safe_redirect( add_query_arg( array( 'page' => 'kitasku-updates', 'kvu' => $msg ), admin_url( 'tools.php' ) ) );
		exit;
	}
);

function kvu_render_admin() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$msg = isset( $_GET['kvu'] ) ? sanitize_text_field( wp_unslash( $_GET['kvu'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	echo '<div class="wrap"><h1>Update Visa Kitasku</h1>';
	if ( 0 === strpos( $msg, 'sync-' ) ) {
		echo '<div class="notice notice-success"><p>' . (int) substr( $msg, 5 ) . ' kode visa disinkronkan.</p></div>';
	} elseif ( 'digest-ok' === $msg ) {
		echo '<div class="notice notice-success"><p>Ringkasan kabar dibuat.</p></div>';
	} elseif ( 'digest-none' === $msg ) {
		echo '<div class="notice notice-info"><p>Belum ada cukup berita relevan baru (minimal 3) — tidak ada posting dibuat.</p></div>';
	}

	$ids   = get_posts( array( 'post_type' => 'layanan', 'post_status' => 'publish', 'posts_per_page' => 400, 'fields' => 'ids', 'meta_key' => '_kitasku_official_checked', 'no_found_rows' => true ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	$fresh = 0;
	$err   = 0;
	foreach ( $ids as $id ) {
		if ( time() - (int) get_post_meta( $id, '_kitasku_official_checked', true ) < KVU_RECHECK_SEC ) {
			$fresh++;
		}
		if ( get_post_meta( $id, '_kitasku_official_error', true ) ) {
			$err++;
		}
	}
	$last = (array) get_option( 'kvu_last_run', array() );
	$next = wp_next_scheduled( 'kvu_sync_batch' );
	$nd   = wp_next_scheduled( 'kvu_weekly_digest' );

	echo '<p>Data resmi disinkronkan <strong>otomatis</strong> oleh WP-Cron (setiap jam, beberapa kode per putaran, tiap kode dicek ulang ≤ 3 hari). Tidak perlu tindakan apa pun.</p>';
	echo '<table class="widefat striped" style="max-width:760px"><tbody>';
	echo '<tr><td>Kode yang dicek dalam 3 hari terakhir</td><td><strong>' . (int) $fresh . '</strong></td></tr>';
	echo '<tr><td>Kode dengan error terakhir</td><td>' . (int) $err . '</td></tr>';
	echo '<tr><td>Putaran sinkron terakhir</td><td>' . ( ! empty( $last['t'] ) ? esc_html( wp_date( 'j M Y H:i', $last['t'] ) ) . ' (' . (int) $last['n'] . ' kode)' : '—' ) . '</td></tr>';
	echo '<tr><td>Putaran berikutnya</td><td>' . ( $next ? esc_html( wp_date( 'j M Y H:i', $next ) ) : '—' ) . '</td></tr>';
	echo '<tr><td>Ringkasan kabar berikutnya</td><td>' . ( $nd ? esc_html( wp_date( 'j M Y H:i', $nd ) ) : '—' ) . '</td></tr>';
	echo '</tbody></table>';

	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="margin:16px 0">';
	wp_nonce_field( 'kvu_run' );
	echo '<input type="hidden" name="action" value="kvu_run"><button class="button" name="what" value="sync">Sinkronkan 6 kode sekarang</button> <button class="button" name="what" value="digest">Buat ringkasan kabar sekarang</button></form>';

	echo '<form method="post" action="options.php">';
	settings_fields( 'kvu_group' );
	echo '<label><input type="checkbox" name="kvu_autopublish" value="1" ' . checked( (int) get_option( 'kvu_autopublish', 1 ), 1, false ) . '> Terbitkan artikel otomatis (jika dimatikan, dibuat sebagai draf untuk ditinjau)</label>';
	submit_button( 'Simpan', 'secondary' );
	echo '</form>';

	$log = (array) get_option( 'kvu_change_log', array() );
	if ( $log ) {
		echo '<h2>Perubahan data resmi terdeteksi</h2><table class="widefat striped" style="max-width:760px"><thead><tr><th>Waktu</th><th>Kode</th><th>Bagian berubah</th></tr></thead><tbody>';
		foreach ( $log as $r ) {
			echo '<tr><td>' . esc_html( wp_date( 'j M Y H:i', $r['t'] ) ) . '</td><td>' . esc_html( $r['code'] ) . '</td><td>' . esc_html( implode( ', ', $r['fields'] ) ) . '</td></tr>';
		}
		echo '</tbody></table>';
	}
	echo '</div>';
}
