<?php
/**
 * نموذج البحث المتجاوب لقالب Abraj.
 *
 * @package Abraj
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<form class="sf" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" role="search">
	<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="ابحث..." aria-label="بحث" required>
	<button type="submit" aria-label="بحث">
		<svg aria-hidden="true" fill="none" height="20" stroke="currentColor" stroke-linecap="round" stroke-width="3" viewBox="0 0 24 24" width="20"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5L21 21"/></svg>
	</button>
</form>
