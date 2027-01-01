<?php
/**
 * Custom Post Types & Taxonomies for Dynamic Admin Management
 *
 * Includes:
 * - ag_unit         : Anak Usaha & Proyek Investasi (Subsidiaries)
 * - ag_portfolio    : Proyek Konstruksi (Completed Projects)
 * - ag_investor_doc : Dokumen Hubungan Investor (Company Profile, Laporan Tahunan, Laporan Keberlanjutan)
 * - ag_design       : Inspirasi Desain Arsitektur
 * - ag_legality     : Ceklis Legalitas Resmi
 * - ag_inquiry      : Pesan Masuk Kemitraan & Klien
 *
 * @package ArthamasGrahaGroup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register all Corporate Custom Post Types & Taxonomies.
 */
function ag_register_post_types(): void {
	// 1. Anak Usaha & Investasi
	register_post_type(
		'ag_unit',
		array(
			'labels'        => array(
				'name'               => 'Anak Usaha & Investasi',
				'singular_name'      => 'Anak Perusahaan / Unit',
				'menu_name'          => 'Anak Usaha & Investasi',
				'add_new'            => 'Tambah Perusahaan Baru',
				'add_new_item'       => 'Tambah Anak Perusahaan / Unit Investasi',
				'edit_item'          => 'Edit Anak Perusahaan / Unit Investasi',
				'all_items'          => 'Daftar Anak Usaha',
				'featured_image'     => 'Logo Perusahaan / Unit',
				'set_featured_image' => 'Pilih / Unggah Logo Perusahaan',
			),
			'public'        => false,
			'show_ui'       => true,
			'menu_icon'     => 'dashicons-networking',
			'menu_position' => 24,
			'supports'      => array( 'title', 'thumbnail', 'page-attributes' ),
		)
	);

	// 2. Proyek Konstruksi (Portofolio Proyek yang Pernah Dikerjakan)
	register_post_type(
		'ag_portfolio',
		array(
			'labels'              => array(
				'name'                  => 'Proyek Konstruksi',
				'singular_name'         => 'Proyek Konstruksi',
				'menu_name'             => 'Proyek Konstruksi',
				'add_new'               => 'Unggah Proyek Baru',
				'add_new_item'          => 'Unggah Proyek Konstruksi yang Pernah Dikerjakan',
				'edit_item'             => 'Edit Data & Foto Proyek',
				'all_items'             => 'Daftar Proyek',
				'search_items'          => 'Cari Proyek',
				'not_found'             => 'Belum ada proyek konstruksi yang diunggah.',
				'featured_image'        => 'Foto Utama Proyek (Tampil di Landing Page)',
				'set_featured_image'    => 'Unggah / Pilih Foto Utama Proyek',
				'remove_featured_image' => 'Ganti / Hapus Foto Proyek',
			),
			'public'              => true,
			'has_archive'         => false,
			'exclude_from_search' => false,
			'publicly_queryable'  => true,
			'show_in_rest'        => false,
			'rewrite'             => array(
				'slug'       => 'portofolio',
				'with_front' => false,
			),
			'menu_icon'           => 'dashicons-building',
			'menu_position'       => 21,
			'supports'            => array( 'title', 'thumbnail', 'page-attributes' ),
		)
	);

	register_taxonomy(
		'ag_portfolio_cat',
		array( 'ag_portfolio' ),
		array(
			'labels'            => array(
				'name'          => 'Bidang Pekerjaan Konstruksi',
				'singular_name' => 'Bidang Pekerjaan',
				'menu_name'     => 'Kategori Konstruksi',
				'add_new_item'  => 'Tambah Kategori Konstruksi',
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'kategori-proyek' ),
		)
	);

	// 3. Dokumen Hubungan Investor (Company Profile, Laporan Tahunan, Laporan Keberlanjutan)
	register_post_type(
		'ag_investor_doc',
		array(
			'labels'              => array(
				'name'                  => 'Publikasi Dokumen & Legalitas',
				'singular_name'         => 'Dokumen & Legalitas',
				'menu_name'             => 'Publikasi Dokumen & Legalitas',
				'add_new'               => 'Tambah Dokumen Baru',
				'add_new_item'          => 'Tambah Dokumen Perusahaan / Laporan / Legalitas',
				'edit_item'             => 'Edit Dokumen & Legalitas',
				'all_items'             => 'Semua Dokumen & Legalitas',
				'not_found'             => 'Belum ada dokumen perusahaan.',
				'featured_image'        => 'Gambar Sampul Dokumen (Opsional)',
				'set_featured_image'    => 'Pilih Gambar Sampul Dokumen',
				'remove_featured_image' => 'Hapus Gambar Sampul',
			),
			'public'              => false,
			'show_ui'             => true,
			'menu_icon'           => 'dashicons-media-document',
			'menu_position'       => 22,
			'supports'            => array( 'title', 'thumbnail', 'page-attributes' ),
		)
	);

	// 4. Inspirasi Desain Rumah
	register_post_type(
		'ag_design',
		array(
			'labels'              => array(
				'name'               => 'Inspirasi Desain Rumah',
				'singular_name'      => 'Inspirasi Desain',
				'menu_name'          => 'Inspirasi Desain',
				'add_new'            => 'Unggah Desain Baru',
				'add_new_item'       => 'Tambah Inspirasi Desain Rumah',
				'edit_item'          => 'Edit Inspirasi Desain',
				'featured_image'     => 'Foto Utama Desain Rumah',
				'set_featured_image' => 'Unggah / Pilih Foto Desain Rumah',
			),
			'public'              => false,
			'has_archive'         => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => false,
			'show_in_menu'        => false,
			'show_in_rest'        => false,
			'supports'            => array( 'title', 'thumbnail', 'page-attributes' ),
		)
	);

	// 5. Legalitas Resmi Perusahaan
	register_post_type(
		'ag_legality',
		array(
			'labels'        => array(
				'name'          => 'Legalitas Resmi',
				'singular_name' => 'Dokumen Legalitas',
				'menu_name'     => 'Legalitas Resmi',
				'add_new'       => 'Tambah Legalitas',
				'add_new_item'  => 'Tambah Data Legalitas Perusahaan',
				'edit_item'     => 'Edit Data Legalitas',
			),
			'public'        => false,
			'show_ui'       => true,
			'menu_icon'     => 'dashicons-shield',
			'menu_position' => 23,
			'supports'      => array( 'title', 'page-attributes' ),
		)
	);

	// 6. Kotak Masuk Pesan Investor & Klien
	register_post_type(
		'ag_inquiry',
		array(
			'labels'          => array(
				'name'          => 'Pesan Investor & Klien',
				'singular_name' => 'Pesan Masuk',
				'menu_name'     => 'Pesan Masuk',
				'edit_item'     => 'Detail Pesan Masuk',
				'not_found'     => 'Belum ada pesan kemitraan atau konsultasi yang masuk.',
			),
			'public'          => false,
			'show_ui'         => true,
			'capability_type' => 'post',
			'capabilities'    => array(
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap'    => true,
			'menu_icon'       => 'dashicons-email-alt',
			'menu_position'   => 25,
			'supports'        => array( 'title' ),
		)
	);
}
add_action( 'init', 'ag_register_post_types' );

/**
 * Custom Visual Columns for Proyek Konstruksi Table in wp-admin.
 *
 * @param array<string, string> $columns Existing columns.
 * @return array<string, string>
 */
function ag_portfolio_admin_columns( array $columns ): array {
	return array(
		'cb'                        => $columns['cb'] ?? '<input type="checkbox" />',
		'ag_thumb'                  => 'Foto Utama',
		'title'                     => 'Nama Proyek Konstruksi',
		'taxonomy-ag_portfolio_cat' => 'Bidang',
		'ag_location'               => 'Lokasi',
		'ag_year'                   => 'Periode',
		'ag_value'                  => 'Spesifikasi Bangunan',
		'ag_maps'                   => 'Google Maps',
		'menu_order'                => 'Urutan',
	);
}
add_filter( 'manage_ag_portfolio_posts_columns', 'ag_portfolio_admin_columns' );

/**
 * Render Portfolio custom admin columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function ag_portfolio_admin_column_content( string $column, int $post_id ): void {
	if ( 'ag_thumb' === $column ) {
		if ( has_post_thumbnail( $post_id ) ) {
			echo get_the_post_thumbnail( $post_id, array( 72, 54 ), array( 'style' => 'width:72px;height:54px;object-fit:cover;border:1px solid #ccd0d4;' ) );
		} else {
			echo '<span style="color:#646970;font-size:12px;">Default WebP</span>';
		}
	} elseif ( 'ag_location' === $column ) {
		echo esc_html( (string) get_post_meta( $post_id, '_ag_location', true ) ?: '-' );
	} elseif ( 'ag_year' === $column ) {
		echo esc_html( (string) get_post_meta( $post_id, '_ag_year', true ) ?: '-' );
	} elseif ( 'ag_value' === $column ) {
		echo esc_html( (string) get_post_meta( $post_id, '_ag_specs', true ) ?: '-' );
	} elseif ( 'ag_maps' === $column ) {
		$maps_url = (string) get_post_meta( $post_id, '_ag_maps_url', true );
		if ( '' !== $maps_url ) {
			echo '<a href="' . esc_url( $maps_url ) . '" target="_blank" rel="noopener noreferrer">Lihat Lokasi ↗</a>';
		} else {
			echo '<span style="color:#646970;">-</span>';
		}
	} elseif ( 'menu_order' === $column ) {
		echo (int) get_post_field( 'menu_order', $post_id );
	}
}
add_action( 'manage_ag_portfolio_posts_custom_column', 'ag_portfolio_admin_column_content', 10, 2 );

/**
 * Custom Visual Columns for Anak Usaha & Investasi in wp-admin.
 *
 * @param array<string, string> $columns Existing columns.
 * @return array<string, string>
 */
function ag_unit_admin_columns( array $columns ): array {
	return array(
		'cb'        => $columns['cb'] ?? '<input type="checkbox" />',
		'ag_logo'   => 'Logo',
		'title'     => 'Nama Perusahaan / Anak Usaha',
		'ag_sector' => 'Sektor Investasi / Peran',
		'ag_legal'  => 'Badan Hukum & Registrasi',
		'menu_order'=> 'Urutan',
	);
}
add_filter( 'manage_ag_unit_posts_columns', 'ag_unit_admin_columns' );

/**
 * Render Anak Usaha custom admin columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function ag_unit_admin_column_content( string $column, int $post_id ): void {
	if ( 'ag_logo' === $column ) {
		if ( has_post_thumbnail( $post_id ) ) {
			echo get_the_post_thumbnail( $post_id, array( 56, 40 ), array( 'style' => 'max-width:56px;max-height:40px;object-fit:contain;border:1px solid #ccd0d4;padding:2px;background:#fff;' ) );
		} else {
			echo '<span style="color:#646970;font-size:12px;">Default</span>';
		}
	} elseif ( 'ag_sector' === $column ) {
		echo esc_html( (string) get_post_meta( $post_id, '_ag_unit_role', true ) ?: '-' );
	} elseif ( 'ag_legal' === $column ) {
		$lt = (string) get_post_meta( $post_id, '_ag_unit_legal_type', true );
		$rn = (string) get_post_meta( $post_id, '_ag_unit_reg_number', true );
		echo esc_html( implode( ' · ', array_filter( array( $lt, $rn ) ) ) ?: '-' );
	} elseif ( 'menu_order' === $column ) {
		echo (int) get_post_field( 'menu_order', $post_id );
	}
}
add_action( 'manage_ag_unit_posts_custom_column', 'ag_unit_admin_column_content', 10, 2 );

/**
 * Custom Columns for Dokumen Hubungan Investor in wp-admin.
 *
 * @param array<string, string> $columns Existing columns.
 * @return array<string, string>
 */
function ag_investor_doc_admin_columns( array $columns ): array {
	return array(
		'cb'         => $columns['cb'] ?? '<input type="checkbox" />',
		'title'      => 'Judul Dokumen Investor',
		'ag_doctype' => 'Kategori Laporan',
		'ag_docyear' => 'Tahun / Edisi',
		'ag_docfile' => 'Status Berkas PDF',
		'ag_active'  => 'Tampil di Web',
		'menu_order' => 'Urutan',
	);
}
add_filter( 'manage_ag_investor_doc_posts_columns', 'ag_investor_doc_admin_columns' );

/**
 * Render Dokumen Investor custom admin columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function ag_investor_doc_admin_column_content( string $column, int $post_id ): void {
	if ( 'ag_doctype' === $column ) {
		echo '<strong>' . esc_html( (string) get_post_meta( $post_id, '_ag_doc_category', true ) ?: 'Company Profile' ) . '</strong>';
	} elseif ( 'ag_docyear' === $column ) {
		echo esc_html( (string) get_post_meta( $post_id, '_ag_doc_year', true ) ?: '-' );
	} elseif ( 'ag_docfile' === $column ) {
		$fid  = (int) get_post_meta( $post_id, '_ag_doc_pdf_id', true );
		$furl = (string) get_post_meta( $post_id, '_ag_doc_fallback_url', true );
		if ( $fid > 0 || '' !== $furl ) {
			echo '<span style="color:#065F46;font-weight:600;">PDF Tersedia</span>';
		} else {
			echo '<span style="color:#646970;">Segera Hadir / Permohonan</span>';
		}
	} elseif ( 'ag_active' === $column ) {
		$vis = (string) get_post_meta( $post_id, '_ag_doc_visible', true );
		echo ( '0' === $vis ) ? '<span style="color:#991B1B;">Disembunyikan</span>' : '<span style="color:#0F2B5B;font-weight:600;">Ditampilkan</span>';
	} elseif ( 'menu_order' === $column ) {
		echo (int) get_post_field( 'menu_order', $post_id );
	}
}
add_action( 'manage_ag_investor_doc_posts_custom_column', 'ag_investor_doc_admin_column_content', 10, 2 );

/**
 * Custom Visual Columns for Inspirasi Desain in wp-admin.
 *
 * @param array<string, string> $columns Existing columns.
 * @return array<string, string>
 */
function ag_design_admin_columns( array $columns ): array {
	return array(
		'cb'       => $columns['cb'] ?? '<input type="checkbox" />',
		'ag_thumb' => 'Foto Desain',
		'title'    => 'Judul Konsep Desain',
		'ag_style' => 'Gaya Arsitektur',
		'ag_area'  => 'Spesifikasi Luas',
		'date'     => 'Tanggal',
	);
}
add_filter( 'manage_ag_design_posts_columns', 'ag_design_admin_columns' );

/**
 * Render Inspirasi Desain custom admin columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function ag_design_admin_column_content( string $column, int $post_id ): void {
	if ( 'ag_thumb' === $column ) {
		if ( has_post_thumbnail( $post_id ) ) {
			echo get_the_post_thumbnail( $post_id, array( 72, 54 ), array( 'style' => 'width:72px;height:54px;object-fit:cover;border:1px solid #ccd0d4;' ) );
		} else {
			echo '<span style="color:#646970;font-size:12px;">Default WebP</span>';
		}
	} elseif ( 'ag_style' === $column ) {
		echo esc_html( (string) get_post_meta( $post_id, '_ag_design_style', true ) ?: '-' );
	} elseif ( 'ag_area' === $column ) {
		echo esc_html( (string) get_post_meta( $post_id, '_ag_design_area', true ) ?: '-' );
	}
}
add_action( 'manage_ag_design_posts_custom_column', 'ag_design_admin_column_content', 10, 2 );

/**
 * Custom Columns for Incoming Investor/Client Messages.
 *
 * @param array<string, string> $columns Existing columns.
 * @return array<string, string>
 */
function ag_inquiry_admin_columns( array $columns ): array {
	return array(
		'cb'         => $columns['cb'] ?? '<input type="checkbox" />',
		'title'      => 'Pengirim & Instansi',
		'ag_purpose' => 'Tujuan Kontak',
		'ag_contact' => 'Telepon / Email',
		'date'       => 'Waktu Masuk',
	);
}
add_filter( 'manage_ag_inquiry_posts_columns', 'ag_inquiry_admin_columns' );

/**
 * Render Inquiry custom admin columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function ag_inquiry_admin_column_content( string $column, int $post_id ): void {
	if ( 'ag_purpose' === $column ) {
		echo '<strong>' . esc_html( (string) get_post_meta( $post_id, '_ag_inq_purpose', true ) ) . '</strong>';
	} elseif ( 'ag_contact' === $column ) {
		$phone = (string) get_post_meta( $post_id, '_ag_inq_phone', true );
		$email = (string) get_post_meta( $post_id, '_ag_inq_email', true );
		echo esc_html( $phone ) . ( $email ? '<br><small>' . esc_html( $email ) . '</small>' : '' );
	}
}
add_action( 'manage_ag_inquiry_posts_custom_column', 'ag_inquiry_admin_column_content', 10, 2 );
