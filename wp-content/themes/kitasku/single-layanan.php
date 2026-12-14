<?php
/**
 * Halaman detail layanan/visa.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

$cur  = kitasku_curated();
$cats = kitasku_categories();

while ( have_posts() ) :
	the_post();
	$pid   = get_the_ID();
	$svc   = kitasku_get_service_view( $pid );
	$f     = $svc ? $svc['facts'] : array();
	$code  = $svc ? $svc['code'] : '';
	$terms = get_the_terms( $pid, 'kategori_layanan' );
	$cslug = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->slug : '';
	$cname = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
	$is_visa = $svc && 'visa' === $svc['type'];

	$intro = ( $svc && ! empty( $svc['intro'] ) ) ? $svc['intro'] : '';
	if ( ! $intro && $svc ) {
		$intro = sprintf( 'Visa %1$s — %2$s — adalah bagian dari klasifikasi visa resmi Direktorat Jenderal Imigrasi Indonesia. Di halaman ini kami merangkum ketentuan resmi (masa tinggal, ' . ( kitasku_show_fees() ? 'biaya PNBP, ' : '' ) . 'penjamin, dan proses) yang disinkronkan otomatis dari imigrasi.go.id, lengkap dengan panduan praktis dan pendampingan dari kitasku.com.', $svc['code'], $svc['name'] );
	}
	$cat_intro = ( $cslug && isset( $cur['cats'][ $cslug ] ) ) ? $cur['cats'][ $cslug ]['intro'] : '';
	$faq       = $svc ? kitasku_service_faq( $svc ) : array();
	$checked   = ! empty( $f['_checked_at'] ) ? kitasku_format_date_id( $f['_checked_at'] ) : '';
	$source    = $svc && ! empty( $svc['official'] ) ? $svc['official'] : '';
	$proc_line = ! empty( $f['proses'] ) ? kitasku_find_line( $f['proses'], 'Waktu proses' ) : '';

	// Daftar isi dinamis.
	$toc = array( 'ringkasan' => 'Ringkasan' );
	if ( ! empty( $svc['for'] ) ) {
		$toc['untuk-siapa'] = 'Untuk siapa';
	}
	if ( ! empty( $f['boleh'] ) ) {
		$toc['yang-boleh'] = 'Yang diizinkan';
	}
	if ( ! empty( $f['masa_tinggal'] ) ) {
		$toc['masa-tinggal'] = 'Masa tinggal';
	}
	if ( ! empty( $f['biaya'] ) ) {
		$toc['biaya'] = 'Biaya resmi';
	}
	if ( ! empty( $f['penjamin'] ) ) {
		$toc['penjamin'] = 'Penjamin';
	}
	$toc['persyaratan'] = 'Persyaratan';
	if ( ! empty( $f['proses'] ) ) {
		$toc['proses'] = 'Proses resmi';
	}
	if ( ! empty( $svc['tips'] ) ) {
		$toc['tips'] = 'Tips kami';
	}
	$toc['bantuan'] = 'Cara kami membantu';
	if ( $faq ) {
		$toc['faq'] = 'FAQ';
	}
	?>

<article <?php post_class( 'k-service' ); ?>>
	<header class="k-pagehead k-pagehead--svc">
		<div class="k-wrap">
			<?php kitasku_breadcrumbs(); ?>
			<div class="k-svc-meta">
				<?php if ( $code && $is_visa ) : ?><span class="k-badge k-badge--lg"><?php echo esc_html( $code ); ?></span><?php endif; ?>
				<?php if ( $cname ) : ?><a class="k-chip" href="<?php echo esc_url( get_term_link( $terms[0] ) ); ?>"><?php echo esc_html( $cname ); ?></a><?php endif; ?>
			</div>
			<h1><?php the_title(); ?></h1>
			<p class="k-lead"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( $intro ), 42, '…' ) ); ?></p>
			<div class="k-actions"><?php kitasku_cta_buttons( get_the_title() ); ?></div>
		</div>
	</header>

	<div class="k-wrap k-svc">
		<div class="k-svc__main">

			<nav class="k-toc" aria-label="Daftar isi">
				<?php foreach ( $toc as $id => $label ) : ?>
					<a href="#<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></a>
				<?php endforeach; ?>
			</nav>

			<section id="ringkasan" class="k-sec">
				<h2>Ringkasan</h2>
				<p><?php echo esc_html( $intro ); ?></p>
				<?php if ( $cat_intro && $is_visa ) : ?><p><?php echo esc_html( $cat_intro ); ?></p><?php endif; ?>
				<?php if ( get_the_content() ) : ?><div class="k-prose"><?php the_content(); ?></div><?php endif; ?>
			</section>

			<?php if ( ! empty( $svc['for'] ) ) : ?>
			<section id="untuk-siapa" class="k-sec">
				<h2>Untuk siapa layanan ini?</h2>
				<ul class="k-list k-list--check"><?php foreach ( $svc['for'] as $x ) { echo '<li>' . esc_html( $x ) . '</li>'; } ?></ul>
				<?php if ( ! empty( $svc['benefits'] ) ) : ?>
					<h3>Poin penting</h3>
					<ul class="k-list"><?php foreach ( $svc['benefits'] as $x ) { echo '<li>' . esc_html( $x ) . '</li>'; } ?></ul>
				<?php endif; ?>
			</section>
			<?php endif; ?>

			<?php if ( ! empty( $f['boleh'] ) ) : ?>
			<section id="yang-boleh" class="k-sec">
				<h2>Yang diizinkan dengan visa ini</h2>
				<div class="k-official"><?php echo kitasku_lines_html( $f['boleh'], 'p' ); ?></div>
				<?php if ( ! empty( $f['jenis'] ) ) : ?>
					<h3>Jenis visa</h3>
					<div class="k-official"><?php echo kitasku_lines_html( $f['jenis'], 'p' ); ?></div>
				<?php endif; ?>
			</section>
			<?php endif; ?>

			<?php if ( ! empty( $f['masa_tinggal'] ) ) : ?>
			<section id="masa-tinggal" class="k-sec">
				<h2>Masa tinggal</h2>
				<div class="k-official"><?php echo kitasku_lines_html( $f['masa_tinggal'], 'p' ); ?></div>
			</section>
			<?php endif; ?>

			<?php if ( ! empty( $f['biaya'] ) ) : ?>
			<section id="biaya" class="k-sec">
				<h2>Biaya resmi (PNBP)</h2>
				<div class="k-callout"><?php echo kitasku_icon( 'info', 20 ); ?> Biaya di bawah adalah <strong>tarif resmi negara (PNBP)</strong> dari Imigrasi. Biaya jasa pendampingan kitasku dinyatakan terpisah dan disepakati sebelum proses dimulai.</div>
				<div class="k-official k-official--fee"><?php echo kitasku_lines_html( $f['biaya'], 'list' ); ?></div>
			</section>
			<?php endif; ?>

			<?php if ( ! empty( $f['penjamin'] ) ) : ?>
			<section id="penjamin" class="k-sec">
				<h2>Penjamin (sponsor)</h2>
				<div class="k-official"><?php echo kitasku_lines_html( $f['penjamin'], 'list' ); ?></div>
			</section>
			<?php endif; ?>

			<section id="persyaratan" class="k-sec">
				<h2>Persyaratan &amp; dokumen</h2>
				<?php if ( ! empty( $f['pengajuan'] ) ) : ?>
					<div class="k-official"><?php echo kitasku_lines_html( $f['pengajuan'], 'list' ); ?></div>
				<?php else : ?>
					<ul class="k-list k-list--check">
						<?php
						$docs = ! empty( $svc['docs'] ) ? $svc['docs'] : $cur['docs_common'];
						foreach ( $docs as $d ) {
							echo '<li>' . esc_html( $d ) . '</li>';
						}
						?>
					</ul>
				<?php endif; ?>
				<?php if ( ! empty( $f['syarat_khusus'] ) ) : ?>
					<h3>Persyaratan khusus</h3>
					<div class="k-official"><?php echo kitasku_lines_html( $f['syarat_khusus'], 'list' ); ?></div>
				<?php endif; ?>
				<?php if ( ! empty( $f['ketentuan'] ) ) : ?>
					<h3>Ketentuan lain</h3>
					<div class="k-official"><?php echo kitasku_lines_html( $f['ketentuan'], 'list' ); ?></div>
				<?php endif; ?>
				<?php if ( $is_visa && empty( $f ) ) : ?>
					<p class="k-callout"><?php echo kitasku_icon( 'info', 20 ); ?> Kode ini merupakan kelompok/induk klasifikasi. Rincian persyaratan tercantum pada varian turunannya — lihat “Layanan terkait” di bawah, atau tanyakan kepada kami.</p>
				<?php endif; ?>
			</section>

			<?php if ( ! empty( $f['proses'] ) ) : ?>
			<section id="proses" class="k-sec">
				<h2>Proses pengajuan resmi</h2>
				<div class="k-official"><?php echo kitasku_lines_html( $f['proses'], 'list' ); ?></div>
			</section>
			<?php endif; ?>

			<?php if ( ! empty( $svc['tips'] ) ) : ?>
			<section id="tips" class="k-sec">
				<h2>Tips dari kitasku</h2>
				<ul class="k-list k-list--tip"><?php foreach ( $svc['tips'] as $x ) { echo '<li>' . esc_html( $x ) . '</li>'; } ?></ul>
			</section>
			<?php endif; ?>

			<section id="bantuan" class="k-sec">
				<h2>Cara kitasku membantu Anda</h2>
				<ol class="k-steps k-steps--compact">
					<?php foreach ( $cur['steps_default'] as $i => $s ) { echo '<li><span class="k-steps__n">' . (int) ( $i + 1 ) . '</span><div><h3>' . esc_html( $s[0] ) . '</h3><p>' . esc_html( $s[1] ) . '</p></div></li>'; } ?>
				</ol>
				<div class="k-actions"><?php kitasku_cta_buttons( get_the_title() ); ?></div>
			</section>

			<?php if ( $faq ) : ?>
			<section id="faq" class="k-sec">
				<h2>Pertanyaan umum</h2>
				<?php kitasku_render_faq( $faq ); ?>
			</section>
			<?php endif; ?>

			<?php if ( ! empty( $svc['en'] ) ) : ?>
			<section class="k-sec k-sec--en" lang="en">
				<h2>In English</h2>
				<p><?php echo esc_html( $svc['en'] ); ?></p>
				<p>Need help with this visa? <a href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>">Contact us for a free consultation</a> — we assist in English and Bahasa Indonesia.</p>
			</section>
			<?php endif; ?>

			<?php if ( ! empty( $f['dasar_hukum'] ) ) : ?>
			<section id="dasar-hukum" class="k-sec k-sec--legal">
				<h2>Dasar hukum</h2>
				<div class="k-official k-official--small"><?php echo kitasku_lines_html( $f['dasar_hukum'], 'list' ); ?></div>
			</section>
			<?php endif; ?>

			<?php
			// Layanan terkait: kategori sama, atau varian dengan awalan kode sama.
			$related = array();
			if ( $cslug ) {
				$q = new WP_Query(
					array(
						'post_type'      => 'layanan',
						'posts_per_page' => 6,
						'post__not_in'   => array( $pid ),
						'orderby'        => 'rand',
						'no_found_rows'  => true,
						'tax_query'      => array( array( 'taxonomy' => 'kategori_layanan', 'field' => 'slug', 'terms' => $cslug ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
					)
				);
				$related = $q;
			}
			if ( $related && $related->have_posts() ) :
				?>
			<section class="k-sec">
				<h2>Layanan terkait</h2>
				<div class="k-cards k-cards--2">
					<?php
					while ( $related->have_posts() ) {
						$related->the_post();
						get_template_part( 'template-parts/card', 'layanan' );
					}
					wp_reset_postdata();
					?>
				</div>
			</section>
			<?php endif; ?>

			<p class="k-fine">
				<?php if ( $source ) : ?>Sumber data resmi: <a href="<?php echo esc_url( $source ); ?>" rel="noopener nofollow" target="_blank">imigrasi.go.id</a>. <?php endif; ?>
				<?php if ( $checked ) : ?>Terakhir disinkronkan: <time><?php echo esc_html( $checked ); ?></time>. <?php endif; ?>
				Informasi ini bersifat umum dan bukan nasihat hukum; ketentuan dapat berubah — verifikasi di sumber resmi sebelum mengajukan.
			</p>
		</div>

		<aside class="k-svc__side">
			<div class="k-facts">
				<h2>Ringkasan resmi</h2>
				<dl>
					<?php if ( ! empty( $f['masa_tinggal'] ) ) : ?><div><dt>Masa tinggal</dt><dd><?php echo esc_html( kitasku_first_line( $f['masa_tinggal'] ) ); ?></dd></div><?php endif; ?>
					<?php if ( ! empty( $f['biaya'] ) ) : ?><div><dt>Biaya PNBP</dt><dd><?php echo esc_html( kitasku_first_line( $f['biaya'] ) ); ?></dd></div><?php endif; ?>
					<?php if ( ! empty( $f['penjamin'] ) ) : ?><div><dt>Penjamin</dt><dd><?php echo esc_html( kitasku_first_line( $f['penjamin'] ) ); ?></dd></div><?php endif; ?>
					<?php if ( $proc_line ) : ?><div><dt>Waktu proses</dt><dd><?php echo esc_html( $proc_line ); ?></dd></div><?php endif; ?>
					<?php if ( empty( $f ) ) : ?><div><dt>Detail</dt><dd>Tanyakan kepada kami untuk rincian sesuai kasus Anda.</dd></div><?php endif; ?>
				</dl>
				<?php if ( $checked ) : ?><p class="k-facts__t"><?php echo kitasku_icon( 'refresh', 14 ); ?> Disinkronkan <?php echo esc_html( $checked ); ?></p><?php endif; ?>
				<div class="k-facts__cta"><?php kitasku_cta_buttons( get_the_title() ); ?></div>
			</div>
			<div class="k-card-form k-card-form--side" id="konsultasi">
				<h3>Tanya kami</h3>
				<?php echo do_shortcode( '[kitasku_form topic="' . esc_attr( $code ? $code . ' ' . ( $svc['name'] ?? '' ) : get_the_title() ) . '"]' ); ?>
			</div>
		</aside>
	</div>
</article>

<div class="k-stickybar" role="complementary" aria-label="Konsultasi cepat">
	<span><?php echo esc_html( $code ?: get_the_title() ); ?></span>
	<?php kitasku_cta_buttons( get_the_title() ); ?>
</div>

	<?php
endwhile;

get_footer();
