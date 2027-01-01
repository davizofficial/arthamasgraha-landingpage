<?php
/**
 * Corporate Footer Template - Official Address, Dual Contacts, Email, Maps & Socials
 *
 * @package ArthamasGrahaGroup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$primary_entity = (string) ag_get_option( 'primary_entity', 'CV. Arthamas Graha' );
$address_full   = (string) ag_get_option( 'address_full' );
$phone_display  = (string) ag_get_option( 'phone_display', '0813-2888-1949' );
$phone_office   = (string) ag_get_option( 'phone_office', '0857-4109-6008' );
$email_corp     = (string) ag_get_option( 'email_corporate', 'arthamasgraha18@gmail.com' );
$maps_url       = (string) ag_get_option( 'maps_url' );
$socials        = ag_active_socials();
$home_prefix    = ( is_front_page() || is_home() ) ? '' : home_url( '/' );
?>
<footer class="ag-footer">
	<div class="ag-container">
		<div class="ag-footer__grid">
			<div class="ag-footer__col ag-footer__col--brand">
				<div class="ag-footer__brand-row">
					<img src="<?php echo esc_url( AG_THEME_URI . '/assets/images/logo-ag.webp' ); ?>" alt="<?php echo esc_attr( $primary_entity ); ?>" class="ag-footer__logo" width="40" height="41" loading="lazy" decoding="async" />
					<div>
						<h3 class="ag-footer__title"><?php echo esc_html( $primary_entity ); ?></h3>
						<p class="ag-footer__subtitle">Kontraktor Perdagangan &amp; Jasa · NIB 9120111190417</p>
					</div>
				</div>
				<p class="ag-footer__desc">
					Berdiri sejak 12 Desember 2018. Melayani pembangunan rumah dan gedung, desain eksterior dan interior, renovasi bangunan, konsultasi PBG/SLF, serta pengelolaan anak perusahaan.
				</p>
				<?php if ( ! empty( $socials ) ) : ?>
					<div class="ag-footer__socials" aria-label="Tautan Media Sosial Resmi">
						<?php foreach ( $socials as $item ) : ?>
							<a href="<?php echo esc_url( $item['url'] ); ?>" target="_blank" rel="noopener noreferrer" class="ag-social-link">
								<?php echo esc_html( $item['label'] ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="ag-footer__col">
				<h4 class="ag-footer__heading">Korporasi</h4>
				<ul class="ag-footer__links">
					<li><a href="<?php echo esc_url( $home_prefix . '#profil' ); ?>">Profil &amp; Visi Misi</a></li>
					<li><a href="<?php echo esc_url( $home_prefix . '#hubungan-investor' ); ?>">Dokumen &amp; Legalitas</a></li>
					<li><a href="<?php echo esc_url( $home_prefix . '#konstruksi' ); ?>">Proyek Konstruksi</a></li>
					<li><a href="<?php echo esc_url( $home_prefix . '#investasi' ); ?>">Investasi &amp; Anak Perusahaan</a></li>
					<li><a href="<?php echo esc_url( $home_prefix . '#kontak' ); ?>">Kontak</a></li>
				</ul>
			</div>

			<div class="ag-footer__col">
				<h4 class="ag-footer__heading">Layanan Utama</h4>
				<ul class="ag-footer__links">
					<li><a href="<?php echo esc_url( $home_prefix . '#layanan' ); ?>">Bangun Rumah dari Nol</a></li>
					<li><a href="<?php echo esc_url( $home_prefix . '#layanan' ); ?>">Desain Eksterior &amp; Interior</a></li>
					<li><a href="<?php echo esc_url( $home_prefix . '#layanan' ); ?>">Renovasi Rumah &amp; Gedung</a></li>
					<li><a href="<?php echo esc_url( $home_prefix . '#layanan' ); ?>">Konsultan PBG / SLF</a></li>
				</ul>
			</div>

			<div class="ag-footer__col">
				<h4 class="ag-footer__heading">Kantor &amp; Kontak Resmi</h4>
				<address class="ag-footer__address">
					<?php echo esc_html( $address_full ); ?>
				</address>
				<p class="ag-footer__contact-row">
					WhatsApp / Telp: <a href="<?php echo esc_url( ag_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $phone_display ); ?></a>
				</p>
				<?php if ( '' !== $phone_office ) : ?>
					<p class="ag-footer__contact-row">
						Kontak Kantor: <span><?php echo esc_html( $phone_office ); ?></span>
					</p>
				<?php endif; ?>
				<?php if ( '' !== $email_corp ) : ?>
					<p class="ag-footer__contact-row">
						Email: <a href="mailto:<?php echo esc_attr( $email_corp ); ?>"><?php echo esc_html( $email_corp ); ?></a>
					</p>
				<?php endif; ?>
				<?php if ( '' !== $maps_url ) : ?>
					<a href="<?php echo esc_url( $maps_url ); ?>" target="_blank" rel="noopener noreferrer" class="ag-footer__map-link">
						Buka Lokasi di Google Maps &rarr;
					</a>
				<?php endif; ?>
			</div>
		</div>

		<div class="ag-footer__bottom">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( $primary_entity ); ?>. Seluruh Hak Cipta Dilindungi.</p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
