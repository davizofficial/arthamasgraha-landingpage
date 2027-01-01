<?php
/**
 * CV. Arthamas Graha Corporate Theme Bootstrap
 * Clear, Formal Indonesian Copy + Google/Gemini Search SEO + 100/100 Performance
 *
 * @package ArthamasGrahaGroup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AG_THEME_VERSION', '2.3.8' );
define( 'AG_THEME_DIR', get_template_directory() );
define( 'AG_THEME_URI', get_template_directory_uri() );

/**
 * Default theme options - formal, clear, easy-to-understand Indonesian (zero buzzwords/personal names).
 *
 * @return array<string, mixed>
 */
function ag_default_options(): array {
	return array(
		'group_name'             => 'CV. Arthamas Graha',
		'primary_entity'         => 'CV. Arthamas Graha',
		'holding_entity'         => 'PT. Eka Wira Nawasena',
		'logo_id'                => 0,
		'favicon_id'             => 0,
		'hero_bg_id'             => 0,
		'profile_image_id'       => 0,
		'hero_kicker'            => '',
		'hero_title'             => 'Jasa Pembangunan, Desain, dan Renovasi Bangunan Terpercaya',
		'hero_subtitle'          => 'CV. Arthamas Graha melayani pembangunan rumah dari nol, desain rumah, renovasi bangunan, serta pengurusan izin PBG dan SLF di wilayah Purwokerto, Banyumas, Purbalingga, dan Jawa Tengah.',
		'survey_badge'           => '',
		'profile_heading'        => 'Profil Perusahaan CV. Arthamas Graha',
		'profile_summary'        => 'Berdiri resmi sejak 12 Desember 2018 di Purwokerto Selatan, Kabupaten Banyumas (NIB & SIUJK: 9120111190417), CV. Arthamas Graha adalah perusahaan yang bergerak di bidang jasa konstruksi, pembangunan gedung, perumahan, dan rumah kos bertingkat, desain arsitektur eksterior dan interior, renovasi bangunan, konsultansi perizinan PBG dan SLF, serta investasi dan pengelolaan anak perusahaan. Kami menjalankan sistem kerja sama yang jelas, jujur, dan bebas riba dengan rincian anggaran biaya (RAB) yang disepakati sejak awal serta standar kualitas bangunan SNI.',
		'stat_1_num'             => 'Sejak 2018',
		'stat_1_label'           => 'Perusahaan Resmi Terdaftar di Banyumas',
		'stat_2_num'             => 'Standar SNI',
		'stat_2_label'           => 'Kualitas Bangunan Kokoh, Aman & Sehat',
		'stat_3_num'             => 'Biaya Jelas',
		'stat_3_label'           => 'Perhitungan RAB Terbuka & Bebas Riba',
		'stat_4_num'             => 'Lengkap',
		'stat_4_label'           => 'Bangun Baru, Desain, Renovasi & Izin PBG',
		'phone_display'          => '0813-2888-1949',
		'phone_office'           => '0857-4109-6008',
		'whatsapp_number'        => '6281328881949',
		'whatsapp_default_text'  => 'Selamat pagi/siang CV. Arthamas Graha, saya ingin berkonsultasi mengenai rencana pembangunan / desain rumah / pengurusan PBG.',
		'email_corporate'        => 'arthamasgraha18@gmail.com',
		'address_full'           => 'Jl. Gerilya Timur No. 08 RT 03/RW 14, Kel. Teluk, Kec. Purwokerto Selatan, Kab. Banyumas, Jawa Tengah 53145',
		'address_short'          => 'Purwokerto Selatan, Kabupaten Banyumas, Jawa Tengah',
		'maps_url'               => 'https://maps.google.com/?q=Jalan+Gerilya+Timur+8+Teluk+Purwokerto+Selatan+Banyumas+53145',
		'company_profile_pdf_id' => 0,
		'investor_heading'       => 'Publikasi Dokumen Perusahaan, Laporan & Legalitas',
		'investor_summary'       => 'Akses Company Profile resmi CV. Arthamas Graha serta informasi izin usaha (NIB & SIUJK: 9120111190417, NPWP: 86.976.484.5-521.000) bagi calon klien, mitra kerja sama, maupun investor.',
		'social_instagram'       => 'https://www.instagram.com/cv_arthamasgraha/',
		'social_tiktok'          => 'https://www.tiktok.com/@arthamasgraha',
		'social_facebook'        => 'https://www.facebook.com/muhghufron.property.1',
		'social_youtube'         => '',
		'social_linkedin'        => '',
		'seo_home_title'         => 'CV. Arthamas Graha - Jasa Konstruksi Rumah, Bangun Rumah, Desain & Izin PBG Purwokerto',
		'seo_home_description'   => 'CV. Arthamas Graha melayani pembangunan rumah dari nol, desain rumah, renovasi bangunan, dan pengurusan izin PBG/SLF di Purwokerto, Banyumas & Purbalingga.',
		'seo_focus_keywords'     => 'CV Arthamas Graha, jasa konstruksi rumah, jasa pembangunan rumah, jasa bangun rumah Purwokerto, kontraktor Banyumas, kontraktor Purbalingga, jasa desain rumah, renovasi rumah, pengurusan PBG SLF Jawa Tengah',
		'faq_1_q'                => 'Layanan apa saja yang dikerjakan oleh CV. Arthamas Graha?',
		'faq_1_a'                => 'Kami melayani empat pekerjaan utama: pembangunan rumah tinggal, rumah kos, dan perumahan dari tanah kosong; pembuatan gambar desain rumah eksterior maupun interior beserta perhitungan RAB; pekerjaan renovasi rumah dan bangunan usaha; serta pengurusan izin bangunan PBG dan SLF.',
		'faq_2_q'                => 'Daerah mana saja yang dilayani oleh CV. Arthamas Graha?',
		'faq_2_a'                => 'Kantor kami berlokasi di Jl. Gerilya Timur No. 08, Purwokerto Selatan, Kabupaten Banyumas. Kami melayani pekerjaan pembangunan dan renovasi di Purwokerto, Banyumas, Purbalingga, Banjarnegara, Cilacap, Bumiayu, dan Jawa Tengah, termasuk survei lokasi gratis untuk wilayah Banyumas dan Purbalingga.',
		'faq_3_q'                => 'Bagaimana cara memulai konsultasi dan perhitungan biaya pembangunan?',
		'faq_3_a'                => 'Anda dapat menghubungi kami untuk peninjauan lokasi dan diskusi kebutuhan ruangan. Selanjutnya tim kami menyusun gambar rencana serta rincian anggaran biaya (RAB) secara terbuka sebelum dituangkan ke dalam kontrak kerja resmi dengan pembayaran bertahap sesuai kemajuan pembangunan.',
		'faq_4_q'                => 'Apakah CV. Arthamas Graha memiliki izin resmi untuk proyek perusahaan dan kerja sama investasi?',
		'faq_4_a'                => 'Ya. CV. Arthamas Graha terdaftar resmi sejak Desember 2018 dengan NIB dan SIUJK 9120111190417 serta NPWP 86.976.484.5-521.000, serta memiliki pengelolaan anak perusahaan bersama PT. Eka Wira Nawasena (Perseroan Terbatas, Nomor Registrasi 2634473).',
		'faq_5_q'                => 'Berapa lama waktu pengerjaan satu proyek?',
		'faq_5_a'                => 'Lama pengerjaan bergantung pada luas bangunan dan tingkat kesulitan pekerjaan. Setelah survei lokasi dan gambar kerja disetujui, kami menyampaikan jadwal pelaksanaan yang jelas beserta tahapan pekerjaannya.',
		'faq_6_q'                => 'Apakah bisa menggunakan jasa desain saja tanpa pembangunan?',
		'faq_6_a'                => 'Bisa. Kami melayani pembuatan gambar desain eksterior, interior, dan gambar kerja teknis. Jika Anda ingin melanjutkan ke pembangunan, gambar tersebut dapat digunakan sebagai dasar pelaksanaan.',
		'faq_7_q'                => 'Apakah pembayaran harus lunas di awal?',
		'faq_7_a'                => 'Tidak. Pembayaran dilakukan bertahap sesuai kesepakatan dan kemajuan pekerjaan di lapangan, dengan rincian yang tertulis jelas dalam kontrak.',
		'faq_8_q'                => 'Bagaimana cara mengurus PBG atau SLF?',
		'faq_8_a'                => 'Hubungi kami dengan informasi lokasi dan jenis bangunan. Tim kami akan memeriksa kebutuhan dokumen, membantu menyiapkan gambar teknis, lalu mendampingi proses pengajuan PBG atau SLF hingga selesai.',
	);
}

