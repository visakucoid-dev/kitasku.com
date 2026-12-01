<?php
/**
 * Formulir konsultasi (lead): shortcode [kitasku_form], penyimpanan lead, email notifikasi.
 *
 * Anti-spam tanpa CAPTCHA pihak ketiga:
 *  - honeypot,
 *  - token waktu bertanda tangan HMAC (aman untuk halaman yang di-cache, tidak bergantung nonce sesi),
 *  - batas laju per IP (transient).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function kitasku_form_token() {
	$ts = time();
	return $ts . '.' . hash_hmac( 'sha256', (string) $ts, wp_salt( 'nonce' ) );
}

function kitasku_form_token_valid( $token ) {
	$parts = explode( '.', (string) $token );
	if ( 2 !== count( $parts ) || ! ctype_digit( $parts[0] ) ) {
		return false;
	}
	$age = time() - (int) $parts[0];
	if ( $age < 4 || $age > 3 * DAY_IN_SECONDS ) {
		return false; // terlalu cepat (bot) atau kedaluwarsa
	}
	return hash_equals( hash_hmac( 'sha256', $parts[0], wp_salt( 'nonce' ) ), $parts[1] );
}

add_shortcode(
	'kitasku_form',
	function ( $atts ) {
		$atts = shortcode_atts( array( 'topic' => '', 'title' => 'Konsultasi Gratis' ), $atts, 'kitasku_form' );
		$sent = isset( $_GET['k_sent'] ) ? sanitize_key( wp_unslash( $_GET['k_sent'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		ob_start();
		?>
		<form class="k-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-k-form>
			<?php if ( '1' === $sent ) : ?>
				<div class="k-alert k-alert--ok" role="status">Terima kasih! Permintaan Anda sudah kami terima. Tim kami akan membalas secepatnya.
					<?php if ( kitasku_wa_link() ) : ?>
						<a href="<?php echo esc_url( kitasku_wa_link( 'Halo kitasku, saya baru mengirim formulir konsultasi.' ) ); ?>" rel="noopener">Percepat via WhatsApp</a>
					<?php endif; ?>
				</div>
			<?php elseif ( 'err' === $sent ) : ?>
				<div class="k-alert k-alert--err" role="alert">Maaf, pengiriman gagal. Mohon periksa isian Anda lalu coba lagi.</div>
			<?php endif; ?>
			<input type="hidden" name="action" value="kitasku_lead">
			<input type="hidden" name="k_t" value="<?php echo esc_attr( kitasku_form_token() ); ?>">
			<input type="hidden" name="k_src" value="<?php echo esc_url( home_url( add_query_arg( null, null ) ) ); ?>">
			<p class="k-hp" aria-hidden="true"><label>Jangan isi <input type="text" name="k_website" tabindex="-1" autocomplete="off"></label></p>
			<div class="k-grid">
				<label>Nama lengkap
					<input type="text" name="k_name" required maxlength="100" autocomplete="name">
				</label>
				<label>Email
					<input type="email" name="k_email" required maxlength="120" autocomplete="email">
				</label>
				<label>WhatsApp / Telepon
					<input type="tel" name="k_phone" maxlength="30" autocomplete="tel" placeholder="+62…">
				</label>
				<label>Negara asal
					<input type="text" name="k_country" maxlength="60" autocomplete="country-name">
				</label>
			</div>
			<label>Layanan yang diminati
				<input type="text" name="k_topic" maxlength="120" value="<?php echo esc_attr( $atts['topic'] ); ?>" placeholder="mis. KITAS Investor E28A / Visa Digital Nomad E33G">
			</label>
			<label>Ceritakan kebutuhan Anda
				<textarea name="k_message" rows="4" maxlength="2000" required></textarea>
			</label>
			<label class="k-consent"><input type="checkbox" name="k_consent" value="1" required> Saya setuju data saya digunakan untuk menghubungi saya terkait konsultasi ini.</label>
			<button class="k-btn k-btn--primary" type="submit"><span>Kirim permintaan konsultasi</span> <?php echo kitasku_icon( 'arrow', 20 ); ?></button>
			<p class="k-note">Gratis, tanpa kewajiban. Data Anda hanya digunakan untuk keperluan konsultasi.</p>
		</form>
		<?php
		return ob_get_clean();
	}
);

function kitasku_lead_redirect( $ok ) {
	$back = wp_get_referer();
	if ( ! $back ) {
		$back = home_url( '/' );
	}
	$back = remove_query_arg( 'k_sent', $back );
	wp_safe_redirect( add_query_arg( 'k_sent', $ok ? '1' : 'err', $back ) . '#konsultasi' );
	exit;
}

add_action( 'admin_post_nopriv_kitasku_lead', 'kitasku_handle_lead' );
add_action( 'admin_post_kitasku_lead', 'kitasku_handle_lead' );

function kitasku_handle_lead() {
	// Honeypot terisi: anggap sukses supaya bot tidak tahu.
	if ( ! empty( $_POST['k_website'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		kitasku_lead_redirect( true );
	}
	if ( ! kitasku_form_token_valid( isset( $_POST['k_t'] ) ? wp_unslash( $_POST['k_t'] ) : '' ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		kitasku_lead_redirect( false );
	}

	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'x';
	$key = 'kitasku_rl_' . md5( $ip );
	$n   = (int) get_transient( $key );
	if ( $n >= 8 ) { // batas per IP per jam (longgar agar aman di balik proxy bersama)
		kitasku_lead_redirect( false );
	}
	set_transient( $key, $n + 1, HOUR_IN_SECONDS );

	$name    = sanitize_text_field( wp_unslash( $_POST['k_name'] ?? '' ) ); // phpcs:ignore WordPress.Security.NonceVerification
	$email   = sanitize_email( wp_unslash( $_POST['k_email'] ?? '' ) ); // phpcs:ignore WordPress.Security.NonceVerification
	$phone   = sanitize_text_field( wp_unslash( $_POST['k_phone'] ?? '' ) ); // phpcs:ignore WordPress.Security.NonceVerification
	$country = sanitize_text_field( wp_unslash( $_POST['k_country'] ?? '' ) ); // phpcs:ignore WordPress.Security.NonceVerification
	$topic   = sanitize_text_field( wp_unslash( $_POST['k_topic'] ?? '' ) ); // phpcs:ignore WordPress.Security.NonceVerification
	$message = sanitize_textarea_field( wp_unslash( $_POST['k_message'] ?? '' ) ); // phpcs:ignore WordPress.Security.NonceVerification
	$source  = esc_url_raw( wp_unslash( $_POST['k_src'] ?? '' ) ); // phpcs:ignore WordPress.Security.NonceVerification

	if ( '' === $name || ! is_email( $email ) || '' === $message || empty( $_POST['k_consent'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		kitasku_lead_redirect( false );
	}
	// Tolak pesan dengan terlalu banyak tautan (indikasi spam).
	if ( preg_match_all( '#https?://#i', $message ) > 2 ) {
		kitasku_lead_redirect( true );
	}

	$id = wp_insert_post(
		array(
			'post_type'   => 'lead',
			'post_status' => 'publish',
			'post_title'  => $name . ( $topic ? ' — ' . $topic : '' ),
		)
	);
	if ( $id && ! is_wp_error( $id ) ) {
		update_post_meta( $id, '_email', $email );
		update_post_meta( $id, '_phone', $phone );
		update_post_meta( $id, '_country', $country );
		update_post_meta( $id, '_topic', $topic );
		update_post_meta( $id, '_message', $message );
		update_post_meta( $id, '_source', $source );
	}

	$to      = kitasku_opt( 'lead_email', get_option( 'admin_email' ) );
	$subject = '[Kitasku] Konsultasi baru: ' . $name . ( $topic ? ' — ' . $topic : '' );
	$body    = "Nama: $name\nEmail: $email\nWhatsApp/Telepon: $phone\nNegara: $country\nLayanan: $topic\nHalaman: $source\n\nPesan:\n$message\n";
	$headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );
	// Nama bisa mengandung karakter header; sanitize_text_field sudah menghapus newline.
	wp_mail( $to, $subject, $body, $headers );

	kitasku_lead_redirect( true );
}
