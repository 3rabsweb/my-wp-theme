<?php
/**
 * قالب أرشيف التصنيفات والوسوم والكتّاب.
 *
 * @package Abraj
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<h1 class="cat"><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
<?php
$archive_desc = get_the_archive_description();
if ( ! empty( $archive_desc ) ) :
	?>
	<div class="archive-desc"><?php echo wp_kses_post( $archive_desc ); ?></div>
<?php endif; ?>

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
		<p>لا توجد مقالات ضمن هذا التصنيف حالياً.</p>
	<?php endif; ?>
</div>
<?php
get_footer();
