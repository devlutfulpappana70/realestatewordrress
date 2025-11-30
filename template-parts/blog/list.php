<?php 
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
<div class="ps-page ps-page--blog">
    <div class="ps-page__header">
        <div class="container">
            <?php the_archive_title( '<h1 class="ps-page__heading">', '</h1>' );?>
            <?php finderland_breadcrumbs();?>
        </div>
    </div>
    <div class="ps-page__content">
        <div class="container">

            <div class="ps-blog ps-blog--list">
                <div class="ps-blog__content">

                    <?php if($showSidebar){?>
                        <div class="ps-layout--with-sidebar">
                            <div class="ps-layout__left">
                                <div class="ps-blog__items">
                                    <?php if ( have_posts() ) :

                                        while ( have_posts() ) : the_post();

                                            get_template_part( 'template-parts/blog/list-item' );

                                        endwhile;

                                        /**
                                        * Pagination
                                        */
                                        do_action('finderland_pagination');

                                    else :
                                        get_template_part( 'template-parts/content-none' );
                                    endif;
                                    ?>
                                </div>
                            </div>
                            <div class="ps-layout__right">
                                <?php get_sidebar();?>
                            </div>
                        </div>
                    <?php }else{ ?>
                        <div class="ps-blog__items">
                            <?php if ( have_posts() ) :

                                while ( have_posts() ) : the_post();

                                    get_template_part( 'template-parts/blog/list-item' );

                                endwhile;

                                /**
                                * Pagination
                                */
                                do_action('finderland_pagination');

                            else :
                                get_template_part( 'template-parts/content-none' );
                            endif;
                            ?>
                        </div>
                    <?php }?>
                </div>
            </div>

        </div>
    </div>
</div>  