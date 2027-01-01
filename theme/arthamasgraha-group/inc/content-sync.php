<?php
/**
 * One-time content sync for existing installations.
 *
 * Keeps database content aligned with the current theme defaults without
 * deleting WordPress files or user data tables.
 *
 * @package ArthamasGrahaGroup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Find a post by post type and exact title.
 *
 * @param string $post_type Post type.
 * @param string $title     Post title.
 * @return WP_Post|null
 */
function ag_sync_find_post( string $post_type, string $title ): ?WP_Post {
	$posts = get_posts(
		array(
			'post_type'      => $post_type,
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'title'          => $title,
		)
	);
	return ! empty( $posts ) ? $posts[0] : null;
}

/**
 * Update an existing seeded post meta by exact title.
 *
 * @param string              $post_type Post type.
 * @param string              $title     Current title used for lookup.
 * @param array<string,mixed> $meta      Meta values.
 * @param int|null            $order     Optional menu order.
 * @param string|null         $new_title Optional replacement title.
 */
function ag_sync_update_post( string $post_type, string $title, array $meta, ?int $order = null, ?string $new_title = null ): void {
	$post = ag_sync_find_post( $post_type, $title );
	if ( ! $post ) {
		return;
	}
	$args = array( 'ID' => $post->ID );
	if ( null !== $new_title && $new_title !== $post->post_title ) {
		$args['post_title'] = $new_title;
	}
	if ( null !== $order ) {
		$args['menu_order'] = $order;
	}
	if ( count( $args ) > 1 ) {
		wp_update_post( $args );
	}
	foreach ( $meta as $key => $value ) {
		update_post_meta( $post->ID, $key, $value );
	}
}

/**
 * Sync existing options and seeded corporate content once.
 */
