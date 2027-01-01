<?php
/**
 * Google Search & Gemini AI Search Schema Engine (Clear Formal Indonesian, Zero Buzzwords)
 *
 * @package ArthamasGrahaGroup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Detect whether a third-party SEO plugin manages meta tags.
 */
function ag_has_external_seo_plugin(): bool {
	return defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

/**
 * Customize document <title> for Homepage and Portfolio Detail SEO URLs.
 *
 * @param string $title Existing title.
 * @return string
 */
function ag_custom_document_title( string $title ): string {
	if ( ag_has_external_seo_plugin() ) {
		return $title;
	}

	if ( is_front_page() || is_home() ) {
		$custom = (string) ag_get_option( 'seo_home_title' );
		if ( '' !== $custom ) {
			return $custom;
		}
	}

	if ( is_singular( 'ag_portfolio' ) ) {
		$post_id  = get_queried_object_id();
		$location = (string) get_post_meta( $post_id, '_ag_location', true );
		$terms    = get_the_terms( $post_id, 'ag_portfolio_cat' );
		$cat_name = ( is_array( $terms ) && ! empty( $terms ) ) ? $terms[0]->name : 'Jasa Konstruksi';
		$loc_part = $location ? ' di ' . $location : '';
		return get_the_title( $post_id ) . ' - ' . $cat_name . $loc_part . ' | CV. Arthamas Graha';
	}

	return $title;
}
add_filter( 'pre_get_document_title', 'ag_custom_document_title', 20 );

/**
 * Output Meta Tags & Rich Entity JSON-LD Graph for Google & Gemini Search.
 */
function ag_output_seo_and_schema(): void {
	$primary_entity = (string) ag_get_option( 'primary_entity', 'CV. Arthamas Graha' );
	$holding_entity = (string) ag_get_option( 'holding_entity', 'PT. Eka Wira Nawasena' );
	$home_url       = home_url( '/' );

	if ( ! ag_has_external_seo_plugin() ) {
		$desc      = (string) ag_get_option( 'seo_home_description' );
		$keywords  = (string) ag_get_option( 'seo_focus_keywords' );
		$canonical = $home_url;
		$og_title  = (string) ag_get_option( 'seo_home_title' );
		$og_image  = AG_THEME_URI . '/assets/images/hero-bg.webp?ver=' . AG_THEME_VERSION;

		if ( is_singular( 'ag_portfolio' ) ) {
			$pid       = get_queried_object_id();
			$canonical = (string) get_permalink( $pid );
			$summary   = (string) get_post_meta( $pid, '_ag_summary', true );
			$location  = (string) get_post_meta( $pid, '_ag_location', true );
			$scope     = (string) get_post_meta( $pid, '_ag_scope', true );
			$og_title  = ag_custom_document_title( get_the_title( $pid ) );
			$desc      = $summary ?: ( 'Dokumentasi pekerjaan ' . get_the_title( $pid ) . ( $location ? ' di ' . $location : '' ) . ( $scope ? ' (' . $scope . ')' : '' ) . ' oleh CV. Arthamas Graha.' );
			if ( has_post_thumbnail( $pid ) ) {
				$og_image = (string) get_the_post_thumbnail_url( $pid, 'ag-portfolio-hero' );
			}
		} else {
			$hero_id = (int) ag_get_option( 'hero_bg_id', 0 );
			if ( $hero_id > 0 ) {
				$og_image = (string) wp_get_attachment_image_url( $hero_id, 'full' );
			}
		}

		echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $desc ) ) . '" />' . "\n";
		if ( '' !== $keywords && ( is_front_page() || is_home() ) ) {
			echo '<meta name="keywords" content="' . esc_attr( $keywords ) . '" />' . "\n";
		}
		echo '<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1" />' . "\n";
		echo '<meta name="googlebot" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1" />' . "\n";
		echo '<meta name="geo.region" content="ID-JT" />' . "\n";
		echo '<meta name="geo.placename" content="Purwokerto, Kabupaten Banyumas, Jawa Tengah" />' . "\n";
		echo '<link rel="canonical" href="' . esc_url( $canonical ) . '" />' . "\n";
		echo '<meta property="og:locale" content="id_ID" />' . "\n";
		echo '<meta property="og:type" content="' . ( is_singular( 'ag_portfolio' ) ? 'article' : 'website' ) . '" />' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $og_title ) . '" />' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( wp_strip_all_tags( $desc ) ) . '" />' . "\n";
		echo '<meta property="og:url" content="' . esc_url( $canonical ) . '" />' . "\n";
		echo '<meta property="og:site_name" content="' . esc_attr( $primary_entity ) . '" />' . "\n";
		if ( '' !== $og_image ) {
			echo '<meta property="og:image" content="' . esc_url( $og_image ) . '" />' . "\n";
		}
	}

	$socials = array_values(
		array_map(
			static fn( array $s ): string => $s['url'],
			ag_active_socials()
		)
	);

	$sub_orgs = array();
	$units_q  = new WP_Query(
		array(
			'post_type'      => 'ag_unit',
			'posts_per_page' => 20,
			'post_status'    => 'publish',
			'orderby'        => 'menu_order title',
			'order'          => 'ASC',
		)
	);
	if ( $units_q->have_posts() ) {
		while ( $units_q->have_posts() ) {
			$units_q->the_post();
			$uid        = get_the_ID();
			$reg_no     = (string) get_post_meta( $uid, '_ag_unit_reg_number', true );
			$unit_entry = array(
				'@type'       => 'Organization',
				'name'        => get_the_title(),
				'description' => (string) get_post_meta( $uid, '_ag_unit_desc', true ),
			);
			if ( '' !== $reg_no ) {
				$unit_entry['identifier'] = $reg_no;
			}
			$sub_orgs[] = $unit_entry;
		}
		wp_reset_postdata();
	}

	$phone_raw = '+' . ltrim( preg_replace( '/[^0-9]/', '', (string) ag_get_option( 'whatsapp_number', '6281328881949' ) ), '+' );

	$graph = array(
		array(
			'@type'           => array( 'GeneralContractor', 'HomeAndConstructionBusiness', 'Organization' ),
			'@id'             => $home_url . '#organization',
			'name'            => $primary_entity,
			'legalName'       => 'CV. Arthamas Graha',
			'alternateName'   => array( 'Arthamas Graha', $holding_entity ),
			'description'     => (string) ag_get_option( 'profile_summary' ),
			'foundingDate'    => '2018-12-12',
			'taxID'           => '86.976.484.5-521.000',
			'identifier'      => array(
				array(
					'@type' => 'PropertyValue',
					'name'  => 'NIB / SIUJK OSS',
					'value' => '9120111190417',
				),
				array(
					'@type' => 'PropertyValue',
					'name'  => 'Registrasi PT. Eka Wira Nawasena',
					'value' => '2634473',
				),
			),
			'url'             => $home_url,
			'logo'            => AG_THEME_URI . '/assets/images/logo-ag.webp',
			'telephone'       => $phone_raw,
			'email'           => (string) ag_get_option( 'email_corporate', 'arthamasgraha18@gmail.com' ),
			'slogan'          => 'Jasa Pembangunan, Desain Rumah, Renovasi Bangunan & Pengurusan PBG/SLF',
			'knowsAbout'      => array(
				'Jasa Konstruksi Rumah',
				'Jasa Pembangunan Rumah',
				'Bangun Rumah dari Nol',
				'Jasa Desain Rumah Eksterior dan Interior',
				'Jasa Renovasi Rumah dan Gedung',
				'Pembangunan Rumah Kos 2 Lantai',
				'Pembangunan Kawasan Perumahan',
				'Pengurusan Izin PBG dan SLF',
				'Kontraktor Purwokerto Banyumas Purbalingga',
			),
			'address'         => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => 'Jl. Gerilya Timur No. 08 RT 03/RW 14, Kel. Teluk',
				'addressLocality' => 'Purwokerto Selatan, Kabupaten Banyumas',
				'addressRegion'   => 'Jawa Tengah',
				'postalCode'      => '53145',
				'addressCountry'  => 'ID',
			),
			'areaServed'      => array(
				array( '@type' => 'City', 'name' => 'Purwokerto' ),
				array( '@type' => 'AdministrativeArea', 'name' => 'Kabupaten Banyumas' ),
				array( '@type' => 'AdministrativeArea', 'name' => 'Kabupaten Purbalingga' ),
				array( '@type' => 'AdministrativeArea', 'name' => 'Kabupaten Banjarnegara' ),
				array( '@type' => 'AdministrativeArea', 'name' => 'Kabupaten Cilacap' ),
				array( '@type' => 'AdministrativeArea', 'name' => 'Jawa Tengah' ),
			),
			'hasOfferCatalog' => array(
				'@type'           => 'OfferCatalog',
				'name'            => 'Layanan Jasa Konstruksi, Desain Rumah & Perizinan PBG/SLF',
				'itemListElement' => array(
					array(
						'@type'       => 'Offer',
						'itemOffered' => array(
							'@type'       => 'Service',
							'name'        => 'Jasa Konstruksi Rumah & Bangun Rumah dari Nol',
							'description' => 'Pembangunan rumah tinggal, rumah kos 2 lantai, dan perumahan dengan standar SNI serta perhitungan biaya yang jelas.',
						),
					),
					array(
						'@type'       => 'Offer',
						'itemOffered' => array(
							'@type'       => 'Service',
							'name'        => 'Jasa Desain Rumah Eksterior, Interior & RAB',
							'description' => 'Pembuatan gambar desain rumah 2D dan 3D beserta rincian anggaran biaya pembangunan.',
						),
					),
					array(
						'@type'       => 'Offer',
						'itemOffered' => array(
							'@type'       => 'Service',
							'name'        => 'Jasa Renovasi Rumah & Bangunan',
							'description' => 'Perbaikan bangunan, penambahan lantai, pembaruan tampilan depan, dan penataan ulang ruangan.',
						),
					),
					array(
						'@type'       => 'Offer',
						'itemOffered' => array(
							'@type'       => 'Service',
							'name'        => 'Konsultan Pengurusan Izin PBG dan SLF',
							'description' => 'Pengurusan izin Persetujuan Bangunan Gedung (PBG) dan Sertifikat Laik Fungsi (SLF) untuk rumah, perumahan, kos, dan bangunan usaha.',
						),
					),
				),
			),
		),
		array(
			'@type'      => 'WebSite',
			'@id'        => $home_url . '#website',
			'url'        => $home_url,
			'name'       => $primary_entity,
			'inLanguage' => 'id-ID',
			'publisher'  => array( '@id' => $home_url . '#organization' ),
		),
	);

	if ( ! empty( $socials ) ) {
		$graph[0]['sameAs'] = $socials;
	}
	if ( ! empty( $sub_orgs ) ) {
		$graph[0]['subOrganization'] = $sub_orgs;
	}

	if ( is_front_page() || is_home() ) {
		$graph[] = array(
			'@type'       => 'AboutPage',
			'@id'         => $home_url . '#webpage',
			'url'         => $home_url,
			'name'        => (string) ag_get_option( 'seo_home_title' ),
			'description' => (string) ag_get_option( 'seo_home_description' ),
			'inLanguage'  => 'id-ID',
			'isPartOf'    => array( '@id' => $home_url . '#website' ),
			'about'       => array( '@id' => $home_url . '#organization' ),
			'speakable'   => array(
				'@type'       => 'SpeakableSpecification',
				'cssSelector' => array( '#ag-brand-profile-narrative', '#ag-entity-facts', '#informasi-umum' ),
			),
		);

		$faq_entities = array();
		for ( $i = 1; $i <= 8; $i++ ) {
			$q = trim( (string) ag_get_option( "faq_{$i}_q" ) );
			$a = trim( (string) ag_get_option( "faq_{$i}_a" ) );
			if ( '' !== $q && '' !== $a ) {
				$faq_entities[] = array(
					'@type'          => 'Question',
					'name'           => $q,
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => $a,
					),
				);
			}
		}
		if ( ! empty( $faq_entities ) ) {
			$graph[] = array(
				'@type'      => 'FAQPage',
				'@id'        => $home_url . '#faq',
				'mainEntity' => $faq_entities,
			);
		}
	}

	if ( is_singular( 'ag_portfolio' ) ) {
		$pid     = get_queried_object_id();
		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => array(
				array(
					'@type'    => 'ListItem',
					'position' => 1,
					'name'     => 'Beranda',
					'item'     => $home_url,
				),
				array(
					'@type'    => 'ListItem',
					'position' => 2,
					'name'     => 'Proyek Konstruksi',
					'item'     => $home_url . '#konstruksi',
				),
				array(
					'@type'    => 'ListItem',
					'position' => 3,
					'name'     => get_the_title( $pid ),
					'item'     => get_permalink( $pid ),
				),
			),
		);
	}

	$payload = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'ag_output_seo_and_schema', 5 );
