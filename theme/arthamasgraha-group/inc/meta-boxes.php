<?php
/**
 * Clean, Non-Technical Meta Boxes for All Corporate Custom Post Types
 *
 * @package ArthamasGrahaGroup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Meta Boxes.
 */
function ag_register_meta_boxes(): void {
	add_meta_box(
		'ag_portfolio_meta',
		'Detail Proyek Konstruksi yang Pernah Dikerjakan',
		'ag_render_portfolio_meta_box',
		'ag_portfolio',
		'normal',
		'high'
	);

	add_meta_box(
		'ag_unit_meta',
		'Detail Proyek Investasi & Pengelolaan Anak Perusahaan / Unit Bisnis',
		'ag_render_unit_meta_box',
		'ag_unit',
		'normal',
		'high'
	);

	add_meta_box(
		'ag_investor_doc_meta',
		'Pengaturan Dokumen Hubungan Investor (Company Profile / Laporan Tahunan / Keberlanjutan)',
		'ag_render_investor_doc_meta_box',
		'ag_investor_doc',
		'normal',
		'high'
	);

	add_meta_box(
		'ag_design_meta',
		'Spesifikasi Inspirasi Desain Rumah',
		'ag_render_design_meta_box',
		'ag_design',
		'normal',
		'high'
	);

	add_meta_box(
		'ag_legality_meta',
		'Detail Identitas Legalitas Resmi',
		'ag_render_legality_meta_box',
		'ag_legality',
		'normal',
		'high'
	);

	add_meta_box(
		'ag_inquiry_meta',
		'Isi Pesan Kemitraan / Investor / Klien',
		'ag_render_inquiry_meta_box',
		'ag_inquiry',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'ag_register_meta_boxes' );

/**
 * Shared inline admin table styling helper.
 */
function ag_admin_field_styles(): void {
	echo '<style>
		.ag-meta-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-top:8px; }
		.ag-meta-full { grid-column: 1 / -1; }
		.ag-meta-field label { display:block; font-weight:600; margin-bottom:5px; color:#1d2327; }
		.ag-meta-field input[type="text"], .ag-meta-field input[type="url"], .ag-meta-field select, .ag-meta-field textarea { width:100%; padding:7px 10px; }
		.ag-meta-hint { color:#646970; font-size:12px; margin-top:4px; display:block; }
		.ag-admin-banner { background:#f0f6fc; border-left:4px solid #0F2B5B; padding:10px 14px; margin-bottom:14px; font-size:13px; }
	</style>';
}

/**
 * 1. Proyek Konstruksi Meta Box.
 *
 * @param WP_Post $post Current post.
 */
function ag_render_portfolio_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'ag_save_meta', 'ag_meta_nonce' );
	ag_admin_field_styles();

	$location = (string) get_post_meta( $post->ID, '_ag_location', true );
	$year     = (string) get_post_meta( $post->ID, '_ag_year', true );
	$specs    = (string) get_post_meta( $post->ID, '_ag_specs', true );
	$scope    = (string) get_post_meta( $post->ID, '_ag_scope', true );
	$client   = (string) get_post_meta( $post->ID, '_ag_client_name', true );
	$status   = (string) get_post_meta( $post->ID, '_ag_project_status', true ) ?: 'Selesai Serah Terima';
	$summary  = (string) get_post_meta( $post->ID, '_ag_summary', true );
	$maps_url = (string) get_post_meta( $post->ID, '_ag_maps_url', true );
	$featured = (string) get_post_meta( $post->ID, '_ag_featured', true );
	?>
	<div class="ag-admin-banner">
		<strong>Panduan:</strong> Isi rincian proyek konstruksi di bawah, pilih <strong>Kategori Konstruksi</strong> di kanan, dan unggah <strong>1 Foto Utama Proyek</strong>. Atur angka <em>Order (Urutan)</em> di panel kanan untuk mengatur posisi tampil.
	</div>
	<div class="ag-meta-grid">
		<div class="ag-meta-field">
			<label for="ag_location">Lokasi Pekerjaan</label>
			<input type="text" id="ag_location" name="ag_location" value="<?php echo esc_attr( $location ); ?>" placeholder="Contoh: Purwokerto Selatan, Banyumas" />
		</div>
		<div class="ag-meta-field">
			<label for="ag_year">Periode / Tahun</label>
			<input type="text" id="ag_year" name="ag_year" value="<?php echo esc_attr( $year ); ?>" placeholder="Contoh: 2023" />
		</div>
		<div class="ag-meta-field">
			<label for="ag_specs">Tipe / Spesifikasi Bangunan</label>
			<input type="text" id="ag_specs" name="ag_specs" value="<?php echo esc_attr( $specs ); ?>" placeholder="Contoh: Rumah Kos 2 Lantai" />
		</div>
		<div class="ag-meta-field">
			<label for="ag_client_name">Pemberi Kerja / Mitra (Opsional)</label>
			<input type="text" id="ag_client_name" name="ag_client_name" value="<?php echo esc_attr( $client ); ?>" placeholder="Contoh: PT. Adi Propertindo / Swasta" />
		</div>
		<div class="ag-meta-field">
			<label for="ag_project_status">Status Pekerjaan</label>
			<select id="ag_project_status" name="ag_project_status">
				<?php foreach ( array( 'Selesai Serah Terima', 'Selesai Terbit (PBG/SLF)', 'Tahap Konstruksi Aktif' ) as $opt ) : ?>
					<option value="<?php echo esc_attr( $opt ); ?>" <?php selected( $status, $opt ); ?>><?php echo esc_html( $opt ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="ag-meta-field">
			<label for="ag_scope">Lingkup Pekerjaan</label>
			<input type="text" id="ag_scope" name="ag_scope" value="<?php echo esc_attr( $scope ); ?>" placeholder="Contoh: Konstruksi Struktur, Arsitektur & PBG" />
		</div>
		<div class="ag-meta-field ag-meta-full">
			<label for="ag_maps_url">URL Google Maps Proyek (Opsional)</label>
			<input type="url" id="ag_maps_url" name="ag_maps_url" value="<?php echo esc_attr( $maps_url ); ?>" placeholder="https://maps.google.com/?q=..." />
			<span class="ag-meta-hint">Isi tautan lokasi proyek dari Google Maps. Jika dikosongkan, tabel hanya menampilkan nama wilayah.</span>
		</div>
		<div class="ag-meta-field ag-meta-full">
			<label for="ag_summary">Uraian Singkat Pekerjaan</label>
			<textarea id="ag_summary" name="ag_summary" rows="3"><?php echo esc_textarea( $summary ); ?></textarea>
		</div>
		<div class="ag-meta-field ag-meta-full">
			<label>
				<input type="checkbox" name="ag_featured" value="1" <?php checked( $featured, '1' ); ?> />
				Tampilkan sebagai Kartu Foto Utama di Seksi Konstruksi
			</label>
		</div>
	</div>
	<?php
}

/**
 * 2. Anak Perusahaan & Proyek Investasi Meta Box.
 *
 * @param WP_Post $post Current post.
 */
function ag_render_unit_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'ag_save_meta', 'ag_meta_nonce' );
	ag_admin_field_styles();

	$legal_type = (string) get_post_meta( $post->ID, '_ag_unit_legal_type', true );
	$reg_number = (string) get_post_meta( $post->ID, '_ag_unit_reg_number', true );
	$role_label = (string) get_post_meta( $post->ID, '_ag_unit_role', true );
	$sector     = (string) get_post_meta( $post->ID, '_ag_unit_sector', true );
	$address    = (string) get_post_meta( $post->ID, '_ag_unit_address', true );
	$desc       = (string) get_post_meta( $post->ID, '_ag_unit_desc', true );
	$ext_url    = (string) get_post_meta( $post->ID, '_ag_unit_url', true );
	?>
	<div class="ag-admin-banner">
		Kelola kartu perusahaan yang tampil pada seksi <strong>Investasi - Pengelolaan Anak Perusahaan</strong>. Unggah logo perusahaan di panel kanan dan atur urutan tampil melalui kotak <em>Order</em>.
	</div>
	<div class="ag-meta-grid">
		<div class="ag-meta-field">
			<label for="ag_unit_legal_type">Bentuk Badan Usaha</label>
			<input type="text" id="ag_unit_legal_type" name="ag_unit_legal_type" value="<?php echo esc_attr( $legal_type ); ?>" placeholder="Contoh: Perseroan Terbatas (PT) / CV" />
		</div>
		<div class="ag-meta-field">
			<label for="ag_unit_reg_number">Nomor Registrasi / NIB</label>
			<input type="text" id="ag_unit_reg_number" name="ag_unit_reg_number" value="<?php echo esc_attr( $reg_number ); ?>" placeholder="Contoh: Nomor Registrasi 2634473" />
		</div>
		<div class="ag-meta-field">
			<label for="ag_unit_sector">Fokus Sektor Investasi / Bisnis</label>
			<input type="text" id="ag_unit_sector" name="ag_unit_sector" value="<?php echo esc_attr( $sector ); ?>" placeholder="Contoh: Pengembangan Properti & Investasi Kawasan" />
		</div>
		<div class="ag-meta-field">
			<label for="ag_unit_role">Status dalam Struktur Grup</label>
			<input type="text" id="ag_unit_role" name="ag_unit_role" value="<?php echo esc_attr( $role_label ); ?>" placeholder="Contoh: Anak Perusahaan / Entitas Pelaksana Utama" />
		</div>
		<div class="ag-meta-field ag-meta-full">
			<label for="ag_unit_address">Kedudukan / Alamat Operasional</label>
			<input type="text" id="ag_unit_address" name="ag_unit_address" value="<?php echo esc_attr( $address ); ?>" placeholder="Contoh: Jalan Gerilya Timur Nomor 8, Banyumas" />
		</div>
		<div class="ag-meta-field ag-meta-full">
			<label for="ag_unit_desc">Ringkasan Ruang Lingkup Usaha &amp; Investasi</label>
			<textarea id="ag_unit_desc" name="ag_unit_desc" rows="3"><?php echo esc_textarea( $desc ); ?></textarea>
		</div>
		<div class="ag-meta-field ag-meta-full">
			<label for="ag_unit_url">Tautan Profil Terdaftar / Website Perusahaan (Opsional)</label>
			<input type="url" id="ag_unit_url" name="ag_unit_url" value="<?php echo esc_attr( $ext_url ); ?>" placeholder="https://..." />
		</div>
	</div>
	<?php
}

