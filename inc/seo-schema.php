<?php
/**
 * البيانات المنظمة Schema.org (JSON-LD) مع التعطيل التلقائي عند وجود Yoast أو Rank Math.
 *
 * @package Abraj
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * التحقق مما إذا كانت إضافة سيو خارجية تدير Schema بالفعل.
 *
 * @return bool
 */
function abraj_has_seo_plugin_schema() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

/**
 * طباعة JSON-LD المناسب للصفحة الحالية.
 */
function abraj_output_schema() {
	if ( abraj_has_seo_plugin_schema() ) {
		return;
	}

	if ( is_front_page() || is_home() ) {
		$schema = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'WebSite',
			'name'       => get_bloginfo( 'name' ),
			'url'        => home_url( '/' ),
			'inLanguage' => 'ar',
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
		return;
	}

	if ( is_singular( 'post' ) ) {
		$post_id = get_the_ID();
		$cats    = get_the_category( $post_id );

		// BreadcrumbList.
		$items = array(
			array(
				'@type'    => 'ListItem',
				'position' => 1,
				'name'     => 'الرئيسية',
				'item'     => home_url( '/' ),
			),
		);
		if ( ! empty( $cats ) ) {
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => 2,
				'name'     => $cats[0]->name,
				'item'     => get_category_link( $cats[0]->term_id ),
			);
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => 3,
				'name'     => get_the_title( $post_id ),
			);
		} else {
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => 2,
				'name'     => get_the_title( $post_id ),
			);
		}

		$breadcrumb = array(
			'@context'        => 'https://schema.org',
			'@type'           => 'BreadcrumbList',
			'itemListElement' => $items,
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $breadcrumb, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";

		// BlogPosting.
		$article = array(
			'@context'         => 'https://schema.org',
			'@type'            => 'BlogPosting',
			'mainEntityOfPage' => array(
				'@type' => 'WebPage',
				'@id'   => get_permalink( $post_id ),
			),
			'headline'         => get_the_title( $post_id ),
			'description'      => wp_strip_all_tags( get_the_excerpt( $post_id ) ),
			'inLanguage'       => 'ar',
			'datePublished'    => get_the_date( DATE_W3C, $post_id ),
			'dateModified'     => get_the_modified_date( DATE_W3C, $post_id ),
			'author'           => array(
				'@type' => 'Person',
				'name'  => get_the_author_meta( 'display_name', get_post_field( 'post_author', $post_id ) ),
				'url'   => get_author_posts_url( get_post_field( 'post_author', $post_id ) ),
			),
			'publisher'        => array(
				'@type' => 'Organization',
				'name'  => get_bloginfo( 'name' ),
				'url'   => home_url( '/' ),
			),
		);

		if ( ! empty( $cats ) ) {
			$article['articleSection'] = $cats[0]->name;
		}
		if ( has_post_thumbnail( $post_id ) ) {
			$img = wp_get_attachment_image_url( get_post_thumbnail_id( $post_id ), 'full' );
			if ( $img ) {
				$article['image'] = array( $img );
			}
		}

		echo '<script type="application/ld+json">' . wp_json_encode( $article, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	}
}
add_action( 'wp_head', 'abraj_output_schema', 20 );
