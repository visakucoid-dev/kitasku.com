<?php
/**
 * Updater GitHub Releases untuk plugin & tema Kitasku → pembaruan otomatis di WordPress.
 *
 * Alur: push ke GitHub → CI membangun ZIP & membuat Release → situs WordPress mengecek rilis
 * terbaru (cache 6 jam) → pembaruan dipasang otomatis (auto-update diaktifkan untuk paket Kitasku).
 *
 * Konfigurasi (opsional, di wp-config.php):
 *   define( 'KITASKU_GH_REPO',  'pemilik/nama-repo' );  // wajib agar aktif
 *   define( 'KITASKU_GH_TOKEN', 'ghp_xxx' );            // hanya jika repo PRIVAT (token read-only)
 * Atau isi opsi `kitasku_gh_repo`. Tanpa repo, updater diam (tidak melakukan apa pun).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Kitasku_GH_Updater {

	const PLUGINS = array(
		'kitasku-core/kitasku-core.php'                   => 'kitasku-core',
		'kitasku-seo-engine/kitasku-seo-engine.php'       => 'kitasku-seo-engine',
		'kitasku-visa-updates/kitasku-visa-updates.php'   => 'kitasku-visa-updates',
	);
	const THEME   = 'kitasku';

	public static function init() {
		add_filter( 'pre_set_site_transient_update_plugins', array( __CLASS__, 'check_plugins' ) );
		add_filter( 'pre_set_site_transient_update_themes', array( __CLASS__, 'check_theme' ) );
		add_filter( 'auto_update_plugin', array( __CLASS__, 'auto_plugin' ), 10, 2 );
		add_filter( 'auto_update_theme', array( __CLASS__, 'auto_theme' ), 10, 2 );
		add_filter( 'http_request_args', array( __CLASS__, 'auth_header' ), 10, 2 );
	}

	public static function repo() {
		if ( defined( 'KITASKU_GH_REPO' ) && KITASKU_GH_REPO ) {
			return KITASKU_GH_REPO;
		}
		return (string) apply_filters( 'kitasku_gh_repo', get_option( 'kitasku_gh_repo', '' ) );
	}

	private static function token() {
		return defined( 'KITASKU_GH_TOKEN' ) ? KITASKU_GH_TOKEN : '';
	}

	public static function auth_header( $args, $url ) {
		$t = self::token();
		if ( $t && 0 === strpos( $url, 'https://api.github.com/repos/' ) ) {
			$args['headers']['Authorization'] = 'Bearer ' . $t;
			if ( false !== strpos( $url, '/releases/assets/' ) ) {
				$args['headers']['Accept'] = 'application/octet-stream';
			}
		}
		return $args;
	}

	private static function release() {
		$repo = self::repo();
		if ( ! $repo || ! preg_match( '#^[\w.-]+/[\w.-]+$#', $repo ) ) {
			return null;
		}
		$cached = get_transient( 'kitasku_gh_release' );
		if ( false !== $cached ) {
			return $cached ?: null;
		}
		$res = wp_remote_get(
			'https://api.github.com/repos/' . $repo . '/releases/latest',
			array(
				'timeout' => 10,
				'headers' => array( 'Accept' => 'application/vnd.github+json', 'User-Agent' => 'Kitasku-Updater' ),
			)
		);
		$rel = null;
		if ( ! is_wp_error( $res ) && 200 === (int) wp_remote_retrieve_response_code( $res ) ) {
			$json = json_decode( wp_remote_retrieve_body( $res ), true );
			if ( is_array( $json ) && ! empty( $json['tag_name'] ) ) {
				$rel = $json;
			}
		}
		set_transient( 'kitasku_gh_release', $rel ?: 0, 6 * HOUR_IN_SECONDS );
		return $rel;
	}

	private static function package_url( $rel, $asset_name ) {
		foreach ( (array) $rel['assets'] as $a ) {
			if ( isset( $a['name'] ) && $a['name'] === $asset_name . '.zip' ) {
				return self::token() ? $a['url'] : $a['browser_download_url'];
			}
		}
		return '';
	}

	public static function check_plugins( $transient ) {
		if ( empty( $transient->checked ) ) {
			return $transient;
		}
		$rel = self::release();
		if ( ! $rel ) {
			return $transient;
		}
		$new = ltrim( $rel['tag_name'], 'vV' );
		foreach ( self::PLUGINS as $file => $slug ) {
			if ( ! isset( $transient->checked[ $file ] ) ) {
				continue;
			}
			$pkg = self::package_url( $rel, $slug );
			if ( $pkg && version_compare( $new, $transient->checked[ $file ], '>' ) ) {
				$transient->response[ $file ] = (object) array(
					'slug'        => $slug,
					'plugin'      => $file,
					'new_version' => $new,
					'url'         => $rel['html_url'],
					'package'     => $pkg,
				);
			}
		}
		return $transient;
	}

	public static function check_theme( $transient ) {
		if ( empty( $transient->checked ) || ! isset( $transient->checked[ self::THEME ] ) ) {
			return $transient;
		}
		$rel = self::release();
		if ( ! $rel ) {
			return $transient;
		}
		$new = ltrim( $rel['tag_name'], 'vV' );
		$pkg = self::package_url( $rel, self::THEME );
		if ( $pkg && version_compare( $new, $transient->checked[ self::THEME ], '>' ) ) {
			$transient->response[ self::THEME ] = array(
				'theme'       => self::THEME,
				'new_version' => $new,
				'url'         => $rel['html_url'],
				'package'     => $pkg,
			);
		}
		return $transient;
	}

	public static function auto_plugin( $update, $item ) {
		if ( isset( $item->plugin ) && isset( self::PLUGINS[ $item->plugin ] ) ) {
			return true;
		}
		return $update;
	}

	public static function auto_theme( $update, $item ) {
		if ( isset( $item->theme ) && self::THEME === $item->theme ) {
			return true;
		}
		return $update;
	}
}

Kitasku_GH_Updater::init();