/**
 * 3. Dokumen Hubungan Investor Meta Box (Company Profile, Annual Report, Sustainability Report).
 *
 * @param WP_Post $post Current post.
 */
function ag_render_investor_doc_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'ag_save_meta', 'ag_meta_nonce' );
	ag_admin_field_styles();

	$category     = (string) get_post_meta( $post->ID, '_ag_doc_category', true ) ?: 'Company Profile';
	$year_edition = (string) get_post_meta( $post->ID, '_ag_doc_year', true );
	$pages_meta   = (string) get_post_meta( $post->ID, '_ag_doc_pages', true );
	$desc         = (string) get_post_meta( $post->ID, '_ag_doc_desc', true );
	$pdf_id       = (int) get_post_meta( $post->ID, '_ag_doc_pdf_id', true );
	$visible      = (string) get_post_meta( $post->ID, '_ag_doc_visible', true );
	if ( '' === $visible ) {
		$visible = '1';
	}

	$pdf_url  = $pdf_id > 0 ? wp_get_attachment_url( $pdf_id ) : '';
	$pdf_name = $pdf_id > 0 ? basename( (string) get_attached_file( $pdf_id ) ) : '';
	?>
	<div class="ag-admin-banner">
		Atur dokumen <strong>Company Profile</strong>, <strong>Laporan Tahunan (Annual Report)</strong>, atau <strong>Laporan Keberlanjutan (Sustainability Report)</strong> yang tampil di seksi <strong>Hubungan Investor</strong>. Anda dapat menyembunyikan laporan yang belum siap kapan saja tanpa menghapus datanya.
	</div>
	<div class="ag-meta-grid">
		<div class="ag-meta-field">
			<label for="ag_doc_category">Kategori Dokumen Investor</label>
			<select id="ag_doc_category" name="ag_doc_category">
				<?php
				foreach ( array(
					'Company Profile',
					'Laporan Tahunan',
					'Laporan Keberlanjutan',
					'Tata Kelola & Prospektus',
				) as $cat ) :
					?>
					<option value="<?php echo esc_attr( $cat ); ?>" <?php selected( $category, $cat ); ?>><?php echo esc_html( $cat ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="ag-meta-field">
			<label for="ag_doc_year">Tahun / Edisi</label>
			<input type="text" id="ag_doc_year" name="ag_doc_year" value="<?php echo esc_attr( $year_edition ); ?>" placeholder="Contoh: Edisi 2024 / Tahun Buku 2025" />
		</div>
		<div class="ag-meta-field">
			<label for="ag_doc_pages">Keterangan Format / Tebal Halaman</label>
			<input type="text" id="ag_doc_pages" name="ag_doc_pages" value="<?php echo esc_attr( $pages_meta ); ?>" placeholder="Contoh: 15 Halaman · PDF Resmi" />
		</div>
		<div class="ag-meta-field">
			<label for="ag_doc_visible">Visibilitas di Seksi Hubungan Investor</label>
			<select id="ag_doc_visible" name="ag_doc_visible">
				<option value="1" <?php selected( $visible, '1' ); ?>>Tampilkan di Landing Page</option>
				<option value="0" <?php selected( $visible, '0' ); ?>>Sembunyikan Sementara</option>
			</select>
		</div>
		<div class="ag-meta-field ag-meta-full">
			<label>Berkas PDF Dokumen</label>
			<input type="hidden" name="ag_doc_pdf_id" id="ag_doc_pdf_id" value="<?php echo esc_attr( (string) $pdf_id ); ?>" />
			<div id="ag_preview_doc_pdf_id" style="margin-bottom:8px;">
				<?php if ( $pdf_url ) : ?>
					<code style="display:inline-block;padding:5px 8px;"><?php echo esc_html( $pdf_name ?: $pdf_url ); ?></code>
				<?php else : ?>
					<span style="color:#646970;">Belum ada PDF khusus dipilih (Company Profile otomatis memakai berkas resmi bawaan jika kosong).</span>
				<?php endif; ?>
			</div>
			<button type="button" class="button ag-media-upload-btn" data-target="doc_pdf_id" data-type="application/pdf">
				Pilih / Unggah File PDF
			</button>
			<button type="button" class="button ag-media-remove-btn" data-target="doc_pdf_id" <?php echo 0 === $pdf_id ? 'style="display:none;"' : ''; ?>>
				Hapus PDF
			</button>
		</div>
		<div class="ag-meta-field ag-meta-full">
			<label for="ag_doc_desc">Ringkasan Isi Dokumen</label>
			<textarea id="ag_doc_desc" name="ag_doc_desc" rows="3" placeholder="Jelaskan secara ringkas cakupan informasi di dalam dokumen ini..."><?php echo esc_textarea( $desc ); ?></textarea>
		</div>
	</div>
	<?php
}

