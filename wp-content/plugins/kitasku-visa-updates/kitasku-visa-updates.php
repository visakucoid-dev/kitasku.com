<?php
/**
 * Plugin Name:       Kitasku Visa Updates
 * Plugin URI:        https://kitasku.com
 * Description:       Sinkronisasi otomatis data resmi visa/KITAS dari imigrasi.go.id (biaya PNBP, masa tinggal, syarat, proses). Mendeteksi perubahan dan otomatis menerbitkan artikel "Pembaruan" berbasis fakta (sebelum → sesudah), plus ringkasan kabar imigrasi mingguan dengan tautan ke sumber. Tanpa pengaturan, berjalan via WP-Cron.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Kitasku
 * License:           GPL-2.0-or-later
 * Text Domain:       kitasku-updates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KVU_VERSION', '1.0.0' );
define( 'KVU_FILE', __FILE__ );
define( 'KVU_DIR', plugin_dir_path( __FILE__ ) );

require_once KVU_DIR . 'includes/parser.php';
require_once KVU_DIR . 'includes/sync.php';
require_once KVU_DIR . 'includes/changes.php';
require_once KVU_DIR . 'includes/news.php';
if ( is_admin() ) {
	require_once KVU_DIR . 'includes/admin.php';
}

register_activation_hook( __FILE__, 'kvu_activate' );
register_deactivation_hook( __FILE__, 'kvu_deactivate' );

function kvu_activate() {
	if ( ! wp_next_scheduled( 'kvu_sync_batch' ) ) {
		wp_schedule_event( time() + 300, 'hourly', 'kvu_sync_batch' );
	}
	if ( ! wp_next_scheduled( 'kvu_weekly_digest' ) ) {
		// Senin dini hari waktu situs.
		$next = strtotime( 'next monday 03:00', current_time( 'timestamp' ) ) - (int) ( get_option( 'gmt_offset' ) * HOUR_IN_SECONDS );
		wp_schedule_event( $next, 'kvu_twice_weekly', 'kvu_weekly_digest' );
	}
}

function kvu_deactivate() {
	wp_clear_scheduled_hook( 'kvu_sync_batch' );
	wp_clear_scheduled_hook( 'kvu_weekly_digest' );
}

add_filter(
	'cron_schedules',
	function ( $s ) {
		if ( ! isset( $s['weekly'] ) ) {
			$s['weekly'] = array( 'interval' => WEEK_IN_SECONDS, 'display' => 'Mingguan' );
		}
		// 2× seminggu; posting baru hanya dibuat bila ada >= 3 berita relevan yang belum pernah dimuat.
		$s['kvu_twice_weekly'] = array( 'interval' => (int) ( 3.5 * DAY_IN_SECONDS ), 'display' => '2x seminggu' );
		return $s;
	}
);

/**
 * Pastikan jadwal ada walau plugin di-update tanpa re-aktivasi.
 */
add_action(
	'init',
	function () {
		if ( ! wp_next_scheduled( 'kvu_sync_batch' ) ) {
			wp_schedule_event( time() + 300, 'hourly', 'kvu_sync_batch' );
		}
		if ( 'kvu_twice_weekly' !== wp_get_schedule( 'kvu_weekly_digest' ) ) {
			wp_clear_scheduled_hook( 'kvu_weekly_digest' );
			wp_schedule_event( time() + DAY_IN_SECONDS, 'kvu_twice_weekly', 'kvu_weekly_digest' );
		}
	}
);
