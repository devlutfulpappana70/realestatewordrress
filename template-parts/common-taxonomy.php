<?php 
$taxonomy_name = get_query_var( 'taxonomy' );
$current_term = get_term_by( 'slug', get_query_var( 'term' ), $taxonomy_name );
$found_posts = $current_term->count;

if (function_exists('finderland_get_template')) { 
    finderland_get_template( 'template-parts/listing/content', [
        'found_posts' => $found_posts
    ]);
}