function ag_sync_corporate_content(): void {
	if ( '1' === (string) get_option( 'ag_corporate_content_sync_v238', '0' ) ) {
		return;
	}

	// 1. Reset theme options to the current official defaults.
	update_option( 'ag_group_options', ag_default_options() );

	// 2. Remove obsolete fictitious unit if present.
	$obsolete = ag_sync_find_post( 'ag_unit', 'Rumah Design & Konsultan PBG Arthamas' );
	if ( $obsolete ) {
		wp_delete_post( $obsolete->ID, true );
	}

	// 3. Sync units.
	ag_sync_update_post(
		'ag_unit',
		'PT. Eka Wira Nawasena',
		array(
			'_ag_unit_legal_type' => 'Perseroan Terbatas (PT)',
			'_ag_unit_reg_number' => 'Nomor Registrasi: 2634473',
			'_ag_unit_sector'     => 'Investasi Properti & Pengembangan Kawasan',
			'_ag_unit_role'       => 'Entitas Pengelola Investasi & Anak Perusahaan',
			'_ag_unit_address'    => 'Jalan Gerilya Timur Nomor 8, Banyumas, Jawa Tengah',
			'_ag_unit_desc'       => 'Mengelola investasi pengembangan lahan, perumahan komersial, serta kerja sama modal jangka panjang sebagai Perseroan Terbatas terdaftar.',
			'_ag_unit_url'        => 'https://companieshouse.id/eka-wira-nawasena',
		),
		1
	);
	ag_sync_update_post(
		'ag_unit',
		'CV. Arthamas Graha',
		array(
			'_ag_unit_legal_type' => 'Perseroan Komanditer (CV)',
			'_ag_unit_reg_number' => 'NIB / SIUJK: 9120111190417',
			'_ag_unit_sector'     => 'Jasa Konstruksi, Pengadaan & Perdagangan',
			'_ag_unit_role'       => 'Entitas Utama Pelaksana Konstruksi',
			'_ag_unit_address'    => 'Jl. Gerilya Timur No. 08 Kel. Teluk, Purwokerto Selatan, Kab. Banyumas',
			'_ag_unit_desc'       => 'Didirikan berdasarkan Akta Pendirian No. 15 tanggal 12 Desember 2018 dan dikelola oleh Direktur. Mengerjakan pembangunan gedung, perumahan, rumah kos bertingkat, serta pengadaan proyek swasta.',
			'_ag_unit_url'        => '',
		),
		2
	);

	// 4. Sync construction projects.
	$portfolios = array(
		array(
			'title' => 'Pembangunan Rumah Kos 2 Lantai Purwokerto',
			'order' => 1,
			'meta'  => array(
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
		array(
			'title' => 'Pembangunan Rumah Tinggal Type 210 Toyareja',
			'order' => 2,
			'meta'  => array(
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
		array(
			'title' => 'Pembangunan Unit Perumahan Bukit Nirwana & Griya Purnama',
			'order' => 3,
			'meta'  => array(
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
		array(
			'title' => 'Perizinan PBG Perumahan Bukit Nirwana (21 Unit) & Griya Purnama (16 Unit)',
			'order' => 4,
			'meta'  => array(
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
		array(
			'title' => 'Pembangunan Rumah Tinggal Pribadi Sokaraja',
			'order' => 5,
			'meta'  => array(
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
		array(
			'title' => 'Pengurusan PBG Gudang Pertanian & Bangunan Komersial',
			'order' => 6,
			'meta'  => array(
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
	);
	foreach ( $portfolios as $project ) {
		ag_sync_update_post( 'ag_portfolio', $project['title'], $project['meta'], $project['order'] );
	}

	// 5. Sync investor documents.
	ag_sync_update_post(
		'ag_investor_doc',
		'Company Profile Resmi CV. Arthamas Graha',
		array(
			'_ag_doc_category'     => 'Company Profile',
			'_ag_doc_year'         => 'Edisi Resmi',
			'_ag_doc_pages'        => '15 Halaman · PDF (872 KB)',
			'_ag_doc_visible'      => '1',
			'_ag_doc_fallback_url' => AG_THEME_URI . '/assets/docs/Profile-CV-Arthamas-Graha.pdf',
			'_ag_doc_desc'         => 'Memuat pengantar direksi, bagan struktur organisasi fungsional, ceklis legalitas NIB/SIUJK OSS, visi-misi perusahaan, daftar pengalaman konstruksi, jasa PBG, serta sarana kerja.',
		),
		1
	);
	ag_sync_update_post(
		'ag_investor_doc',
		'Ikhtisar Kinerja & Laporan Tahunan (Annual Report)',
		array(
			'_ag_doc_category'     => 'Laporan Tahunan',
			'_ag_doc_year'         => 'Laporan Berkala',
			'_ag_doc_pages'        => 'Dapat Diatur di Dashboard',
			'_ag_doc_visible'      => '1',
			'_ag_doc_fallback_url' => '',
			'_ag_doc_desc'         => 'Ringkasan pencapaian operasional proyek konstruksi, realisasi pengembangan kawasan perumahan, serta kinerja pengelolaan anak perusahaan dan kemitraan.',
		),
		2
	);
	ag_sync_update_post(
		'ag_investor_doc',
		'Laporan Keberlanjutan & Standar Green Home Environment',
		array(
			'_ag_doc_category'     => 'Laporan Keberlanjutan',
			'_ag_doc_year'         => 'Komitmen Berkelanjutan',
			'_ag_doc_pages'        => 'Tata Kelola Syariah & Lingkungan',
			'_ag_doc_visible'      => '1',
			'_ag_doc_fallback_url' => '',
			'_ag_doc_desc'         => 'Penerapan tata kelola perusahaan yang sehat, kepatuhan K3 konstruksi, serta pengelolaan pembiayaan proyek yang transparan dan bebas riba.',
		),
		3,
		'Laporan Keberlanjutan Perusahaan'
	);

	// 6. Sync designs.
	ag_sync_update_post(
		'ag_design',
		'Desain Rumah Kos & Hunian Eksklusif 2 Lantai (G Residence)',
		array(
			'_ag_design_style' => 'Arsitektur Kos Eksklusif Modern',
			'_ag_design_area'  => 'Konfigurasi L-Shape 2 Lantai · Area Parkir Luas',
			'_ag_design_rooms' => 'Deret Kamar Kos Balkon · Fasad Batu Alam & Kanopi Minimalis',
			'_ag_design_notes' => 'Rancangan investasi properti kos produktif dari divisi perencanaan arsitektur CV. Arthamas Graha.',
		),
		1
	);
	ag_sync_update_post(
		'ag_design',
		'Desain Rumah Tinggal Tropis Type 210 - 2 Lantai',
		array(
			'_ag_design_style' => 'Hunian Keluarga Tropis Modern',
			'_ag_design_area'  => 'Luas Bangunan 210 m² · 2 Lantai',
			'_ag_design_rooms' => '4 Kamar Tidur · Ruang Keluarga Luas · Carport 2 Mobil & Taman',
			'_ag_design_notes' => 'Mengutamakan pencahayaan alami, kenyamanan termal iklim Jawa Tengah, serta tata ruang representatif bagi keluarga besar.',
		),
		2
	);
	ag_sync_update_post(
		'ag_design',
		'Desain Hunian Perumahan Type 52 & Type 90 (Green Home)',
		array(
			'_ag_design_style' => 'Minimalis Modern',
			'_ag_design_area'  => 'Luas Bangunan 52 m² – 90 m² · Efisien & Siap Tumbuh',
			'_ag_design_rooms' => '2–3 Kamar Tidur · Ruang Tamu Terbuka · Taman Depan & Belakang',
			'_ag_design_notes' => 'Konsep hunian sehat dan efisien biaya dengan struktur berstandar SNI yang ramah lingkungan.',
		),
		3,
		'Desain Hunian Perumahan Type 52 & Type 90'
	);

	// 7. Sync legalities.
	$legalities = array(
		array(
			'title' => 'Akta Pendirian Perusahaan',
			'order' => 1,
			'meta'  => array(
				'_ag_leg_entity' => 'CV. Arthamas Graha',
				'_ag_leg_number' => 'No. 15 · 12 Desember 2018',
				'_ag_leg_issuer' => 'Notaris Kuntarno, S.H., M.Kn',
			),
		),
		array(
			'title' => 'NIB, SIUJK, SIUP, TDP & BPJS Ketenagakerjaan (OSS)',
			'order' => 2,
			'meta'  => array(
				'_ag_leg_entity' => 'CV. Arthamas Graha',
				'_ag_leg_number' => '9120111190417',
				'_ag_leg_issuer' => 'Terdaftar melalui sistem OSS (Online Single Submission)',
			),
		),
		array(
			'title' => 'NPWP & Surat Keterangan Domisili',
			'order' => 3,
			'meta'  => array(
				'_ag_leg_entity' => 'CV. Arthamas Graha',
				'_ag_leg_number' => 'NPWP 86.976.484.5-521.000',
				'_ag_leg_issuer' => 'SK Domisili No. 045/1224/XI/2019 · Jl. Gerilya Timur No. 08, Kel. Teluk, Purwokerto Selatan, Banyumas',
			),
		),
		array(
			'title' => 'Afiliasi Badan Hukum Perseroan Terbatas',
			'order' => 4,
			'meta'  => array(
				'_ag_leg_entity' => 'PT. Eka Wira Nawasena',
				'_ag_leg_number' => 'Nomor Registrasi 2634473',
				'_ag_leg_issuer' => 'Perseroan Terbatas terdaftar · Jl. Gerilya Timur No. 8, Banyumas',
			),
		),
	);
	foreach ( $legalities as $legality ) {
		ag_sync_update_post( 'ag_legality', $legality['title'], $legality['meta'], $legality['order'] );
	}

	update_option( 'ag_corporate_content_sync_v238', '1' );
}
add_action( 'init', 'ag_sync_corporate_content', 20 );
