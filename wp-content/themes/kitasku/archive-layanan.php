<?php
/**
 * Katalog layanan (arsip) + halaman kategori (dipakai juga oleh taxonomy-kategori_layanan.php).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

$cats     = kitasku_categories();
$cur      = kitasku_curated();
$is_tax   = is_tax( 'kategori_layanan' );
$term     = $is_tax ? get_queried_object() : null;
$title    = $is_tax ? $term->name : 'Semua Layanan Visa, KITAS & KITAP Indonesia';
$intro    = '';
if ( $is_tax && isset( $cur['cats'][ $term->slug ] ) ) {
	$intro = $cur['cats'][ $term->slug ]['intro'];
} elseif ( ! $is_tax ) {
	$intro = 'Katalog lengkap visa dan izin tinggal Indonesia mengikuti klasifikasi resmi Direktorat Jenderal Imigrasi: visa kunjungan, visa kerja, investor, keluarga, pendidikan, rumah kedua (Second Home/Golden Visa/digital nomad), hingga layanan perpanjangan dan legalitas bisnis. Setiap halaman memuat data resmi yang diperbarui otomatis.';
}

// Kelompokkan hasil per kategori.
$groups = array();
while ( have_posts() ) {
	the_post();
	$terms_p = get_the_terms( get_the_ID(), 'kategori_layanan' );
	$slug    = ( $terms_p && ! is_wp_error( $terms_p ) ) ? $terms_p[0]->slug : 'lainnya';
	$groups[ $slug ][] = get_the_ID();
}
$ordered = array();
foreach ( array_keys( $cats ) as $slug ) {
	if ( isset( $groups[ $slug ] ) ) {
		$ordered[ $slug ] = $groups[ $slug ];
	}
}
foreach ( $groups as $slug => $ids ) {
	if ( ! isset( $ordered[ $slug ] ) ) {
		$ordered[ $slug ] = $ids;
	}
}
$all_terms = get_terms( array( 'taxonomy' => 'kategori_layanan', 'hide_empty' => true, 'orderby' => 'meta_value_num', 'meta_key' => 'k_order' ) );
?>

<section class="k-pagehead">
	<div class="k-wrap">
		<?php kitasku_breadcrumbs(); ?>
		<p class="k-eyebrow k-eyebrow--light">Katalog layanan</p>
		<h1><?php echo esc_html( $title ); ?></h1>
		<?php if ( $intro ) : ?><p class="k-lead"><?php echo esc_html( $intro ); ?></p><?php endif; ?>

		<div class="k-search" data-k-filter>
			<?php echo kitasku_icon( 'search', 20 ); ?>
			<label class="screen-reader-text" for="k-q">Cari visa</label>
			<input id="k-q" type="search" placeholder="Cari kode atau nama visa (mis. E33G, investor, wisata)…" autocomplete="off" data-k-filter-input>
		</div>
		<?php if ( $all_terms && ! is_wp_error( $all_terms ) ) : ?>
			<ul class="k-chips">
				<li><a href="<?php echo esc_url( get_post_type_archive_link( 'layanan' ) ); ?>" class="<?php echo $is_tax ? '' : 'is-on'; ?>">Semua</a></li>
				<?php foreach ( $all_terms as $t ) : ?>
					<li><a href="<?php echo esc_url( get_term_link( $t ) ); ?>" class="<?php echo ( $is_tax && $t->term_id === $term->term_id ) ? 'is-on' : ''; ?>"><?php echo esc_html( $t->name ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>

<div class="k-wrap k-catalog" data-k-catalog>
	<?php foreach ( $ordered as $slug => $ids ) : ?>
		<section class="k-group" data-k-group>
			<header>
				<h2><?php echo esc_html( isset( $cats[ $slug ] ) ? $cats[ $slug ]['label'] : 'Lainnya' ); ?></h2>
				<?php if ( isset( $cur['cats'][ $slug ] ) && ! $is_tax ) : ?><p><?php echo esc_html( wp_trim_words( $cur['cats'][ $slug ]['intro'], 34, '…' ) ); ?></p><?php endif; ?>
			</header>
			<div class="k-cards">
				<?php
				foreach ( $ids as $pid ) {
					$GLOBALS['post'] = get_post( $pid ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
					setup_postdata( $GLOBALS['post'] );
					get_template_part( 'template-parts/card', 'layanan' );
				}
				wp_reset_postdata();
				?>
			</div>
		</section>
	<?php endforeach; ?>

	<?php if ( ! $ordered ) : ?>
		<p class="k-empty">Katalog sedang disiapkan. Setup otomatis berjalan di latar belakang — muat ulang halaman ini dalam beberapa menit.</p>
	<?php endif; ?>
	<p class="k-empty" data-k-empty hidden>Tidak ada hasil. Coba kata kunci lain atau <a href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>">tanyakan langsung kepada kami</a>.</p>
</div>

<section class="k-section k-section--soft" id="konsultasi">
	<div class="k-wrap k-cta">
		<div>
			<h2>Tidak yakin visa mana yang cocok?</h2>
			<p class="k-lead k-lead--dark">Ceritakan tujuan Anda. Kami bantu pilih kode visa yang tepat — gratis.</p>
		</div>
		<div class="k-card-form"><?php echo do_shortcode( '[kitasku_form]' ); ?></div>
	</div>
</section>

<?php
get_footer();
