<?php
/**
 * التحميل الذكي والمشروط لملفات CSS و JS وخط Cairo.
 *
 * @package Abraj
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * إضافة preconnect لخطوط Google لتحسين سرعة التحميل (LCP).
 *
 * @param array  $urls          الروابط الحالية.
 * @param string $relation_type نوع العلاقة.
 * @return array
 */
function abraj_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.googleapis.com',
		);
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'abraj_resource_hints', 10, 2 );

/**
 * تحميل ملفات الأنماط والسكربتات بشكل مشروط.
 */
function abraj_enqueue_assets() {
	// خط Cairo (400 و 700 فقط لتقليل الوزن).
	wp_enqueue_style(
		'abraj-cairo-font',
		'https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap',
		array(),
		null
	);

	// التنسيق الرئيسي للقالب.
	wp_enqueue_style(
		'abraj-main',
		ABRAJ_URI . '/assets/css/main.css',
		array( 'abraj-cairo-font' ),
		ABRAJ_VERSION
	);

	// نمط الزليج المغربي الخفيف.
	wp_enqueue_style(
		'abraj-zellige',
		ABRAJ_URI . '/assets/css/zellige.css',
		array( 'abraj-main' ),
		ABRAJ_VERSION
	);

	// تحميل تنسيقات التعليقات فقط عند الحاجة في صفحة المقال.
	if ( is_singular( 'post' ) && ( comments_open() || get_comments_number() ) ) {
		wp_enqueue_style(
			'abraj-comments',
			ABRAJ_URI . '/assets/css/comments.css',
			array( 'abraj-main' ),
			ABRAJ_VERSION
		);
	}

	// حقن اللون الأساسي المخصّص من لوحة التحكم.
	$primary_color = abraj_sanitize_hex_color( get_theme_mod( 'abraj_primary_color', '#006233' ) );
	if ( '#006233' !== strtolower( $primary_color ) ) {
		$custom_css = sprintf( ':root{--g:%s;}', esc_attr( $primary_color ) );
		wp_add_inline_style( 'abraj-main', $custom_css );
	}

	// السكربت الخفيف (Vanilla JS بدون jQuery).
	wp_enqueue_script(
		'abraj-main',
		ABRAJ_URI . '/assets/js/main.js',
		array(),
		ABRAJ_VERSION,
		true
	);

	// سكربت الرد على التعليقات عند الحاجة فقط.
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'abraj_enqueue_assets' );

/**
 * إضافة defer لسكربت القالب لتسريع العرض الأولي.
 *
 * @param string $tag    وسم script الحالي.
 * @param string $handle معرّف السكربت.
 * @return string
 */
function abraj_defer_scripts( $tag, $handle ) {
	if ( 'abraj-main' === $handle && false === strpos( $tag, 'defer' ) ) {
		return str_replace( ' src', ' defer src', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'abraj_defer_scripts', 10, 2 );

/**
 * إزالة سكربتات الإيموجي الافتراضية لووردبريس لتقليل الطلبات.
 */
function abraj_disable_emojis() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}
add_action( 'init', 'abraj_disable_emojis' );
