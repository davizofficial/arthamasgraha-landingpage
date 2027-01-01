<?php
/**
 * General Single Entry Template (Fallback for Design Inspirations or Standard Pages)
 *
 * @package ArthamasGrahaGroup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$pid = get_the_ID();
	?>
	<main class="ag-section ag-section--white">
		<div class="ag-container" style="max-width:880px;">
			<nav class="ag-breadcrumb" aria-label="Breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a>
				<span>/</span>
				<span aria-current="page"><?php the_title(); ?></span>
			</nav>

			<article class="ag-generic-article">
				<h1 class="ag-single-project__title"><?php the_title(); ?></h1>
				<?php if ( has_post_thumbnail( $pid ) ) : ?>
					<div class="ag-single-project__photo" style="margin:24px 0;">
						<?php echo get_the_post_thumbnail( $pid, 'ag-portfolio-hero' ); ?>
					</div>
				<?php endif; ?>

				<?php if ( 'ag_design' === get_post_type( $pid ) ) : ?>
					<div class="ag-spec-sheet" style="margin-bottom:24px;">
						<p><strong>Gaya Arsitektur:</strong> <?php echo esc_html( (string) get_post_meta( $pid, '_ag_design_style', true ) ); ?></p>
						<p><strong>Luas Rekomendasi:</strong> <?php echo esc_html( (string) get_post_meta( $pid, '_ag_design_area', true ) ); ?></p>
						<p><strong>Konfigurasi Ruang:</strong> <?php echo esc_html( (string) get_post_meta( $pid, '_ag_design_rooms', true ) ); ?></p>
						<p><?php echo esc_html( (string) get_post_meta( $pid, '_ag_design_notes', true ) ); ?></p>
					</div>
				<?php else : ?>
					<div class="ag-entry-content">
						<?php the_content(); ?>
					</div>
				<?php endif; ?>

				<a href="<?php echo esc_url( ag_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer" class="ag-btn ag-btn--primary">
					Konsultasi via WhatsApp
				</a>
			</article>
		</div>
	</main>
	<?php
endwhile;

get_footer();