/**
 * Get merged theme options.
 *
 * @return array<string, mixed>
 */
function ag_get_options(): array {
	$saved = get_option( 'ag_group_options', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return wp_parse_args( $saved, ag_default_options() );
}

/**
 * Get a single theme option value.
 *
 * @param string $key     Option key.
 * @param mixed  $default Fallback value.
 * @return mixed
 */
function ag_get_option( string $key, $default = '' ) {
	$options = ag_get_options();
	return isset( $options[ $key ] ) && '' !== $options[ $key ] ? $options[ $key ] : $default;
}

/**
 * Build clean WhatsApp deep link.
 *
 * @param string $custom_message Optional custom prefilled message.
 * @return string
 */
function ag_whatsapp_url( string $custom_message = '' ): string {
	$raw_num = preg_replace( '/[^0-9]/', '', (string) ag_get_option( 'whatsapp_number', '6281328881949' ) );
	if ( str_starts_with( $raw_num, '0' ) ) {
		$raw_num = '62' . substr( $raw_num, 1 );
	}
	$msg = '' !== $custom_message ? $custom_message : (string) ag_get_option( 'whatsapp_default_text' );
	return 'https://wa.me/' . $raw_num . '?text=' . rawurlencode( $msg );
}

/**
 * Resolve Company Profile PDF URL.
 *
 * @return string
 */
function ag_company_profile_pdf_url(): string {
	$pdf_id = (int) ag_get_option( 'company_profile_pdf_id', 0 );
	if ( $pdf_id > 0 ) {
		$url = wp_get_attachment_url( $pdf_id );
		if ( is_string( $url ) && '' !== $url ) {
			return $url;
		}
	}
	return AG_THEME_URI . '/assets/docs/Profile-CV-Arthamas-Graha.pdf';
}

/**
 * Get active social media links configured in admin.
 *
 * @return array<string, array{label: string, url: string}>
 */
function ag_active_socials(): array {
	$map = array(
		'instagram' => array(
			'label' => 'Instagram',
			'url'   => (string) ag_get_option( 'social_instagram', 'https://www.instagram.com/cv_arthamasgraha/' ),
		),
		'tiktok'    => array(
			'label' => 'TikTok',
			'url'   => (string) ag_get_option( 'social_tiktok', 'https://www.tiktok.com/@arthamasgraha' ),
		),
		'facebook'  => array(
			'label' => 'Facebook',
			'url'   => (string) ag_get_option( 'social_facebook', 'https://www.facebook.com/muhghufron.property.1' ),
		),
		'youtube'   => array(
			'label' => 'YouTube',
			'url'   => (string) ag_get_option( 'social_youtube', '' ),
		),
		'linkedin'  => array(
			'label' => 'LinkedIn',
			'url'   => (string) ag_get_option( 'social_linkedin', '' ),
		),
	);

	return array_filter(
		$map,
		static function ( array $item ): bool {
			return '' !== trim( $item['url'] );
		}
	);
}

/**
 * Theme Setup & Image Sizes.
 */
function ag_theme_setup(): void {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 96,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_image_size( 'ag-portfolio-card', 800, 600, true );
	add_image_size( 'ag-portfolio-hero', 1280, 800, true );
	add_image_size( 'ag-unit-logo', 320, 160, false );
}
/**
 * One-time sync of the official company profile narrative for existing installations.
 */
function ag_sync_profile_summary_once(): void {
	if ( '1' === (string) get_option( 'ag_profile_summary_sync_v1', '0' ) ) {
		return;
	}
	$saved = get_option( 'ag_group_options', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$defaults                 = ag_default_options();
	$saved['profile_summary'] = (string) $defaults['profile_summary'];
	update_option( 'ag_group_options', $saved );
	update_option( 'ag_profile_summary_sync_v1', '1' );
}
add_action( 'init', 'ag_sync_profile_summary_once' );

add_action( 'after_setup_theme', 'ag_theme_setup' );

/**
 * Remove unnecessary WordPress frontend bloat for 100/100 Lighthouse Performance.
 */
function ag_clean_wp_head(): void {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
}
add_action( 'init', 'ag_clean_wp_head' );

/**
 * Dequeue unused Gutenberg block CSS on custom front-page & portfolio detail.
 */
function ag_optimize_frontend_assets(): void {
	if ( is_front_page() || is_home() || is_singular( 'ag_portfolio' ) ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'wp-block-library-theme' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
	}

	wp_enqueue_style(
		'ag-main-style',
		AG_THEME_URI . '/assets/css/main.css',
		array(),
		AG_THEME_VERSION
	);

	wp_enqueue_script(
		'ag-main-script',
		AG_THEME_URI . '/assets/js/main.js',
		array(),
		AG_THEME_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'ag_optimize_frontend_assets', 20 );

/**
 * Non-render-blocking Google Fonts & LCP Hero Image Preload in <head>.
 */
function ag_output_performance_hints(): void {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com" />' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />' . "\n";
	echo '<link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" />' . "\n";
	echo '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" media="print" onload="this.media=\'all\'" />' . "\n";
	echo '<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" /></noscript>' . "\n";

	if ( is_front_page() || is_home() ) {
		$hero_bg_id  = (int) ag_get_option( 'hero_bg_id', 0 );
		$hero_bg_url = $hero_bg_id > 0 ? (string) wp_get_attachment_image_url( $hero_bg_id, 'full' ) : ( AG_THEME_URI . '/assets/images/hero-bg.webp?ver=' . AG_THEME_VERSION );
		if ( '' !== $hero_bg_url ) {
			echo '<link rel="preload" as="image" href="' . esc_url( $hero_bg_url ) . '" fetchpriority="high" />' . "\n";
		}
	}
}
add_action( 'wp_head', 'ag_output_performance_hints', 1 );

/**
 * Auto-inject descriptive SEO alt text when an attachment lacks manual alt text.
 *
 * @param array<string, string> $attr       Image attributes.
 * @param WP_Post               $attachment Attachment post.
 * @return array<string, string>
 */
function ag_auto_seo_image_alt( array $attr, WP_Post $attachment ): array {
	if ( empty( $attr['alt'] ) ) {
		$parent_id = (int) $attachment->post_parent;
		if ( $parent_id > 0 ) {
			$parent_title = get_the_title( $parent_id );
			$location     = get_post_meta( $parent_id, '_ag_location', true );
			$suffix       = $location ? ' di ' . $location : '';
			$attr['alt']  = trim( $parent_title . $suffix . ' - CV. Arthamas Graha' );
		} else {
			$attr['alt'] = trim( $attachment->post_title . ' - CV. Arthamas Graha' );
		}
	}
	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'ag_auto_seo_image_alt', 10, 2 );

require_once AG_THEME_DIR . '/inc/post-types.php';
require_once AG_THEME_DIR . '/inc/meta-boxes.php';
require_once AG_THEME_DIR . '/inc/theme-options.php';
require_once AG_THEME_DIR . '/inc/inquiry-handler.php';
require_once AG_THEME_DIR . '/inc/seo-schema.php';
require_once AG_THEME_DIR . '/inc/initial-seed.php';
require_once AG_THEME_DIR . '/inc/content-sync.php';
