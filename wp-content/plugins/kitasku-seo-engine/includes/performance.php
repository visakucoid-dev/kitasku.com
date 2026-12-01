<?php
/**
 * Performa & keamanan header: .htaccess (kompresi, cache browser, header keamanan) + pembersihan <head>.
 * Aman: hanya menulis di dalam blok bertanda "Kitasku SEO"; dilewati jika file tidak dapat ditulis.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function kseo_htaccess_rules() {
	return array(
		'<IfModule mod_deflate.c>',
		'  AddOutputFilterByType DEFLATE text/html text/plain text/css text/xml application/xml application/xhtml+xml application/javascript application/json application/ld+json image/svg+xml font/ttf font/otf',
		'</IfModule>',
		'<IfModule mod_expires.c>',
		'  ExpiresActive On',
		'  ExpiresByType image/png "access plus 1 year"',
		'  ExpiresByType image/jpeg "access plus 1 year"',
		'  ExpiresByType image/webp "access plus 1 year"',
		'  ExpiresByType image/avif "access plus 1 year"',
		'  ExpiresByType image/svg+xml "access plus 1 year"',
		'  ExpiresByType font/woff2 "access plus 1 year"',
		'  ExpiresByType text/css "access plus 1 year"',
		'  ExpiresByType application/javascript "access plus 1 year"',
		'  ExpiresByType image/x-icon "access plus 1 year"',
		'</IfModule>',
		'<IfModule mod_headers.c>',
		'  Header always set X-Content-Type-Options "nosniff"',
		'  Header always set Referrer-Policy "strict-origin-when-cross-origin"',
		'  Header always set X-Frame-Options "SAMEORIGIN"',
		'  Header always set Permissions-Policy "camera=(), microphone=(), geolocation=()"',
		'  <FilesMatch "\.(css|js|png|jpe?g|webp|avif|svg|woff2|ico)$">',
		'    Header set Cache-Control "public, max-age=31536000, immutable"',
		'  </FilesMatch>',
		'</IfModule>',
		'Options -Indexes',
	);
}

function kseo_write_htaccess() {
	if ( ! function_exists( 'insert_with_markers' ) ) {
		require_once ABSPATH . 'wp-admin/includes/misc.php';
	}
	if ( ! function_exists( 'get_home_path' ) ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
	}
	$file = get_home_path() . '.htaccess';
	// Hanya server Apache/LiteSpeed (Rumahweb memakai cPanel/LiteSpeed) yang memakai .htaccess.
	$software = isset( $_SERVER['SERVER_SOFTWARE'] ) ? strtolower( wp_unslash( $_SERVER['SERVER_SOFTWARE'] ) ) : ''; // phpcs:ignore WordPress.Security
	if ( $software && false === strpos( $software, 'apache' ) && false === strpos( $software, 'litespeed' ) ) {
		return false;
	}
	if ( ! file_exists( $file ) || ! is_writable( $file ) ) {
		return false;
	}
	return (bool) insert_with_markers( $file, 'Kitasku SEO', kseo_htaccess_rules() );
}

function kseo_remove_htaccess() {
	if ( ! function_exists( 'insert_with_markers' ) ) {
		require_once ABSPATH . 'wp-admin/includes/misc.php';
	}
	if ( ! function_exists( 'get_home_path' ) ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
	}
	$file = get_home_path() . '.htaccess';
	if ( file_exists( $file ) && is_writable( $file ) ) {
		insert_with_markers( $file, 'Kitasku SEO', array() );
	}
}

/**
 * Pembersihan <head> & header HTTP yang tidak perlu.
 */
add_action(
	'init',
	function () {
		remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
		remove_action( 'wp_head', 'rest_output_link_wp_head' );
		remove_action( 'template_redirect', 'rest_output_link_header', 11 );
		remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10 );
	}
);

// Matikan XML-RPC (vektor serangan brute-force umum; tidak dipakai situs ini).
add_filter( 'xmlrpc_enabled', '__return_false' );

// Sembunyikan versi WP di feed.
add_filter( 'the_generator', '__return_empty_string' );

// Hindari enumerasi pengguna lewat ?author=1 dan REST users untuk tamu.
add_action(
	'template_redirect',
	function () {
		if ( is_author() && ! is_user_logged_in() ) {
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	}
);
add_filter(
	'rest_endpoints',
	function ( $e ) {
		if ( ! is_user_logged_in() ) {
			unset( $e['/wp/v2/users'], $e['/wp/v2/users/(?P<id>[\d]+)'] );
		}
		return $e;
	}
);
