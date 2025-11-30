<?php 
$address = finderland_get_option('address');
$phone = finderland_get_option('phone');
$email = finderland_get_option('email');

$footer_top_enable = finderland_get_option('footer_top_enable', 1);
$footer_top = false;

if($footer_top_enable == 1){
    if(!empty($address['address']) || !empty($phone) || !empty($email) || is_active_sidebar('footer-1') || is_active_sidebar('footer-2')){
        $footer_top = true;
    }
}
?>
    <main class="ps-main">
        <footer class="ps-footer bg--cover ps-footer--default" data-background="<?php echo esc_attr(finderland_footer_background());?>">
            <div class="container">
                
                <?php if($footer_top):?>
                    <div class="ps-footer__top">
                        <div class="ps-footer__widgets">
                            <div class="ps-footer__column">
                                <div class="ps-widget ps-widget--footer ps-widget-footer-contact">
                                    <div class="ps-widget__content">
                                        <?php if(!empty($address['address'])):?>
                                            <p><?php echo esc_html($address['address']);?></p>
                                        <?php endif;?>

                                        <?php if(!empty($phone)):?>
                                            <p><?php echo esc_html($phone);?></p>
                                        <?php endif;?>

                                        <?php if(!empty($email)):?>
                                            <p><a href="mailto:<?php echo esc_attr($email);?>"><?php echo esc_html($email);?></a></p>
                                        <?php endif;?>

                                        <div class="ps-social-links light">
                                            <?php get_template_part( 'template-parts/footer/socials' );?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php if( is_active_sidebar('footer-1') ){?>
                                <div class="ps-footer__column">
                                    <div class="ps-widget ps-widget--footer">
                                        <?php dynamic_sidebar('footer-1');?>
                                    </div>
                                </div>
                            <?php }?>

                            <?php if( is_active_sidebar('footer-2') ){?>
                                <div class="ps-footer__column">
                                    <div class="ps-widget ps-widget--footer">
                                        <?php dynamic_sidebar('footer-2');?>
                                    </div>
                                </div>
                            <?php }?>

                        </div>
                        
                        <?php get_template_part( 'template-parts/footer/subscribe' );?>
                        
                    </div>
                <?php endif;?>

                <?php 
                $copyright = finderland_get_option('footer_copyright_enable');
                if($copyright == 1):
                ?>
                    <div class="ps-footer__bottom">
                        <div class="ps-footer__copyright">
                            <p>&copy; <?php
                                echo date_i18n(
                                    /* translators: Copyright date format, see https://www.php.net/manual/datetime.format.php */
                                    _x( 'Y', 'copyright date format', 'finderland' )
                                );
                                ?>
                                <strong><?php bloginfo( 'name' ); ?></strong>. <?php esc_html_e('All right reserved', 'finderland');?></p>
                        </div>
                    </div>
                <?php endif;?>
            </div>
        </footer>
    </main>
    
    <div id="back2top"><i class="lnil lnil-arrow-up"></i></div>
    <div class="ps-site-overlay"></div>

    <nav class="navigation--bottom">
        <div class="navigation__wrapper">
            <div class="navigation__item"><a href="<?php echo esc_url(home_url('/'));?>"><i class="lnil lnil-home"></i></a></div>
            
            <?php if(class_exists('Finderland_Real_Estate_Public')){?>
                <div class="navigation__item"><a class="ps-search-open" href="#"><i class="lnil lnil-search-alt"></i></a></div>
            <?php }?>

            <?php 
            $phone = finderland_get_option('phone');
            if(!empty($phone)):
            ?>
            <div class="navigation__item"><a href="tel:<?php echo esc_html($phone);?>"><i class="lnil lnil-headphone"></i></a></div>
            <?php endif;?>

            <div class="navigation__item"><a class="ps-toggle-drawer" href="#" data-target="drawer-menu"><i class="lnil lnil-menu"></i></a></div>

        </div>
    </nav>

    <?php get_template_part( 'template-parts/footer/menu-mobile' );?>
    
    <?php if(class_exists('Finderland_Real_Estate_Public')){
        get_template_part( 'template-parts/footer/modal-search' );
    }?>