<?php
/**
 * Daftar berita & panduan (indeks blog).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<section class="k-pagehead">
	<div class="k-wrap">
		<?php kitasku_breadcrumbs(); ?>
		<p class="k-eyebrow k-eyebrow--light">Berita &amp; panduan</p>
		<h1><?php echo is_home() ? 'Pembaruan Visa, KITAS &amp; Imigrasi Indonesia' : esc_html( get_the_archive_title() ); ?></h1>
		<p class="k-lead">Rangkuman otomatis kabar keimigrasian terbaru dari sumber resmi dan media tepercaya, plus panduan praktis untuk ekspatriat.</p>
	</div>
</section>
<div class="k-wrap k-pagebody">
	<?php if ( have_posts() ) : ?>
		<div class="k-cards k-cards--3">
			<?php
			while ( have_posts() ) {
				the_post();
				get_template_part( 'template-parts/card', 'post' );
			}
			?>
		</div>
		<nav class="k-pager"><?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => '←', 'next_text' => '→' ) ); ?></nav>
	<?php else : ?>
		<p class="k-empty">Belum ada artikel. Ringkasan berita imigrasi akan muncul otomatis setelah sinkronisasi pertama.</p>
	<?php endif; ?>
</div>
<?php
get_footer();
