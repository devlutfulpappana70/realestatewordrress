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
    <div class="ps-page__content">
        <div class="container">

            <div class="ps-blog ps-blog--grid">
                <div class="ps-blog__header">
                    <div class="ps-blog__links"><?php the_archive_title( '<h1 class="ps-page__heading">', '</h1>' );?></div>
                    <div class="ps-blog__search">
                        <form class="ps-form--blog-search" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">
                            <input class="form-control" type="text" value="<?php echo esc_attr(get_search_query());?>" name="s" placeholder="<?php esc_attr_e('Search in blog', 'finderland');?>">
                            <button type="submit"><i class="lnil lnil-search-alt"></i></button>
                        </form>
                    </div>
                </div>
                
                <div class="ps-blog__content">
                    <?php if($showSidebar){?>
                        <div class="ps-layout--with-sidebar">
                            <div class="ps-layout__left">
                                <div class="ps-blog__items">
                                    <div class="row">
                                        <?php
                                        if ( have_posts() ) :

                                            while ( have_posts() ) : the_post();

                                                get_template_part( 'template-parts/blog/grid-item' );

                                            endwhile;

                                        else :
                                            get_template_part( 'template-parts/content-none' );
                                        endif;
                                        ?>
                                    </div>
                                </div>
                                <div class="ps-blog__bottom">
                                    <?php
                                    /**
                                    * Pagination
                                    */
                                    do_action('finderland_pagination');
                                    ?>
                                </div>
                            </div>
                            <div class="ps-layout__right">
                                <?php get_sidebar();?>
                            </div>
                        </div>
                    <?php }else{ ?>
                        <div class="ps-blog__items">
                            <div class="row">
                                <?php
                                if ( have_posts() ) :

                                    while ( have_posts() ) : the_post();

                                        get_template_part( 'template-parts/blog/grid-item' );

                                    endwhile;

                                else :
                                    get_template_part( 'template-parts/content-none' );
                                endif;
                                ?>
                            </div>
                        </div>
                        <div class="ps-blog__bottom">
                            <?php
                            /**
                            * Pagination
                            */
                            do_action('finderland_pagination');
                            ?>
                        </div>
                    <?php }?>
                </div>
            </div>

        </div>
    </div>
</div>  