<?php
/**
 * شريط الأخبار المتحرك (يجلب البيانات من السيرفر مباشرة عبر PHP).
 *
 * @package Abraj
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = array(
	'posts_per_page'      => 8,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
);

$raw_cats = trim( (string) get_theme_mod( 'abraj_ticker_categories', '' ) );
if ( '' !== $raw_cats ) {
	$parts = array_filter( array_map( 'trim', preg_split( '/[,،]+/u', $raw_cats ) ) );
	$ids   = array();
	foreach ( $parts as $part ) {
		$term = get_term_by( 'slug', $part, 'category' );
		if ( ! $term ) {
			$term = get_term_by( 'name', $part, 'category' );
		}
		if ( $term && ! is_wp_error( $term ) ) {
			$ids[] = (int) $term->term_id;
		}
	}
	if ( ! empty( $ids ) ) {
		$args['category__in'] = $ids;
	}
}

$ticker_query = new WP_Query( $args );
if ( ! $ticker_query->have_posts() ) {
	return;
}
?>
<div class="tk" aria-label="آخر الأخبار">
	<b aria-label="آخر الأخبار" role="img">
		<svg aria-hidden="true" viewBox="0 0 24 24"><path d="M9.5 2C13 4.5 14 6.5 14.2 8.5C15 7.8 15.6 7 16 6C18.5 8.5 20 11.5 20 14.5C20 19 16.4 22 12 22S4 19 4 14.5C4 9.5 8 7 9.5 2ZM12 12.5C10.5 14.5 9 15.8 9 17.3C9 19 10.3 20 12 20S15 19 15 17.3C15 15.8 13.5 14 12 12.5Z" fill-rule="evenodd"/></svg>
	</b>
	<div id="tk">
		<?php
		while ( $ticker_query->have_posts() ) :
			$ticker_query->the_post();
			?>
			<a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a>
			<?php
		endwhile;
		wp_reset_postdata();
		?>
	</div>
</div>
