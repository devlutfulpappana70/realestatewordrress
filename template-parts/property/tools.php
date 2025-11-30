<?php 
$title = $property->get_title();
$url = get_permalink($property->get_ID());
$img_url = wp_get_attachment_image_url( $property->get_image_id(), 'finderland_1085x560' );
?>
<div class="ps-project__actions">
    <a class="dropdown-toggle" href="#" role="button" id="dropdownPropertyTools" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="ln-share2"></i>
    </a>
    <div class="dropdown-menu-right item-tool-dropdown-menu dropdown-menu" aria-labelledby="dropdownPropertyTools">
        
        <a class="dropdown-item" target="_blank" href="https://api.whatsapp.com/send?text=<?php echo esc_html($title);?>&<?php echo esc_url($url);?>">
            <i class="fa fa-whatsapp mr-1"></i> <?php esc_html_e( 'WhatsApp', 'finderland' );?></a>

        <a class="dropdown-item" target="_blank" href="https://www.facebook.com/sharer.php?u=<?php echo esc_url($url);?>&t=<?php echo esc_html($title);?>">
            <i class="fa fa-facebook mr-1"></i> <?php esc_html_e( 'Facebook', 'finderland' );?>
        </a>
        <a class="dropdown-item" target="_blank" href="https://twitter.com/intent/tweet?text=<?php echo esc_html($title);?>&url=<?php echo esc_url($url);?>&via=<?php bloginfo( 'name' ); ?>">
            <i class="fa fa-twitter mr-1"></i> <?php esc_html_e( 'Twitter', 'finderland' );?>
        </a>
        <a class="dropdown-item" target="_blank" href="https://pinterest.com/pin/create/button/?url=<?php echo esc_url($url);?>&media=<?php echo esc_url($img_url);?>">
            <i class="fa fa-pinterest mr-1"></i> <?php esc_html_e( 'Pinterest', 'finderland' );?>
        </a>
        <a class="dropdown-item" target="_blank" href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo esc_url($url);?>&title=<?php echo esc_html($title);?>&source=<?php echo esc_url(home_url('/'));?>">
            <i class="fa fa-linkedin mr-1"></i> <?php esc_html_e( 'Linkedin', 'finderland' );?>
        </a>
        <a class="dropdown-item" target="_blank" href="mailto:someone@example.com?Subject=<?php echo esc_html($title);?>&body=<?php echo esc_url($url);?>">
            <i class="fa fa-envelope-o mr-1"></i><?php esc_html_e( 'Email', 'finderland' );?>
        </a>        
    </div>
    
    <?php if(finderland_get_option('enable_print_property')):?>
        <a class="ps-property__tool-print" data-property_id="<?php echo esc_attr($property->get_ID());?>">
            <i class="ln-printer"></i>
        </a><!-- item-tool -->
    <?php endif;?>
</div>