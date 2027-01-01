<?php
/**
 * Lightweight Local WordPress Runtime Shim for 1:1 Theme Live Preview
 * Role-based governance & institutional descriptions (zero personal names).
 */

define( 'ABSPATH', dirname( __DIR__ ) . '/' );

$GLOBALS['ag_hooks_actions'] = array();
$GLOBALS['ag_hooks_filters'] = array();
$GLOBALS['ag_route_mode']    = 'front_page';
$GLOBALS['ag_current_post']  = null;
$GLOBALS['ag_main_posts']    = array();
$GLOBALS['ag_main_idx']      = -1;

$GLOBALS['ag_mock_terms'] = array(
	(object) array( 'term_id' => 1, 'slug' => 'bangun-rumah-baru', 'name' => 'Rumah Tinggal & Perumahan' ),
	(object) array( 'term_id' => 2, 'slug' => 'rumah-kos-komersial', 'name' => 'Rumah Kos & Komersial' ),
	(object) array( 'term_id' => 3, 'slug' => 'perizinan-pbg-slf', 'name' => 'Perizinan PBG & SLF' ),
	(object) array( 'term_id' => 4, 'slug' => 'renovasi-bangunan', 'name' => 'Renovasi Bangunan' ),
);

$GLOBALS['ag_mock_posts'] = array(
	101 => array(
		'ID'        => 101,
		'post_type' => 'ag_unit',
		'title'     => 'PT. Eka Wira Nawasena',
		'slug'      => 'pt-eka-wira-nawasena',
		'thumb'     => '',
		'terms'     => array(),
		'meta'      => array(
			'_ag_unit_legal_type' => 'Perseroan Terbatas (PT)',
			'_ag_unit_reg_number' => 'Nomor Registrasi: 2634473',
			'_ag_unit_sector'     => 'Investasi Properti & Pengembangan Kawasan',
			'_ag_unit_role'       => 'Entitas Pengelola Investasi & Anak Perusahaan',
			'_ag_unit_address'    => 'Jalan Gerilya Timur Nomor 8, Banyumas, Jawa Tengah',
			'_ag_unit_desc'       => 'Mengelola investasi pengembangan lahan, perumahan komersial, serta kerja sama modal jangka panjang sebagai Perseroan Terbatas terdaftar.',
			'_ag_unit_url'        => 'https://companieshouse.id/eka-wira-nawasena',
		),
	),
	102 => array(
		'ID'        => 102,
		'post_type' => 'ag_unit',
		'title'     => 'CV. Arthamas Graha',
		'slug'      => 'cv-arthamas-graha',
		'thumb'     => '/theme/assets/images/logo-ag.webp',
		'terms'     => array(),
		'meta'      => array(
			'_ag_unit_legal_type' => 'Perseroan Komanditer (CV)',
			'_ag_unit_reg_number' => 'NIB / SIUJK: 9120111190417',
			'_ag_unit_sector'     => 'Jasa Konstruksi, Pengadaan & Perdagangan',
			'_ag_unit_role'       => 'Entitas Utama Pelaksana Konstruksi',
			'_ag_unit_address'    => 'Jl. Gerilya Timur No. 08 Kel. Teluk, Purwokerto Selatan, Kab. Banyumas',
			'_ag_unit_desc'       => 'Didirikan berdasarkan Akta Pendirian No. 15 tanggal 12 Desember 2018 dan dikelola oleh Direktur. Mengerjakan pembangunan gedung, perumahan, rumah kos bertingkat, serta pengadaan proyek swasta.',
			'_ag_unit_url'        => '',
		),
	),
	201 => array(
		'ID'        => 201,
		'post_type' => 'ag_portfolio',
		'title'     => 'Pembangunan Rumah Kos 2 Lantai Purwokerto',
		'slug'      => 'pembangunan-rumah-kos-2-lantai-purwokerto',
		'thumb'     => '/theme/assets/images/portfolio-kos.webp',
		'terms'     => array( $GLOBALS['ag_mock_terms'][1] ),
		'meta'      => array(
			'_ag_location'       => 'Purwokerto, Banyumas',
			'_ag_year'           => '2021',
			'_ag_specs'          => 'Rumah Kos 2 Lantai',
			'_ag_maps_url'       => 'https://maps.google.com/?q=Purwokerto,+Banyumas',
			'_ag_client_name'    => 'Investor Properti Kos Swasta',
			'_ag_project_status' => 'Selesai Serah Terima',
			'_ag_scope'          => 'Konstruksi Struktur 2 Lantai, Kamar Kos, Balkon & PBG',
			'_ag_summary'        => 'Pembangunan gedung rumah kos 2 lantai di Purwokerto beserta pendampingan dokumen Persetujuan Bangunan Gedung (PBG).',
			'_ag_featured'       => '1',
		),
	),
	202 => array(
		'ID'        => 202,
		'post_type' => 'ag_portfolio',
		'title'     => 'Pembangunan Rumah Tinggal Type 210 Toyareja',
		'slug'      => 'pembangunan-rumah-tinggal-type-210-toyareja',
		'thumb'     => '/theme/assets/images/portfolio-house.webp',
		'terms'     => array( $GLOBALS['ag_mock_terms'][0] ),
		'meta'      => array(
			'_ag_location'       => 'Toyareja, Purbalingga',
			'_ag_year'           => '2022',
			'_ag_specs'          => 'Rumah Tinggal Type 210',
			'_ag_maps_url'       => 'https://maps.google.com/?q=Toyareja,+Purbalingga',
			'_ag_client_name'    => 'Pemilik Hunian Pribadi',
			'_ag_project_status' => 'Selesai Serah Terima',
			'_ag_scope'          => 'Pembangunan Rumah Tinggal dari Nol & Penyelesaian Fasad',
			'_ag_summary'        => 'Pembangunan rumah tinggal pribadi Type 210 di Toyareja, Kabupaten Purbalingga dengan standar mutu struktur SNI dan tata ruang keluarga yang luas.',
			'_ag_featured'       => '1',
		),
	),
	203 => array(
		'ID'        => 203,
		'post_type' => 'ag_portfolio',
		'title'     => 'Pembangunan Unit Perumahan Bukit Nirwana & Griya Purnama',
		'slug'      => 'pembangunan-perumahan-bukit-nirwana-griya-purnama',
		'thumb'     => '/theme/assets/images/portfolio-perumahan.webp',
		'terms'     => array( $GLOBALS['ag_mock_terms'][0] ),
		'meta'      => array(
			'_ag_location'       => 'Purwokerto, Banyumas',
			'_ag_year'           => '2022–2023',
			'_ag_specs'          => 'Hunian Perumahan Type 90 & Type 52',
			'_ag_maps_url'       => 'https://maps.google.com/?q=Purwokerto,+Banyumas',
			'_ag_client_name'    => 'Kawasan Perumahan Purwokerto',
			'_ag_project_status' => 'Selesai Serah Terima',
			'_ag_scope'          => 'Konstruksi Unit Hunian Kawasan & Infrastruktur Pendukung',
			'_ag_summary'        => 'Pembangunan rumah Type 90 di Perum Bukit Nirwana dan rumah Type 52 di Perum Griya Purnama Purwokerto.',
			'_ag_featured'       => '1',
		),
	),
	204 => array(
		'ID'        => 204,
		'post_type' => 'ag_portfolio',
		'title'     => 'Perizinan PBG Perumahan Bukit Nirwana (21 Unit) & Griya Purnama (16 Unit)',
		'slug'      => 'perizinan-pbg-perumahan-bukit-nirwana-griya-purnama',
		'thumb'     => '/theme/assets/images/design-gresidence.webp',
		'terms'     => array( $GLOBALS['ag_mock_terms'][2] ),
		'meta'      => array(
			'_ag_location'       => 'Patikraja & Purwokerto Selatan, Banyumas',
			'_ag_year'           => '2022–2023',
			'_ag_specs'          => 'Total 37 Unit Kawasan Perumahan Developer',
			'_ag_maps_url'       => 'https://maps.google.com/?q=Patikraja,+Banyumas',
			'_ag_client_name'    => 'PT. Adi Propertindo & PT. Maranatha Properti',
			'_ag_project_status' => 'Selesai Terbit (PBG/SLF)',
			'_ag_scope'          => 'Konsultasi Teknis, Gambar Kerja & Pengurusan PBG Perumahan',
			'_ag_summary'        => 'Pengurusan dokumen perizinan perumahan Bukit Nirwana 21 unit di Patikraja (PT. Adi Propertindo) serta Perumahan Griya Purnama 16 unit di Purwokerto Selatan (PT. Maranatha Properti).',
			'_ag_featured'       => '1',
		),
	),
	205 => array(
		'ID'        => 205,
		'post_type' => 'ag_portfolio',
		'title'     => 'Pembangunan Rumah Tinggal Pribadi Sokaraja',
		'slug'      => 'pembangunan-rumah-tinggal-pribadi-sokaraja',
		'thumb'     => '/theme/assets/images/portfolio-house.webp',
		'terms'     => array( $GLOBALS['ag_mock_terms'][0] ),
		'meta'      => array(
			'_ag_location'       => 'Sokaraja, Banyumas',
			'_ag_year'           => '2021',
			'_ag_specs'          => 'Rumah Tinggal',
			'_ag_maps_url'       => 'https://maps.google.com/?q=Sokaraja,+Banyumas',
			'_ag_client_name'    => 'Pemilik Hunian Pribadi',
			'_ag_project_status' => 'Selesai Serah Terima',
			'_ag_scope'          => 'Pembangunan Rumah Tinggal dari Nol',
			'_ag_summary'        => 'Pembangunan rumah tinggal pribadi di Sokaraja, Banyumas.',
			'_ag_featured'       => '0',
		),
	),
	206 => array(
		'ID'        => 206,
		'post_type' => 'ag_portfolio',
		'title'     => 'Pengurusan PBG Gudang Pertanian & Bangunan Komersial',
		'slug'      => 'pengurusan-pbg-gudang-pertanian-komersial',
		'thumb'     => '/theme/assets/images/portfolio-perumahan.webp',
		'terms'     => array( $GLOBALS['ag_mock_terms'][2] ),
		'meta'      => array(
			'_ag_location'       => 'Purwokerto & Banjarnegara',
			'_ag_year'           => '2023',
			'_ag_specs'          => 'Gudang Pertanian, Rumah Makan & Rumah Tinggal 2 Lantai',
			'_ag_maps_url'       => 'https://maps.google.com/?q=Purwokerto,+Banyumas',
			'_ag_client_name'    => 'Pelaku Usaha Komersial',
			'_ag_project_status' => 'Selesai Terbit (PBG/SLF)',
			'_ag_scope'          => 'Dokumen Teknis Arsitektur, Struktur & Persetujuan PBG',
			'_ag_summary'        => 'Pendampingan dan penerbitan PBG untuk gudang pertanian di Purwokerto, bangunan komersial di Banjarnegara, serta hunian 2 lantai di Karang Pucung.',
			'_ag_featured'       => '0',
		),
	),
	501 => array(
		'ID'        => 501,
		'post_type' => 'ag_investor_doc',
		'title'     => 'Company Profile Resmi CV. Arthamas Graha',
		'slug'      => 'company-profile-resmi',
		'thumb'     => '/theme/assets/images/cover-compro.webp',
		'terms'     => array(),
		'meta'      => array(
			'_ag_doc_category'     => 'Company Profile',
			'_ag_doc_year'         => 'Edisi Resmi',
			'_ag_doc_pages'        => '15 Halaman · PDF (872 KB)',
			'_ag_doc_visible'      => '1',
			'_ag_doc_fallback_url' => '/theme/assets/docs/Profile-CV-Arthamas-Graha.pdf',
			'_ag_doc_desc'         => 'Memuat pengantar direksi, bagan struktur organisasi fungsional, ceklis legalitas NIB/SIUJK OSS, visi-misi perusahaan, daftar pengalaman konstruksi, jasa PBG, serta sarana kerja.',
		),
	),
	502 => array(
		'ID'        => 502,
		'post_type' => 'ag_investor_doc',
		'title'     => 'Ikhtisar Kinerja & Laporan Tahunan (Annual Report)',
		'slug'      => 'laporan-tahunan',
		'thumb'     => '',
		'terms'     => array(),
		'meta'      => array(
			'_ag_doc_category'     => 'Laporan Tahunan',
			'_ag_doc_year'         => 'Laporan Berkala',
			'_ag_doc_pages'        => 'Dapat Diatur di Dashboard',
			'_ag_doc_visible'      => '1',
			'_ag_doc_fallback_url' => '',
			'_ag_doc_desc'         => 'Ringkasan pencapaian operasional proyek konstruksi, realisasi pengembangan kawasan perumahan, serta kinerja pengelolaan anak perusahaan dan kemitraan.',
		),
	),
	503 => array(
		'ID'        => 503,
		'post_type' => 'ag_investor_doc',
		'title'     => 'Laporan Keberlanjutan Perusahaan',
		'slug'      => 'laporan-keberlanjutan',
		'thumb'     => '',
		'terms'     => array(),
		'meta'      => array(
			'_ag_doc_category'     => 'Laporan Keberlanjutan',
			'_ag_doc_year'         => 'Komitmen Berkelanjutan',
			'_ag_doc_pages'        => 'Tata Kelola Syariah & Lingkungan',
			'_ag_doc_visible'      => '1',
			'_ag_doc_fallback_url' => '',
			'_ag_doc_desc'         => 'Penerapan tata kelola perusahaan yang sehat, kepatuhan K3 konstruksi, serta pengelolaan pembiayaan proyek yang transparan dan bebas riba.',
		),
	),
	301 => array(
		'ID'        => 301,
		'post_type' => 'ag_design',
		'title'     => 'Desain Rumah Kos & Hunian Eksklusif 2 Lantai (G Residence)',
		'slug'      => 'desain-rumah-kos-g-residence',
		'thumb'     => '/theme/assets/images/design-gresidence.webp',
		'terms'     => array(),
		'meta'      => array(
			'_ag_design_style' => 'Arsitektur Kos Eksklusif Modern',
			'_ag_design_area'  => 'Konfigurasi L-Shape 2 Lantai · Area Parkir Luas',
			'_ag_design_rooms' => 'Deret Kamar Kos Balkon · Fasad Batu Alam & Kanopi Minimalis',
			'_ag_design_notes' => 'Rancangan investasi properti kos produktif dari divisi perencanaan arsitektur CV. Arthamas Graha.',
		),
	),
	302 => array(
		'ID'        => 302,
		'post_type' => 'ag_design',
		'title'     => 'Desain Rumah Tinggal Tropis Type 210 - 2 Lantai',
		'slug'      => 'desain-rumah-tinggal-type-210',
		'thumb'     => '/theme/assets/images/portfolio-house.webp',
		'terms'     => array(),
		'meta'      => array(
			'_ag_design_style' => 'Hunian Keluarga Tropis Modern',
			'_ag_design_area'  => 'Luas Bangunan 210 m² · 2 Lantai',
			'_ag_design_rooms' => '4 Kamar Tidur · Ruang Keluarga Luas · Carport 2 Mobil & Taman',
			'_ag_design_notes' => 'Mengutamakan pencahayaan alami, kenyamanan termal iklim Jawa Tengah, serta tata ruang representatif bagi keluarga besar.',
		),
	),
	303 => array(
		'ID'        => 303,
		'post_type' => 'ag_design',
		'title'     => 'Desain Hunian Perumahan Type 52 & Type 90',
		'slug'      => 'desain-hunian-perumahan-green-home',
		'thumb'     => '/theme/assets/images/portfolio-perumahan.webp',
		'terms'     => array(),
		'meta'      => array(
			'_ag_design_style' => 'Minimalis Modern',
			'_ag_design_area'  => 'Luas Bangunan 52 m² – 90 m² · Efisien & Siap Tumbuh',
			'_ag_design_rooms' => '2–3 Kamar Tidur · Ruang Tamu Terbuka · Taman Depan & Belakang',
			'_ag_design_notes' => 'Konsep hunian sehat dan efisien biaya dengan struktur berstandar SNI yang ramah lingkungan.',
		),
	),
	401 => array(
		'ID'        => 401,
		'post_type' => 'ag_legality',
		'title'     => 'Akta Pendirian Perusahaan',
		'slug'      => 'leg-akta',
		'thumb'     => '',
		'terms'     => array(),
		'meta'      => array(
			'_ag_leg_entity' => 'CV. Arthamas Graha',
			'_ag_leg_number' => 'No. 15 · 12 Desember 2018',
			'_ag_leg_issuer' => 'Notaris Kuntarno, S.H., M.Kn',
		),
	),
	402 => array(
		'ID'        => 402,
		'post_type' => 'ag_legality',
		'title'     => 'NIB, SIUJK, SIUP, TDP & BPJS Ketenagakerjaan (OSS)',
		'slug'      => 'leg-nib',
		'thumb'     => '',
		'terms'     => array(),
		'meta'      => array(
			'_ag_leg_entity' => 'CV. Arthamas Graha',
			'_ag_leg_number' => '9120111190417',
			'_ag_leg_issuer' => 'Terdaftar melalui sistem OSS (Online Single Submission)',
		),
	),
	403 => array(
		'ID'        => 403,
		'post_type' => 'ag_legality',
		'title'     => 'NPWP & Surat Keterangan Domisili',
		'slug'      => 'leg-npwp',
		'thumb'     => '',
		'terms'     => array(),
		'meta'      => array(
			'_ag_leg_entity' => 'CV. Arthamas Graha',
			'_ag_leg_number' => 'NPWP 86.976.484.5-521.000',
			'_ag_leg_issuer' => 'SK Domisili No. 045/1224/XI/2019 · Jl. Gerilya Timur No. 08, Kel. Teluk, Purwokerto Selatan, Banyumas',
		),
	),
	404 => array(
		'ID'        => 404,
		'post_type' => 'ag_legality',
		'title'     => 'Afiliasi Badan Hukum Perseroan Terbatas',
		'slug'      => 'leg-pt',
		'thumb'     => '',
		'terms'     => array(),
		'meta'      => array(
			'_ag_leg_entity' => 'PT. Eka Wira Nawasena',
			'_ag_leg_number' => 'Nomor Registrasi 2634473',
			'_ag_leg_issuer' => 'Perseroan Terbatas terdaftar · Jl. Gerilya Timur No. 8, Banyumas',
		),
	),
);

