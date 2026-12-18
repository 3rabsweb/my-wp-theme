<?php
/**
 * خيارات تخصيص قالب Abraj في المخصّص (Customizer).
 *
 * @package Abraj
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * تسجيل إعدادات وعناصر التحكم الخاصة بالقالب.
 *
 * @param WP_Customize_Manager $wp_customize مدير المخصّص.
 */
function abraj_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'abraj_panel',
		array(
			'title'    => 'إعدادات قالب Abraj',
			'priority' => 25,
		)
	);

	// 1. الألوان والتخطيط.
	$wp_customize->add_section(
		'abraj_layout_section',
		array(
			'title' => 'الألوان والتخطيط',
			'panel' => 'abraj_panel',
		)
	);

	$wp_customize->add_setting(
		'abraj_primary_color',
		array(
			'default'           => '#006233',
			'sanitize_callback' => 'abraj_sanitize_hex_color',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'abraj_primary_color',
			array(
				'label'   => 'اللون الأساسي للقالب',
				'section' => 'abraj_layout_section',
			)
		)
	);

	$wp_customize->add_setting(
		'abraj_sidebar_layout',
		array(
			'default'           => 'none',
			'sanitize_callback' => 'abraj_sanitize_sidebar_layout',
		)
	);
	$wp_customize->add_control(
		'abraj_sidebar_layout',
		array(
			'label'   => 'تخطيط الشريط الجانبي',
			'section' => 'abraj_layout_section',
			'type'    => 'select',
			'choices' => array(
				'none'  => 'بدون شريط جانبي (محتوى في الوسط)',
				'left'  => 'شريط جانبي يساراً',
				'right' => 'شريط جانبي يميناً',
			),
		)
	);

	$wp_customize->add_setting(
		'abraj_show_slider',
		array(
			'default'           => true,
			'sanitize_callback' => 'abraj_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'abraj_show_slider',
		array(
			'label'   => 'إظهار سلايدر المقالات في الرئيسية',
			'section' => 'abraj_layout_section',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'abraj_show_ticker',
		array(
			'default'           => true,
			'sanitize_callback' => 'abraj_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'abraj_show_ticker',
		array(
			'label'   => 'إظهار شريط الأخبار',
			'section' => 'abraj_layout_section',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'abraj_ticker_categories',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'abraj_ticker_categories',
		array(
			'label'       => 'تصنيفات شريط الأخبار (اختياري)',
			'description' => 'أدخل أسماء أو معرّفات (Slugs) التصنيفات مفصولة بفاصلة.',
			'section'     => 'abraj_layout_section',
			'type'        => 'text',
		)
	);

	// 2. تجربة القراءة وجدول المحتويات.
	$wp_customize->add_section(
		'abraj_reading_section',
		array(
			'title' => 'إعدادات المقال وجدول المحتويات',
			'panel' => 'abraj_panel',
		)
	);

	$wp_customize->add_setting(
		'abraj_enable_toc',
		array(
			'default'           => true,
			'sanitize_callback' => 'abraj_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'abraj_enable_toc',
		array(
			'label'   => 'تفعيل جدول المحتويات التلقائي في المقالات',
			'section' => 'abraj_reading_section',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'abraj_show_related',
		array(
			'default'           => true,
			'sanitize_callback' => 'abraj_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'abraj_show_related',
		array(
			'label'   => 'إظهار المواضيع ذات الصلة',
			'section' => 'abraj_reading_section',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'abraj_show_author_box',
		array(
			'default'           => true,
			'sanitize_callback' => 'abraj_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'abraj_show_author_box',
		array(
			'label'   => 'إظهار صندوق الكاتب أسفل المقال',
			'section' => 'abraj_reading_section',
			'type'    => 'checkbox',
		)
	);

	// 3. مساحات الإعلانات.
	$wp_customize->add_section(
		'abraj_ads_section',
		array(
			'title' => 'مساحات الإعلانات',
			'panel' => 'abraj_panel',
		)
	);

	$ad_fields = array(
		'abraj_ad_header'      => 'إعلان أعلى الموقع (تحت القائمة)',
		'abraj_ad_post_top'    => 'إعلان المقال: بعد الفقرة الأولى',
		'abraj_ad_post_mid'    => 'إعلان المقال: وسط المقال',
		'abraj_ad_post_bottom' => 'إعلان المقال: أسفل المقال',
	);

	foreach ( $ad_fields as $setting_id => $label ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => '',
				'sanitize_callback' => 'abraj_sanitize_ad_code',
			)
		);
		$wp_customize->add_control(
			$setting_id,
			array(
				'label'   => $label,
				'section' => 'abraj_ads_section',
				'type'    => 'textarea',
			)
		);
	}

	// 4. روابط التواصل الاجتماعي.
	$wp_customize->add_section(
		'abraj_social_section',
		array(
			'title' => 'روابط التواصل الاجتماعي',
			'panel' => 'abraj_panel',
		)
	);

	$socials = array(
		'abraj_social_facebook'  => 'فيسبوك (Facebook)',
		'abraj_social_tiktok'    => 'تيك توك (TikTok)',
		'abraj_social_instagram' => 'إنستغرام (Instagram)',
		'abraj_social_youtube'   => 'يوتيوب (YouTube)',
	);

	foreach ( $socials as $setting_id => $label ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			$setting_id,
			array(
				'label'   => $label,
				'section' => 'abraj_social_section',
				'type'    => 'url',
			)
		);
	}

	// 5. الفوتر والتحديثات.
	$wp_customize->add_section(
		'abraj_footer_section',
		array(
			'title' => 'الفوتر والتحديثات',
			'panel' => 'abraj_panel',
		)
	);

	$wp_customize->add_setting(
		'abraj_footer_copyright',
		array(
			'default'           => '',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'abraj_footer_copyright',
		array(
			'label'       => 'نص حقوق الفوتر',
			'description' => 'اتركه فارغاً لاستخدام النص الافتراضي باسم الموقع والسنة.',
			'section'     => 'abraj_footer_section',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'abraj_update_json_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'abraj_update_json_url',
		array(
			'label'       => 'رابط ملف التحديثات (JSON)',
			'description' => 'اختياري: رابط ملف JSON على خادمك لإشعارات التحديث التلقائي.',
			'section'     => 'abraj_footer_section',
			'type'        => 'url',
		)
	);
}
add_action( 'customize_register', 'abraj_customize_register' );
