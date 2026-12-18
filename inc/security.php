<?php
/**
 * تحصين الأمان ودوال التنظيف والتأمين الخاصة بقالب Abraj.
 *
 * @package Abraj
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// إزالة رقم إصدار ووردبريس من الترويسة.
remove_action( 'wp_head', 'wp_generator' );

// إزالة روابط RSD و WLW غير الضرورية.
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head', 10 );

/**
 * تنظيف كود الإعلانات المسموح به للمشرفين فقط.
 *
 * @param string $raw كود الإعلان.
 * @return string
 */
function abraj_sanitize_ad_code( $raw ) {
	if ( current_user_can( 'unfiltered_html' ) ) {
		return $raw;
	}
	return wp_kses_post( $raw );
}

/**
 * تنظيف خيار التخطيط من المخصّص.
 *
 * @param string $input القيمة المدخلة.
 * @return string
 */
function abraj_sanitize_sidebar_layout( $input ) {
	$valid = array( 'none', 'right', 'left' );
	return in_array( $input, $valid, true ) ? $input : 'none';
}

/**
 * تنظيف القيم المنطقية (checkbox).
 *
 * @param mixed $checked القيمة.
 * @return bool
 */
function abraj_sanitize_checkbox( $checked ) {
	return ( isset( $checked ) && true === (bool) $checked );
}

/**
 * تنظيف اللون السداسي.
 *
 * @param string $color اللون.
 * @return string
 */
function abraj_sanitize_hex_color( $color ) {
	$sanitized = sanitize_hex_color( $color );
	return $sanitized ? $sanitized : '#006233';
}
