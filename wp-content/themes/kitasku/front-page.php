<?php
/**
 * Beranda.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

$cur   = kitasku_curated();
$cats  = kitasku_categories();
$pop   = kitasku_popular_services( 8 );
$terms = get_terms( array( 'taxonomy' => 'kategori_layanan', 'hide_empty' => true, 'orderby' => 'meta_value_num', 'meta_key' => 'k_order' ) );
$news  = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 3, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
$faq   = array_slice( $cur['faq_global'], 0, 6 );
?>

<section class="k-hero">
	<div class="k-hero__bg" aria-hidden="true"></div>
	<div class="k-wrap k-hero__grid">
		<div class="k-hero__copy">
			<p class="k-eyebrow k-eyebrow--light"><?php echo kitasku_icon( 'shield', 16 ); ?> Pendamping resmi urusan keimigrasian Anda</p>
			<h1>Visa, KITAS &amp; KITAP Indonesia — <em>diurus rapi, tanpa ribet.</em></h1>
			<p class="k-lead">Dari Visa on Arrival hingga Golden Visa. Kami bantu cek kelayakan, menyiapkan dokumen, mengajukan lewat kanal resmi, dan memantau prosesnya. Semua syarat resmi <?php echo kitasku_show_fees() ? '&amp; biaya ' : ''; ?>tampil jelas di setiap halaman.</p>
			<div class="k-actions"><?php kitasku_cta_buttons(); ?></div>
			<ul class="k-hero__pts">
				<li><?php echo kitasku_icon( 'check', 18 ); ?> 110+ jenis visa &amp; izin tinggal</li>
				<li><?php echo kitasku_icon( 'check', 18 ); ?> Data resmi, auto-update</li>
				<li><?php echo kitasku_icon( 'check', 18 ); ?> <?php echo kitasku_show_fees() ? 'Biaya negara &amp; jasa dipisah' : 'Pendampingan dari awal sampai terbit'; ?></li>
			</ul>
		</div>

		<div class="k-hero__side">
		<figure class="k-hero__media">
			<?php echo kitasku_photo( 'konsultasi-hero', 'Konsultan Kitasku berdiskusi dengan klien tentang visa dan KITAS', 1200, 800, '', true ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<figcaption class="k-hero__badge"><?php echo kitasku_icon( 'chat', 18 ); ?> Konsultasi gratis, tanpa kewajiban</figcaption>
		</figure>
		<aside class="k-finder" data-k-finder data-options="<?php echo esc_attr( kitasku_finder_json() ); ?>" aria-labelledby="finder-h">
			<h2 id="finder-h">Cari visa yang tepat</h2>
			<p>Pilih tujuan Anda — kami tunjukkan opsi yang relevan.</p>
			<label class="screen-reader-text" for="finder-sel">Tujuan Anda</label>
			<select id="finder-sel" data-k-finder-select>
				<option value="">Apa tujuan Anda di Indonesia?</option>
			</select>
			<div class="k-finder__out" data-k-finder-out aria-live="polite"></div>
			<noscript><p><a href="<?php echo esc_url( get_post_type_archive_link( 'layanan' ) ); ?>">Lihat semua layanan</a></p></noscript>
		</aside>
		</div>
	</div>
</section>

<section class="k-trust">
	<div class="k-wrap k-trust__grid">
		<div><?php echo kitasku_icon( 'shield', 28 ); ?><strong>Sumber resmi</strong><span>Persyaratan <?php echo kitasku_show_fees() ? '&amp; biaya PNBP ' : ''; ?>dari imigrasi.go.id</span></div>
		<div><?php echo kitasku_icon( 'refresh', 28 ); ?><strong>Selalu terbarui</strong><span>Disinkronkan otomatis, tanggal cek ditampilkan</span></div>
		<div><?php echo kitasku_icon( 'doc', 28 ); ?><?php if ( kitasku_show_fees() ) : ?><strong>Biaya transparan</strong><span>Biaya negara terpisah dari biaya jasa</span><?php else : ?><strong>Penawaran jelas</strong><span>Rincian biaya diberikan saat konsultasi, tanpa kejutan</span><?php endif; ?></div>
		<div><?php echo kitasku_icon( 'chat', 28 ); ?><strong>Konsultasi gratis</strong><span>Cek kelayakan sebelum Anda memutuskan</span></div>
	</div>
</section>

<?php if ( $pop ) : ?>
<section class="k-section">
	<div class="k-wrap">
		<header class="k-section__head">
			<p class="k-eyebrow">Paling dicari</p>
			<h2>Layanan visa &amp; KITAS populer</h2>
			<p>Pilihan favorit ekspatriat, investor, keluarga campuran, dan pekerja remote.</p>
		</header>
		<div class="k-cards">
			<?php
			foreach ( $pop as $pid ) {
				$GLOBALS['post'] = get_post( $pid ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
				setup_postdata( $GLOBALS['post'] );
				get_template_part( 'template-parts/card', 'layanan' );
			}
			wp_reset_postdata();
			?>
		</div>
		<p class="k-center"><a class="k-btn k-btn--ghost" href="<?php echo esc_url( get_post_type_archive_link( 'layanan' ) ); ?>">Lihat semua 110+ layanan <?php echo kitasku_icon( 'arrow', 18 ); ?></a></p>
	</div>
</section>
<?php endif; ?>

<?php if ( $terms && ! is_wp_error( $terms ) ) : ?>
<section class="k-section k-section--soft">
	<div class="k-wrap">
		<header class="k-section__head">
			<p class="k-eyebrow">Jelajahi per kategori</p>
			<h2>Semua jenis visa &amp; izin tinggal Indonesia</h2>
			<p>Mengikuti klasifikasi resmi Direktorat Jenderal Imigrasi.</p>
		</header>
		<div class="k-tiles">
			<?php
			foreach ( $terms as $t ) {
				$icon = get_term_meta( $t->term_id, 'k_icon', true ) ?: 'doc';
				echo '<a class="k-tile" href="' . esc_url( get_term_link( $t ) ) . '"><span class="k-tile__ic">' . kitasku_icon( $icon, 26 ) . '</span><strong>' . esc_html( $t->name ) . '</strong><span class="k-tile__d">' . esc_html( wp_trim_words( $t->description, 16, '…' ) ) . '</span><span class="k-tile__n">' . (int) $t->count . ' layanan ' . kitasku_icon( 'arrow', 16 ) . '</span></a>';
			}
			?>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="k-section">
	<div class="k-wrap k-split">
		<div>
			<p class="k-eyebrow">Cara kerja</p>
			<h2>Lima langkah, satu pendamping</h2>
			<p class="k-lead k-lead--dark">Tanpa antre, tanpa tebak-tebakan dokumen. Anda tahu apa yang terjadi di setiap tahap.</p>
			<div class="k-actions"><?php kitasku_cta_buttons(); ?></div>
			<?php echo kitasku_photo( 'rapat-tim', 'Tim berdiskusi menyiapkan dokumen visa', 1200, 800, 'k-photo--round' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
		<ol class="k-steps">
			<?php
			foreach ( $cur['steps_default'] as $i => $s ) {
				echo '<li><span class="k-steps__n">' . (int) ( $i + 1 ) . '</span><div><h3>' . esc_html( $s[0] ) . '</h3><p>' . esc_html( $s[1] ) . '</p></div></li>';
			}
			?>
		</ol>
	</div>
</section>

<section class="k-section k-section--dark">
	<div class="k-wrap">
		<header class="k-section__head k-section__head--light">
			<p class="k-eyebrow k-eyebrow--light">Mengapa kitasku</p>
			<h2>Elegan di tampilan, ketat di aturan</h2>
		</header>
		<div class="k-why">
			<article><?php echo kitasku_icon( 'refresh', 30 ); ?><h3>Data resmi yang hidup</h3><p>Setiap halaman visa menampilkan masa tinggal, <?php echo kitasku_show_fees() ? 'biaya PNBP, ' : ''; ?>penjamin, dan proses langsung dari Imigrasi — dengan tanggal pemeriksaan terakhir dan tautan sumber.</p></article>
			<article><?php echo kitasku_icon( 'shield', 30 ); ?><h3>Patuh aturan</h3><p>Kami tidak menjanjikan jalan pintas. Kami memilih kode visa yang sesuai aktivitas Anda agar terhindar dari pelanggaran izin tinggal.</p></article>
			<article><?php echo kitasku_icon( 'doc', 30 ); ?><h3>Dokumen siap, tanpa bolak-balik</h3><p>Checklist jelas, verifikasi sebelum pengajuan, termasuk legalisasi dan penerjemahan tersumpah bila diperlukan.</p></article>
			<article><?php echo kitasku_icon( 'globe', 30 ); ?><h3>Siap melayani ekspatriat</h3><p>Layanan dalam Bahasa Indonesia dan English — sebelum maupun sesudah Anda tiba di Indonesia.</p></article>
		</div>
	</div>
</section>

<?php if ( $news->have_posts() ) : ?>
<section class="k-section">
	<div class="k-wrap">
		<header class="k-section__head">
			<p class="k-eyebrow">Kabar terbaru</p>
			<h2>Pembaruan visa &amp; imigrasi Indonesia</h2>
			<p>Rangkuman otomatis dari sumber resmi dan media tepercaya.</p>
		</header>
		<div class="k-cards k-cards--3">
			<?php
			while ( $news->have_posts() ) {
				$news->the_post();
				get_template_part( 'template-parts/card', 'post' );
			}
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="k-section k-section--soft">
	<div class="k-wrap k-wrap--narrow">
		<header class="k-section__head">
			<p class="k-eyebrow">FAQ</p>
			<h2>Pertanyaan yang sering diajukan</h2>
		</header>
		<?php kitasku_render_faq( $faq ); ?>
		<p class="k-center"><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">Lihat semua pertanyaan →</a></p>
	</div>
</section>

<section class="k-section" id="konsultasi">
	<div class="k-wrap k-cta">
		<div>
			<p class="k-eyebrow">Mulai sekarang</p>
			<h2>Konsultasi gratis, tanpa kewajiban</h2>
			<p class="k-lead k-lead--dark">Ceritakan tujuan Anda. Kami jawab dengan opsi visa yang tepat, perkiraan alur, dan dokumen yang perlu disiapkan.</p>
			<?php if ( kitasku_wa_link() ) : ?>
				<p><a class="k-btn k-btn--ghost" href="<?php echo esc_url( kitasku_wa_link( 'Halo kitasku, saya ingin konsultasi.' ) ); ?>" target="_blank" rel="noopener"><?php echo kitasku_icon( 'chat', 18 ); ?> Atau chat via WhatsApp</a></p>
			<?php endif; ?>
			<?php echo kitasku_photo( 'diskusi-dokumen', 'Konsultan menjelaskan dokumen visa kepada klien', 900, 1100, 'k-photo--round k-photo--tall' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
		<div class="k-card-form"><?php echo do_shortcode( '[kitasku_form]' ); ?></div>
	</div>
</section>

<?php
get_footer();
