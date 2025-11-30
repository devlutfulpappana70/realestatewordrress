<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package Finderland
 */

get_header();

finderland_set_count_viewed(get_the_ID());

$sidebarSetting = finderland_get_option('blog_posts_sidebar_enable', 1);
$showSidebar = true;
if($sidebarSetting != 1){
    $showSidebar = false;
}else{
    if ( !is_active_sidebar( 'sidebar-blog' ) ) {
        $showSidebar = false;
    }
}
?>
	<div class="ps-page ps-page--post-single">
		<div class="ps-page__header">
            <div class="container">
				<?php finderland_breadcrumbs();?>
                <div class="ps-page__hero">
					<?php finderland_post_thumbnail(get_the_ID(), 'finderland_1540x700');?>	
				</div>
            </div>
		</div>

		<div class="ps-page__content">
            <div class="container">
				<?php 
					if ( have_posts() ) :
						while ( have_posts() ) : the_post();
							if($showSidebar){
								get_template_part( 'template-parts/blog/single');
							}else{
								get_template_part( 'template-parts/blog/single-no-sidebar');
							}
						endwhile;
					endif;
				?>
			</div>
		</div>

    </div>

<?php
get_footer();