/**
 * 4. Design Inspiration Meta Box.
 *
 * @param WP_Post $post Current post.
 */
function ag_render_design_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'ag_save_meta', 'ag_meta_nonce' );
	ag_admin_field_styles();

	$style_tag = (string) get_post_meta( $post->ID, '_ag_design_style', true );
	$area_spec = (string) get_post_meta( $post->ID, '_ag_design_area', true );
	$rooms     = (string) get_post_meta( $post->ID, '_ag_design_rooms', true );
	$notes     = (string) get_post_meta( $post->ID, '_ag_design_notes', true );
	?>
	<div class="ag-meta-grid">
		<div class="ag-meta-field">
			<label for="ag_design_style">Gaya Arsitektur</label>
			<input type="text" id="ag_design_style" name="ag_design_style" value="<?php echo esc_attr( $style_tag ); ?>" />
		</div>
		<div class="ag-meta-field">
			<label for="ag_design_area">Spesifikasi Luas</label>
			<input type="text" id="ag_design_area" name="ag_design_area" value="<?php echo esc_attr( $area_spec ); ?>" />
		</div>
		<div class="ag-meta-field ag-meta-full">
			<label for="ag_design_rooms">Konfigurasi Ruang Utama</label>
			<input type="text" id="ag_design_rooms" name="ag_design_rooms" value="<?php echo esc_attr( $rooms ); ?>" />
		</div>
		<div class="ag-meta-field ag-meta-full">
			<label for="ag_design_notes">Catatan Konsep Desain</label>
			<textarea id="ag_design_notes" name="ag_design_notes" rows="3"><?php echo esc_textarea( $notes ); ?></textarea>
		</div>
	</div>
	<?php
}

