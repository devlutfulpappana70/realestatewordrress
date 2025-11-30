<?php 
$embed_video = '';
$property_video = $property->get_video();
if (!empty($property_video)){
    $embed_video = wp_oembed_get($property_video, array('wmode' => 'transparent', 'width' => 400));
    if($embed_video){
        $embed_video = preg_replace( '/(width)="\d*"\s/', 'class="finderland-lazy" width="100%"', $embed_video );
        $embed_video = str_replace('src', 'data-src', $embed_video);
    }
}

$property_image_360 = $property->get_virtual_tour();

?>

<?php if (!empty($property_video) && !empty($embed_video)) : ?>
        <div class="ps-project__block ps-project__video">
            <div class="ps-project__heading"><?php esc_html_e("Video", 'finderland'); ?></div>
            <div class="ps-project__embed">
                <div class="embed-responsive embed-responsive-16by9 embed-responsive-full">
                    <?php echo finderland_esc($embed_video); ?>
                </div>
            </div>
        </div>
<?php endif; ?>

<?php if (!empty($property_image_360)) : ?>
        <div class="ps-project__block ps-project__video">
            <div class="ps-project__heading"><?php esc_html_e("360° Virtual Tour", 'finderland'); ?></div>
            <div class="ps-project__embed">
                <div class="embed-responsive embed-responsive-16by9 embed-responsive-full">
                    <?php echo(do_shortcode($property_image_360)); ?>
                </div>
            </div>
        </div>
<?php endif; ?>