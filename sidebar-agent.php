<?php
/**
 * The sidebar containing the main widget area
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Finderland
 */

if ( ! is_active_sidebar( 'sidebar-agent' ) ) {
	return;
}
?>

<div class="widget-area">
	<?php dynamic_sidebar( 'sidebar-agent' ); ?>
</div><!-- #secondary -->
