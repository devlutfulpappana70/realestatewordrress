<?php 
$subscribe = finderland_get_option('footer_subscribe', 1);
if(class_exists('Newsletter') && $subscribe == 1){
?>
    <div class="ps-footer__subscribe">
        <div class="ps-widget ps-widget--footer ps-widget--footer-subscribe">
            <div class="ps-widget__content">
                <form class="ps-form--widget-subscribe" method="post" action="<?php echo esc_url(home_url('/'));?>?na=s">
                    <div class="ps-form__top">
                        <p><?php echo esc_html(finderland_get_option('footer_subscribe_title'));?></p>
                    </div>
                    <div class="ps-form__content">
                        <div class="ps-form__icon"><i class="ln-envelope"></i></div>
                        <input class="form-control" type="email" placeholder="<?php esc_attr_e('Email Address', 'finderland');?>" name="ne" required/>
                        <button type="submit"><i class="ln-arrow-right"></i></button>
                    </div>
                    <div class="ps-form__bottom">
                        <p><?php finderland_privacy_policy();?></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php }?>