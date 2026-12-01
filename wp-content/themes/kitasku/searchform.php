<?php
/**
 * Formulir pencarian.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<form role="search" method="get" class="k-search k-search--form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<?php echo kitasku_icon( 'search', 20 ); ?>
	<label class="screen-reader-text" for="s">Cari</label>
	<input type="search" id="s" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Cari visa, KITAS, panduan…">
</form>
