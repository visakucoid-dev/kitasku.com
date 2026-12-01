<?php
/**
 * Halaman 404 yang membantu (mengarahkan ke layanan).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<section class="k-pagehead">
	<div class="k-wrap k-center">
		<p class="k-eyebrow k-eyebrow--light">Error 404</p>
		<h1>Halaman tidak ditemukan</h1>
		<p class="k-lead">Tautan mungkin sudah berubah. Coba cari layanan yang Anda butuhkan.</p>
		<?php get_search_form(); ?>
	</div>
</section>
<div class="k-wrap k-pagebody">
	<h2>Layanan populer</h2>
	<div class="k-cards">
		<?php
		foreach ( kitasku_popular_services( 6 ) as $pid ) {
			$GLOBALS['post'] = get_post( $pid ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
			setup_postdata( $GLOBALS['post'] );
			get_template_part( 'template-parts/card', 'layanan' );
		}
		wp_reset_postdata();
		?>
	</div>
</div>
<?php
get_footer();
