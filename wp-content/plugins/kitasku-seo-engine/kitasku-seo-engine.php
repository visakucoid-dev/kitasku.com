<?php
/**
 * Plugin Name:       Kitasku SEO Engine
 * Plugin URI:        https://kitasku.com
 * Description:       Mesin SEO otomatis tanpa konfigurasi: meta & Open Graph, schema JSON-LD (Organization, Service, FAQ, Breadcrumb, Article), sitemap XML + llms.txt, IndexNow (Bing, Yandex, Seznam, Naver, Yep), auto internal link, auto alt gambar, 404 monitor + redirect cerdas, header performa & keamanan. Bekerja di hosting WordPress apa pun (termasuk Rumahweb) tanpa mengubah DNS.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Kitasku
 * License:           GPL-2.0-or-later
 * Text Domain:       kitasku-seo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KSEO_VERSION', '1.0.0' );
define( 'KSEO_FILE', __FILE__ );
define( 'KSEO_DIR', plugin_dir_path( __FILE__ ) );
define( 'KSEO_URL', plugin_dir_url( __FILE__ ) );

require_once KSEO_DIR . 'includes/core.php';
require_once KSEO_DIR . 'includes/meta.php';
require_once KSEO_DIR . 'includes/schema.php';
require_once KSEO_DIR . 'includes/sitemap.php';
require_once KSEO_DIR . 'includes/indexnow.php';
require_once KSEO_DIR . 'includes/content.php';
require_once KSEO_DIR . 'includes/performance.php';
require_once KSEO_DIR . 'includes/monitor404.php';
require_once KSEO_DIR . 'includes/analysis.php';
if ( is_admin() ) {
	require_once KSEO_DIR . 'includes/admin.php';
}

register_activation_hook( __FILE__, 'kseo_activate' );
register_deactivation_hook( __FILE__, 'kseo_deactivate' );

function kseo_activate() {
	kseo_indexnow_key(); // buat kunci IndexNow
	if ( kseo_opt( 'enable_htaccess' ) ) {
		kseo_write_htaccess();
	}
	update_option( 'blog_public', 1 );
	if ( ! wp_next_scheduled( 'kseo_weekly' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'weekly', 'kseo_weekly' );
	}
	set_transient( 'kseo_activated', 1, 60 );
}

function kseo_deactivate() {
	wp_clear_scheduled_hook( 'kseo_weekly' );
	wp_clear_scheduled_hook( 'kseo_indexnow_flush' );
	kseo_remove_htaccess();
}
