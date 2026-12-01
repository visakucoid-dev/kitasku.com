<?php
/**
 * Artikel / berita tunggal.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
while ( have_posts() ) :
	the_post();
	?>
<article <?php post_class( 'k-article' ); ?>>
	<header class="k-pagehead">
		<div class="k-wrap k-wrap--narrow">
			<?php kitasku_breadcrumbs(); ?>
			<p class="k-eyebrow k-eyebrow--light"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( kitasku_date_id( get_post_time( 'U', true ) ) ); ?></time></p>
			<h1><?php the_title(); ?></h1>
		</div>
	</header>
	<div class="k-wrap k-wrap--narrow k-pagebody">
		<figure class="k-article__img">
			<?php
			if ( has_post_thumbnail() ) {
				the_post_thumbnail( 'k-hero' );
			} else {
				echo kitasku_photo( kitasku_fallback_photo_name( get_the_ID() ), get_the_title(), 1200, 800, '', true ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
			?>
		</figure>
		<div class="k-prose"><?php the_content(); ?></div>

		<aside class="k-callout k-callout--cta">
			<strong>Butuh bantuan mengurus visa atau KITAS?</strong>
			<span>Konsultasi gratis dengan tim kitasku — kami jawab dengan opsi yang sesuai aturan terbaru.</span>
			<div class="k-actions"><?php kitasku_cta_buttons(); ?></div>
		</aside>

		<?php
		$rel = new WP_Query( array( 'post_type' => 'layanan', 'posts_per_page' => 3, 'orderby' => 'rand', 'meta_key' => '_kitasku_popular', 'meta_value' => 1, 'no_found_rows' => true ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		if ( $rel->have_posts() ) :
			?>
			<h2>Layanan populer</h2>
			<div class="k-cards k-cards--3">
				<?php
				while ( $rel->have_posts() ) {
					$rel->the_post();
					get_template_part( 'template-parts/card', 'layanan' );
				}
				wp_reset_postdata();
				?>
			</div>
		<?php endif; ?>
	</div>
</article>
	<?php
endwhile;
get_footer();
