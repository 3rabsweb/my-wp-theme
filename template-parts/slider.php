<?php
/**
 * سلايدر المقالات الثلاثة الأولى في الصفحة الرئيسية (من السيرفر مباشرة لتحسين LCP).
 *
 * @package Abraj
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! get_theme_mod( 'abraj_show_slider', true ) ) {
	return;
}

$slider_query = new WP_Query(
	array(
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => false,
		'no_found_rows'       => true,
	)
);

if ( ! $slider_query->have_posts() ) {
	return;
}
?>
<div id="sl" aria-label="أبرز المقالات">
	<div>
		<?php
		$slide_index = 0;
		while ( $slider_query->have_posts() ) :
			$slider_query->the_post();
			$img_attrs = array(
				'sizes'         => '(max-width:768px) 100vw, 1048px',
				'alt'           => esc_attr( get_the_title() ),
				'fetchpriority' => 0 === $slide_index ? 'high' : 'low',
				'loading'       => 0 === $slide_index ? 'eager' : 'lazy',
			);
			?>
			<a href="<?php echo esc_url( get_permalink() ); ?>">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'abraj-slider', $img_attrs ); ?>
				<?php endif; ?>
				<span><?php echo esc_html( get_the_title() ); ?></span>
			</a>
			<?php
			$slide_index++;
		endwhile;
		wp_reset_postdata();
		?>
	</div>
</div>
