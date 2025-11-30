<?php $galleryIDs = $property->get_gallery_image_ids();?>
<div class="ps-project__gallery">
    
    <?php if(count($galleryIDs) > 0):?>
        <div class="owl-slider ps-carousel" data-owl-nav-left="<i class='ln-chevron-left'></i>" data-owl-nav-right="<i class='ln-chevron-right'></i>" data-owl-auto="true" data-owl-loop="true" data-owl-speed="7500" data-owl-gap="0" data-owl-nav="true" data-owl-item="1" data-owl-item-xs="1" data-owl-item-sm="1" data-owl-item-md="1" data-owl-item-lg="1" data-owl-duration="1000" data-owl-mousedrag="false" id="carousel-project-gallery">
            <?php 
            foreach($galleryIDs as $id):
                $img_url = wp_get_attachment_image_src( $id, 'finderland_1085x560' );
                if(!empty($img_url)):
                    $imgFull = wp_get_attachment_image_src( $id, 'full' );
                ?>
                <div class="ps-block--gallery-image">
                    <a href="<?php echo esc_attr($imgFull[0]);?>"><img src="<?php echo esc_attr($img_url[0]);?>" alt="<?php the_title();?>"></a>
                </div>
                <?php endif;?>
            <?php endforeach;?>
        </div>
    <?php endif;?>
</div>