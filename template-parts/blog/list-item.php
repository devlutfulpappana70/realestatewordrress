<?php 
$commentCount = get_comments_number();
$view = finderland_get_count_viewed(-1);
$showImage = finderland_get_option('post_item_img_enable', 1);
?>
<?php if( $showImage && has_post_thumbnail( get_the_ID() ) ){?>
<div <?php post_class('ps-post ps-post--horizontal');?>>
<?php }else{?>
<div <?php post_class('ps-post ps-post--horizontal without-thumbnail');?>>
<?php }?>

    <?php if( $showImage && has_post_thumbnail( get_the_ID() ) ){?>
        <div class="ps-post__thumbnail">
            <div class="ps-post__image">
                <?php finderland_post_thumbnail(-1, 'finderland_353x230');?>
            </div>
            <a class="ps-post__overlay" href="<?php the_permalink();?>"></a>
        </div>
    <?php }?>

    <div class="ps-post__wrapper">
        <div class="ps-post__header">
            <div class="ps-post__meta">
                <?php 
		  		$categories_list = get_the_category_list( __( ', ', 'finderland' ) );
		  		if ( $categories_list ) {
		  			echo '<div class="ps-post__categories">' . wp_kses_post( $categories_list ) . '</div>';
		  		}
		  		?>
                <span class="ps-post__created-at"><?php the_date(get_option('date_format'));?></span>
            </div>
            <h4 class="ps-post__title">
                <a href="<?php the_permalink();?>">
                    <?php the_title();?>
                    <?php
                    if ( is_sticky() && is_home() ) :
                        finderland_sticky_post_icon();
                    endif;
                    ?>
                </a>
            </h4>
            <?php if('gallery' != get_post_format()):?>
                <div class="ps-post__desc"><?php the_excerpt();?></div>
            <?php endif;?>
        </div>
        <div class="ps-post__footer">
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
    </div>
</div>