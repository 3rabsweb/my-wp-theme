<?php
/**
 * جدول المحتويات التلقائي (TOC) وحقن الإعلانات داخل المقال من جهة السيرفر.
 *
 * @package Abraj
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * إضافة جدول المحتويات تلقائياً مع روابط داخلية للعناوين H2 و H3.
 *
 * @param string $content محتوى المقال.
 * @return string
 */
function abraj_inject_toc_and_ads( $content ) {
	if ( is_admin() || ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	// 1) جدول المحتويات التلقائي.
	if ( get_theme_mod( 'abraj_enable_toc', true ) ) {
		$items = array();
		$index = 0;

		$content = preg_replace_callback(
			'/<h([23])([^>]*)>(.*?)<\/h\1>/is',
			function ( $matches ) use ( &$items, &$index ) {
				$level = (int) $matches[1];
				$attrs = $matches[2];
				$raw_title = wp_strip_all_tags( $matches[3] );
				$clean_title = trim( $raw_title );

				if ( '' === $clean_title ) {
					return $matches[0];
				}

				$index++;
				if ( preg_match( '/\bid=(["\'])([^"\']+)\1/i', $attrs, $id_match ) ) {
					$anchor = $id_match[2];
				} else {
					$anchor = 'sec-' . $index;
					$attrs .= ' id="' . esc_attr( $anchor ) . '"';
				}

				$items[] = array(
					'level' => $level,
					'id'    => $anchor,
					'title' => $clean_title,
				);

				return sprintf( '<h%d%s>%s</h%d>', $level, $attrs, $matches[3], $level );
			},
			$content
		);

		if ( count( $items ) >= 2 ) {
			$toc_html  = '<nav class="abraj-toc" aria-label="جدول المحتويات">';
			$toc_html .= '<details open><summary>جدول المحتويات</summary><ol>';
			foreach ( $items as $item ) {
				$class = 3 === $item['level'] ? ' class="toc-sub"' : '';
				$toc_html .= sprintf(
					'<li%s><a href="#%s">%s</a></li>',
					$class,
					esc_attr( $item['id'] ),
					esc_html( $item['title'] )
				);
			}
			$toc_html .= '</ol></details></nav>';

			$pos = strpos( $content, '</p>' );
			if ( false !== $pos ) {
				$content = substr_replace( $content, '</p>' . $toc_html, $pos, 4 );
			} else {
				$content = $toc_html . $content;
			}
		}
	}

	// 2) حقن الإعلانات من جهة السيرفر (تظهر فقط إن كانت غير فارغة).
	$ad_top    = trim( (string) get_theme_mod( 'abraj_ad_post_top', '' ) );
	$ad_mid    = trim( (string) get_theme_mod( 'abraj_ad_post_mid', '' ) );
	$ad_bottom = trim( (string) get_theme_mod( 'abraj_ad_post_bottom', '' ) );

	if ( '' !== $ad_top || '' !== $ad_mid ) {
		$paragraphs = explode( '</p>', $content );
		$total      = count( $paragraphs ) - 1;

		if ( $total >= 1 ) {
			if ( '' !== $ad_top ) {
				$paragraphs[0] .= '</p><div class="ad ad-inpost ad-top" aria-label="إعلان">' . $ad_top . '</div>';
			} else {
				$paragraphs[0] .= '</p>';
			}

			$mid_index = (int) max( 1, ceil( $total / 2 ) - 1 );
			for ( $i = 1; $i < $total; $i++ ) {
				$paragraphs[ $i ] .= '</p>';
				if ( '' !== $ad_mid && $i === $mid_index && $mid_index > 0 ) {
					$paragraphs[ $i ] .= '<div class="ad ad-inpost ad-mid" aria-label="إعلان">' . $ad_mid . '</div>';
				}
			}

			$content = implode( '', $paragraphs );
		} elseif ( '' !== $ad_top ) {
			$content = '<div class="ad ad-inpost ad-top" aria-label="إعلان">' . $ad_top . '</div>' . $content;
		}
	}

	if ( '' !== $ad_bottom ) {
		$content .= '<div class="ad ad-inpost ad-bottom" aria-label="إعلان">' . $ad_bottom . '</div>';
	}

	return $content;
}
add_filter( 'the_content', 'abraj_inject_toc_and_ads', 20 );
