<?php
/**
 * Uji parser data resmi terhadap HTML asli.
 * Jalankan:  php scripts/test-parser.php _research/E33G.html
 */
define( 'KVU_TESTING', true );
require __DIR__ . '/../wp-content/plugins/kitasku-visa-updates/includes/parser.php';

$file = $argv[1] ?? __DIR__ . '/../_research/E33G.html';
$html = file_get_contents( $file );
$res  = kvu_parse_detail( $html );
$fail = 0;
foreach ( array( 'boleh', 'masa_tinggal', 'biaya', 'penjamin', 'pengajuan', 'proses', 'dasar_hukum' ) as $k ) {
	$ok = ! empty( $res[ $k ] );
	echo ( $ok ? '[OK]   ' : '[GAGAL]' ) . " $k\n";
	if ( ! $ok ) {
		$fail++;
	}
}
echo "\n--- biaya ---\n" . ( $res['biaya'] ?? '' ) . "\n--- masa_tinggal ---\n" . ( $res['masa_tinggal'] ?? '' ) . "\n";
exit( $fail ? 1 : 0 );
