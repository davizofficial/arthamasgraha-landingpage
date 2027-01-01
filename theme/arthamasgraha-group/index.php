<?php
/**
 * Main Index Fallback Template
 *
 * Ensures WordPress always renders the Corporate Landing Page even when Reading Settings
 * is left on default ("Your latest posts").
 *
 * @package ArthamasGrahaGroup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( is_home() || is_front_page() ) {
	require AG_THEME_DIR . '/front-page.php';
	return;
}

require AG_THEME_DIR . '/single.php';