class WP_Post {
	public int $ID = 0;
	public int $post_parent = 0;
	public string $post_title = '';
}

class WP_Query {
	/** @var array<int, array<string, mixed>> */
	private array $posts = array();
	private int $index   = -1;

	/** @param array<string, mixed> $args */
	public function __construct( array $args = array() ) {
		$pt = $args['post_type'] ?? '';
		foreach ( $GLOBALS['ag_mock_posts'] as $p ) {
			if ( $p['post_type'] === $pt ) {
				$this->posts[] = $p;
			}
		}
	}

	public function have_posts(): bool {
		return ( $this->index + 1 ) < count( $this->posts );
	}

	public function the_post(): void {
		$this->index++;
		$GLOBALS['ag_current_post'] = $this->posts[ $this->index ];
	}
}

function get_template_directory(): string {
	return dirname( __DIR__ ) . '/theme/arthamasgraha-group';
}
function get_template_directory_uri(): string {
	return '/theme';
}
function home_url( string $path = '/' ): string {
	$host = $_SERVER['HTTP_HOST'] ?? '127.0.0.1:8095';
	return 'http://' . $host . '/' . ltrim( $path, '/' );
}
function admin_url( string $path = '' ): string {
	return home_url( '/preview-submit' );
}

function add_action( string $tag, callable $cb, int $priority = 10, int $accepted_args = 1 ): void {
	$GLOBALS['ag_hooks_actions'][ $tag ][ $priority ][] = $cb;
}
function remove_action( string $tag, $cb, int $priority = 10 ): void {}
function do_action( string $tag ): void {
	if ( empty( $GLOBALS['ag_hooks_actions'][ $tag ] ) ) {
		return;
	}
	ksort( $GLOBALS['ag_hooks_actions'][ $tag ] );
	foreach ( $GLOBALS['ag_hooks_actions'][ $tag ] as $cbs ) {
		foreach ( $cbs as $cb ) {
			$cb();
		}
	}
}
function add_filter( string $tag, callable $cb, int $priority = 10, int $accepted_args = 1 ): void {
	$GLOBALS['ag_hooks_filters'][ $tag ][ $priority ][] = $cb;
}
function apply_filters( string $tag, $value ) {
	if ( empty( $GLOBALS['ag_hooks_filters'][ $tag ] ) ) {
		return $value;
	}
	ksort( $GLOBALS['ag_hooks_filters'][ $tag ] );
	foreach ( $GLOBALS['ag_hooks_filters'][ $tag ] as $cbs ) {
		foreach ( $cbs as $cb ) {
			$value = $cb( $value );
		}
	}
	return $value;
}

