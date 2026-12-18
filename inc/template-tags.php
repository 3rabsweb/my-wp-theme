<?php
/**
 * دوال مساعدة لعرض عناصر القالب بأمان (Breadcrumbs، المقالات ذات الصلة، صندوق الكاتب، الأيقونات).
 *
 * @package Abraj
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * طباعة أيقونات التواصل الاجتماعي.
 *
 * @param string $wrapper_class كلاس الحاوية (soc أو asoc).
 */
function abraj_social_links( $wrapper_class = 'soc' ) {
	$networks = array(
		'facebook'  => array(
			'label' => 'فيسبوك',
			'mod'   => 'abraj_social_facebook',
			'svg'   => '<svg aria-hidden="true" fill="currentColor" viewBox="-96 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M279.14 288l14.22-92.66h-88.91v-60.13c0-25.35 12.42-50.06 52.24-50.06h40.42V6.26S260.43 0 225.36 0c-73.22 0-121.08 44.38-121.08 124.72v70.62H22.89V288h81.39v224h100.17V288z"/></svg>',
		),
		'tiktok'    => array(
			'label' => 'تيك توك',
			'mod'   => 'abraj_social_tiktok',
			'svg'   => '<svg aria-hidden="true" fill="currentColor" viewBox="-32 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M448,209.91a210.06,210.06,0,0,1-122.77-39.25V349.38A162.55,162.55,0,1,1,185,188.31V278.2a74.62,74.62,0,1,0,52.23,71.18V0l88,0a121.18,121.18,0,0,0,1.86,22.17h0A122.18,122.18,0,0,0,381,102.39a121.43,121.43,0,0,0,67,20.14Z"/></svg>',
		),
		'instagram' => array(
			'label' => 'إنستغرام',
			'mod'   => 'abraj_social_instagram',
			'svg'   => '<svg aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><rect height="20" rx="5" width="20" x="2" y="2"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" fill="currentColor" r="1" stroke="none"/></svg>',
		),
		'youtube'   => array(
			'label' => 'يوتيوب',
			'mod'   => 'abraj_social_youtube',
			'svg'   => '<svg aria-hidden="true" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33zM9.75 15.02V8.48l5.75 3.27z" fill-rule="evenodd"/></svg>',
		),
	);

	$html = '';
	foreach ( $networks as $network ) {
		$url = get_theme_mod( $network['mod'], '' );
		if ( ! empty( $url ) ) {
			$html .= sprintf(
				'<a aria-label="%s" href="%s" rel="noopener noreferrer" target="_blank">%s</a>',
				esc_attr( $network['label'] ),
				esc_url( $url ),
				$network['svg']
			);
		}
	}

	if ( '' !== $html ) {
		echo '<div class="' . esc_attr( $wrapper_class ) . '">' . $html . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/**
 * طباعة مسار التنقل (Breadcrumb).
 */
function abraj_breadcrumbs() {
	if ( ! is_singular( 'post' ) ) {
		return;
	}

	echo '<nav aria-label="مسار التنقل" class="crumbs">';
	echo '<a href="' . esc_url( home_url( '/' ) ) . '">الرئيسية</a>';

	$categories = get_the_category();
	if ( ! empty( $categories ) ) {
		$primary_cat = $categories[0];
		echo ' &lsaquo; <a href="' . esc_url( get_category_link( $primary_cat->term_id ) ) . '">' . esc_html( $primary_cat->name ) . '</a>';
	}

	echo '</nav>';
}

/**
 * طباعة بيانات المقال (الكاتب، التاريخ، الوقت).
 */
function abraj_post_meta() {
	?>
	<div class="meta">
		<span>
			<svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"/></svg>
			<b><?php echo esc_html( get_the_author() ); ?></b>
		</span>
		<span>
			<svg aria-hidden="true" viewBox="0 0 24 24"><rect height="17" rx="2" width="18" x="3" y="4"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
			<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
		</span>
		<span>
			<svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
			<?php echo esc_html( get_the_time( 'H:i' ) ); ?>
		</span>
	</div>
	<?php
}

/**
 * طباعة قسم المواضيع ذات الصلة مباشرة من السيرفر (PHP).
 */
function abraj_related_posts() {
	if ( ! get_theme_mod( 'abraj_show_related', true ) ) {
		return;
	}

	$categories = wp_get_post_categories( get_the_ID() );
	if ( empty( $categories ) ) {
		return;
	}

	$related = new WP_Query(
		array(
			'category__in'        => $categories,
			'post__not_in'        => array( get_the_ID() ),
			'posts_per_page'      => 6,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);

	if ( ! $related->have_posts() ) {
		return;
	}
	?>
	<section id="rel" aria-label="مواضيع ذات صلة">
		<h2 class="cat">مواضيع ذات صلة</h2>
		<ul>
			<?php
			while ( $related->have_posts() ) :
				$related->the_post();
				?>
				<li><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a></li>
				<?php
			endwhile;
			wp_reset_postdata();
			?>
		</ul>
	</section>
	<?php
}

/**
 * طباعة صندوق الكاتب أسفل المقال.
 */
function abraj_author_box() {
	if ( ! get_theme_mod( 'abraj_show_author_box', true ) ) {
		return;
	}
	$author_id   = get_the_author_meta( 'ID' );
	$author_name = get_the_author();
	$author_bio  = get_the_author_meta( 'description' );
	?>
	<div class="author-box">
		<?php echo get_avatar( $author_id, 96, '', esc_attr( $author_name ), array( 'loading' => 'lazy' ) ); ?>
		<div>
			<h3><?php echo esc_html( $author_name ); ?></h3>
			<?php if ( ! empty( $author_bio ) ) : ?>
				<p><?php echo esc_html( $author_bio ); ?></p>
			<?php endif; ?>
			<?php abraj_social_links( 'asoc' ); ?>
		</div>
	</div>
	<?php
}
