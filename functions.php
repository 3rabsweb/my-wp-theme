<?php
/**
 * الملف الرئيسي لتهيئة وتحميل وحدات قالب Abraj.
 *
 * @package Abraj
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ABRAJ_VERSION', '1.0.0' );
define( 'ABRAJ_DIR', get_template_directory() );
define( 'ABRAJ_URI', get_template_directory_uri() );

$abraj_includes = array(
	'/inc/security.php',
	'/inc/setup.php',
	'/inc/enqueue.php',
	'/inc/customizer.php',
	'/inc/template-tags.php',
	'/inc/toc-and-ads.php',
	'/inc/seo-schema.php',
	'/inc/updates.php',
);

foreach ( $abraj_includes as $abraj_file ) {
	$abraj_path = ABRAJ_DIR . $abraj_file;
	if ( file_exists( $abraj_path ) ) {
		require_once $abraj_path;
	}
}
