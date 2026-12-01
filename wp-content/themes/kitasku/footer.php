<?php
/**
 * Footer.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$wa = kitasku_wa_link( 'Halo kitasku, saya ingin konsultasi.' );
?>
</main>

<footer class="k-footer">
	<div class="k-wrap k-footer__grid">
		<div class="k-footer__brand">
			<?php kitasku_logo( 'k-logo--light' ); ?>
			<p>Pendamping pengurusan visa, KITAS &amp; KITAP di Indonesia. Transparan, patuh aturan, dan berbasis data resmi Imigrasi.</p>
			<?php if ( kitasku_opt( 'address' ) ) : ?>
				<p class="k-footer__addr"><?php echo kitasku_icon( 'pin', 16 ); ?> <?php echo esc_html( kitasku_opt( 'address' ) ); ?></p>
			<?php endif; ?>
			<ul class="k-social">
				<?php
				foreach ( array( 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube', 'tiktok' => 'TikTok' ) as $k => $label ) {
					if ( kitasku_opt( $k ) ) {
						echo '<li><a href="' . esc_url( kitasku_opt( $k ) ) . '" rel="noopener me" target="_blank">' . esc_html( $label ) . '</a></li>';
					}
				}
				?>
			</ul>
		</div>

		<div>
			<h2 class="k-footer__h">Visa populer</h2>
			<ul class="k-footer__list">
				<?php
				foreach ( array( 'E33G', 'E28A', 'E31A', 'E23', 'B1', 'C1', 'E33F' ) as $code ) {
					$pid = function_exists( 'kitasku_post_by_code' ) ? kitasku_post_by_code( $code ) : 0;
					if ( $pid ) {
						echo '<li><a href="' . esc_url( get_permalink( $pid ) ) . '">' . esc_html( get_the_title( $pid ) ) . '</a></li>';
					}
				}
				?>
			</ul>
		</div>

		<div>
			<h2 class="k-footer__h">Kategori</h2>
			<ul class="k-footer__list">
				<?php
				$terms = get_terms( array( 'taxonomy' => 'kategori_layanan', 'hide_empty' => true, 'orderby' => 'meta_value_num', 'meta_key' => 'k_order' ) );
				if ( ! is_wp_error( $terms ) ) {
					foreach ( array_slice( $terms, 0, 8 ) as $t ) {
						echo '<li><a href="' . esc_url( get_term_link( $t ) ) . '">' . esc_html( $t->name ) . '</a></li>';
					}
				}
				?>
			</ul>
		</div>

		<div>
			<h2 class="k-footer__h">Perusahaan</h2>
			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'k-footer__list', 'depth' => 1 ) );
			}
			?>
			<h2 class="k-footer__h k-footer__h--sp">Kontak</h2>
			<ul class="k-footer__list">
				<?php if ( kitasku_opt( 'email' ) ) : ?><li><?php echo kitasku_icon( 'mail', 16 ); ?> <a href="mailto:<?php echo esc_attr( kitasku_opt( 'email' ) ); ?>"><?php echo esc_html( kitasku_opt( 'email' ) ); ?></a></li><?php endif; ?>
				<?php if ( kitasku_opt( 'phone' ) ) : ?><li><?php echo kitasku_icon( 'phone', 16 ); ?> <a href="tel:<?php echo esc_attr( preg_replace( '/[^\d+]/', '', kitasku_opt( 'phone' ) ) ); ?>"><?php echo esc_html( kitasku_opt( 'phone' ) ); ?></a></li><?php endif; ?>
				<li><a href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>">Formulir konsultasi</a></li>
			</ul>
		</div>
	</div>

	<div class="k-wrap k-footer__legal">
		<p><strong>Penting:</strong> kitasku.com adalah layanan jasa swasta dan bukan bagian dari Direktorat Jenderal Imigrasi. Informasi di situs ini bersifat umum dan bukan nasihat hukum; periksa selalu sumber resmi di <a href="https://www.imigrasi.go.id" rel="noopener" target="_blank">imigrasi.go.id</a>.</p>
		<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( kitasku_opt( 'legal_name', kitasku_opt( 'brand', 'Kitasku' ) ) ); ?>. Hak cipta dilindungi.</p>
	</div>
</footer>

<?php if ( $wa ) : ?>
	<a class="k-wa" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener" aria-label="Chat WhatsApp">
		<?php echo kitasku_icon( 'chat', 26 ); ?>
	</a>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
