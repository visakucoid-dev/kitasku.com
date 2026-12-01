<?php
/**
 * Hasil pencarian.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<section class="k-pagehead">
	<div class="k-wrap">
		<h1>Hasil pencarian: “<?php echo esc_html( get_search_query() ); ?>”</h1>
		<?php get_search_form(); ?>
	</div>
</section>
<div class="k-wrap k-pagebody">
	<?php if ( have_posts() ) : ?>
		<div class="k-cards k-cards--3">
			<?php
			while ( have_posts() ) {
				the_post();
				get_template_part( 'template-parts/card', 'layanan' === get_post_type() ? 'layanan' : 'post' );
			}
			?>
		</div>
		<nav class="k-pager"><?php the_posts_pagination(); ?></nav>
	<?php else : ?>
		<p class="k-empty">Tidak ada hasil. Coba kata kunci lain atau jelajahi <a href="<?php echo esc_url( get_post_type_archive_link( 'layanan' ) ); ?>">katalog layanan</a>.</p>
	<?php endif; ?>
</div>
<?php
get_footer();
