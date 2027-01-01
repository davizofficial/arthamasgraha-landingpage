<?php
/**
 * Official Corporate Landing Page - CV. Arthamas Graha
 *
 * Sections:
 * 1. Hero & Key Corporate Indicators
 * 2. Profil Perusahaan, Visi-Misi & Struktur Organisasi
 * 3. Publikasi Dokumen Perusahaan, Laporan & Legalitas
 * 4. Layanan Utama
 * 5. Proyek yang telah kami kerjakan
 * 6. Investasi Perusahaan ARTHAMAS GROUP
 * 7. Formulir Kontak & FAQ
 *
 * @package ArthamasGrahaGroup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$opts               = ag_get_options();
$primary_entity     = (string) $opts['primary_entity'];
$holding_entity     = (string) $opts['holding_entity'];
$default_compro_url = ag_company_profile_pdf_url();

$hero_bg_id  = (int) $opts['hero_bg_id'];
$hero_bg_url = $hero_bg_id > 0 ? (string) wp_get_attachment_image_url( $hero_bg_id, 'full' ) : ( AG_THEME_URI . '/assets/images/hero-bg.webp?ver=' . AG_THEME_VERSION );

$default_thumbs = array(
	AG_THEME_URI . '/assets/images/portfolio-kos.webp',
	AG_THEME_URI . '/assets/images/portfolio-house.webp',
	AG_THEME_URI . '/assets/images/portfolio-perumahan.webp',
	AG_THEME_URI . '/assets/images/design-gresidence.webp',
);

// Dynamic queries (all manageable & reorderable from wp-admin)
$units_query = new WP_Query(
	array(
		'post_type'      => 'ag_unit',
		'posts_per_page' => 12,
		'post_status'    => 'publish',
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
	)
);

$portfolio_terms = get_terms(
	array(
		'taxonomy'   => 'ag_portfolio_cat',
		'hide_empty' => false,
	)
);

$portfolios_query = new WP_Query(
	array(
		'post_type'      => 'ag_portfolio',
		'posts_per_page' => 24,
		'post_status'    => 'publish',
		'orderby'        => 'menu_order date',
		'order'          => 'ASC',
	)
);

$investor_docs_query = new WP_Query(
	array(
		'post_type'      => 'ag_investor_doc',
		'posts_per_page' => 12,
		'post_status'    => 'publish',
		'orderby'        => 'menu_order date',
		'order'          => 'ASC',
	)
);

$legalities_query = new WP_Query(
	array(
		'post_type'      => 'ag_legality',
		'posts_per_page' => 12,
		'post_status'    => 'publish',
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
	)
);

$inquiry_status = isset( $_GET['ag_inquiry_status'] ) ? sanitize_key( wp_unslash( $_GET['ag_inquiry_status'] ) ) : '';

// Collect portfolio items once so we can render featured visual cards + complete experience ledger cleanly
$all_projects      = array();
$featured_projects = array();
if ( $portfolios_query->have_posts() ) {
	while ( $portfolios_query->have_posts() ) {
		$portfolios_query->the_post();
		$pid     = get_the_ID();
		$p_terms = get_the_terms( $pid, 'ag_portfolio_cat' );
		$slugs   = array();
		$cat_lbl = 'Konstruksi';
		if ( is_array( $p_terms ) && ! empty( $p_terms ) ) {
			$cat_lbl = $p_terms[0]->name;
			foreach ( $p_terms as $t ) {
				$slugs[] = $t->slug;
			}
		}

		$entry = array(
			'id'          => $pid,
			'title'       => get_the_title(),
			'permalink'   => get_permalink(),
			'has_thumb'   => has_post_thumbnail( $pid ),
			'thumb_html'  => has_post_thumbnail( $pid ) ? get_the_post_thumbnail( $pid, 'ag-portfolio-card', array( 'loading' => 'lazy', 'decoding' => 'async' ) ) : '',
			'cat_label'   => $cat_lbl,
			'cat_slugs'   => implode( ' ', $slugs ),
			'location'    => (string) get_post_meta( $pid, '_ag_location', true ),
			'year'        => (string) get_post_meta( $pid, '_ag_year', true ),
			'specs'       => (string) get_post_meta( $pid, '_ag_specs', true ),
			'maps_url'    => (string) get_post_meta( $pid, '_ag_maps_url', true ),
			'client'      => (string) get_post_meta( $pid, '_ag_client_name', true ),
			'status'      => (string) get_post_meta( $pid, '_ag_project_status', true ),
			'is_featured' => '0' !== (string) get_post_meta( $pid, '_ag_featured', true ),
		);
		$all_projects[] = $entry;
		if ( $entry['is_featured'] && count( $featured_projects ) < 6 ) {
			$featured_projects[] = $entry;
		}
	}
	wp_reset_postdata();
}
if ( empty( $featured_projects ) ) {
	$featured_projects = array_slice( $all_projects, 0, 3 );
}
?>

<main id="main-content">
	<!-- HERO SECTION: NATIVE IMAGE WITH FETCHPRIORITY="HIGH" FOR INSTANT 100/100 LCP -->
	<section class="ag-hero">
		<img
			src="<?php echo esc_url( $hero_bg_url ); ?>"
			alt="<?php echo esc_attr( $primary_entity . ' - Kontraktor Perdagangan dan Jasa' ); ?>"
			class="ag-hero__bg-img"
			width="1600"
			height="917"
			fetchpriority="high"
			decoding="async"
		/>
		<div class="ag-hero__backdrop" aria-hidden="true"></div>
		<div class="ag-container ag-hero__inner">
			<div class="ag-hero__content ag-hero-animate">
				<p class="ag-hero__company"><?php echo esc_html( $primary_entity ); ?> · Berdiri Sejak 2018</p>
				<h1 class="ag-hero__title"><?php echo esc_html( (string) $opts['hero_title'] ); ?></h1>
				<p class="ag-hero__subtitle"><?php echo esc_html( (string) $opts['hero_subtitle'] ); ?></p>

				<div class="ag-hero__actions">
					<a href="#konstruksi" class="ag-btn ag-btn--white">
						Jelajahi Proyek Konstruksi
					</a>
					<a href="#hubungan-investor" class="ag-btn ag-btn--white-outline">
						Dokumen &amp; Legalitas
					</a>
				</div>
			</div>
		</div>
	</section>

	<!-- KEY CORPORATE INDICATORS BAR -->
	<section class="ag-metrics-bar" aria-label="Standar Perusahaan">
		<div class="ag-container">
			<div class="ag-metrics-bar__grid">
				<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
					<div class="ag-metrics-bar__item" data-reveal data-reveal-delay="<?php echo esc_attr( (string) ( ( $i - 1 ) * 70 ) ); ?>">
						<strong class="ag-metrics-bar__num"><?php echo esc_html( (string) $opts[ "stat_{$i}_num" ] ); ?></strong>
						<span class="ag-metrics-bar__label"><?php echo esc_html( (string) $opts[ "stat_{$i}_label" ] ); ?></span>
					</div>
				<?php endfor; ?>
			</div>
		</div>
	</section>

	<!-- PROFIL PERUSAHAAN, RINGKASAN FAKTA ENTITAS (GEMINI/GOOGLE SEO) & STRUKTUR ORGANISASI JABATAN -->
	<section class="ag-section ag-section--white" id="profil" aria-labelledby="ag-profile-title">
		<div class="ag-container">
			<div class="ag-about-grid">
				<div class="ag-about-left" data-reveal>
					<div class="ag-about-media ag-about-media--logo">
						<img
							src="<?php echo esc_url( AG_THEME_URI . '/assets/images/logo_company.png?ver=' . AG_THEME_VERSION ); ?>"
							alt="<?php echo esc_attr( $primary_entity . ' - Logo Resmi Perusahaan' ); ?>"
							width="800"
							height="819"
							loading="lazy"
							decoding="async"
						/>
					</div>

					<dl class="ag-entity-facts" id="ag-entity-facts">
						<div>
							<dt>Badan Usaha Resmi</dt>
							<dd><?php echo esc_html( $primary_entity ); ?> (Sejak 12 Desember 2018)</dd>
						</div>
						<div>
							<dt>Spesialisasi Utama</dt>
							<dd>Jasa Konstruksi Rumah, Pembangunan Gedung, Desain Arsitektur, Renovasi &amp; Konsultan PBG/SLF</dd>
						</div>
						<div>
							<dt>Wilayah Operasional</dt>
							<dd>Purwokerto, Kabupaten Banyumas, Purbalingga, Banjarnegara, Cilacap &amp; Jawa Tengah</dd>
						</div>
						<div>
							<dt>Perizinan &amp; Afiliasi Grup</dt>
							<dd>NIB/SIUJK 9120111190417 · Afiliasi <?php echo esc_html( $holding_entity ); ?> (Reg. 2634473)</dd>
						</div>
					</dl>
				</div>

				<div class="ag-about-content" id="ag-brand-profile-narrative" data-reveal data-reveal-delay="90">
					<p class="ag-section-label">Profil Perusahaan</p>
					<h2 class="ag-section-title" id="ag-profile-title"><?php echo esc_html( (string) $opts['profile_heading'] ); ?></h2>
					<?php
					$profile_summary = trim( (string) $opts['profile_summary'] );
					if ( '' === $profile_summary ) {
						$ag_defaults     = ag_default_options();
						$profile_summary = (string) $ag_defaults['profile_summary'];
					}
					?>
					<p class="ag-lead-paragraph"><?php echo esc_html( $profile_summary ); ?></p>
					<p class="ag-body-paragraph">
						<strong>Bidang usaha <?php echo esc_html( $primary_entity ); ?></strong> meliputi jasa konstruksi dan pembangunan gedung, perumahan, rumah kos bertingkat, serta pengadaan proyek swasta; desain arsitektur eksterior dan interior; renovasi bangunan; konsultansi perizinan PBG dan SLF; serta investasi dan pengelolaan anak perusahaan di sektor properti dan konstruksi.
					</p>
					<p class="ag-body-paragraph">
						Dalam memenuhi kebutuhan <strong>jasa konstruksi rumah</strong> dan <strong>pembangunan rumah</strong> maupun bangunan komersial yang andal, <?php echo esc_html( $primary_entity ); ?> didukung oleh tenaga kerja di bidang teknik sipil, arsitektur, perencanaan, mekanikal-elektrikal, serta manajemen proyek, lengkap dengan peralatan konstruksi sendiri. Setiap proyek direncanakan secara terukur mulai dari survei lokasi, pembuatan gambar kerja, hingga serah terima tepat waktu.
					</p>

					<div class="ag-vision-grid">
						<div class="ag-vision-box">
							<strong>Visi Perusahaan</strong>
							<p>CV. Arthamas Graha menjadi perusahaan Developer, Property Consultant &amp; Investment berstandar Standar Nasional Indonesia (SNI) yang mampu berkompetisi di pasar global serta menjadi yang terbaik di bidang perumahan, produktif, menguntungkan, berorientasi ke depan, dan berkelanjutan. Dengan berasas kekeluargaan, perusahaan tetap menjunjung tinggi profesionalisme kerja yang baik.</p>
						</div>
						<div class="ag-vision-box">
							<strong>Misi Perusahaan</strong>
							<ul class="ag-vision-list">
								<li>Menghasilkan profit yang berkelanjutan melalui produk berkualitas, aman, dan sehat dengan mengutamakan konsep Green Home Environment.</li>
								<li>Menciptakan sistem operasional yang efisien (low-cost operations) tanpa mengurangi mutu layanan dan kualitas bangunan.</li>
								<li>Memberikan profit yang berimbang kepada shareholder dan stakeholder.</li>
								<li>Memperhatikan kesejahteraan karyawan sebagai bagian penting dari pertumbuhan perusahaan.</li>
								<li>Berpartisipasi aktif dalam usaha untuk kesejahteraan masyarakat dan lingkungan sekitar.</li>
							</ul>
						</div>
					</div>
				</div>
			</div>

			<!-- STRUKTUR ORGANISASI PERUSAHAAN (BERBASIS JABATAN & FUNGSI DIVISI - TANPA NAMA PRIBADI) -->
			<div class="ag-org-structure" data-reveal>
				<div class="ag-org-structure__head">
					<div>
						<p class="ag-section-label">Tata Kelola Organisasi</p>
						<h3 class="ag-org-structure__title">Struktur Organisasi <?php echo esc_html( $primary_entity ); ?></h3>
					</div>
				</div>

				<div class="ag-org-tree">
					<div class="ag-org-tree__node ag-org-tree__node--main">Direktur</div>
					<div class="ag-org-tree__connector" aria-hidden="true"></div>
					<div class="ag-org-tree__node ag-org-tree__node--main">Komanditer</div>
					<div class="ag-org-tree__connector" aria-hidden="true"></div>

					<div class="ag-org-tree__row">
						<div class="ag-org-tree__node ag-org-tree__node--side">Administrasi</div>
						<div class="ag-org-tree__node ag-org-tree__node--center">Legal &amp; SDM</div>
						<div class="ag-org-tree__node ag-org-tree__node--side">Keuangan</div>
					</div>

					<div class="ag-org-tree__connector" aria-hidden="true"></div>

					<div class="ag-org-tree__row">
						<div class="ag-org-tree__node ag-org-tree__node--side">Logistik</div>
						<div class="ag-org-tree__node ag-org-tree__node--center">Konsultan Teknik</div>
						<div class="ag-org-tree__node ag-org-tree__node--side">Pengawas Lapangan</div>
					</div>

					<div class="ag-org-tree__connector" aria-hidden="true"></div>
					<div class="ag-org-tree__node ag-org-tree__node--main">Divisi Marketing</div>
				</div>
			</div>
		</div>
	</section>

	<!-- ALASAN MEMILIH LAYANAN -->
	<section class="ag-section ag-section--soft" id="alasan-kami" aria-labelledby="ag-reasons-title">
		<div class="ag-container">
			<div class="ag-section-head" data-reveal>
				<p class="ag-section-label">Alasan Memilih Kami</p>
				<h2 class="ag-section-title" id="ag-reasons-title">Kenapa Harus Menggunakan Layanan Kami?</h2>
				<p class="ag-section-sub" style="max-width:720px;">Kami membantu pekerjaan bangunan menjadi lebih jelas, terarah, dan aman sejak tahap perencanaan hingga selesai.</p>
			</div>

			<div class="ag-reasons-grid">
				<article class="ag-reason-card" data-reveal>
					<span class="ag-reason-card__num">01</span>
					<h3>Rencana Kerja dan Biaya Jelas</h3>
					<p>Setiap proyek dimulai dengan survei lokasi, gambar kerja, dan rencana anggaran yang disepakati bersama sehingga Anda dapat mengikuti kemajuan pekerjaan dengan mudah.</p>
				</article>
				<article class="ag-reason-card" data-reveal data-reveal-delay="70">
					<span class="ag-reason-card__num">02</span>
					<h3>Tim Sesuai Bidangnya</h3>
					<p>Pekerjaan ditangani oleh tenaga teknik sipil, arsitektur, pengawas lapangan, dan tim administrasi yang berpengalaman di bidang bangunan.</p>
				</article>
				<article class="ag-reason-card" data-reveal data-reveal-delay="140">
					<span class="ag-reason-card__num">03</span>
					<h3>Pembayaran Transparan dan Sesuai Syariah</h3>
					<p>Rincian biaya disampaikan secara terbuka sejak awal dan pelaksanaan mengikuti prinsip syariah tanpa biaya tambahan yang tidak jelas.</p>
				</article>
				<article class="ag-reason-card" data-reveal data-reveal-delay="210">
					<span class="ag-reason-card__num">04</span>
					<h3>Pengurusan Izin Bangunan Dibantu</h3>
					<p>Kami membantu menyiapkan dokumen teknis serta mengurus PBG dan SLF agar bangunan Anda memenuhi ketentuan yang berlaku.</p>
				</article>
			</div>

			<div class="ag-reasons-action" data-reveal>
				<a href="#kontak" class="ag-btn ag-btn--primary">Konsultasikan Proyek Anda</a>
			</div>
		</div>
	</section>

	<!-- EMPAT BIDANG LAYANAN RESMI -->
	<section class="ag-section ag-section--soft" id="layanan">
		<div class="ag-container">
			<div class="ag-section-head" data-reveal>
				<p class="ag-section-label">Kompetensi Layanan</p>
				<h2 class="ag-section-title">Layanan Konstruksi, Desain &amp; Perizinan</h2>
				<p class="ag-section-sub">Melayani pembangunan hunian pribadi, rumah kos, kawasan perumahan developer, hingga pengurusan dokumen PBG/SLF.</p>
			</div>

			<div class="ag-services-grid">
				<article class="ag-service-card" data-reveal data-reveal-delay="0">
					<div class="ag-service-card__icon" aria-hidden="true">
						<svg viewBox="0 0 24 24"><path d="M4 20h16M4 20V8l8-5 8 5v12M9 20v-6h6v6" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
					</div>
					<h3>Bangun Rumah dari Nol</h3>
					<p>Pembangunan rumah tinggal, rumah kos 2 lantai, dan unit perumahan dari lahan kosong dengan perencanaan anggaran yang jelas dan bebas riba.</p>
				</article>

				<article class="ag-service-card" data-reveal data-reveal-delay="70">
					<div class="ag-service-card__icon" aria-hidden="true">
						<svg viewBox="0 0 24 24"><path d="M3 17l6-6 4 4 8-8M14 7h7v7" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
					</div>
					<h3>Desain Eksterior &amp; Interior</h3>
					<p>Tim desain CV. Arthamas Graha merancang tata ruang fungsional, fasad eksterior, penataan interior, dan gambar kerja teknis sesuai kebutuhan keluarga.</p>
				</article>

				<article class="ag-service-card" data-reveal data-reveal-delay="140">
					<div class="ag-service-card__icon" aria-hidden="true">
						<svg viewBox="0 0 24 24"><path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
					</div>
					<h3>Renovasi Rumah &amp; Gedung</h3>
					<p>Perbaikan struktur bangunan, penambahan lantai, pembaruan tampilan bangunan lama, serta penyesuaian ruang dengan perencanaan biaya yang jelas.</p>
				</article>

				<article class="ag-service-card" data-reveal data-reveal-delay="210">
					<div class="ag-service-card__icon" aria-hidden="true">
						<svg viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
					</div>
					<h3>Konsultan PBG / SLF &amp; Perizinan</h3>
					<p>Pengurusan izin Persetujuan Bangunan Gedung (PBG) dan Sertifikat Laik Fungsi (SLF) untuk rumah, perumahan, rumah kos, gudang, dan bangunan komersial.</p>
				</article>
			</div>
		</div>
	</section>

	<!-- DOKUMEN PERUSAHAAN, LAPORAN & LEGALITAS (DOKUMEN & LEGALITAS) -->
	<section class="ag-section ag-section--white" id="hubungan-investor" aria-labelledby="ag-docs-title">
		<div class="ag-container">
			<div class="ag-section-head" data-reveal>
				<p class="ag-section-label">Dokumen Perusahaan &amp; Legalitas</p>
				<h2 class="ag-section-title" id="ag-docs-title">Publikasi Dokumen Perusahaan, Laporan &amp; Legalitas</h2>
				<p class="ag-section-sub" style="max-width:780px;"><?php echo esc_html( (string) $opts['investor_summary'] ); ?></p>
			</div>

			<!-- KARTU COMPANY PROFILE RESMI PERUSAHAAN -->
			<?php if ( $investor_docs_query->have_posts() ) : ?>
				<div class="ag-ir-docs-grid ag-ir-docs-grid--single" id="dokumen-profil">
					<?php
					$doc_idx = 0;
					while ( $investor_docs_query->have_posts() ) :
						$investor_docs_query->the_post();
						$doc_id  = get_the_ID();
						$visible = (string) get_post_meta( $doc_id, '_ag_doc_visible', true );
						if ( '0' === $visible ) {
							continue;
						}

						$doc_cat      = (string) get_post_meta( $doc_id, '_ag_doc_category', true ) ?: 'Company Profile';
						if ( 'Company Profile' !== $doc_cat ) {
							continue;
						}
						$doc_year     = (string) get_post_meta( $doc_id, '_ag_doc_year', true );
						$doc_pages    = (string) get_post_meta( $doc_id, '_ag_doc_pages', true );
						$doc_desc     = (string) get_post_meta( $doc_id, '_ag_doc_desc', true );
						$doc_pdf_id   = (int) get_post_meta( $doc_id, '_ag_doc_pdf_id', true );
						$doc_fallback = (string) get_post_meta( $doc_id, '_ag_doc_fallback_url', true );

						$resolved_pdf = '';
						if ( $doc_pdf_id > 0 ) {
							$resolved_pdf = (string) wp_get_attachment_url( $doc_pdf_id );
						} elseif ( '' !== $doc_fallback ) {
							$resolved_pdf = $doc_fallback;
						} elseif ( 'Company Profile' === $doc_cat ) {
							$resolved_pdf = $default_compro_url;
						}

						$doc_delay = ( $doc_idx % 3 ) * 80;
						$doc_idx++;
						?>
						<article class="ag-ir-doc-card" data-reveal data-reveal-delay="<?php echo esc_attr( (string) $doc_delay ); ?>">
							<div class="ag-ir-doc-card__top">
								<?php if ( has_post_thumbnail( $doc_id ) ) : ?>
									<div class="ag-ir-doc-card__cover">
										<?php echo get_the_post_thumbnail( $doc_id, 'ag-doc-cover', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
									</div>
								<?php elseif ( 'Company Profile' === $doc_cat ) : ?>
									<div class="ag-ir-doc-card__cover">
										<img
											src="<?php echo esc_url( AG_THEME_URI . '/assets/images/cover-compro.webp' ); ?>"
											alt="<?php the_title_attribute(); ?>"
											width="180"
											height="254"
											loading="lazy"
											decoding="async"
										/>
									</div>
								<?php else : ?>
									<div class="ag-ir-doc-card__plaque" aria-hidden="true">
										<span><?php echo esc_html( strtoupper( $doc_cat ) ); ?></span>
										<strong><?php echo esc_html( $primary_entity ); ?></strong>
									</div>
								<?php endif; ?>

								<div class="ag-ir-doc-card__meta">
									<span class="ag-ir-doc-card__cat"><?php echo esc_html( $doc_cat ); ?></span>
									<?php if ( '' !== $doc_year ) : ?>
										<span class="ag-ir-doc-card__year"><?php echo esc_html( $doc_year ); ?></span>
									<?php endif; ?>
									<h3 class="ag-ir-doc-card__title"><?php the_title(); ?></h3>
									<?php if ( '' !== $doc_pages ) : ?>
										<p class="ag-ir-doc-card__pages"><?php echo esc_html( $doc_pages ); ?></p>
									<?php endif; ?>
								</div>
							</div>

							<?php if ( '' !== $doc_desc ) : ?>
								<p class="ag-ir-doc-card__desc"><?php echo esc_html( $doc_desc ); ?></p>
							<?php endif; ?>

							<div class="ag-ir-doc-card__actions">
								<?php if ( '' !== $resolved_pdf ) : ?>
									<button
										type="button"
										class="ag-btn ag-btn--primary ag-btn--sm ag-open-pdf-trigger"
										data-pdf-url="<?php echo esc_url( $resolved_pdf ); ?>"
										data-pdf-title="<?php the_title_attribute(); ?>"
									>
										Baca Dokumen
									</button>
									<a
										href="<?php echo esc_url( $resolved_pdf ); ?>"
										download
										target="_blank"
										rel="noopener noreferrer"
										class="ag-btn ag-btn--outline ag-btn--sm"
									>
										Unduh PDF
									</a>
								<?php else : ?>
									<a href="#kontak" class="ag-text-link">
										Ajukan Permohonan Dokumen &rarr;
									</a>
								<?php endif; ?>
							</div>
						</article>
					<?php endwhile; ?>
					<?php wp_reset_postdata(); ?>
				</div>
			<?php endif; ?>

			<!-- LEGALITAS RESMI PERUSAHAAN -->
			<div class="ag-legality-card" id="legalitas" data-reveal>
				<div class="ag-legality-card__head">
					<div>
						<p class="ag-section-label">Legalitas Perusahaan</p>
						<h3 class="ag-legality-card__heading">Dokumen Legalitas Resmi Perusahaan</h3>
					</div>
				</div>

				<div class="ag-legality-grid">
					<?php if ( $legalities_query->have_posts() ) : ?>
						<?php
						while ( $legalities_query->have_posts() ) :
							$legalities_query->the_post();
							$lid      = get_the_ID();
							$l_entity = (string) get_post_meta( $lid, '_ag_leg_entity', true );
							$l_number = (string) get_post_meta( $lid, '_ag_leg_number', true );
							$l_issuer = (string) get_post_meta( $lid, '_ag_leg_issuer', true );
							?>
							<article class="ag-legal-doc">
								<div class="ag-legal-doc__icon" aria-hidden="true">
									<svg viewBox="0 0 24 24"><path d="M7 3h7l4 4v14H7z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M14 3v4h4M9.5 12h5M9.5 15h5M9.5 18h3.5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
								</div>
								<div class="ag-legal-doc__body">
									<div class="ag-legal-doc__head">
										<span class="ag-legal-doc__brand"><?php echo esc_html( $primary_entity ); ?></span>
										<span class="ag-legal-doc__type">Dokumen Legalitas</span>
									</div>
									<h4 class="ag-legal-doc__title"><?php echo esc_html( get_the_title() ); ?></h4>
									<dl class="ag-legal-doc__meta">
									<?php if ( '' !== $l_number ) : ?>
										<div>
											<dt>Nomor Dokumen</dt>
											<dd><?php echo esc_html( $l_number ); ?></dd>
										</div>
									<?php endif; ?>
									<?php if ( '' !== $l_entity ) : ?>
										<div>
											<dt>Entitas / Pemilik</dt>
											<dd><?php echo esc_html( $l_entity ); ?></dd>
										</div>
									<?php endif; ?>
									<?php if ( '' !== $l_issuer ) : ?>
										<div>
											<dt>Penerbit / Keterangan</dt>
											<dd><?php echo esc_html( $l_issuer ); ?></dd>
										</div>
									<?php endif; ?>
									</dl>
								</div>
							</article>
						<?php endwhile; ?>
						<?php wp_reset_postdata(); ?>
					<?php endif; ?>
				</div>

				<div class="ag-legality-card__actions">
					<button
						type="button"
						class="ag-btn ag-btn--primary ag-open-pdf-trigger"
						data-pdf-url="<?php echo esc_url( $default_compro_url ); ?>"
						data-pdf-title="<?php echo esc_attr( 'Company Profile Resmi - ' . $primary_entity ); ?>"
					>
						Buka Company Profile
					</button>
					<a href="<?php echo esc_url( ag_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer" class="ag-btn ag-btn--outline">
						Hubungi via WhatsApp
					</a>
				</div>
			</div>
		</div>
	</section>

	<!-- LINI BISNIS 1: KONSTRUKSI (PROYEK YANG PERNAH DIKERJAKAN) -->
	<section class="ag-section ag-section--soft" id="konstruksi">
		<div class="ag-container">
			<div class="ag-section-head ag-section-head--split" data-reveal>
				<div>
					<h2 class="ag-section-title">Proyek yang telah kami kerjakan</h2>
					<p class="ag-section-sub">Daftar pembangunan gedung, hunian, kawasan perumahan, serta penyelesaian perizinan teknis perusahaan.</p>
				</div>

				<?php if ( ! is_wp_error( $portfolio_terms ) && ! empty( $portfolio_terms ) ) : ?>
					<div class="ag-filter-bar" role="tablist" aria-label="Filter Bidang Konstruksi">
						<button type="button" class="ag-filter-btn is-active" data-filter="all">Semua</button>
						<?php foreach ( $portfolio_terms as $term ) : ?>
							<button type="button" class="ag-filter-btn" data-filter="<?php echo esc_attr( $term->slug ); ?>">
								<?php echo esc_html( $term->name ); ?>
							</button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="ag-cards-grid ag-cards-grid--2col-lg" id="ag-portfolio-grid">
				<?php
				foreach ( $featured_projects as $p_idx => $proj ) :
					$fallback_img = $default_thumbs[ $p_idx % count( $default_thumbs ) ];
					$delay_ms     = ( $p_idx % 2 ) * 80;
					$meta_parts   = array_filter( array( $proj['cat_label'], $proj['location'], $proj['year'] ) );
					?>
					<article class="ag-project-card" data-categories="<?php echo esc_attr( $proj['cat_slugs'] ); ?>" data-reveal data-reveal-delay="<?php echo esc_attr( (string) $delay_ms ); ?>">
						<a href="<?php echo esc_url( $proj['permalink'] ); ?>" class="ag-card-media" aria-label="<?php echo esc_attr( $proj['title'] ); ?>">
							<?php if ( $proj['has_thumb'] ) : ?>
								<?php echo $proj['thumb_html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php else : ?>
								<img src="<?php echo esc_url( $fallback_img ); ?>" alt="<?php echo esc_attr( $proj['title'] ); ?>" width="800" height="600" loading="lazy" decoding="async" />
							<?php endif; ?>
						</a>

						<div class="ag-card-body">
							<p class="ag-card-meta"><?php echo esc_html( implode( ' · ', $meta_parts ) ); ?></p>
							<h3 class="ag-card-title">
								<a href="<?php echo esc_url( $proj['permalink'] ); ?>"><?php echo esc_html( $proj['title'] ); ?></a>
							</h3>
							<?php if ( '' !== $proj['specs'] ) : ?>
								<p class="ag-card-sub"><?php echo esc_html( $proj['specs'] ); ?></p>
							<?php endif; ?>
							<div class="ag-card-foot">
								<a href="<?php echo esc_url( $proj['permalink'] ); ?>" class="ag-text-link">Rincian Pekerjaan &rarr;</a>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>

			<!-- TABEL DAFTAR RIWAYAT PENGALAMAN PROYEK KONSTRUKSI & PBG -->
			<?php if ( ! empty( $all_projects ) ) : ?>
				<div class="ag-track-table-wrap" data-reveal>
					<div class="ag-track-table-head">
						<div>
							<h3>Daftar Riwayat Pengalaman Konstruksi &amp; Jasa PBG</h3>
							<p>Ringkasan proyek konstruksi dan pengurusan izin PBG/SLF yang telah diselesaikan.</p>
						</div>
						<span><?php echo esc_html( (string) count( $all_projects ) ); ?> proyek tercatat</span>
					</div>
					<div class="ag-table-scroll">
						<table class="ag-track-table">
							<thead>
								<tr>
									<th>Nama Kegiatan / Proyek</th>
									<th>Bidang</th>
									<th>Lokasi</th>
									<th>Mitra / Klien</th>
									<th>Periode</th>
									<th>Lokasi Peta (Google Maps)</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ( $all_projects as $row ) : ?>
									<tr>
										<td data-label="Nama Kegiatan / Proyek">
											<a href="<?php echo esc_url( $row['permalink'] ); ?>" class="ag-track-table__link">
												<?php echo esc_html( $row['title'] ); ?>
											</a>
											<?php if ( '' !== $row['specs'] ) : ?>
												<span class="ag-track-table__spec"><?php echo esc_html( $row['specs'] ); ?></span>
											<?php endif; ?>
										</td>
										<td data-label="Bidang"><?php echo esc_html( $row['cat_label'] ); ?></td>
										<td data-label="Lokasi"><?php echo esc_html( $row['location'] ?: '-' ); ?></td>
										<td data-label="Mitra / Klien"><?php echo esc_html( $row['client'] ?: 'Swasta' ); ?></td>
										<td data-label="Periode"><?php echo esc_html( $row['year'] ?: '-' ); ?></td>
										<td data-label="Lokasi Peta (Google Maps)">
											<?php if ( '' !== $row['maps_url'] ) : ?>
												<a href="<?php echo esc_url( $row['maps_url'] ); ?>" target="_blank" rel="noopener noreferrer" class="ag-track-table__map">Lihat Lokasi ↗</a>
											<?php else : ?>
												<?php echo esc_html( $row['location'] ?: '-' ); ?>
											<?php endif; ?>
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- LINI BISNIS 2: INVESTASI (PROYEK INVESTASI DALAM BENTUK PENGELOLAAN ANAK PERUSAHAAN) -->
	<section class="ag-section ag-section--white" id="investasi">
		<div class="ag-container">
			<div class="ag-section-head" data-reveal>
				<p class="ag-section-label">Portofolio Investasi</p>
				<h2 class="ag-section-title">Investasi Perusahaan ARTHAMAS GROUP</h2>
				<p class="ag-section-sub" style="max-width:740px;">
					Kegiatan investasi jangka panjang ARTHAMAS GROUP dilakukan melalui pengelolaan anak perusahaan di sektor konstruksi, properti, dan konsultasi teknis bangunan.
				</p>
			</div>

			<?php if ( $units_query->have_posts() ) : ?>
				<div class="ag-subsidiaries-grid">
					<?php
					$u_idx = 0;
					while ( $units_query->have_posts() ) :
						$units_query->the_post();
						$uid        = get_the_ID();
						$legal_type = (string) get_post_meta( $uid, '_ag_unit_legal_type', true );
						$reg_number = (string) get_post_meta( $uid, '_ag_unit_reg_number', true );
						$u_address  = (string) get_post_meta( $uid, '_ag_unit_address', true );
						$u_desc     = (string) get_post_meta( $uid, '_ag_unit_desc', true );
						$u_url      = (string) get_post_meta( $uid, '_ag_unit_url', true );
						$u_meta     = array_filter( array( $legal_type, $reg_number ) );
						$u_delay    = ( $u_idx % 2 ) * 80;
						$u_idx++;
						?>
						<article class="ag-subsidiary-card" data-reveal data-reveal-delay="<?php echo esc_attr( (string) $u_delay ); ?>">
							<div class="ag-subsidiary-card__head">
								<?php if ( has_post_thumbnail( $uid ) ) : ?>
									<span class="ag-subsidiary-card__logo">
										<?php echo get_the_post_thumbnail( $uid, 'ag-unit-logo', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
									</span>
								<?php endif; ?>
								<h3 class="ag-subsidiary-card__title"><?php the_title(); ?></h3>
							</div>

							<?php if ( ! empty( $u_meta ) ) : ?>
								<p class="ag-subsidiary-card__meta"><?php echo esc_html( implode( ' · ', $u_meta ) ); ?></p>
							<?php endif; ?>

							<?php if ( '' !== $u_desc ) : ?>
								<p class="ag-subsidiary-card__desc"><?php echo esc_html( $u_desc ); ?></p>
							<?php endif; ?>

							<div class="ag-subsidiary-card__foot">
								<?php if ( '' !== $u_address ) : ?>
									<span class="ag-subsidiary-card__addr"><?php echo esc_html( $u_address ); ?></span>
								<?php endif; ?>
								<?php if ( '' !== $u_url ) : ?>
									<a href="<?php echo esc_url( $u_url ); ?>" target="_blank" rel="noopener noreferrer" class="ag-text-link">Profil Badan Hukum &rarr;</a>
								<?php endif; ?>
							</div>
						</article>
					<?php endwhile; ?>
					<?php wp_reset_postdata(); ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- FORMULIR KONTAK & KONSULTASI PROYEK -->
	<section class="ag-section ag-section--soft" id="kontak" aria-labelledby="ag-contact-title">
		<div class="ag-container">
			<div class="ag-inquiry-box ag-inquiry-box--wide" data-reveal>
				<h3 class="ag-inquiry-box__title" id="ag-contact-title">Formulir Kontak &amp; Konsultasi Proyek</h3>
				<p class="ag-inquiry-box__desc">Sampaikan rencana pembangunan, renovasi, pengurusan PBG/SLF, permintaan dokumen perusahaan, atau rencana kerja sama kepada tim kami.</p>

				<?php if ( 'sent' === $inquiry_status ) : ?>
					<div class="ag-alert ag-alert--success" role="status">
						Terima kasih. Pesan Anda telah diterima oleh <?php echo esc_html( $primary_entity ); ?> dan akan segera kami tindak lanjuti.
					</div>
				<?php elseif ( 'missing' === $inquiry_status ) : ?>
					<div class="ag-alert ag-alert--error" role="alert">
						Mohon lengkapi Nama, Nomor Telepon, dan Rincian Pesan Anda.
					</div>
				<?php elseif ( 'throttled' === $inquiry_status ) : ?>
					<div class="ag-alert ag-alert--error" role="alert">
						Pesan Anda baru saja terkirim. Silakan tunggu beberapa saat sebelum mengirim ulang.
					</div>
				<?php endif; ?>

				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="ag-form">
					<input type="hidden" name="action" value="ag_submit_inquiry" />
					<?php wp_nonce_field( 'ag_submit_inquiry_action', 'ag_inquiry_nonce' ); ?>
					<div style="position:absolute;left:-9999px;" aria-hidden="true">
						<label for="ag_company_fax_hp">Fax</label>
						<input type="text" name="ag_company_fax_hp" id="ag_company_fax_hp" tabindex="-1" autocomplete="off" />
					</div>

					<div class="ag-form__row">
						<div class="ag-form__field">
							<label for="inq_name">Nama Lengkap *</label>
							<input type="text" id="inq_name" name="inq_name" required placeholder="Nama Lengkap" />
						</div>
						<div class="ag-form__field">
							<label for="inq_org">Perusahaan / Instansi</label>
							<input type="text" id="inq_org" name="inq_org" placeholder="Opsional" />
						</div>
					</div>

					<div class="ag-form__row">
						<div class="ag-form__field">
							<label for="inq_phone">Nomor Telepon / WhatsApp *</label>
							<input type="tel" id="inq_phone" name="inq_phone" required placeholder="0813..." />
						</div>
						<div class="ag-form__field">
							<label for="inq_email">Alamat Email</label>
							<input type="email" id="inq_email" name="inq_email" placeholder="nama@email.com" />
						</div>
					</div>

					<div class="ag-form__field">
						<label for="inq_purpose">Keperluan *</label>
						<select id="inq_purpose" name="inq_purpose">
							<option value="Kemitraan Investasi & Hubungan Investor">Kemitraan Investasi &amp; Hubungan Investor</option>
							<option value="Bangun Rumah / Gedung Baru & Desain">Bangun Rumah / Gedung Baru &amp; Desain</option>
							<option value="Renovasi Rumah / Bangunan Usaha">Renovasi Rumah / Bangunan Usaha</option>
							<option value="Pengurusan Perizinan PBG / SLF">Pengurusan Perizinan PBG / SLF</option>
						</select>
					</div>

					<div class="ag-form__field">
						<label for="inq_message">Pesan / Uraian Kebutuhan *</label>
						<textarea id="inq_message" name="inq_message" rows="4" required placeholder="Tuliskan lokasi rencana proyek atau pokok bahasan kerja sama..."></textarea>
					</div>

					<button type="submit" class="ag-btn ag-btn--primary ag-btn--full">
						Kirim Pesan Resmi
					</button>
				</form>
			</div>
		</div>
	</section>

	<!-- PERTANYAAN UMUM (FAQ SEO) -->
	<section class="ag-section ag-section--white" id="informasi-umum">
		<div class="ag-container">
			<div class="ag-section-head ag-section-head--center" data-reveal>
				<p class="ag-section-label">Informasi Umum</p>
				<h2 class="ag-section-title">Pertanyaan yang Sering Diajukan</h2>
			</div>

			<div class="ag-faq-list" data-reveal>
				<?php for ( $q = 1; $q <= 8; $q++ ) : ?>
					<?php
					$question = trim( (string) $opts[ "faq_{$q}_q" ] );
					$answer   = trim( (string) $opts[ "faq_{$q}_a" ] );
					if ( '' === $question || '' === $answer ) {
						continue;
					}
					?>
					<details class="ag-faq-item" <?php echo 1 === $q ? 'open' : ''; ?>>
						<summary class="ag-faq-item__q"><?php echo esc_html( $question ); ?></summary>
						<div class="ag-faq-item__a">
							<p><?php echo esc_html( $answer ); ?></p>
						</div>
					</details>
				<?php endfor; ?>
			</div>
		</div>
	</section>
</main>

<!-- ON-DEMAND LAZY PDF VIEWER MODAL (SUPPORTS ANY INVESTOR DOCUMENT) -->
<div class="ag-pdf-modal" id="ag-pdf-modal" role="dialog" aria-modal="true" aria-labelledby="ag-pdf-modal-title" hidden>
	<div class="ag-pdf-modal__backdrop" data-close-pdf></div>
	<div class="ag-pdf-modal__dialog">
		<div class="ag-pdf-modal__header">
			<strong id="ag-pdf-modal-title">Company Profile Resmi - <?php echo esc_html( $primary_entity ); ?></strong>
			<div class="ag-pdf-modal__controls">
				<a href="<?php echo esc_url( $default_compro_url ); ?>" id="ag-pdf-modal-download" download class="ag-btn ag-btn--outline ag-btn--sm">
					Unduh PDF
				</a>
				<button type="button" class="ag-pdf-modal__close" data-close-pdf aria-label="Tutup Pratinjau Dokumen">&times;</button>
			</div>
		</div>
		<div class="ag-pdf-modal__frame-wrap" id="ag-pdf-frame-wrap"></div>
	</div>
</div>

<?php
get_footer();
