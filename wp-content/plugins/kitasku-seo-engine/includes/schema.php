<?php
/**
 * Schema JSON-LD (@graph): Organization/ProfessionalService, WebSite+SearchAction, WebPage,
 * BreadcrumbList, Service (layanan), Article (berita), ItemList (katalog), FAQPage.
 *
 * Prinsip: hanya mengeluarkan data yang NYATA (alamat/telepon/sosmed muncul bila diisi di
 * Pengaturan Kitasku). Tidak ada rating/review palsu.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'wp',
	function () {
		if ( kseo_on( 'schema' ) ) {
			add_action( 'wp_head', 'kseo_print_schema', 5 );
			add_action( 'wp_footer', 'kseo_print_faq_schema', 50 );
		}
	}
);

function kseo_schema_id( $what ) {
	return trailingslashit( home_url( '/' ) ) . '#' . $what;
}

function kseo_logo_url() {
	$id = get_theme_mod( 'custom_logo' );
	if ( $id ) {
		$u = wp_get_attachment_image_url( $id, 'full' );
		if ( $u ) {
			return $u;
		}
	}
	$f = get_template_directory() . '/assets/img/favicon-512.png';
	return file_exists( $f ) ? get_template_directory_uri() . '/assets/img/favicon-512.png' : '';
}

function kseo_org_node() {
	$opt = function ( $k ) {
		return function_exists( 'kitasku_opt' ) ? kitasku_opt( $k ) : '';
	};
	$name = $opt( 'brand' ) ?: kseo_text( get_bloginfo( 'name' ) );
	$org  = array(
		'@type'       => array( 'Organization', 'ProfessionalService' ),
		'@id'         => kseo_schema_id( 'organization' ),
		'name'        => $name,
		'url'         => home_url( '/' ),
		'description' => kseo_text( get_bloginfo( 'description' ) ),
		'areaServed'  => array( '@type' => 'Country', 'name' => 'Indonesia' ),
		'knowsAbout'  => array( 'Visa Indonesia', 'KITAS', 'KITAP', 'Izin tinggal terbatas', 'Golden Visa Indonesia', 'Visa digital nomad E33G', 'Visa investor E28A', 'PT PMA', 'Imigrasi Indonesia' ),
		'knowsLanguage' => array( 'id', 'en' ),
	);
	if ( $opt( 'legal_name' ) ) {
		$org['legalName'] = $opt( 'legal_name' );
	}
	$logo = kseo_logo_url();
	if ( $logo ) {
		$org['logo']  = array( '@type' => 'ImageObject', 'url' => $logo, 'width' => 512, 'height' => 512 );
		$org['image'] = $logo;
	}
	$same = array();
	foreach ( array( 'instagram', 'facebook', 'linkedin', 'youtube', 'tiktok' ) as $s ) {
		if ( $opt( $s ) ) {
			$same[] = $opt( $s );
		}
	}
	if ( $same ) {
		$org['sameAs'] = $same;
	}
	$contacts = array();
	if ( $opt( 'phone' ) || $opt( 'whatsapp' ) ) {
		$contacts[] = array_filter(
			array(
				'@type'             => 'ContactPoint',
				'contactType'       => 'customer service',
				'telephone'         => $opt( 'phone' ) ?: '+' . preg_replace( '/\D+/', '', $opt( 'whatsapp' ) ),
				'availableLanguage' => array( 'Indonesian', 'English' ),
				'areaServed'        => 'ID',
			)
		);
	}
	if ( $opt( 'email' ) ) {
		$org['email'] = $opt( 'email' );
		$contacts[]   = array( '@type' => 'ContactPoint', 'contactType' => 'customer support', 'email' => $opt( 'email' ), 'availableLanguage' => array( 'Indonesian', 'English' ) );
	}
	if ( $contacts ) {
		$org['contactPoint'] = $contacts;
	}
	if ( $opt( 'address' ) ) {
		$org['address'] = array_filter(
			array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => $opt( 'address' ),
				'addressLocality' => $opt( 'city' ),
				'addressRegion'   => $opt( 'region' ),
				'postalCode'      => $opt( 'postal' ),
				'addressCountry'  => 'ID',
			)
		);
	}
	return $org;
}

function kseo_breadcrumb_node( $url ) {
	$items = array( array( 'Beranda', home_url( '/' ) ) );
	if ( is_singular( 'layanan' ) ) {
		$items[] = array( 'Layanan', get_post_type_archive_link( 'layanan' ) );
		$terms   = get_the_terms( get_the_ID(), 'kategori_layanan' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$items[] = array( $terms[0]->name, get_term_link( $terms[0] ) );
		}
		$items[] = array( get_the_title(), $url );
	} elseif ( is_post_type_archive( 'layanan' ) ) {
		$items[] = array( 'Layanan', $url );
	} elseif ( is_tax( 'kategori_layanan' ) ) {
		$items[] = array( 'Layanan', get_post_type_archive_link( 'layanan' ) );
		$items[] = array( single_term_title( '', false ), $url );
	} elseif ( is_singular( 'post' ) ) {
		$blog    = get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/blog/' );
		$items[] = array( 'Berita', $blog );
		$items[] = array( get_the_title(), $url );
	} elseif ( is_page() && ! is_front_page() ) {
		$items[] = array( get_the_title(), $url );
	} else {
		return null;
	}
	$list = array();
	foreach ( $items as $i => $it ) {
		$list[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => kseo_text( $it[0] ), 'item' => $it[1] );
	}
	return array( '@type' => 'BreadcrumbList', '@id' => $url . '#breadcrumb', 'itemListElement' => $list );
}

function kseo_print_schema() {
	$ctx   = kseo_context();
	$url   = $ctx['url'];
	$graph = array();
	$graph[] = kseo_org_node();
	$graph[] = array(
		'@type'           => 'WebSite',
		'@id'             => kseo_schema_id( 'website' ),
		'url'             => home_url( '/' ),
		'name'            => kseo_text( get_bloginfo( 'name' ) ),
		'description'     => kseo_text( get_bloginfo( 'description' ) ),
		'inLanguage'      => 'id-ID',
		'publisher'       => array( '@id' => kseo_schema_id( 'organization' ) ),
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => array( '@type' => 'EntryPoint', 'urlTemplate' => home_url( '/?s={search_term_string}' ) ),
			'query-input' => 'required name=search_term_string',
		),
	);

	if ( is_404() || is_search() ) {
		kseo_emit_graph( $graph );
		return;
	}

	$page_type = 'WebPage';
	if ( is_post_type_archive( 'layanan' ) || is_tax( 'kategori_layanan' ) ) {
		$page_type = 'CollectionPage';
	} elseif ( is_page( 'kontak' ) ) {
		$page_type = 'ContactPage';
	} elseif ( is_page( 'tentang-kami' ) ) {
		$page_type = 'AboutPage';
	}
	$page = array(
		'@type'      => $page_type,
		'@id'        => $url . '#webpage',
		'url'        => $url,
		'name'       => kseo_text( preg_replace( '/\s*[|—-]\s*' . preg_quote( get_bloginfo( 'name' ), '/' ) . '$/u', '', $ctx['title'] ) ),
		'isPartOf'   => array( '@id' => kseo_schema_id( 'website' ) ),
		'about'      => array( '@id' => kseo_schema_id( 'organization' ) ),
		'inLanguage' => 'id-ID',
	);
	if ( $ctx['desc'] ) {
		$page['description'] = $ctx['desc'];
	}
	if ( $ctx['image'] ) {
		$page['primaryImageOfPage'] = array( '@type' => 'ImageObject', 'url' => $ctx['image'] );
	}
	if ( is_singular() ) {
		$page['datePublished'] = get_the_date( 'c' );
		$page['dateModified']  = get_the_modified_date( 'c' );
	}
	$bc = kseo_breadcrumb_node( $url );
	if ( $bc ) {
		$page['breadcrumb'] = array( '@id' => $bc['@id'] );
	}
	$graph[] = $page;
	if ( $bc ) {
		$graph[] = $bc;
	}

	// Service (halaman layanan)
	if ( is_singular( 'layanan' ) ) {
		$code    = get_post_meta( get_the_ID(), '_kitasku_code', true );
		$terms   = get_the_terms( get_the_ID(), 'kategori_layanan' );
		$service = array(
			'@type'       => 'Service',
			'@id'         => $url . '#service',
			'name'        => kseo_text( get_the_title() ),
			'serviceType' => ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : 'Layanan visa dan izin tinggal Indonesia',
			'description' => $ctx['desc'],
			'url'         => $url,
			'provider'    => array( '@id' => kseo_schema_id( 'organization' ) ),
			'areaServed'  => array( '@type' => 'Country', 'name' => 'Indonesia' ),
			'mainEntityOfPage' => array( '@id' => $url . '#webpage' ),
		);
		if ( $code ) {
			$service['identifier'] = $code;
		}
		$graph[] = $service;
	}

	// Article (berita)
	if ( is_singular( 'post' ) ) {
		$graph[] = array_filter(
			array(
				'@type'            => 'Article',
				'@id'              => $url . '#article',
				'headline'         => kseo_trunc( get_the_title(), 108, '' ),
				'description'      => $ctx['desc'],
				'datePublished'    => get_the_date( 'c' ),
				'dateModified'     => get_the_modified_date( 'c' ),
				'mainEntityOfPage' => array( '@id' => $url . '#webpage' ),
				'author'           => array( '@id' => kseo_schema_id( 'organization' ) ),
				'publisher'        => array( '@id' => kseo_schema_id( 'organization' ) ),
				'image'            => $ctx['image'] ?: null,
				'inLanguage'       => 'id-ID',
			)
		);
	}

	// ItemList (katalog)
	if ( is_post_type_archive( 'layanan' ) || is_tax( 'kategori_layanan' ) ) {
		global $wp_query;
		$els = array();
		$i   = 1;
		foreach ( (array) $wp_query->posts as $p ) {
			$els[] = array( '@type' => 'ListItem', 'position' => $i++, 'url' => get_permalink( $p ), 'name' => kseo_text( get_the_title( $p ) ) );
			if ( $i > 200 ) {
				break;
			}
		}
		if ( $els ) {
			$graph[] = array( '@type' => 'ItemList', '@id' => $url . '#list', 'numberOfItems' => count( $els ), 'itemListElement' => $els );
		}
	}

	kseo_emit_graph( $graph );
}

function kseo_emit_graph( $graph ) {
	$json = wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => array_values( $graph ) ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
	// Cegah penutupan tag script lewat konten.
	$json = str_replace( '</', '<\/', $json );
	echo '<script type="application/ld+json" class="kseo-schema">' . $json . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput
}

/**
 * FAQPage: dari daftar FAQ yang dirender tema pada halaman ini.
 */
function kseo_print_faq_schema() {
	global $kitasku_faq_items;
	if ( empty( $kitasku_faq_items ) || ! is_array( $kitasku_faq_items ) || is_404() || is_search() ) {
		return;
	}
	$main = array();
	foreach ( $kitasku_faq_items as $f ) {
		if ( empty( $f[0] ) || empty( $f[1] ) ) {
			continue;
		}
		$main[] = array(
			'@type'          => 'Question',
			'name'           => kseo_text( $f[0] ),
			'acceptedAnswer' => array( '@type' => 'Answer', 'text' => kseo_text( $f[1] ) ),
		);
	}
	if ( ! $main ) {
		return;
	}
	$url = kseo_context()['url'];
	kseo_emit_graph(
		array(
			array(
				'@type'      => 'FAQPage',
				'@id'        => $url . '#faq',
				'url'        => $url,
				'mainEntity' => $main,
			),
		)
	);
}
