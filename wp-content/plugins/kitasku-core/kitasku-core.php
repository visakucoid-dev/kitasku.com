<?php
/**
 * Plugin Name:       Kitasku Core
 * Plugin URI:        https://kitasku.com
 * Description:       Inti situs kitasku.com: katalog layanan visa/KITAS/KITAP lengkap (data resmi Imigrasi), pengaturan bisnis, formulir konsultasi (lead), dan setup otomatis (halaman, menu, beranda) tanpa konfigurasi manual.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Kitasku
 * License:           GPL-2.0-or-later
 * Text Domain:       kitasku
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KITASKU_CORE_VERSION', '1.0.0' );
define( 'KITASKU_CORE_FILE', __FILE__ );
define( 'KITASKU_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'KITASKU_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once KITASKU_CORE_DIR . 'includes/helpers.php';
require_once KITASKU_CORE_DIR . 'includes/post-types.php';
require_once KITASKU_CORE_DIR . 'includes/settings.php';
require_once KITASKU_CORE_DIR . 'includes/lead.php';
require_once KITASKU_CORE_DIR . 'includes/data-shortcodes.php';
require_once KITASKU_CORE_DIR . 'includes/seeder.php';
require_once KITASKU_CORE_DIR . 'includes/updater.php';

register_activation_hook( __FILE__, 'kitasku_core_activate' );
register_deactivation_hook( __FILE__, 'kitasku_core_deactivate' );

/**
 * Aktivasi: daftarkan CPT, jadwalkan setup otomatis (non-destruktif).
 */
function kitasku_core_activate() {
	kitasku_register_post_types();
	flush_rewrite_rules();
	if ( ! get_option( 'kitasku_seed_state' ) ) {
		update_option( 'kitasku_seed_state', array( 'stage' => 'pages', 'offset' => 0, 'done' => false ), false );
	}
	if ( ! wp_next_scheduled( 'kitasku_seed_tick' ) ) {
		wp_schedule_single_event( time() + 5, 'kitasku_seed_tick' );
	}
}

function kitasku_core_deactivate() {
	wp_clear_scheduled_hook( 'kitasku_seed_tick' );
	flush_rewrite_rules();
}
