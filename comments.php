<?php
/**
 * The template for displaying comments
 *
 * This is the template that displays the area of the page that contains both the current comments
 * and the comment form.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Finderland
 */

/*
 * If the current post is protected by a password and
 * the visitor has not yet entered the password we will
 * return early without loading the comments.
 */
if ( post_password_required() ) {
	return;
}

if ( is_singular( 'flre_property' ) ){
	get_template_part( 'template-parts/comments/property-comments' );
}else if ( is_singular( 'flre_agent' ) ){
	get_template_part( 'template-parts/comments/agent-comments' );
}else{
	get_template_part( 'template-parts/comments/blog-comments' );
}
?>