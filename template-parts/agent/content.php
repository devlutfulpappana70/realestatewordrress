<?php
$allowed_html_array = array(
    'a' => array(
        'href' => array(),
        'class' => array()
    )
);
?>
<div class="ps-page--inner" id="agents">
    <div class="container">
        <div class="ps-page__header">
            <?php finderland_breadcrumbs();?>
        </div>
    </div>
    <div class="ps-page__content">
        <div class="container">
            <div class="ps-layout--with-sidebar">
                <div class="ps-layout__left">
                    <div class="ps-agent-information">
                        <div class="ps-section__top">
                            <div class="ps-section__thumbnail">
                                <div class="ps-section__image"><?php echo finderland_agent_avatar($agent);?></div>
                            </div>
                            <div class="ps-section__information">
                                <div class="ps-block--agent-information">
                                    <div class="ps-block__top">
                                        <div class="ps-block__top-left">
                                            <h3> <?php echo esc_html($agent['name']);?></h3>
                                            <?php if(!empty($agent['agencies'])):?>
                                                <p><?php esc_html_e('Company agent at', 'finderland');?> <?php echo wp_kses($agent['agencies'], $allowed_html_array)?></p>
                                            <?php endif;?>
                                        </div>
                                        <div class="ps-block__top-right">
                                            <?php if(!empty($agent['avg_rating_html'])):?>
                                                <h4><?php echo esc_html($agent['avg_rating_html']);?></h4>
                                            <?php endif;?>
                                            <div class="ps-block__rating">
                                                <?php finderland_rating_field_select(round($agent['avg_rating']), true, true);?>
                                                <?php if(!empty($agent['review_count'])):?>
                                                    <span class="count-review">(<?php echo esc_html($agent['review_count']);?>)</span>
                                                <?php endif;?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ps-block__bottom">
                                        <figure>
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <?php if(!empty($agent['email'])):?>
                                                        <p><strong><?php esc_html_e('Email:', 'finderland');?></strong> <?php echo esc_html($agent['email']);?></p>
                                                    <?php endif;?>

                                                    <?php if(!empty($agent['mobile_number'])):?>
                                                        <p><strong><?php esc_html_e('Mobile:', 'finderland');?></strong> <?php echo esc_html($agent['mobile_number']);?></p>
                                                    <?php endif;?>
                                                </div>
                                                <div class="col-sm-6">
                                                    <?php if($agent['has_social']):?>
                                                        <p class="ps-block__social-links">
                                                            <strong><?php esc_html_e('Social:', 'finderland');?></strong>

                                                            <?php if(!empty($agent['facebook_url'])):?>
                                                                <a target="_blank" href="<?php echo esc_url($agent['facebook_url']);?>" class="icon-facebook"><i class="fa fa-facebook-f"></i></a>
                                                            <?php endif;?>

                                                            <?php if(!empty($agent['twitter_url'])):?>
                                                                <a target="_blank" href="<?php echo esc_url($agent['twitter_url']);?>" class="icon-twitter"><i class="fa fa-twitter"></i></a>
                                                            <?php endif;?>

                                                            <?php if(!empty($agent['pinterest_url'])):?>
                                                                <a target="_blank" href="<?php echo esc_url($agent['pinterest_url']);?>" class="icon-pinterest"><i class="fa fa-pinterest"></i></a>
                                                            <?php endif;?>

                                                            <?php if(!empty($agent['instagram_url'])):?>
                                                                <a target="_blank" href="<?php echo esc_url($agent['instagram_url']);?>" class="icon-instagram"><i class="fa fa-instagram"></i></a>
                                                            <?php endif;?>

                                                            <?php if(!empty($agent['vimeo_url'])):?>
                                                                <a target="_blank" href="<?php echo esc_url($agent['vimeo_url']);?>" class="icon-vimeo"><i class="fa fa-vimeo"></i></a>
                                                            <?php endif;?>

                                                            <?php if(!empty($agent['youtube_url'])):?>
                                                                <a target="_blank" href="<?php echo esc_url($agent['youtube_url']);?>" class="icon-youtube"><i class="fa fa-youtube-play"></i></a>
                                                            <?php endif;?>

                                                            <?php if(!empty($agent['linkedin_url'])):?>
                                                                <a target="_blank" href="<?php echo esc_url($agent['linkedin_url']);?>" class="icon-linkedin"><i class="fa fa-linkedin"></i></a>
                                                            <?php endif;?>

                                                            <?php if(!empty($agent['whatsapp'])):?>
                                                                <a target="_blank" href="<?php echo esc_url($agent['whatsapp']);?>" class="icon-whatsapp"><i class="fa fa-whatsapp"></i></a>
                                                            <?php endif;?>

                                                            <?php if(!empty($agent['skype'])):?>
                                                                <a target="_blank" href="skype:<?php echo esc_attr($agent['skype']);?>?chat" class="icon-skype"><i class="fa fa-skype"></i></a>
                                                            <?php endif;?>
                                                        </p>
                                                    <?php endif;?>
                                                </div>
                                            </div>
                                        </figure>
                                        <figure>
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <?php if(!empty($agent['website_url'])):?>
                                                        <p><strong><?php esc_html_e('Website:', 'finderland');?></strong> <?php echo esc_html($agent['website_url']);?></p>
                                                    <?php endif;?>
                                                    <?php if(!empty($agent['office_address'])):?>
                                                        <p><strong><?php esc_html_e('Address:', 'finderland');?></strong> <?php echo esc_html($agent['office_address']);?></p>
                                                    <?php endif;?>
                                                </div>
                                                <div class="col-sm-6">
                                                    <?php if(!empty($agent['licenses'])):?>
                                                        <p><strong><?php esc_html_e('License:', 'finderland');?></strong><?php echo esc_html($agent['licenses']);?></p>
                                                    <?php endif;?>
                                                    <?php if(!empty($agent['service_area'])):?>
                                                        <p><strong><?php esc_html_e('Area:', 'finderland');?></strong><?php echo esc_html($agent['service_area']);?></p>
                                                    <?php endif;?>
                                                </div>
                                            </div>
                                        </figure>
                                        <div class="ps-block__actions">
                                            <?php if(!empty($agent['email'])):?>
                                                <a class="ps-btn" href="mailto:<?php echo esc_html($agent['email']);?>"><?php esc_html_e('Send Email', 'finderland');?></a>
                                            <?php endif;?>
                                            <?php if(!empty($agent['mobile_number'])):?>
                                                <a class="ps-btn ps-btn--gray" href="tel:<?php echo esc_html($agent['mobile_number']);?>"><?php esc_html_e('Call', 'finderland');?></a>
                                            <?php endif;?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="ps-section__content">
                            <div class="ps-section__desc">
                                <h4><?php esc_html_e('About', 'finderland');?> <?php echo esc_html($agent['name']);?></h4>
                                <?php the_content();?>
                            </div>
                            <div class="ps-section__bottom">
                                <?php if(!empty($agent['experiences'])):?>
                                    <figure>
                                        <figcaption><?php esc_html_e('Experiences', 'finderland');?></figcaption>
                                        <p><?php echo esc_html($agent['experiences']);?></p>
                                    </figure>
                                <?php endif;?>

                                <?php if(!empty($agent['specialties'])):?>
                                    <figure>
                                        <figcaption><?php esc_html_e('Specialties', 'finderland');?></figcaption>
                                        <p><?php echo esc_html($agent['specialties']);?></p>
                                    </figure>
                                <?php endif;?>
                            </div>
                        </div>
                    </div>
                    <div class="ps-section ps-agent-properties ps-project-listing with-carousel">
                        <?php if (function_exists('finderland_get_template')) { finderland_get_template('template-parts/agent/properties', [ 'agent' => $agent ]);}?>
                    </div>
                    <div class="ps-agent-reviews">
                        <?php if (function_exists('finderland_get_template')) { finderland_get_template('template-parts/agent/comments');}?>
                    </div>
                </div>
                <div class="ps-layout__right">
                    <?php if (function_exists('finderland_get_template')) { finderland_get_template('template-parts/agent/contact', [ 'agent' => $agent ]);}?>
                </div>
            </div>
        </div>
    </div>

</div>