/**
 * 5. Official Legality Meta Box.
 *
 * @param WP_Post $post Current post.
 */
function ag_render_legality_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'ag_save_meta', 'ag_meta_nonce' );
	ag_admin_field_styles();

	$entity = (string) get_post_meta( $post->ID, '_ag_leg_entity', true );
	$number = (string) get_post_meta( $post->ID, '_ag_leg_number', true );
	$issuer = (string) get_post_meta( $post->ID, '_ag_leg_issuer', true );
	?>
	<div class="ag-meta-grid">
		<div class="ag-meta-field">
			<label for="ag_leg_entity">Nama Badan Hukum / Dokumen</label>
			<input type="text" id="ag_leg_entity" name="ag_leg_entity" value="<?php echo esc_attr( $entity ); ?>" />
		</div>
		<div class="ag-meta-field">
			<label for="ag_leg_number">Nomor Registrasi / Izin</label>
			<input type="text" id="ag_leg_number" name="ag_leg_number" value="<?php echo esc_attr( $number ); ?>" />
		</div>
		<div class="ag-meta-field ag-meta-full">
			<label for="ag_leg_issuer">Keterangan Instansi / Kedudukan</label>
			<input type="text" id="ag_leg_issuer" name="ag_leg_issuer" value="<?php echo esc_attr( $issuer ); ?>" />
		</div>
	</div>
	<?php
}

