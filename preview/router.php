<?php
/**
 * Local PHP Built-in Web Server Router for Arthamas Graha Group WordPress Theme
 *
 * Usage:
 *   php -S 127.0.0.1:8095 /home/daviz/Documents/arthamasgraha-web/preview/router.php
 */

$uri_path  = parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH ) ?: '/';
$theme_dir = dirname( __DIR__ ) . '/theme/arthamasgraha-group';

// 1. Serve theme static assets (/theme/assets/...)
if ( str_starts_with( $uri_path, '/theme/' ) ) {
	$rel_file = substr( $uri_path, strlen( '/theme/' ) );
	$abs_file = realpath( $theme_dir . '/' . $rel_file );

	if ( $abs_file && str_starts_with( $abs_file, realpath( $theme_dir ) ) && is_file( $abs_file ) ) {
		$ext   = strtolower( pathinfo( $abs_file, PATHINFO_EXTENSION ) );
		$mimes = array(
			'css'  => 'text/css; charset=UTF-8',
			'js'   => 'application/javascript; charset=UTF-8',
			'png'  => 'image/png',
			'jpg'  => 'image/jpeg',
			'jpeg' => 'image/jpeg',
			'webp' => 'image/webp',
			'svg'  => 'image/svg+xml',
			'pdf'  => 'application/pdf',
		);
		header( 'Content-Type: ' . ( $mimes[ $ext ] ?? 'application/octet-stream' ) );
		header( 'Cache-Control: public, max-age=31536000' );
		readfile( $abs_file );
		return true;
	}
	http_response_code( 404 );
	echo 'Asset not found';
	return true;
}

// 2. Preview form submission simulation
if ( '/preview-submit' === $uri_path && 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) ) {
	header( 'Location: /?ag_inquiry_status=sent#kontak' );
	return true;
}

require_once __DIR__ . '/wp-shim.php';
require_once $theme_dir . '/functions.php';

// 3. Single Portfolio SEO Detail Route (/portofolio/<slug>)
if ( preg_match( '#^/portofolio/([a-z0-9\-]+)/?$#', $uri_path, $m ) ) {
	$slug = $m[1];
	foreach ( $GLOBALS['ag_mock_posts'] as $post ) {
		if ( 'ag_portfolio' === $post['post_type'] && $slug === $post['slug'] ) {
			$GLOBALS['ag_route_mode']   = 'single_portfolio';
			$GLOBALS['ag_main_posts']   = array( $post );
			$GLOBALS['ag_current_post'] = $post;
			require $theme_dir . '/single-ag_portfolio.php';
			return true;
		}
	}
}

// 4. Default: Corporate Front Page
$GLOBALS['ag_route_mode'] = 'front_page';
require $theme_dir . '/front-page.php';
return true;
