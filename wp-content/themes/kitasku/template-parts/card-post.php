<?php
/**
 * Kartu artikel/berita.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article <?php post_class( 'k-card k-card--post' ); ?>>
	<a class="k-card__a" href="<?php the_permalink(); ?>">
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="k-card__img"><?php the_post_thumbnail( 'k-card', array( 'loading' => 'lazy' ) ); ?></div>
		<?php endif; ?>
		<div class="k-card__top">
			<span class="k-badge k-badge--alt"><?php echo esc_html( kitasku_date_id( get_post_time( 'U', true ), true ) ); ?></span>
		</div>
		<h3><?php the_title(); ?></h3>
		<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 26, '…' ) ); ?></p>
		<span class="k-card__more">Baca selengkapnya <?php echo kitasku_icon( 'arrow', 16 ); ?></span>
	</a>
</article>
