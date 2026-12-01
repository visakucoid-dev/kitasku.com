<?php
/**
 * Ditampilkan bila plugin Kitasku Core belum aktif.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
status_header( 503 );
header( 'Retry-After: 300' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo( 'charset' ); ?>"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><title>Situs sedang disiapkan</title>
<style>body{font-family:system-ui,sans-serif;display:grid;place-items:center;min-height:100vh;margin:0;background:#0B1B3A;color:#fff;text-align:center;padding:1rem}main{max-width:32rem}h1{font-family:Georgia,serif}</style></head>
<body><main><h1>Situs sedang disiapkan</h1><p>Kami sedang menyelesaikan pembaruan. Silakan kembali beberapa saat lagi.</p></main></body></html>