function add_theme_support( string $feature, $args = null ): void {}
function add_image_size( string $name, int $w = 0, int $h = 0, bool $crop = false ): void {}
function wp_enqueue_style( string $handle, string $src = '', array $deps = array(), $ver = false ): void {}
function wp_dequeue_style( string $handle ): void {}
function wp_enqueue_script( string $handle, string $src = '', array $deps = array(), $ver = false, $in_footer = false ): void {}
function register_post_type( string $pt, array $args = array() ): void {}
function register_taxonomy( string $tax, $obj, array $args = array() ): void {}
function add_meta_box( ...$args ): void {}
function add_menu_page( ...$args ): void {}
function is_admin(): bool { return false; }

function esc_html( string $text ): string { return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( string $text ): string { return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' ); }
function esc_textarea( string $text ): string { return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' ); }
function esc_url( string $url ): string { return htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' ); }
function esc_url_raw( string $url ): string { return trim( $url ); }
function wp_unslash( $v ) { return $v; }
function sanitize_key( string $k ): string { return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( $k ) ); }
function sanitize_text_field( string $s ): string { return trim( strip_tags( $s ) ); }
function sanitize_textarea_field( string $s ): string { return trim( strip_tags( $s ) ); }
function sanitize_email( string $s ): string { return trim( $s ); }
function wp_strip_all_tags( string $s ): string { return trim( strip_tags( $s ) ); }
function absint( $v ): int { return abs( (int) $v ); }
function is_email( string $e ): bool { return false !== filter_var( $e, FILTER_VALIDATE_EMAIL ); }
function is_wp_error( $thing ): bool { return false; }
function wp_parse_args( array $args, array $defaults = array() ): array { return array_merge( $defaults, $args ); }
function wp_json_encode( $data, int $options = 0 ) { return json_encode( $data, $options ); }

function get_option( string $key, $default = false ) {
	if ( 'ag_group_options' === $key ) {
		return array(
			'social_instagram' => 'https://www.instagram.com/cv_arthamasgraha/',
			'social_tiktok'    => 'https://www.tiktok.com/@arthamasgraha',
			'social_facebook'  => 'https://www.facebook.com/muhghufron.property.1',
		);
	}
	if ( 'ag_initial_seed_v3' === $key ) {
		return '1';
	}
	return $default;
}
function update_option( string $key, $val ): bool { return true; }

function is_front_page(): bool { return 'front_page' === $GLOBALS['ag_route_mode']; }
function is_home(): bool { return 'front_page' === $GLOBALS['ag_route_mode']; }
function is_singular( string $pt = '' ): bool {
	if ( 'single_portfolio' !== $GLOBALS['ag_route_mode'] ) {
		return false;
	}
	return '' === $pt || 'ag_portfolio' === $pt;
}
function get_queried_object_id(): int {
	return (int) ( $GLOBALS['ag_current_post']['ID'] ?? 0 );
}

function language_attributes(): void { echo 'lang="id-ID"'; }
function bloginfo( string $show = '' ): void { echo 'UTF-8'; }
function body_class( string $cls = '' ): void { echo 'class="' . esc_attr( $cls ) . '"'; }
function wp_body_open(): void {}
function has_custom_logo(): bool { return false; }
function get_theme_mod( string $name, $default = false ) { return $default; }
function has_site_icon(): bool { return false; }
function wp_get_attachment_url( int $id ) { return ''; }
function wp_get_attachment_image_url( int $id, string $size = 'full' ) { return ''; }
function wp_get_attachment_image( int $id, string $size = 'full', bool $icon = false, array $attr = array() ): string { return ''; }
function wp_nonce_field( string $action, string $name ): void {
	echo '<input type="hidden" name="' . esc_attr( $name ) . '" value="preview_nonce" />';
}

function wp_head(): void {
	$title = apply_filters( 'pre_get_document_title', 'CV. Arthamas Graha' );
	echo '<title>' . esc_html( (string) $title ) . "</title>\n";
	do_action( 'wp_head' );
	echo '<link rel="stylesheet" href="/theme/assets/css/main.css?v=' . AG_THEME_VERSION . '" />' . "\n";
}

function wp_footer(): void {
	echo '<script src="/theme/assets/js/main.js?v=' . AG_THEME_VERSION . '" defer></script>' . "\n";
}

function get_header(): void { require get_template_directory() . '/header.php'; }
function get_footer(): void { require get_template_directory() . '/footer.php'; }

function have_posts(): bool {
	return ( $GLOBALS['ag_main_idx'] + 1 ) < count( $GLOBALS['ag_main_posts'] );
}
function the_post(): void {
	$GLOBALS['ag_main_idx']++;
	$GLOBALS['ag_current_post'] = $GLOBALS['ag_main_posts'][ $GLOBALS['ag_main_idx'] ];
}
function wp_reset_postdata(): void {
	if ( ! empty( $GLOBALS['ag_main_posts'] ) ) {
		$GLOBALS['ag_current_post'] = $GLOBALS['ag_main_posts'][0];
	}
}

function get_the_ID(): int { return (int) ( $GLOBALS['ag_current_post']['ID'] ?? 0 ); }
function get_the_title( int $id = 0 ): string {
	if ( $id > 0 && isset( $GLOBALS['ag_mock_posts'][ $id ] ) ) {
		return (string) $GLOBALS['ag_mock_posts'][ $id ]['title'];
	}
	return (string) ( $GLOBALS['ag_current_post']['title'] ?? '' );
}
function the_title(): void { echo esc_html( get_the_title() ); }
function the_title_attribute(): void { echo esc_attr( get_the_title() ); }
function get_permalink( int $id = 0 ): string {
	$p = ( $id > 0 && isset( $GLOBALS['ag_mock_posts'][ $id ] ) ) ? $GLOBALS['ag_mock_posts'][ $id ] : $GLOBALS['ag_current_post'];
	return home_url( '/portofolio/' . ( $p['slug'] ?? 'detail' ) );
}
function the_permalink(): void { echo esc_url( get_permalink() ); }
function get_post_type( int $id = 0 ): string {
	$p = ( $id > 0 && isset( $GLOBALS['ag_mock_posts'][ $id ] ) ) ? $GLOBALS['ag_mock_posts'][ $id ] : $GLOBALS['ag_current_post'];
	return (string) ( $p['post_type'] ?? 'post' );
}
function get_post_meta( int $post_id, string $key, bool $single = true ) {
	return $GLOBALS['ag_mock_posts'][ $post_id ]['meta'][ $key ] ?? '';
}
function has_post_thumbnail( int $post_id = 0 ): bool {
	$id = $post_id > 0 ? $post_id : get_the_ID();
	return ! empty( $GLOBALS['ag_mock_posts'][ $id ]['thumb'] );
}
function get_the_post_thumbnail_url( int $post_id = 0, string $size = 'full' ): string {
	$id = $post_id > 0 ? $post_id : get_the_ID();
	return home_url( (string) ( $GLOBALS['ag_mock_posts'][ $id ]['thumb'] ?? '' ) );
}
function get_the_post_thumbnail( int $post_id = 0, $size = 'full', array $attr = array() ): string {
	$id  = $post_id > 0 ? $post_id : get_the_ID();
	$src = $GLOBALS['ag_mock_posts'][ $id ]['thumb'] ?? '';
	if ( '' === $src ) {
		return '';
	}
	$alt = get_the_title( $id ) . ' - CV. Arthamas Graha';
	if ( 'ag-unit-logo' === $size ) {
		$w = 40;
		$h = 41;
	} elseif ( 'ag-doc-cover' === $size ) {
		$w = 180;
		$h = 254;
	} else {
		$w = 800;
		$h = 600;
	}
	$loading = $attr['loading'] ?? 'lazy';
	return '<img src="' . esc_url( $src ) . '" alt="' . esc_attr( $alt ) . '" width="' . $w . '" height="' . $h . '" loading="' . esc_attr( $loading ) . '" decoding="async" />';
}
function get_terms( array $args = array() ): array {
	return $GLOBALS['ag_mock_terms'];
}
function get_the_terms( int $post_id, string $taxonomy ) {
	return $GLOBALS['ag_mock_posts'][ $post_id ]['terms'] ?? array();
}
