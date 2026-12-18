<?php
/**
 * قالب صفحة نتائج البحث.
 *
 * @package Abraj
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<h1 class="cat">
	<?php
	printf(
		'نتائج البحث عن: %s',
		esc_html( get_search_query() )
	);
	?>
</h1>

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
		<div class="empty-state">
			<p>لم نعثر على نتائج مطابقة لبحثك. جرّب كلمات أخرى:</p>
			<?php get_search_form(); ?>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
