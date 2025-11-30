<?php
/**
 * Template Name: Finderland - Home Two
 */
get_header('two');
?>
<div id="homepage-two">
    <?php 
        if ( have_posts() ) :
            while ( have_posts() ) : the_post();
                the_content();
            endwhile;
        endif;
    ?>
</div>
<?php get_footer('light');?>