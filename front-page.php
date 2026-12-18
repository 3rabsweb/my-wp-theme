<?php
/**
 * قالب الصفحة الرئيسية (يدعم Elementor وصفحة ثابتة أو أحدث المقالات).
 *
 * @package Abraj
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( 'page' === get_option( 'show_on_front' ) ) {
	get_header();
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'one' ); ?>>
			<div class="post-body" id="pg">
				<?php the_content(); ?>
			</div>
		</article>
		<?php
	endwhile;
	get_footer();
	return;
}

get_header();

if ( ! is_paged() ) {
	get_template_part( 'template-parts/slider' );
}
?>
<div class="list">
	<?php if ( have_posts() ) : ?>
		<div class="blog-posts">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/card' );
			endwhile;
			?>
		</div>
		<div class="pager">
			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 1,
					'prev_text' => 'الأحدث',
					'next_text' => 'الأقدم',
				)
			);
			?>
		</div>
	<?php else : ?>
		<p>لا توجد مقالات منشورة حالياً.</p>
	<?php endif; ?>
</div>
<?php
get_footer();
