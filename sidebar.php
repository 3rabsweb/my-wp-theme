<?php
/**
 * الشريط الجانبي الاختياري لقالب Abraj.
 *
 * @package Abraj
 */

if ( ! defined( 'ABSPATH' ) || ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>
<aside id="secondary" class="widget-area" aria-label="الشريط الجانبي">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
