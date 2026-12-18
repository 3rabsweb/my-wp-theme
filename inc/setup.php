<?php
/**
 * إعداد القالب ودعم ميزات ووردبريس و Elementor.
 *
 * @package Abraj
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * تفعيل ميزات ووردبريس القياسية.
 */
function abraj_theme_setup() {
	// دعم عنوان الصفحة التلقائي لإضافات السيو.
	add_theme_support( 'title-tag' );

	// دعم الصور البارزة وأحجام القالب المتناسبة.
	add_theme_support( 'post-thumbnails' );
	set_post_thumbnail_size( 600, 338, true );
	add_image_size( 'abraj-card', 600, 338, true );
	add_image_size( 'abraj-slider', 1100, 471, true );
	add_image_size( 'abraj-slider-mobile', 768, 480, true );

	// دعم الشعار المخصص.
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
			'header-text' => array( 'site-title' ),
		)
	);

	// دعم وسوم HTML5 الدلالية.
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);

	// دعم خلاصات RSS التلقائية.
	add_theme_support( 'automatic-feed-links' );

	// دعم المحاذاة الواسعة والكاملة في محرر المكوّنات (Gutenberg).
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );

	// دعم التحديث الانتقائي في المخصّص.
	add_theme_support( 'customize-selective-refresh-widgets' );

	// دعم تحميل الترجمات إن لزم مستقبلاً.
	load_theme_textdomain( 'abraj', ABRAJ_DIR . '/languages' );

	// تسجيل القوائم.
	register_nav_menus(
		array(
			'primary' => 'القائمة الرئيسية',
			'footer'  => 'روابط صفحات الفوتر',
		)
	);
}
add_action( 'after_setup_theme', 'abraj_theme_setup' );

/**
 * ضبط عرض المحتوى الافتراضي لووردبريس.
 */
function abraj_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'abraj_content_width', 1048 );
}
add_action( 'after_setup_theme', 'abraj_content_width', 0 );

/**
 * تسجيل منطقة الشريط الجانبي (اختيارية).
 */
function abraj_widgets_init() {
	register_sidebar(
		array(
			'name'          => 'الشريط الجانبي',
			'id'            => 'sidebar-1',
			'description'   => 'يظهر عند تفعيل خيار الشريط الجانبي من المخصّص.',
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title cat">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'abraj_widgets_init' );

/**
 * إجبار اتجاه RTL واللغة العربية على مستوى القالب.
 *
 * @param string $output وسم خصائص HTML الحالي.
 * @return string
 */
function abraj_force_rtl_language_attributes( $output ) {
	if ( false === strpos( $output, 'dir=' ) ) {
		$output .= ' dir="rtl"';
	} else {
		$output = preg_replace( '/dir=(["\'])ltr\1/i', 'dir="rtl"', $output );
	}
	return $output;
}
add_filter( 'language_attributes', 'abraj_force_rtl_language_attributes' );

/**
 * دعم مواقع منشئ القوالب في Elementor Pro.
 *
 * @param object $elementor_theme_manager مدير قوالب Elementor.
 */
function abraj_register_elementor_locations( $elementor_theme_manager ) {
	if ( is_object( $elementor_theme_manager ) && method_exists( $elementor_theme_manager, 'register_all_core_location' ) ) {
		$elementor_theme_manager->register_all_core_location();
	}
}
add_action( 'elementor/theme/register_locations', 'abraj_register_elementor_locations' );

/**
 * إضافة كلاسات مساعدة للجسم لتخطيط الشريط الجانبي والمحاذاة.
 *
 * @param array $classes كلاسات body الحالية.
 * @return array
 */
function abraj_body_classes( $classes ) {
	$layout = abraj_get_sidebar_layout();
	$classes[] = 'abraj-layout-' . sanitize_html_class( $layout );
	$classes[] = 'rtl';
	return $classes;
}
add_filter( 'body_class', 'abraj_body_classes' );

/**
 * إرجاع تخطيط الشريط الجانبي الحالي بأمان.
 *
 * @return string none|right|left
 */
function abraj_get_sidebar_layout() {
	$layout = get_theme_mod( 'abraj_sidebar_layout', 'none' );
	$allowed = array( 'none', 'right', 'left' );
	if ( ! in_array( $layout, $allowed, true ) ) {
		return 'none';
	}
	if ( ! is_active_sidebar( 'sidebar-1' ) && ! is_customize_preview() ) {
		return 'none';
	}
	return $layout;
}

/**
 * تخصيص طول المقتطف ليطابق قالب بلوجر (قرابة 140 حرفاً / 24 كلمة).
 *
 * @param int $length الطول الافتراضي.
 * @return int
 */
function abraj_excerpt_length( $length ) {
	if ( is_admin() ) {
		return $length;
	}
	return 24;
}
add_filter( 'excerpt_length', 'abraj_excerpt_length' );

/**
 * تخصيص نهاية المقتطف.
 *
 * @param string $more النص الافتراضي.
 * @return string
 */
function abraj_excerpt_more( $more ) {
	if ( is_admin() ) {
		return $more;
	}
	return '...';
}
add_filter( 'excerpt_more', 'abraj_excerpt_more' );
