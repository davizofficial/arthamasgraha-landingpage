<?php
/**
 * Initial Corporate Data Seeder - Strictly Institutional & Role-Based (Zero Personal Names)
 *
 * @package ArthamasGrahaGroup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Populate official corporate entities, real construction projects, investor documents, and legalities.
 */
function ag_seed_initial_corporate_content(): void {
	if ( '1' === (string) get_option( 'ag_initial_seed_v3', '0' ) ) {
		return;
	}

	ag_register_post_types();

	if ( false === get_option( 'ag_group_options', false ) ) {
		update_option( 'ag_group_options', ag_default_options() );
	}

	// 1. Seed Construction Categories
	$categories = array(
		'bangun-rumah-baru'   => 'Rumah Tinggal & Perumahan',
		'rumah-kos-komersial' => 'Rumah Kos & Komersial',
		'perizinan-pbg-slf'   => 'Perizinan PBG & SLF',
		'renovasi-bangunan'   => 'Renovasi Bangunan',
	);
	$term_ids   = array();
	foreach ( $categories as $slug => $label ) {
		$existing = term_exists( $slug, 'ag_portfolio_cat' );
		if ( ! $existing ) {
			$inserted = wp_insert_term( $label, 'ag_portfolio_cat', array( 'slug' => $slug ) );
			if ( ! is_wp_error( $inserted ) ) {
				$term_ids[ $slug ] = (int) $inserted['term_id'];
			}
		} else {
			$term_ids[ $slug ] = (int) ( is_array( $existing ) ? $existing['term_id'] : $existing );
		}
	}

	// 2. Seed Investment Subsidiaries & Managed Business Units (ag_unit)
	$existing_units = get_posts(
		array(
			'post_type'      => 'ag_unit',
			'posts_per_page' => 1,
			'post_status'    => 'any',
			'fields'         => 'ids',
		)
	);
	if ( empty( $existing_units ) ) {
		$units = array(
			array(
				'title' => 'PT. Eka Wira Nawasena',
				'order' => 1,
				'meta'  => array(
					'_ag_unit_legal_type' => 'Perseroan Terbatas (PT)',
					'_ag_unit_reg_number' => 'Nomor Registrasi: 2634473',
					'_ag_unit_sector'     => 'Investasi Properti & Pengembangan Kawasan',
					'_ag_unit_role'       => 'Entitas Pengelola Investasi & Anak Perusahaan',
					'_ag_unit_address'    => 'Jalan Gerilya Timur Nomor 8, Banyumas, Jawa Tengah',
					'_ag_unit_desc'       => 'Mengelola investasi pengembangan lahan, perumahan komersial, serta kerja sama modal jangka panjang sebagai Perseroan Terbatas terdaftar.',
					'_ag_unit_url'        => 'https://companieshouse.id/eka-wira-nawasena',
				),
			),
			array(
				'title' => 'CV. Arthamas Graha',
				'order' => 2,
				'meta'  => array(
					'_ag_unit_legal_type' => 'Perseroan Komanditer (CV)',
					'_ag_unit_reg_number' => 'NIB / SIUJK: 9120111190417',
					'_ag_unit_sector'     => 'Jasa Konstruksi, Pengadaan & Perdagangan',
					'_ag_unit_role'       => 'Entitas Utama Pelaksana Konstruksi',
					'_ag_unit_address'    => 'Jl. Gerilya Timur No. 08 Kel. Teluk, Purwokerto Selatan, Kab. Banyumas',
					'_ag_unit_desc'       => 'Didirikan berdasarkan Akta Pendirian No. 15 tanggal 12 Desember 2018 dan dikelola oleh Direktur. Mengerjakan pembangunan gedung, perumahan, rumah kos bertingkat, serta pengadaan proyek swasta.',
					'_ag_unit_url'        => '',
				),
			),
		);

		foreach ( $units as $unit ) {
			$pid = wp_insert_post(
				array(
					'post_type'   => 'ag_unit',
					'post_status' => 'publish',
					'post_title'  => $unit['title'],
					'menu_order'  => $unit['order'],
				)
			);
			if ( $pid && ! is_wp_error( $pid ) ) {
				foreach ( $unit['meta'] as $k => $v ) {
					update_post_meta( $pid, $k, $v );
				}
			}
		}
	}

	// 3. Seed Authentic Construction Projects (Institutional client descriptors, zero personal names)
	$existing_portfolios = get_posts(
		array(
			'post_type'      => 'ag_portfolio',
			'posts_per_page' => 1,
			'post_status'    => 'any',
			'fields'         => 'ids',
		)
	);
	if ( empty( $existing_portfolios ) ) {
		$portfolios = array(
			array(
				'title' => 'Pembangunan Rumah Kos 2 Lantai Purwokerto',
				'cat'   => 'rumah-kos-komersial',
				'order' => 1,
				'meta'  => array(
					'_ag_location'       => 'Purwokerto, Banyumas',
					'_ag_year'           => '2021',
					'_ag_specs'          => 'Rumah Kos 2 Lantai',
					'_ag_maps_url'       => 'https://maps.google.com/?q=Purwokerto,+Banyumas',
					'_ag_client_name'    => 'Investor Properti Kos Swasta',
					'_ag_project_status' => 'Selesai Serah Terima',
					'_ag_scope'          => 'Konstruksi Struktur 2 Lantai, Kamar Kos, Balkon & PBG',
					'_ag_summary'        => 'Pembangunan gedung rumah kos 2 lantai di Purwokerto beserta pengurusan dokumen Persetujuan Bangunan Gedung (PBG).',
					'_ag_featured'       => '1',
				),
			),
			array(
				'title' => 'Pembangunan Rumah Tinggal Type 210 Toyareja',
				'cat'   => 'bangun-rumah-baru',
				'order' => 2,
				'meta'  => array(
					'_ag_location'       => 'Toyareja, Purbalingga',
					'_ag_year'           => '2022',
					'_ag_specs'          => 'Rumah Tinggal Type 210',
					'_ag_maps_url'       => 'https://maps.google.com/?q=Toyareja,+Purbalingga',
					'_ag_client_name'    => 'Pemilik Hunian Pribadi',
					'_ag_project_status' => 'Selesai Serah Terima',
					'_ag_scope'          => 'Pembangunan Rumah Tinggal dari Nol & Penyelesaian Fasad',
					'_ag_summary'        => 'Pekerjaan konstruksi rumah tinggal pribadi Type 210 di Toyareja, Kabupaten Purbalingga dengan standar mutu struktur SNI dan tata ruang yang nyaman.',
					'_ag_featured'       => '1',
				),
			),
			array(
				'title' => 'Pembangunan Unit Perumahan Bukit Nirwana & Griya Purnama',
				'cat'   => 'bangun-rumah-baru',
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
				'cat'   => 'perizinan-pbg-slf',
				'order' => 4,
				'meta'  => array(
					'_ag_location'       => 'Patikraja & Purwokerto Selatan, Banyumas',
					'_ag_year'           => '2022–2023',
					'_ag_specs'          => 'Total 37 Unit Kawasan Perumahan Developer',
					'_ag_maps_url'       => 'https://maps.google.com/?q=Patikraja,+Banyumas',
					'_ag_client_name'    => 'PT. Adi Propertindo & PT. Maranatha Properti',
					'_ag_project_status' => 'Selesai Terbit (PBG/SLF)',
					'_ag_scope'          => 'Konsultasi Teknis, Gambar Kerja & Pengurusan PBG Perumahan',
					'_ag_summary'        => 'Pengurusan perizinan perumahan Bukit Nirwana 21 unit di Patikraja (PT. Adi Propertindo) serta Perumahan Griya Purnama 16 unit di Purwokerto Selatan (PT. Maranatha Properti).',
					'_ag_featured'       => '1',
				),
			),
			array(
				'title' => 'Pembangunan Rumah Tinggal Pribadi Sokaraja',
				'cat'   => 'bangun-rumah-baru',
				'order' => 5,
				'meta'  => array(
					'_ag_location'       => 'Sokaraja, Banyumas',
					'_ag_year'           => '2021',
					'_ag_specs'          => 'Rumah Tinggal',
					'_ag_maps_url'       => 'https://maps.google.com/?q=Sokaraja,+Banyumas',
					'_ag_client_name'    => 'Pemilik Hunian Pribadi',
					'_ag_project_status' => 'Selesai Serah Terima',
					'_ag_scope'          => 'Pembangunan Rumah Tinggal dari Nol',
					'_ag_summary'        => 'Pembangunan rumah tinggal keluarga di Sokaraja, Banyumas.',
					'_ag_featured'       => '0',
				),
			),
			array(
				'title' => 'Pengurusan PBG Gudang Pertanian & Bangunan Komersial',
				'cat'   => 'perizinan-pbg-slf',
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

		foreach ( $portfolios as $item ) {
			$pid = wp_insert_post(
				array(
					'post_type'   => 'ag_portfolio',
					'post_status' => 'publish',
					'post_title'  => $item['title'],
					'menu_order'  => $item['order'],
				)
			);
			if ( $pid && ! is_wp_error( $pid ) ) {
				if ( isset( $term_ids[ $item['cat'] ] ) ) {
					wp_set_object_terms( $pid, array( $term_ids[ $item['cat'] ] ), 'ag_portfolio_cat' );
				}
				foreach ( $item['meta'] as $k => $v ) {
					update_post_meta( $pid, $k, $v );
				}
			}
		}
	}

	// 4. Seed Dynamic Investor Relations Documents (ag_investor_doc)
	$existing_docs = get_posts(
		array(
			'post_type'      => 'ag_investor_doc',
			'posts_per_page' => 1,
			'post_status'    => 'any',
			'fields'         => 'ids',
		)
	);
	if ( empty( $existing_docs ) ) {
		$investor_docs = array(
			array(
				'title' => 'Company Profile Resmi CV. Arthamas Graha',
				'order' => 1,
				'meta'  => array(
					'_ag_doc_category'     => 'Company Profile',
					'_ag_doc_year'         => 'Edisi Resmi',
					'_ag_doc_pages'        => '15 Halaman · PDF (872 KB)',
					'_ag_doc_visible'      => '1',
					'_ag_doc_fallback_url' => AG_THEME_URI . '/assets/docs/Profile-CV-Arthamas-Graha.pdf',
					'_ag_doc_desc'         => 'Memuat pengantar direksi, bagan struktur organisasi fungsional, ceklis legalitas NIB/SIUJK OSS, visi-misi perusahaan, daftar pengalaman konstruksi, jasa PBG, serta sarana kerja.',
				),
			),
			array(
				'title' => 'Ikhtisar Kinerja & Laporan Tahunan (Annual Report)',
				'order' => 2,
				'meta'  => array(
					'_ag_doc_category'     => 'Laporan Tahunan',
					'_ag_doc_year'         => 'Laporan Berkala',
					'_ag_doc_pages'        => 'Dapat Diperbarui di Dashboard',
					'_ag_doc_visible'      => '1',
					'_ag_doc_fallback_url' => '',
					'_ag_doc_desc'         => 'Ringkasan pencapaian operasional proyek konstruksi, realisasi pengembangan kawasan perumahan, serta kinerja pengelolaan anak perusahaan dan kemitraan.',
				),
			),
			array(
				'title' => 'Laporan Keberlanjutan Perusahaan',
				'order' => 3,
				'meta'  => array(
					'_ag_doc_category'     => 'Laporan Keberlanjutan',
					'_ag_doc_year'         => 'Komitmen Berkelanjutan',
					'_ag_doc_pages'        => 'Tata Kelola Syariah & Lingkungan',
					'_ag_doc_visible'      => '1',
					'_ag_doc_fallback_url' => '',
					'_ag_doc_desc'         => 'Penerapan tata kelola perusahaan yang sehat, kepatuhan K3 konstruksi, serta pengelolaan pembiayaan proyek yang transparan dan bebas riba.',
				),
			),
		);

		foreach ( $investor_docs as $doc ) {
			$pid = wp_insert_post(
				array(
					'post_type'   => 'ag_investor_doc',
					'post_status' => 'publish',
					'post_title'  => $doc['title'],
					'menu_order'  => $doc['order'],
				)
			);
			if ( $pid && ! is_wp_error( $pid ) ) {
				foreach ( $doc['meta'] as $k => $v ) {
					update_post_meta( $pid, $k, $v );
				}
			}
		}
	}

	// 5. Seed Architectural Design References
	$existing_designs = get_posts(
		array(
			'post_type'      => 'ag_design',
			'posts_per_page' => 1,
			'post_status'    => 'any',
			'fields'         => 'ids',
		)
	);
	if ( empty( $existing_designs ) ) {
		$designs = array(
			array(
				'title' => 'Desain Rumah Kos & Hunian Eksklusif 2 Lantai (G Residence)',
				'order' => 1,
				'meta'  => array(
					'_ag_design_style' => 'Arsitektur Kos Eksklusif Modern',
					'_ag_design_area'  => 'Konfigurasi L-Shape 2 Lantai · Area Parkir Luas',
					'_ag_design_rooms' => 'Deret Kamar Kos Balkon · Fasad Batu Alam & Kanopi Minimalis',
					'_ag_design_notes' => 'Rancangan investasi properti kos produktif dari divisi perencanaan arsitektur CV. Arthamas Graha.',
				),
			),
			array(
				'title' => 'Desain Rumah Tinggal Tropis Type 210 - 2 Lantai',
				'order' => 2,
				'meta'  => array(
					'_ag_design_style' => 'Hunian Keluarga Tropis Modern',
					'_ag_design_area'  => 'Luas Bangunan 210 m² · 2 Lantai',
					'_ag_design_rooms' => '4 Kamar Tidur · Ruang Keluarga Luas · Carport 2 Mobil & Taman',
					'_ag_design_notes' => 'Mengutamakan pencahayaan alami dan kenyamanan termal iklim Jawa Tengah.',
				),
			),
			array(
				'title' => 'Desain Hunian Perumahan Type 52 & Type 90',
				'order' => 3,
				'meta'  => array(
					'_ag_design_style' => 'Minimalis Modern',
					'_ag_design_area'  => 'Luas Bangunan 52 m² – 90 m² · Efisien & Siap Tumbuh',
					'_ag_design_rooms' => '2–3 Kamar Tidur · Ruang Tamu Terbuka · Taman Depan & Belakang',
					'_ag_design_notes' => 'Konsep hunian sehat dan efisien biaya dengan struktur berstandar SNI.',
				),
			),
		);

		foreach ( $designs as $design ) {
			$pid = wp_insert_post(
				array(
					'post_type'   => 'ag_design',
					'post_status' => 'publish',
					'post_title'  => $design['title'],
					'menu_order'  => $design['order'],
				)
			);
			if ( $pid && ! is_wp_error( $pid ) ) {
				foreach ( $design['meta'] as $k => $v ) {
					update_post_meta( $pid, $k, $v );
				}
			}
		}
	}

	// 6. Seed Official Legalities (Role-only references, zero personal names)
	$existing_legs = get_posts(
		array(
			'post_type'      => 'ag_legality',
			'posts_per_page' => 1,
			'post_status'    => 'any',
			'fields'         => 'ids',
		)
	);
	if ( empty( $existing_legs ) ) {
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
		foreach ( $legalities as $leg ) {
			$pid = wp_insert_post(
				array(
					'post_type'   => 'ag_legality',
					'post_status' => 'publish',
					'post_title'  => $leg['title'],
					'menu_order'  => $leg['order'],
				)
			);
			if ( $pid && ! is_wp_error( $pid ) ) {
				foreach ( $leg['meta'] as $k => $v ) {
					update_post_meta( $pid, $k, $v );
				}
			}
		}
	}

	update_option( 'ag_initial_seed_v3', '1' );
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'ag_seed_initial_corporate_content' );
add_action( 'admin_init', 'ag_seed_initial_corporate_content' );
