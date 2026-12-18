<?php
/**
 * رأس الصفحة والشعار وشريط القائمة المتجاوب والإعلان العلوي وشريط الأخبار.
 *
 * @package Abraj
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="max-image-preview:large">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary">انتقل إلى المحتوى</a>

<div class="wrap">
<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'header' ) ) : ?>
<header class="site-header">
	<?php
	$is_home_heading = is_front_page() || is_home();
	$logo_tag        = $is_home_heading ? 'h1' : 'div';
	?>
	<<?php echo esc_attr( $logo_tag ); ?> class="logo">
		<?php if ( has_custom_logo() ) : ?>
			<?php the_custom_logo(); ?>
		<?php else : ?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a>
		<?php endif; ?>
	</<?php echo esc_attr( $logo_tag ); ?>>

	<div class="bar">
		<button class="mb" type="button" aria-controls="nav" aria-expanded="false">&#9776; القائمة</button>
		<nav id="nav" aria-label="القائمة الرئيسية">
			<div class="nh">
				<?php get_search_form(); ?>
				<button class="mx" type="button" aria-label="إغلاق القائمة">
					<svg aria-hidden="true" fill="none" height="22" stroke="currentColor" stroke-linecap="round" stroke-width="3.5" viewBox="0 0 24 24" width="22"><path d="M5 5l14 14M19 5L5 19"/></svg>
				</button>
			</div>

			<div id="menu">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'primary-menu',
							'depth'          => 2,
						)
					);
				} else {
					echo '<ul class="primary-menu"><li><a href="' . esc_url( home_url( '/' ) ) . '">الرئيسية</a></li></ul>';
				}
				?>
			</div>

			<?php abraj_social_links( 'soc' ); ?>
		</nav>
	</div>
</header>
<?php endif; ?>

<?php
$abraj_ad_header = trim( (string) get_theme_mod( 'abraj_ad_header', '' ) );
if ( '' !== $abraj_ad_header ) :
	?>
	<div class="ad" id="adtop" aria-label="إعلان علوي">
		<?php echo $abraj_ad_header; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
<?php endif; ?>

<?php
if ( ! is_page() && get_theme_mod( 'abraj_show_ticker', true ) ) {
	get_template_part( 'template-parts/ticker' );
}
?>

<div class="content-area">
	<main id="primary" class="site-main">
