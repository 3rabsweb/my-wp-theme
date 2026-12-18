<?php
/**
 * Template Name: عرض كامل (متوافق مع Elementor)
 * Template Post Type: page, post
 *
 * @package Abraj
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'abraj-full-width' ); ?>>
		<?php the_content(); ?>
	</article>
	<?php
endwhile;

get_footer();
