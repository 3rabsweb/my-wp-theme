<?php
/**
 * القالب الافتراضي لعرض المقالات.
 *
 * @package Abraj
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( is_home() && ! is_paged() ) {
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
		<div class="empty-state">
			<h2 class="cat">لا توجد مقالات بعد</h2>
			<p>لم يتم نشر أي محتوى في هذه الصفحة حتى الآن.</p>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
