<?php
/**
 * The template for displaying all pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package Finderland
 */

get_header();

finderland_set_count_viewed(get_the_ID());
?>
	<div class="ps-page--inner">
		<div class="ps-page__header">
            <div class="container">
				<?php finderland_breadcrumbs();?>

				<?php if( has_post_thumbnail( get_the_ID() ) ){?>
					<div class="ps-page__hero">
						<?php finderland_post_thumbnail(get_the_ID(), 'finderland_1540x700');?>	
					</div>
				<?php }?>
				
            </div>
		</div>

		<div class="ps-page__content">
            <div class="container">
				<?php 
					if ( have_posts() ) :
						while ( have_posts() ) : the_post();
							get_template_part( 'template-parts/blog/single');
						endwhile;
					endif;
				?>
			</div>
		</div>

    </div>

<?php
get_footer();
