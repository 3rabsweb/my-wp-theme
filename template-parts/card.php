<?php
/**
 * بطاقة عرض المقال داخل الشبكة.
 *
 * @package Abraj
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="card-thumb" href="<?php echo esc_url( get_permalink() ); ?>" aria-hidden="true" tabindex="-1">
			<?php
			the_post_thumbnail(
				'abraj-card',
				array(
					'loading' => 'lazy',
					'sizes'   => '(max-width:555px) calc(100vw - 42px), 350px',
					'alt'     => esc_attr( get_the_title() ),
				)
			);
			?>
		</a>
	<?php endif; ?>

	<h2><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a></h2>
	<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22, '...' ) ); ?></p>

	<a class="btn" href="<?php echo esc_url( get_permalink() ); ?>" aria-label="<?php echo esc_attr( 'أكمل القراءة: ' . get_the_title() ); ?>">أكمل القراءة</a>
</article>
