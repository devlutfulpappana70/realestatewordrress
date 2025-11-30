<?php
/**
 * Template Name: Finderland - Home One
 */
get_header('one');
?>
    <div id="homepage-one">
        <?php 
            if ( have_posts() ) :
                while ( have_posts() ) : the_post();
                    the_content();
                endwhile;
            endif;
        ?>
    </div>
<?php get_footer();?>