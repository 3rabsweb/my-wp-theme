<?php
/**
 * تذييل الصفحة مع دعم Elementor Theme Builder.
 *
 * @package Abraj
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
	</main>
	<?php
	if ( 'none' !== abraj_get_sidebar_layout() ) {
		get_sidebar();
	}
	?>
</div><!-- .content-area -->

<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) : ?>
<footer class="site-footer">
	<div id="rights">
		<?php
		$custom_copyright = trim( (string) get_theme_mod( 'abraj_footer_copyright', '' ) );
		if ( '' !== $custom_copyright ) {
			echo wp_kses_post( $custom_copyright );
		} else {
			printf(
				'جميع الحقوق محفوظة لـ %s &copy; %s',
				esc_html( get_bloginfo( 'name' ) ),
				esc_html( gmdate( 'Y' ) )
			);
		}
		?>
	</div>

	<?php if ( has_nav_menu( 'footer' ) ) : ?>
		<nav id="pages" aria-label="روابط الفوتر">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'depth'          => 1,
				)
			);
			?>
		</nav>
	<?php endif; ?>
</footer>
<?php endif; ?>
</div><!-- .wrap -->

<?php wp_footer(); ?>
</body>
</html>
