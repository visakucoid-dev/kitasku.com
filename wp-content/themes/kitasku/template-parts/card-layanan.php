<?php
/**
 * Kartu layanan.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$code  = get_post_meta( get_the_ID(), '_kitasku_code', true );
$terms = get_the_terms( get_the_ID(), 'kategori_layanan' );
$cat   = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
$is_visa_code = $code && preg_match( '/^[A-F]\d/', $code );
?>
<article class="k-card" data-k-item data-k-text="<?php echo esc_attr( strtolower( $code . ' ' . get_the_title() . ' ' . $cat ) ); ?>">
	<a class="k-card__a" href="<?php the_permalink(); ?>">
		<div class="k-card__top">
			<?php if ( $is_visa_code ) : ?>
				<span class="k-badge"><?php echo esc_html( $code ); ?></span>
			<?php else : ?>
				<span class="k-badge k-badge--alt">Layanan</span>
			<?php endif; ?>
			<?php if ( $cat ) : ?><span class="k-card__cat"><?php echo esc_html( $cat ); ?></span><?php endif; ?>
		</div>
		<h3><?php the_title(); ?></h3>
		<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24, '…' ) ); ?></p>
		<span class="k-card__more">Lihat detail <?php echo kitasku_icon( 'arrow', 16 ); ?></span>
	</a>
</article>
