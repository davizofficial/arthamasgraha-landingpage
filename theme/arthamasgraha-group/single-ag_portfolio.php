<?php
/**
 * Dedicated SEO Detail Page for Uploaded Portfolio Projects (/portofolio/slug/)
 *
 * @package ArthamasGrahaGroup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$pid        = get_the_ID();
	$p_location = (string) get_post_meta( $pid, '_ag_location', true );
	$p_year     = (string) get_post_meta( $pid, '_ag_year', true );
	$p_specs    = (string) get_post_meta( $pid, '_ag_specs', true );
	$p_scope    = (string) get_post_meta( $pid, '_ag_scope', true );
	$p_maps_url = (string) get_post_meta( $pid, '_ag_maps_url', true );
	$p_status   = (string) get_post_meta( $pid, '_ag_project_status', true ) ?: 'Selesai Serah Terima';
	$p_summary  = (string) get_post_meta( $pid, '_ag_summary', true );
	$p_terms    = get_the_terms( $pid, 'ag_portfolio_cat' );
	$cat_label  = ( is_array( $p_terms ) && ! empty( $p_terms ) ) ? $p_terms[0]->name : 'Konstruksi Bangunan';
	$wa_consult = 'Selamat pagi/siang CV. Arthamas Graha, saya melihat pengalaman proyek "' . get_the_title() . '" dan ingin berdiskusi mengenai rencana pekerjaan serupa.';
	?>
	<main class="ag-section ag-section--white">
		<div class="ag-container">
			<nav class="ag-breadcrumb" aria-label="Breadcrumb" data-reveal>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a>
				<span>/</span>
				<a href="<?php echo esc_url( home_url( '/#portofolio' ) ); ?>">Portofolio</a>
				<span>/</span>
				<span aria-current="page"><?php the_title(); ?></span>
			</nav>

			<article class="ag-single-project">
				<header class="ag-single-project__header" data-reveal>
					<p class="ag-section-label"><?php echo esc_html( $cat_label ); ?></p>
					<h1 class="ag-single-project__title"><?php the_title(); ?></h1>
					<?php if ( '' !== $p_location ) : ?>
						<p class="ag-single-project__loc"><?php echo esc_html( $p_location ); ?></p>
					<?php endif; ?>
				</header>

				<div class="ag-single-project__layout">
					<div class="ag-single-project__main" data-reveal data-reveal-delay="80">
						<div class="ag-single-project__photo">
							<?php if ( has_post_thumbnail( $pid ) ) : ?>
								<?php echo get_the_post_thumbnail( $pid, 'ag-portfolio-hero', array( 'fetchpriority' => 'high' ) ); ?>
							<?php else : ?>
								<img src="<?php echo esc_url( AG_THEME_URI . '/assets/images/portfolio-kos.webp' ); ?>" alt="<?php the_title_attribute(); ?>" width="800" height="600" fetchpriority="high" decoding="async" />
							<?php endif; ?>
						</div>

						<div class="ag-single-project__content">
							<h2>Uraian Pekerjaan</h2>
							<?php if ( '' !== $p_summary ) : ?>
								<p><?php echo nl2br( esc_html( $p_summary ) ); ?></p>
							<?php else : ?>
								<p>Pekerjaan <?php the_title(); ?> dilaksanakan oleh <?php echo esc_html( (string) ag_get_option( 'primary_entity', 'CV. Arthamas Graha' ) ); ?> dengan standar pengawasan mutu struktur, ketepatan spesifikasi material, dan pengelolaan anggaran yang transparan.</p>
							<?php endif; ?>
						</div>
					</div>

					<aside class="ag-single-project__sidebar" data-reveal data-reveal-delay="150">
						<div class="ag-spec-sheet">
							<h3>Informasi Proyek</h3>
							<dl>
								<div>
									<dt>Kategori</dt>
									<dd><?php echo esc_html( $cat_label ); ?></dd>
								</div>
								<?php if ( '' !== $p_location ) : ?>
									<div>
										<dt>Lokasi</dt>
										<dd><?php echo esc_html( $p_location ); ?></dd>
									</div>
								<?php endif; ?>
								<?php if ( '' !== $p_year ) : ?>
									<div>
										<dt>Periode</dt>
										<dd><?php echo esc_html( $p_year ); ?></dd>
									</div>
								<?php endif; ?>
								<?php if ( '' !== $p_specs ) : ?>
									<div>
										<dt>Spesifikasi Bangunan</dt>
										<dd><?php echo esc_html( $p_specs ); ?></dd>
									</div>
								<?php endif; ?>
								<?php if ( '' !== $p_scope ) : ?>
									<div>
										<dt>Lingkup Pekerjaan</dt>
										<dd><?php echo esc_html( $p_scope ); ?></dd>
									</div>
								<?php endif; ?>
								<div>
									<dt>Status</dt>
									<dd><?php echo esc_html( $p_status ); ?></dd>
								</div>
								<div>
									<dt>Pelaksana</dt>
									<dd><?php echo esc_html( (string) ag_get_option( 'primary_entity', 'CV. Arthamas Graha' ) ); ?></dd>
								</div>
							</dl>

							<?php if ( '' !== $p_maps_url ) : ?>
								<a href="<?php echo esc_url( $p_maps_url ); ?>" target="_blank" rel="noopener noreferrer" class="ag-btn ag-btn--outline ag-btn--full" style="margin-bottom:10px;">
									Lihat Lokasi di Google Maps ↗
								</a>
							<?php endif; ?>
							<a href="<?php echo esc_url( ag_whatsapp_url( $wa_consult ) ); ?>" target="_blank" rel="noopener noreferrer" class="ag-btn ag-btn--primary ag-btn--full">
								Diskusikan Proyek Serupa
							</a>
							<a href="<?php echo esc_url( home_url( '/#portofolio' ) ); ?>" class="ag-btn ag-btn--outline ag-btn--full" style="margin-top:10px;">
								Kembali ke Portofolio
							</a>
						</div>
					</aside>
				</div>
			</article>
		</div>
	</main>
	<?php
endwhile;

get_footer();
