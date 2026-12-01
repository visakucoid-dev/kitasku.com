<?php
/**
 * Kitasku theme bootstrap.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KITASKU_THEME_VERSION', '1.0.0' );
define( 'KITASKU_THEME_DIR', get_template_directory() );
define( 'KITASKU_THEME_URI', get_template_directory_uri() );

/*
 * Tema memakai fungsi dari plugin Kitasku Core. Bila plugin belum aktif, tampilkan halaman
 * peringatan (bukan fatal error) dan beri tahu admin. Tema TIDAK mendefinisikan ulang fungsi
 * plugin, agar aktivasi plugin sesudah tema aktif tidak bentrok.
 */
add_filter(
	'template_include',
	function ( $template ) {
		if ( ! function_exists( 'kitasku_opt' ) ) {
			return KITASKU_THEME_DIR . '/inc/plugin-missing.php';
		}
		return $template;
	},
	99
);
add_action(
	'admin_notices',
	function () {
		if ( ! function_exists( 'kitasku_opt' ) && current_user_can( 'activate_plugins' ) ) {
			echo '<div class="notice notice-warning"><p><strong>Tema Kitasku</strong> membutuhkan plugin <strong>Kitasku Core</strong>. Aktifkan plugin tersebut agar situs tampil lengkap.</p></div>';
		}
	}
);

require_once KITASKU_THEME_DIR . '/inc/template-tags.php';

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'kitasku', KITASKU_THEME_DIR . '/languages' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'custom-logo', array( 'height' => 64, 'width' => 220, 'flex-width' => true, 'flex-height' => true ) );
		register_nav_menus(
			array(
				'primary' => 'Menu Utama',
				'footer'  => 'Menu Footer',
			)
		);
		add_image_size( 'k-card', 720, 450, true );
		add_image_size( 'k-hero', 1600, 900, true );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$css = KITASKU_THEME_DIR . '/assets/css/main.css';
		$js  = KITASKU_THEME_DIR . '/assets/js/main.js';
		wp_enqueue_style( 'kitasku', KITASKU_THEME_URI . '/assets/css/main.css', array(), file_exists( $css ) ? filemtime( $css ) : KITASKU_THEME_VERSION );
		wp_enqueue_script(
			'kitasku',
			KITASKU_THEME_URI . '/assets/js/main.js',
			array(),
			file_exists( $js ) ? filemtime( $js ) : KITASKU_THEME_VERSION,
			array( 'strategy' => 'defer', 'in_footer' => true )
		);
	}
);

/* Favicon & ikon (bila belum diatur di Customizer). */
add_action(
	'wp_head',
	function () {
		if ( has_site_icon() ) {
			return;
		}
		$u = KITASKU_THEME_URI . '/assets/img/';
		echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( $u . 'favicon-32.png' ) . '">' . "\n";
		echo '<link rel="icon" type="image/png" sizes="192x192" href="' . esc_url( $u . 'favicon-192.png' ) . '">' . "\n";
		echo '<link rel="apple-touch-icon" href="' . esc_url( $u . 'apple-touch-icon.png' ) . '">' . "\n";
		echo '<meta name="theme-color" content="#0B1B3A">' . "\n";
	},
	2
);

/* Arsip layanan: tampilkan semua dalam satu halaman, terurut. */
add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( is_admin() || ! $q->is_main_query() ) {
			return;
		}
		if ( $q->is_post_type_archive( 'layanan' ) || $q->is_tax( 'kategori_layanan' ) ) {
			$q->set( 'posts_per_page', -1 );
			$q->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
			$q->set( 'no_found_rows', true );
		}
		if ( $q->is_search() && ! $q->get( 'post_type' ) ) {
			$q->set( 'post_type', array( 'layanan', 'post', 'page' ) );
		}
	}
);

add_filter(
	'excerpt_more',
	function () {
		return '…';
	}
);

add_filter(
	'body_class',
	function ( $c ) {
		if ( is_singular( 'layanan' ) ) {
			$c[] = 'has-sticky-cta';
		}
		return $c;
	}
);

/* Hapus bloat bawaan WordPress yang memperlambat halaman. */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
add_filter(
	'wp_resource_hints',
	function ( $urls, $relation ) {
		return ( 'dns-prefetch' === $relation ) ? array() : $urls;
	},
	10,
	2
);
