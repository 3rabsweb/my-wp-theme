<?php
/**
 * قالب صفحة الخطأ 404 بتصميم الزليج المغربي.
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
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'error404-page' ); ?>>
<?php wp_body_open(); ?>

<div class="e404">
	<svg aria-hidden="true" class="ez" viewBox="0 0 820 820" xmlns="http://www.w3.org/2000/svg">
		<defs>
			<path d="M-29-64.85a7 7 0 0 0-11.5 5.37V29.2a7 7 0 0 0 1.93 4.83l33.5 35.15a7 7 0 0 0 10.14 0l33.5-35.15a7 7 0 0 0 1.93-4.83V-59.48A7 7 0 0 0 29-64.85L4.5-44.28a7 7 0 0 1-9 0z" id="zp"/>
			<g id="zz">
				<path d="M52-5.2a8 8 0 0 1 0 10.4L43.3 15.2a8 8 0 0 0-1.9 4.7L40.5 33a8 8 0 0 1-7.5 7.5l-13.1.9a8 8 0 0 0-4.7 1.9L5.2 52a8 8 0 0 1-10.4 0l-10-8.7a8 8 0 0 0-4.7-1.9L-33 40.5a8 8 0 0 1-7.5-7.5l-.9-13.1a8 8 0 0 0-1.9-4.7L-52 5.2a8 8 0 0 1 0-10.4l8.7-10a8 8 0 0 0 1.9-4.7L-40.5-33a8 8 0 0 1 7.5-7.5l13.1-.9a8 8 0 0 0 4.7-1.9L-5.2-52a8 8 0 0 1 10.4 0l10 8.7a8 8 0 0 0 4.7 1.9l13.1.9a8 8 0 0 1 7.5 7.5l.9 13.1a8 8 0 0 0 1.9 4.7z" transform="translate(410 410)"/>
				<use href="#zp" transform="translate(552.5 410) rotate(90)"/>
				<use href="#zp" transform="translate(510.76 510.76) rotate(135)"/>
				<use href="#zp" transform="translate(410 552.5) rotate(180)"/>
				<use href="#zp" transform="translate(309.24 510.76) rotate(225)"/>
				<use href="#zp" transform="translate(267.5 410) rotate(270)"/>
				<use href="#zp" transform="translate(309.24 309.24) rotate(315)"/>
				<use href="#zp" transform="translate(410 267.5)"/>
				<use href="#zp" transform="translate(510.76 309.24) rotate(45)"/>
			</g>
		</defs>
		<use href="#zz"/>
	</svg>

	<div class="ebox">
		<div class="enum">404</div>
		<h1>الصفحة غير موجودة</h1>
		<p>ربما تم نقلها أو حذفها. ارجع إلى الصفحة الرئيسية أو ابحث عمّا تريد.</p>
		<a class="ebtn" href="<?php echo esc_url( home_url( '/' ) ); ?>">العودة للصفحة الرئيسية</a>
		<form class="es" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get" role="search">
			<input aria-label="بحث" name="s" placeholder="ابحث مجدداً..." required type="search">
			<button aria-label="بحث" type="submit">
				<svg aria-hidden="true" fill="none" height="22" stroke="currentColor" stroke-linecap="round" stroke-width="2.5" viewBox="0 0 24 24" width="22"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5L21 21"/></svg>
			</button>
		</form>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
