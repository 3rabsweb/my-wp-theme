<?php
/**
 * قالب التعليقات القابل للطي بأسلوب قالب Abraj.
 *
 * @package Abraj
 */

if ( ! defined( 'ABSPATH' ) || post_password_required() ) {
	return;
}

$comments_count = get_comments_number();
?>
<button type="button" id="cmb" aria-controls="comments" aria-expanded="false" data-count="<?php echo esc_attr( (string) $comments_count ); ?>">
	<span><?php echo esc_html( 'إظهار التعليقات' . ( $comments_count > 0 ? ' (' . $comments_count . ')' : '' ) ); ?></span>
	<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
</button>

<section id="comments" class="comments-area cm-off" aria-label="التعليقات">
	<?php if ( have_comments() ) : ?>
		<h3 class="comments-title">
			<?php
			printf(
				'التعليقات (%s)',
				esc_html( number_format_i18n( $comments_count ) )
			);
			?>
		</h3>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 40,
				)
			);
			?>
		</ol>

		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && $comments_count > 0 ) : ?>
		<p class="no-comments">التعليقات مغلقة على هذا المقال.</p>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'title_reply'          => 'أضف تعليقاً',
			'title_reply_to'       => 'رد على %s',
			'cancel_reply_link'    => 'إلغاء الرد',
			'label_submit'         => 'إرسال التعليق',
			'comment_notes_before' => '',
		)
	);
	?>
</section>
