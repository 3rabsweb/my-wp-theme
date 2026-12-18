<?php
/**
 * نظام التحقق من التحديثات التلقائية للقالب عبر ملف JSON مستقل.
 *
 * صيغة ملف JSON المتوقعة على الخادم:
 * {
 *   "new_version": "1.0.1",
 *   "url": "https://example.com/abraj/changelog",
 *   "package": "https://example.com/abraj/abraj-1.0.1.zip"
 * }
 *
 * @package Abraj
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * فحص وجود نسخة جديدة للقالب وإضافتها لقائمة تحديثات ووردبريس.
 *
 * @param object $transient بيانات التحديثات المؤقتة.
 * @return object
 */
function abraj_check_for_theme_update( $transient ) {
	if ( empty( $transient->checked ) ) {
		return $transient;
	}

	$update_url = get_theme_mod( 'abraj_update_json_url', '' );
	if ( empty( $update_url ) ) {
		return $transient;
	}

	$theme_slug = get_template();
	$cache_key  = 'abraj_remote_update_info';
	$remote     = get_transient( $cache_key );

	if ( false === $remote ) {
		$response = wp_remote_get(
			esc_url_raw( $update_url ),
			array(
				'timeout' => 8,
				'headers' => array( 'Accept' => 'application/json' ),
			)
		);

		if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
			set_transient( $cache_key, 'error', HOUR_IN_SECONDS );
			return $transient;
		}

		$data = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( ! is_array( $data ) || empty( $data['new_version'] ) ) {
			set_transient( $cache_key, 'error', HOUR_IN_SECONDS );
			return $transient;
		}

		$remote = $data;
		set_transient( $cache_key, $remote, 12 * HOUR_IN_SECONDS );
	}

	if ( is_array( $remote ) && version_compare( ABRAJ_VERSION, $remote['new_version'], '<' ) ) {
		$transient->response[ $theme_slug ] = array(
			'theme'       => $theme_slug,
			'new_version' => sanitize_text_field( $remote['new_version'] ),
			'url'         => ! empty( $remote['url'] ) ? esc_url_raw( $remote['url'] ) : home_url( '/' ),
			'package'     => ! empty( $remote['package'] ) ? esc_url_raw( $remote['package'] ) : '',
		);
	}

	return $transient;
}
add_filter( 'pre_set_site_transient_update_themes', 'abraj_check_for_theme_update' );
