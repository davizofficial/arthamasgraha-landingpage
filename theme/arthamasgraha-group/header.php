<?php
/**
 * Clean Single-Bar Corporate Header - Construction, Investment & Investor Relations
 *
 * @package ArthamasGrahaGroup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$brand_name = (string) ag_get_option( 'primary_entity', 'CV. Arthamas Graha' );
$logo_id    = (int) ag_get_option( 'logo_id', 0 );
$logo_url   = $logo_id > 0 ? wp_get_attachment_image_url( $logo_id, 'full' ) : '';
if ( ! $logo_url && has_custom_logo() ) {
	$custom_logo_id = (int) get_theme_mod( 'custom_logo' );
	$logo_url       = (string) wp_get_attachment_image_url( $custom_logo_id, 'full' );
}
if ( ! $logo_url ) {
	$logo_url = AG_THEME_URI . '/assets/images/logo-ag.webp';
}

$favicon_id  = (int) ag_get_option( 'favicon_id', 0 );
$favicon_url = $favicon_id > 0 ? wp_get_attachment_image_url( $favicon_id, 'full' ) : ( AG_THEME_URI . '/assets/images/logo-ag.png' );
$home_prefix = ( is_front_page() || is_home() ) ? '' : home_url( '/' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php if ( $favicon_url && ! has_site_icon() ) : ?>
		<link rel="icon" type="image/png" href="<?php echo esc_url( $favicon_url ); ?>" />
	<?php endif; ?>
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'ag-corporate-body' ); ?>>
<?php wp_body_open(); ?>

<header class="ag-header" id="site-header">
	<div class="ag-container ag-header__inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ag-brand" aria-label="<?php echo esc_attr( $brand_name ); ?>">
			<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $brand_name ); ?>" class="ag-brand__logo" width="42" height="43" decoding="async" />
			<span class="ag-brand__text">
				<span class="ag-brand__name"><?php echo esc_html( $brand_name ); ?></span>
				<span class="ag-brand__sub">Kontraktor Perdagangan &amp; Jasa</span>
			</span>
		</a>

		<nav class="ag-nav" id="site-nav" aria-label="Navigasi Utama">
			<ul class="ag-nav__list">
				<li><a href="<?php echo esc_url( $home_prefix . '#profil' ); ?>">Profil</a></li>
				<li><a href="<?php echo esc_url( $home_prefix . '#layanan' ); ?>">Layanan</a></li>
				<li><a href="<?php echo esc_url( $home_prefix . '#hubungan-investor' ); ?>">Dokumen &amp; Legalitas</a></li>
				<li><a href="<?php echo esc_url( $home_prefix . '#konstruksi' ); ?>">Konstruksi</a></li>
				<li><a href="<?php echo esc_url( $home_prefix . '#investasi' ); ?>">Investasi</a></li>
				<li><a href="<?php echo esc_url( $home_prefix . '#kontak' ); ?>">Kontak</a></li>
			</ul>
		</nav>

		<div class="ag-header__actions">
			<a href="<?php echo esc_url( $home_prefix . '#kontak' ); ?>" class="ag-btn ag-btn--primary ag-header__cta">
				Hubungi Kami
			</a>
			<button type="button" class="ag-nav-toggle" id="ag-nav-toggle" aria-expanded="false" aria-controls="site-nav" aria-label="Buka Menu Navigasi">
				<span></span>
				<span></span>
				<span></span>
			</button>
		</div>
	</div>
</header>
