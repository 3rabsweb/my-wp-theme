<?php
/**
 * قالب الصفحات الثابتة (Pages).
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
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'one' ); ?>>
		<h1><?php echo esc_html( get_the_title() ); ?></h1>
		<div class="post-body" id="pg">
			<?php the_content(); ?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