/**
 * 6. Read-only Investor / Client Inquiry View.
 *
 * @param WP_Post $post Current post.
 */
function ag_render_inquiry_meta_box( WP_Post $post ): void {
	$name    = (string) get_post_meta( $post->ID, '_ag_inq_name', true );
	$org     = (string) get_post_meta( $post->ID, '_ag_inq_org', true );
	$phone   = (string) get_post_meta( $post->ID, '_ag_inq_phone', true );
	$email   = (string) get_post_meta( $post->ID, '_ag_inq_email', true );
	$purpose = (string) get_post_meta( $post->ID, '_ag_inq_purpose', true );
	$message = (string) get_post_meta( $post->ID, '_ag_inq_message', true );
	?>
	<table class="widefat striped" style="margin-top:8px;">
		<tbody>
			<tr><th style="width:200px;">Nama Lengkap</th><td><?php echo esc_html( $name ); ?></td></tr>
			<tr><th>Perusahaan / Instansi</th><td><?php echo esc_html( $org ?: '-' ); ?></td></tr>
			<tr><th>Kategori Keperluan</th><td><strong><?php echo esc_html( $purpose ); ?></strong></td></tr>
			<tr><th>Nomor Telepon / WhatsApp</th><td><?php echo esc_html( $phone ); ?></td></tr>
			<tr><th>Alamat Email</th><td><?php echo esc_html( $email ?: '-' ); ?></td></tr>
			<tr><th>Pesan Lengkap</th><td style="white-space:pre-wrap;"><?php echo esc_html( $message ); ?></td></tr>
		</tbody>
	</table>
	<?php
}

