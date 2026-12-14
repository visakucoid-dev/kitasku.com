<?php
/**
 * Header.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
	<defs>
		<linearGradient id="kg" x1="8" y1="6" x2="56" y2="60" gradientUnits="userSpaceOnUse">
			<stop offset="0" stop-color="#00C4CC"/><stop offset=".55" stop-color="#5B5BE8"/><stop offset="1" stop-color="#7D2AE8"/>
		</linearGradient>
		<symbol id="k-mark" viewBox="0 0 64 64">
			<circle cx="32" cy="32" r="32" fill="url(#kg)"/>
			<g fill="none" stroke="#fff" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"><path d="M23 16.5v31"/><path d="M25.5 33 40.5 18.5"/><path d="M30 31.5 42 47.5"/></g>
			<circle cx="46.5" cy="15.5" r="3.6" fill="#FFD166"/>
		</symbol>
	</defs>
</svg>

<a class="k-skip" href="#konten">Lompat ke konten</a>

<div class="k-topbar">
	<div class="k-wrap k-topbar__in">
		<span><?php echo kitasku_icon( 'shield', 16 ); ?> Data persyaratan <?php echo kitasku_show_fees() ? '&amp; biaya ' : ''; ?>bersumber dari imigrasi.go.id — diperbarui otomatis</span>
		<span class="k-topbar__r">
			<?php if ( kitasku_opt( 'email' ) ) : ?>
				<a href="mailto:<?php echo esc_attr( kitasku_opt( 'email' ) ); ?>"><?php echo esc_html( kitasku_opt( 'email' ) ); ?></a>
			<?php endif; ?>
			<?php if ( kitasku_opt( 'hours' ) ) : ?>
				<span><?php echo esc_html( kitasku_opt( 'hours' ) ); ?></span>
			<?php endif; ?>
		</span>
	</div>
</div>

<header class="k-header" data-k-header>
	<div class="k-wrap k-header__in">
		<?php kitasku_logo(); ?>

		<button class="k-burger" type="button" aria-expanded="false" aria-controls="k-nav" data-k-burger>
			<span class="screen-reader-text">Menu</span><?php echo kitasku_icon( 'menu', 26 ); ?>
		</button>

		<nav id="k-nav" class="k-nav" aria-label="Menu utama" data-k-nav>
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'k-nav__list',
						'depth'          => 1,
					)
				);
			} else {
				echo '<ul class="k-nav__list">';
				echo '<li><a href="' . esc_url( get_post_type_archive_link( 'layanan' ) ?: home_url( '/' ) ) . '">Layanan</a></li>';
				echo '<li><a href="' . esc_url( home_url( '/faq/' ) ) . '">FAQ</a></li>';
				echo '<li><a href="' . esc_url( home_url( '/blog/' ) ) . '">Berita</a></li>';
				echo '<li><a href="' . esc_url( home_url( '/kontak/' ) ) . '">Kontak</a></li>';
				echo '</ul>';
			}
			?>
			<a class="k-btn k-btn--primary k-nav__cta" href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>">Konsultasi gratis</a>
		</nav>
	</div>
</header>

<main id="konten" class="k-main">
