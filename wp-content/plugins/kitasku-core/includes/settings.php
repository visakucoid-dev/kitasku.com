<?php
/**
 * Halaman pengaturan bisnis: Settings → Kitasku.
 * Semua opsional. Situs tetap berfungsi penuh bila dikosongkan; data kontak/alamat
 * baru tampil (dan masuk schema) jika diisi — tidak ada data palsu.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function kitasku_biz_fields() {
	return array(
		'brand'      => array( 'Nama brand', 'text', 'Kitasku' ),
		'legal_name' => array( 'Nama badan usaha (opsional)', 'text', '' ),
		'whatsapp'   => array( 'Nomor WhatsApp (format 62812...)', 'text', '' ),
		'phone'      => array( 'Telepon', 'text', '' ),
		'email'      => array( 'Email bisnis', 'email', '' ),
		'address'    => array( 'Alamat kantor', 'textarea', '' ),
		'city'       => array( 'Kota', 'text', '' ),
		'region'     => array( 'Provinsi', 'text', '' ),
		'postal'     => array( 'Kode pos', 'text', '' ),
		'hours'      => array( 'Jam layanan (mis. Senin–Jumat 09.00–17.00)', 'text', '' ),
		'instagram'  => array( 'URL Instagram', 'url', '' ),
		'facebook'   => array( 'URL Facebook', 'url', '' ),
		'linkedin'   => array( 'URL LinkedIn', 'url', '' ),
		'youtube'    => array( 'URL YouTube', 'url', '' ),
		'tiktok'     => array( 'URL TikTok', 'url', '' ),
		'lead_email' => array( 'Email penerima notifikasi lead (default: admin)', 'email', '' ),
	);
}

add_action(
	'admin_menu',
	function () {
		add_options_page( 'Kitasku', 'Kitasku', 'manage_options', 'kitasku-biz', 'kitasku_render_settings' );
	}
);

add_action(
	'admin_init',
	function () {
		register_setting(
			'kitasku_biz_group',
			'kitasku_biz',
			array(
				'type'              => 'array',
				'sanitize_callback' => function ( $in ) {
					$out = array();
					foreach ( kitasku_biz_fields() as $key => $f ) {
						$v = isset( $in[ $key ] ) ? wp_unslash( $in[ $key ] ) : '';
						switch ( $f[1] ) {
							case 'url':
								$out[ $key ] = esc_url_raw( $v );
								break;
							case 'email':
								$out[ $key ] = sanitize_email( $v );
								break;
							case 'textarea':
								$out[ $key ] = sanitize_textarea_field( $v );
								break;
							default:
								$out[ $key ] = sanitize_text_field( $v );
						}
					}
					return $out;
				},
			)
		);
	}
);

function kitasku_render_settings() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$opts = (array) get_option( 'kitasku_biz', array() );
	echo '<div class="wrap"><h1>Pengaturan Bisnis Kitasku</h1>';
	echo '<p>Isi data kontak asli bisnis Anda. Data ini otomatis dipakai di header, footer, tombol WhatsApp, formulir, dan schema SEO. Kolom kosong tidak ditampilkan.</p>';
	echo '<form method="post" action="options.php">';
	settings_fields( 'kitasku_biz_group' );
	echo '<table class="form-table" role="presentation">';
	foreach ( kitasku_biz_fields() as $key => $f ) {
		$val = isset( $opts[ $key ] ) ? $opts[ $key ] : $f[2];
		echo '<tr><th scope="row"><label for="kb_' . esc_attr( $key ) . '">' . esc_html( $f[0] ) . '</label></th><td>';
		if ( 'textarea' === $f[1] ) {
			printf( '<textarea id="kb_%1$s" name="kitasku_biz[%1$s]" rows="3" class="large-text">%2$s</textarea>', esc_attr( $key ), esc_textarea( $val ) );
		} else {
			printf( '<input id="kb_%1$s" type="%3$s" name="kitasku_biz[%1$s]" value="%2$s" class="regular-text">', esc_attr( $key ), esc_attr( $val ), esc_attr( $f[1] ) );
		}
		echo '</td></tr>';
	}
	echo '</table>';
	submit_button();
	echo '</form></div>';
}

/**
 * Pemberitahuan admin bila WhatsApp/email belum diisi (sekali, bisa ditutup).
 */
add_action(
	'admin_notices',
	function () {
		if ( ! current_user_can( 'manage_options' ) || kitasku_opt( 'whatsapp' ) || get_user_meta( get_current_user_id(), 'kitasku_dismiss_biz', true ) ) {
			return;
		}
		$url = admin_url( 'options-general.php?page=kitasku-biz' );
		echo '<div class="notice notice-info"><p><strong>Kitasku:</strong> Lengkapi <a href="' . esc_url( $url ) . '">data kontak bisnis</a> (WhatsApp, email, alamat) agar tombol konsultasi, footer, dan schema SEO tampil lengkap.</p></div>';
	}
);
