<?php 
$commentCount = get_comments_number();
$view = finderland_get_count_viewed(-1);
$col = finderland_get_option('blog_posts_grid_col', 4);
$class = 'col-xl-3 col-lg-4 col-md-6';
$imgSize = 'finderland_353x230';
if($col == 3){
    $class = 'col-xl-4 col-lg-4 col-md-6';
    $imgSize = 'finderland_483x315';
} elseif($col == 2){
    $class = 'col-xl-6 col-lg-6 col-md-6';
    $imgSize = 'finderland_740x482';
}
$showImage = finderland_get_option('post_item_img_enable', 1);
?>
<div class="<?php echo esc_attr($class);?>">
    <div class="ps-post ps-post--grid">
        <?php if( $showImage && has_post_thumbnail( get_the_ID() ) ){?>
            <div class="ps-post__thumbnail">
                <?php finderland_post_thumbnail(-1, $imgSize);?>
                <a class="ps-post__overlay" href="<?php the_permalink();?>"></a>
            </div>
        <?php }?>
        <div class="ps-post__content">
            <div class="ps-post__meta">
                <?php 
		  		$categories_list = get_the_category_list( __( ', ', 'finderland' ) );
		  		if ( $categories_list ) {
		  			echo '<div class="ps-post__categories">' . wp_kses_post( $categories_list ) . '</div>';
		  		}
		  		?>
                <span class="ps-post__created-at"><?php the_date(get_option('date_format'));?></span>
            </div>
            <h4 class="ps-post__title"><a href="<?php the_permalink();?>"><?php the_title();?></a></h4>
            <div class="ps-post__desc"><?php the_excerpt();?></div>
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