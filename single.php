<?php
/**
 * قالب المقال المفرد (Single Post).
 *
 * @package Abraj
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'single' ) ) :
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'one' ); ?>>
			<?php abraj_breadcrumbs(); ?>

			<h1><?php echo esc_html( get_the_title() ); ?></h1>

			<?php abraj_post_meta(); ?>

			<div class="post-body" id="pb" data-c="<?php echo esc_attr( (string) get_comments_number() ); ?>">
				<?php the_content(); ?>
				<?php
				wp_link_pages(
					array(
						'before' => '<nav class="page-links" aria-label="صفحات المقال">',
						'after'  => '</nav>',
					)
				);
				?>
			</div>

			<button class="share" data-title="<?php echo esc_attr( get_the_title() ); ?>" data-url="<?php echo esc_url( get_permalink() ); ?>" type="button">
				<span>شارك المقال</span>
				<svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="M8.6 13.5l6.8 4M15.4 6.5l-6.8 4"/></svg>
			</button>

			<?php
			$post_tags = get_the_tags();
			if ( ! empty( $post_tags ) ) :
				?>
				<div class="tags" aria-label="الوسوم">
					<?php foreach ( $post_tags as $tag ) : ?>
						<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" rel="tag"><?php echo esc_html( $tag->name ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php abraj_related_posts(); ?>

			<?php abraj_author_box(); ?>

			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</article>
		<?php
	endwhile;
endif;

get_footer();
