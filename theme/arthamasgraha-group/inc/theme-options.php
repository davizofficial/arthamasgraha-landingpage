<?php
/**
 * Dynamic Corporate Admin Settings Page ("Pengaturan Group")
 *
 * @package ArthamasGrahaGroup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add top-level admin menu for Arthamas Graha Group Settings.
 */
function ag_register_options_page(): void {
	add_menu_page(
		'Pengaturan Arthamas Graha Group',
		'Pengaturan Group',
		'manage_options',
		'ag-group-settings',
		'ag_render_options_page',
		'dashicons-admin-site-alt3',
		20
	);
}
add_action( 'admin_menu', 'ag_register_options_page' );

/**
 * Enqueue WP Media Uploader on the settings page.
 *
 * @param string $hook Current admin page hook.
 */
function ag_admin_enqueue_scripts( string $hook ): void {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	$is_doc = $screen && 'ag_investor_doc' === $screen->post_type;
	if ( 'toplevel_page_ag-group-settings' !== $hook && ! $is_doc ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script(
		'ag-admin-media',
		AG_THEME_URI . '/assets/js/admin-media.js',
		array( 'jquery' ),
		AG_THEME_VERSION,
		true
	);
}
add_action( 'admin_enqueue_scripts', 'ag_admin_enqueue_scripts' );

/**
 * Handle Settings Save.
 */
function ag_handle_options_save(): void {
	if ( ! isset( $_POST['ag_options_nonce'] ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ag_options_nonce'] ) ), 'ag_save_group_options' ) ) {
		return;
	}

	$defaults = ag_default_options();
	$clean    = array();

	$url_keys      = array( 'maps_url', 'social_instagram', 'social_tiktok', 'social_facebook', 'social_youtube', 'social_linkedin' );
	$int_keys      = array( 'logo_id', 'favicon_id', 'hero_bg_id', 'profile_image_id', 'company_profile_pdf_id' );
	$textarea_keys = array(
		'hero_subtitle',
		'profile_summary',
		'whatsapp_default_text',
		'address_full',
		'investor_summary',
		'seo_home_description',
		'seo_focus_keywords',
		'faq_1_a',
		'faq_2_a',
		'faq_3_a',
		'faq_4_a',
		'faq_5_a',
		'faq_6_a',
		'faq_7_a',
		'faq_8_a',
	);

	foreach ( $defaults as $key => $default_val ) {
		if ( ! isset( $_POST['ag_opt'][ $key ] ) ) {
			$clean[ $key ] = $default_val;
			continue;
		}
		$raw = wp_unslash( $_POST['ag_opt'][ $key ] );

		if ( in_array( $key, $int_keys, true ) ) {
			$clean[ $key ] = absint( $raw );
		} elseif ( in_array( $key, $url_keys, true ) ) {
			$clean[ $key ] = esc_url_raw( trim( (string) $raw ) );
		} elseif ( in_array( $key, $textarea_keys, true ) ) {
			$clean[ $key ] = sanitize_textarea_field( (string) $raw );
		} elseif ( 'email_corporate' === $key ) {
			$clean[ $key ] = sanitize_email( (string) $raw );
		} else {
			$clean[ $key ] = sanitize_text_field( (string) $raw );
		}
	}

	update_option( 'ag_group_options', $clean );
	add_settings_error( 'ag_group_messages', 'ag_saved', ' seluruh pengaturan Arthamas Graha Group berhasil disimpan.', 'updated' );
}
add_action( 'admin_init', 'ag_handle_options_save' );

/**
 * Render Media Picker Row in Admin Settings.
 *
 * @param string $key         Option key.
 * @param string $label       Field label.
 * @param int    $value       Attachment ID.
 * @param string $media_type  'image' or 'application/pdf'.
 * @param string $description Help text.
 */
function ag_render_media_picker_field( string $key, string $label, int $value, string $media_type, string $description ): void {
	$file_url  = $value > 0 ? wp_get_attachment_url( $value ) : '';
	$file_name = $value > 0 ? basename( (string) get_attached_file( $value ) ) : '';
	?>
	<tr>
		<th scope="row"><label><?php echo esc_html( $label ); ?></label></th>
		<td>
			<input type="hidden" name="ag_opt[<?php echo esc_attr( $key ); ?>]" id="ag_<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( (string) $value ); ?>" />
			<div id="ag_preview_<?php echo esc_attr( $key ); ?>" style="margin-bottom:8px;">
				<?php if ( $file_url && 'image' === $media_type ) : ?>
					<img src="<?php echo esc_url( $file_url ); ?>" alt="" style="max-height:64px;border:1px solid #ccd0d4;padding:4px;background:#fff;" />
				<?php elseif ( $file_url ) : ?>
					<code style="display:inline-block;padding:5px 8px;"><?php echo esc_html( $file_name ?: $file_url ); ?></code>
				<?php else : ?>
					<span style="color:#646970;">Belum ada berkas dipilih.</span>
				<?php endif; ?>
			</div>
			<button type="button" class="button ag-media-upload-btn" data-target="<?php echo esc_attr( $key ); ?>" data-type="<?php echo esc_attr( $media_type ); ?>">
				Pilih / Unggah Berkas
			</button>
			<button type="button" class="button ag-media-remove-btn" data-target="<?php echo esc_attr( $key ); ?>" <?php echo 0 === $value ? 'style="display:none;"' : ''; ?>>
				Hapus
			</button>
			<p class="description"><?php echo esc_html( $description ); ?></p>
		</td>
	</tr>
	<?php
}

/**
 * Render the Settings Page UI.
 */
function ag_render_options_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$opts = ag_get_options();
	settings_errors( 'ag_group_messages' );
	?>
	<div class="wrap">
		<h1>Pengaturan Utama - Arthamas Graha Group</h1>
		<p>Kelola identitas grup perusahaan, nomor WhatsApp, Company Profile PDF untuk investor, tautan sosial media, serta optimasi kata kunci SEO tanpa perlu menyentuh kode.</p>

		<form method="post" action="">
			<?php wp_nonce_field( 'ag_save_group_options', 'ag_options_nonce' ); ?>

			<h2 class="title">1. Identitas Brand, Logo &amp; Tampilan Utama (Hero)</h2>
			<table class="form-table" role="presentation">
				<?php
				ag_render_media_picker_field( 'logo_id', 'Logo Utama Group', (int) $opts['logo_id'], 'image', 'Unggah logo resmi Arthamas Graha Group (PNG transparan atau SVG/JPG).' );
				ag_render_media_picker_field( 'favicon_id', 'Ikon Tab Browser (Favicon)', (int) $opts['favicon_id'], 'image', 'Ikon persegi (PNG/ICO, misal 512x512 px) yang muncul di tab browser pengunjung.' );
				ag_render_media_picker_field( 'hero_bg_id', 'Foto Latar Hero Utama (Opsional)', (int) $opts['hero_bg_id'], 'image', 'Foto proyek arsitektur/konstruksi resolusi tinggi (1600x900 px). Jika dikosongkan, sistem memakai tata letak arsitektural Navy korporasi.' );
				ag_render_media_picker_field( 'profile_image_id', 'Foto Profil Kantor / Proyek Utama (Opsional)', (int) $opts['profile_image_id'], 'image', 'Ditampilkan di Seksi 01 Profil Perusahaan apabila diunggah.' );
				?>
				<tr>
					<th scope="row"><label for="group_name">Nama Induk Group</label></th>
					<td><input name="ag_opt[group_name]" id="group_name" type="text" class="regular-text" value="<?php echo esc_attr( (string) $opts['group_name'] ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="holding_entity">Entitas PT (Holding/Korporasi)</label></th>
					<td><input name="ag_opt[holding_entity]" id="holding_entity" type="text" class="regular-text" value="<?php echo esc_attr( (string) $opts['holding_entity'] ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="primary_entity">Entitas Pelaksana Konstruksi</label></th>
					<td><input name="ag_opt[primary_entity]" id="primary_entity" type="text" class="regular-text" value="<?php echo esc_attr( (string) $opts['primary_entity'] ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="hero_kicker">Label Atas Hero</label></th>
					<td><input name="ag_opt[hero_kicker]" id="hero_kicker" type="text" class="large-text" value="<?php echo esc_attr( (string) $opts['hero_kicker'] ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="hero_title">Judul Utama (H1 SEO)</label></th>
					<td><input name="ag_opt[hero_title]" id="hero_title" type="text" class="large-text" value="<?php echo esc_attr( (string) $opts['hero_title'] ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="hero_subtitle">Deskripsi Pembuka Hero</label></th>
					<td><textarea name="ag_opt[hero_subtitle]" id="hero_subtitle" rows="3" class="large-text"><?php echo esc_textarea( (string) $opts['hero_subtitle'] ); ?></textarea></td>
				</tr>
				<tr>
					<th scope="row"><label for="survey_badge">Penanda Layanan Survei</label></th>
					<td><input name="ag_opt[survey_badge]" id="survey_badge" type="text" class="regular-text" value="<?php echo esc_attr( (string) $opts['survey_badge'] ); ?>" /></td>
				</tr>
			</table>

			<hr />
			<h2 class="title">2. Ringkasan Profil Perusahaan &amp; 4 Indikator Utama</h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="profile_heading">Judul Profil Perusahaan</label></th>
					<td><input name="ag_opt[profile_heading]" id="profile_heading" type="text" class="large-text" value="<?php echo esc_attr( (string) $opts['profile_heading'] ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="profile_summary">Narasi Profil Group</label></th>
					<td><textarea name="ag_opt[profile_summary]" id="profile_summary" rows="4" class="large-text"><?php echo esc_textarea( (string) $opts['profile_summary'] ); ?></textarea></td>
				</tr>
				<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
				<tr>
					<th scope="row">Indikator Korporasi #<?php echo (int) $i; ?></th>
					<td>
						<input name="ag_opt[stat_<?php echo (int) $i; ?>_num]" type="text" style="width:130px;" value="<?php echo esc_attr( (string) $opts[ "stat_{$i}_num" ] ); ?>" placeholder="Angka/Status" />
						<input name="ag_opt[stat_<?php echo (int) $i; ?>_label]" type="text" class="regular-text" value="<?php echo esc_attr( (string) $opts[ "stat_{$i}_label" ] ); ?>" placeholder="Keterangan Indikator" />
					</td>
				</tr>
				<?php endfor; ?>
			</table>

			<hr />
			<h2 class="title">3. Kontak WhatsApp, Alamat Kantor &amp; Peta</h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="phone_display">Nomor Telepon / WA Utama</label></th>
					<td><input name="ag_opt[phone_display]" id="phone_display" type="text" class="regular-text" value="<?php echo esc_attr( (string) $opts['phone_display'] ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="phone_office">Nomor Telepon Kantor Kedua (Opsional)</label></th>
					<td><input name="ag_opt[phone_office]" id="phone_office" type="text" class="regular-text" value="<?php echo esc_attr( (string) ( $opts['phone_office'] ?? '' ) ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="whatsapp_number">Nomor WhatsApp (Format 628...)</label></th>
					<td><input name="ag_opt[whatsapp_number]" id="whatsapp_number" type="text" class="regular-text" value="<?php echo esc_attr( (string) $opts['whatsapp_number'] ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="whatsapp_default_text">Pesan Otomatis WhatsApp</label></th>
					<td><textarea name="ag_opt[whatsapp_default_text]" id="whatsapp_default_text" rows="2" class="large-text"><?php echo esc_textarea( (string) $opts['whatsapp_default_text'] ); ?></textarea></td>
				</tr>
				<tr>
					<th scope="row"><label for="email_corporate">Email Resmi Perusahaan / Direksi</label></th>
					<td><input name="ag_opt[email_corporate]" id="email_corporate" type="email" class="regular-text" value="<?php echo esc_attr( (string) $opts['email_corporate'] ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="address_short">Alamat Ringkas (Top Bar)</label></th>
					<td><input name="ag_opt[address_short]" id="address_short" type="text" class="large-text" value="<?php echo esc_attr( (string) $opts['address_short'] ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="address_full">Alamat Lengkap Terdaftar</label></th>
					<td><textarea name="ag_opt[address_full]" id="address_full" rows="2" class="large-text"><?php echo esc_textarea( (string) $opts['address_full'] ); ?></textarea></td>
				</tr>
				<tr>
					<th scope="row"><label for="maps_url">Tautan Google Maps Kantor</label></th>
					<td><input name="ag_opt[maps_url]" id="maps_url" type="url" class="large-text" value="<?php echo esc_attr( (string) $opts['maps_url'] ); ?>" /></td>
				</tr>
			</table>

			<hr />
			<h2 class="title">4. Investor Relations &amp; Dokumen Company Profile (PDF)</h2>
			<table class="form-table" role="presentation">
				<?php
				ag_render_media_picker_field(
					'company_profile_pdf_id',
					'Berkas PDF Company Profile Group',
					(int) $opts['company_profile_pdf_id'],
					'application/pdf',
					'Unggah file PDF Company Profile resmi untuk diunduh calon investor & mitra strategis di halaman utama.'
				);
				?>
				<tr>
					<th scope="row"><label for="investor_heading">Judul Seksi Investor</label></th>
					<td><input name="ag_opt[investor_heading]" id="investor_heading" type="text" class="large-text" value="<?php echo esc_attr( (string) $opts['investor_heading'] ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="investor_summary">Penjelasan Kemitraan &amp; Investasi</label></th>
					<td><textarea name="ag_opt[investor_summary]" id="investor_summary" rows="3" class="large-text"><?php echo esc_textarea( (string) $opts['investor_summary'] ); ?></textarea></td>
				</tr>
			</table>

			<hr />
			<h2 class="title">5. Tautan Sosial Media Resmi (Otomatis Tampil Jika Diisi)</h2>
			<table class="form-table" role="presentation">
				<?php
				$social_fields = array(
					'social_instagram' => 'URL Instagram CV. Arthamas Graha',
					'social_tiktok'    => 'URL TikTok',
					'social_facebook'  => 'URL Facebook Page',
					'social_youtube'   => 'URL YouTube Channel',
					'social_linkedin'  => 'URL LinkedIn Perusahaan',
				);
				foreach ( $social_fields as $s_key => $s_label ) :
					?>
					<tr>
						<th scope="row"><label for="<?php echo esc_attr( $s_key ); ?>"><?php echo esc_html( $s_label ); ?></label></th>
						<td><input name="ag_opt[<?php echo esc_attr( $s_key ); ?>]" id="<?php echo esc_attr( $s_key ); ?>" type="url" class="large-text" value="<?php echo esc_attr( (string) $opts[ $s_key ] ); ?>" placeholder="https://..." /></td>
					</tr>
				<?php endforeach; ?>
			</table>

			<hr />
			<h2 class="title">6. Pengaturan SEO Konstruksi &amp; Tanya Jawab (FAQ Schema Google)</h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="seo_home_title">Judul Meta SEO Halaman Utama</label></th>
					<td><input name="ag_opt[seo_home_title]" id="seo_home_title" type="text" class="large-text" value="<?php echo esc_attr( (string) $opts['seo_home_title'] ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="seo_home_description">Deskripsi Meta SEO (150–160 Karakter)</label></th>
					<td><textarea name="ag_opt[seo_home_description]" id="seo_home_description" rows="2" class="large-text"><?php echo esc_textarea( (string) $opts['seo_home_description'] ); ?></textarea></td>
				</tr>
				<tr>
					<th scope="row"><label for="seo_focus_keywords">Klaster Kata Kunci Fokus</label></th>
					<td><textarea name="ag_opt[seo_focus_keywords]" id="seo_focus_keywords" rows="2" class="large-text"><?php echo esc_textarea( (string) $opts['seo_focus_keywords'] ); ?></textarea></td>
				</tr>
				<?php for ( $q = 1; $q <= 8; $q++ ) : ?>
				<tr>
					<th scope="row">Tanya Jawab SEO #<?php echo (int) $q; ?></th>
					<td>
						<input name="ag_opt[faq_<?php echo (int) $q; ?>_q]" type="text" class="large-text" style="margin-bottom:6px;" value="<?php echo esc_attr( (string) $opts[ "faq_{$q}_q" ] ); ?>" placeholder="Pertanyaan calon klien" />
						<textarea name="ag_opt[faq_<?php echo (int) $q; ?>_a]" rows="2" class="large-text" placeholder="Jawaban jelas & informatif"><?php echo esc_textarea( (string) $opts[ "faq_{$q}_a" ] ); ?></textarea>
					</td>
				</tr>
				<?php endfor; ?>
			</table>

			<?php submit_button( 'Simpan Seluruh Pengaturan Group' ); ?>
		</form>
	</div>
	<?php
}
