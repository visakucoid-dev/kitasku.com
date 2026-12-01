<?php
/**
 * CPT: layanan (katalog visa/izin), lead (permintaan konsultasi). Taksonomi: kategori_layanan.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'kitasku_register_post_types' );

function kitasku_register_post_types() {
	register_post_type(
		'layanan',
		array(
			'labels'       => array(
				'name'          => 'Layanan',
				'singular_name' => 'Layanan',
				'menu_name'     => 'Layanan Visa',
				'add_new_item'  => 'Tambah Layanan',
				'edit_item'     => 'Ubah Layanan',
				'search_items'  => 'Cari Layanan',
			),
			'public'       => true,
			'has_archive'  => 'layanan',
			'rewrite'      => array( 'slug' => 'layanan', 'with_front' => false ),
			'menu_icon'    => 'dashicons-id-alt',
			'menu_position'=> 5,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
			'show_in_rest' => true,
		)
	);

	register_taxonomy(
		'kategori_layanan',
		'layanan',
		array(
			'labels'       => array( 'name' => 'Kategori Layanan', 'singular_name' => 'Kategori Layanan' ),
			'public'       => true,
			'hierarchical' => true,
			'rewrite'      => array( 'slug' => 'kategori', 'with_front' => false ),
			'show_in_rest' => true,
		)
	);

	register_post_type(
		'lead',
		array(
			'labels'          => array(
				'name'          => 'Permintaan Konsultasi',
				'singular_name' => 'Permintaan Konsultasi',
				'menu_name'     => 'Leads',
			),
			'public'          => false,
			'show_ui'         => true,
			'menu_icon'       => 'dashicons-email-alt',
			'menu_position'   => 6,
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}

/**
 * Kolom admin ringkas untuk Leads.
 */
add_filter(
	'manage_lead_posts_columns',
	function ( $cols ) {
		return array(
			'cb'      => $cols['cb'],
			'title'   => 'Nama',
			'k_email' => 'Email',
			'k_wa'    => 'WhatsApp',
			'k_topic' => 'Layanan diminati',
			'date'    => 'Tanggal',
		);
	}
);

add_action(
	'manage_lead_posts_custom_column',
	function ( $col, $post_id ) {
		$map = array( 'k_email' => '_email', 'k_wa' => '_phone', 'k_topic' => '_topic' );
		if ( isset( $map[ $col ] ) ) {
			echo esc_html( (string) get_post_meta( $post_id, $map[ $col ], true ) );
		}
	},
	10,
	2
);

/**
 * Metabox ringkas: tampilkan pesan lead di layar edit.
 */
add_action(
	'add_meta_boxes_lead',
	function () {
		add_meta_box(
			'kitasku_lead_detail',
			'Detail Permintaan',
			function ( $post ) {
				$rows = array(
					'Email'    => get_post_meta( $post->ID, '_email', true ),
					'WhatsApp' => get_post_meta( $post->ID, '_phone', true ),
					'Negara'   => get_post_meta( $post->ID, '_country', true ),
					'Layanan'  => get_post_meta( $post->ID, '_topic', true ),
					'Halaman'  => get_post_meta( $post->ID, '_source', true ),
				);
				echo '<table class="widefat striped"><tbody>';
				foreach ( $rows as $k => $v ) {
					printf( '<tr><th style="width:140px">%s</th><td>%s</td></tr>', esc_html( $k ), esc_html( (string) $v ) );
				}
				echo '</tbody></table><h4>Pesan</h4><p>' . nl2br( esc_html( (string) get_post_meta( $post->ID, '_message', true ) ) ) . '</p>';
			}
		);
	}
);