/**
 * Save Custom Meta Fields Safely.
 *
 * @param int $post_id Post ID.
 */
function ag_save_custom_meta( int $post_id ): void {
	if ( ! isset( $_POST['ag_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ag_meta_nonce'] ) ), 'ag_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text_fields = array(
		'ag_location'        => '_ag_location',
		'ag_year'            => '_ag_year',
		'ag_specs'           => '_ag_specs',
		'ag_client_name'     => '_ag_client_name',
		'ag_scope'           => '_ag_scope',
		'ag_project_status'  => '_ag_project_status',
		'ag_unit_legal_type' => '_ag_unit_legal_type',
		'ag_unit_reg_number' => '_ag_unit_reg_number',
		'ag_unit_sector'     => '_ag_unit_sector',
		'ag_unit_role'       => '_ag_unit_role',
		'ag_unit_address'    => '_ag_unit_address',
		'ag_doc_category'    => '_ag_doc_category',
		'ag_doc_year'        => '_ag_doc_year',
		'ag_doc_pages'       => '_ag_doc_pages',
		'ag_doc_visible'     => '_ag_doc_visible',
		'ag_design_style'    => '_ag_design_style',
		'ag_design_area'     => '_ag_design_area',
		'ag_design_rooms'    => '_ag_design_rooms',
		'ag_leg_entity'      => '_ag_leg_entity',
		'ag_leg_number'      => '_ag_leg_number',
		'ag_leg_issuer'      => '_ag_leg_issuer',
	);

	foreach ( $text_fields as $input => $meta_key ) {
		if ( isset( $_POST[ $input ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $input ] ) ) );
		}
	}

	$textarea_fields = array(
		'ag_summary'      => '_ag_summary',
		'ag_unit_desc'    => '_ag_unit_desc',
		'ag_doc_desc'     => '_ag_doc_desc',
		'ag_design_notes' => '_ag_design_notes',
	);

	foreach ( $textarea_fields as $input => $meta_key ) {
		if ( isset( $_POST[ $input ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_textarea_field( wp_unslash( $_POST[ $input ] ) ) );
		}
	}

	if ( isset( $_POST['ag_unit_url'] ) ) {
		update_post_meta( $post_id, '_ag_unit_url', esc_url_raw( wp_unslash( $_POST['ag_unit_url'] ) ) );
	}

	if ( isset( $_POST['ag_maps_url'] ) ) {
		update_post_meta( $post_id, '_ag_maps_url', esc_url_raw( wp_unslash( $_POST['ag_maps_url'] ) ) );
	}

	if ( isset( $_POST['ag_doc_pdf_id'] ) ) {
		update_post_meta( $post_id, '_ag_doc_pdf_id', absint( wp_unslash( $_POST['ag_doc_pdf_id'] ) ) );
	}

	if ( 'ag_portfolio' === get_post_type( $post_id ) ) {
		$is_featured = isset( $_POST['ag_featured'] ) && '1' === $_POST['ag_featured'] ? '1' : '0';
		update_post_meta( $post_id, '_ag_featured', $is_featured );
	}
}
add_action( 'save_post', 'ag_save_custom_meta' );
