<?php 
$view = finderland_get_count_viewed();
$commentCount = get_comments_number();
$sliderConfig = finderland_slider_config();
?>
<div class="ps-layout--with-sidebar">
    <div class="ps-layout__left">
        <article class="ps-post ps-post--detail">
            <div class="ps-post__header">
                <div class="ps-post__meta">
                    <?php 
                        $categories_list = get_the_category_list( esc_html__( ', ', 'finderland' ) );
                        if ( $categories_list ) {
                            echo '<div class="ps-post__categories">' . wp_kses_post( $categories_list ) . '</div>';
                        }
                    ?>
                    <span class="ps-post__created-at"><?php the_date(get_option('date_format'));?></span>
                </div>
                <h1 class="ps-post__title"><?php the_title();?></h1>
                <div class="ps-post__bottom">
                    <?php
                    finderland_get_template( 
                        'template-parts/blog/item-bottom', 
                        [
                            'view'              => $view,
                            'commentCount'      => $commentCount
                        ]
                    );
                    ?>
                </div>
            </div>
            <div class="ps-post__content ps-document">
                <?php the_content();?>
                <?php 
                wp_link_pages( array(
                    'before'      => '<div class="page-links">' . esc_html__( 'Pages:', 'finderland' ),
                    'after'       => '</div>',
                    'link_before' => '<span class="page-number">',
                    'link_after'  => '</span>',
                ) );
                ?>
                <div class="mb-4 clearfix"></div>
            </div>
            <div class="ps-post__bottom">
                <?php the_tags('<div class="ps-post__tags">', '', '</div>');?>
            </div>
        </article>

        <div class="ps-blog--single-post">
            <div class="ps-block--post-author">
                <div class="ps-block__left"><?php echo get_avatar( get_the_author_meta( 'user_email' ), '80' );?></div>
                <div class="ps-block__right">
                    <figure>
                        <figcaption><?php echo get_the_author(); ?></figcaption>
                        <p><?php echo esc_html( get_the_author_meta( 'position' ) ); ?></p>
                    </figure>
                    <p><?php the_author_meta( 'description' ); ?></p>
                    <ul class="ps-block__links">
                        <?php $facebook = get_the_author_meta( 'facebook' );if(!empty($facebook)):?>
                            <li><a target="_blank" href="<?php echo esc_url($facebook);?>" class="icon-facebook"><i class="fa fa-facebook-f"></i></a></li>
                        <?php endif;?>

                        <?php $twitter = get_the_author_meta( 'twitter' );if(!empty($twitter)):?>
                            <li><a target="_blank" href="<?php echo esc_url($twitter);?>" class="icon-twitter"><i class="fa fa-twitter"></i></a></li>
                        <?php endif;?>

                        <?php $pinterest = get_the_author_meta( 'pinterest' );if(!empty($pinterest)):?>
                            <li><a target="_blank" href="<?php echo esc_url($pinterest);?>" class="icon-pinterest"><i class="fa fa-pinterest"></i></a></li>
                        <?php endif;?>

                        <?php $instagram = get_the_author_meta( 'instagram' );if(!empty($instagram)):?>
                            <li><a target="_blank" href="<?php echo esc_url($instagram);?>" class="icon-instagram"><i class="fa fa-instagram"></i></a></li>
                        <?php endif;?>
                    </ul>
                </div>
            </div>

            <?php if ( comments_open() || get_comments_number() ) :?>
                <?php comments_template();?>
            <?php endif;?>

        </div>

    </div>

    <?php if ( is_active_sidebar( 'sidebar-blog' ) ) {?>
        <div class="ps-layout__right">
            <?php get_sidebar('sidebar-blog');?>
        </div>
    <?php }?>
</div>

<?php if(class_exists('Finderland_Helpers')):?>
    <div id="ps-related-posts" class="ps-section ps-related-posts with-carousel" data-id="<?php the_ID();?>" v-if="posts.length > 0">
        <div class="container">
            <div class="ps-section__header">
                <h3 class="ps-section__heading"><?php esc_html_e('Related Posts', 'finderland');?></h3>
                <div class="ps-section__carousel-navigation" v-if="posts.length > 4">
                    <a class="ps-btn--carouse-arrow prev" href="#carousel-highlight-posts"><i class="lnil lnil-chevron-left"></i></a>
                    <a class="ps-btn--carouse-arrow next" href="#carousel-highlight-posts"><i class="lnil lnil-chevron-right"></i></a>
                </div>
            </div>
            <div class="ps-section__content">
                <div v-bind:class = "(posts.length > 4) ? 'not-auto-slider owl-slider ps-carousel' : 'row ps-carousel'" 
                data-owl-auto="<?php echo esc_attr($sliderConfig['auto']);?>" 
                data-owl-loop="<?php echo esc_attr($sliderConfig['loop']);?>" 
                data-owl-speed="<?php echo esc_attr($sliderConfig['speed']);?>" 
                data-owl-gap="<?php echo esc_attr($sliderConfig['gap']);?>" 
                data-owl-item="<?php echo esc_attr($sliderConfig['item']);?>" 
                data-owl-item-xs="<?php echo esc_attr($sliderConfig['item_xs']);?>" 
                data-owl-item-sm="<?php echo esc_attr($sliderConfig['item_sm']);?>" 
                data-owl-item-md="<?php echo esc_attr($sliderConfig['item_md']);?>" 
                data-owl-item-lg="<?php echo esc_attr($sliderConfig['item_lg']);?>" 
                data-owl-duration="<?php echo esc_attr($sliderConfig['duration']);?>" 
                data-owl-mousedrag="<?php echo esc_attr($sliderConfig['mousedrag']);?>" 
                data-owl-nav="true" 
                data-owl-dots="false" 
                id="carousel-highlight-posts">
                    
                    <div v-bind:class = "(posts.length > 4) ? 'ps-post ps-post--grid' : 'col-lg-3 col-md-3 col-sm-12 ps-post ps-post--grid'" v-for="(post, index) in posts" :key="post.id">
                        <div class="ps-post__thumbnail">
                            <img v-if="post.image != ''" v-bind:class = "(posts.length > 4) ? 'owl-lazy' : 'finderland-lazy'" src="data:image/png;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" :data-src="post.image" :alt="post.title"/>
                            <a class="ps-post__overlay" :href="post.url"></a>
                        </div>
                        <div class="ps-post__content">
                            <div class="ps-post__meta">
                                <div class="ps-post__categories" v-html="post.categories"></div>
                                <span class="ps-post__created-at" v-text="post.date"></span>
                            </div>
                            <h4 class="ps-post__title">
                                <a :href="post.url" v-html="post.title"></a>
                            </h4>
                            <div class="ps-post__desc">
                                <p v-html="post.excerpt"></p>
                            </div>
                            <div class="ps-post__bottom">
                                <span class="ps-post__author" v-html="post.author"></span>
                                <span class="ps-post__counter" v-html="post.view"></span>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
<?php endif;?>