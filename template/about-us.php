<?php
/**
 * Template Name: Finderland - About Us
 */
get_header();
?>
    <div class="ps-page--inner" id="about-us">
        <div class="container">
            <div class="ps-page__header">
                <?php finderland_breadcrumbs();?>

                <?php if( has_post_thumbnail( get_the_ID() ) ){?>
					<div class="ps-page__hero">
						<?php finderland_post_thumbnail(get_the_ID(), 'finderland_1540x700');?>	
					</div>
				<?php }?>
            </div>
        </div>
        <div class="ps-page__content">
            <?php 
                if ( have_posts() ) :
                    while ( have_posts() ) : the_post();
                        the_content();
                    endwhile;
                endif;
            ?>
        </div>
    </div>
<?php get_footer();?>