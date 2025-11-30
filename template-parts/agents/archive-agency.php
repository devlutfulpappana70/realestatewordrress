<?php 
$term_id = get_queried_object_id();
$term_image = get_term_meta( $term_id, 'agency_logo', true);
$logo = '';
if(!empty($term_image) && !empty($term_image['url'])){
    $logo = $term_image['url'];
}
$name = single_term_title('', false);
$email = get_term_meta( $term_id, 'agency_email', true);
$mobile_number = get_term_meta( $term_id, 'agency_mobile_number', true);
$website_url = get_term_meta( $term_id, 'agency_website_url', true);
$office_address = get_term_meta( $term_id, 'agency_address', true);
$licenses = get_term_meta( $term_id, 'agency_licenses', true);
$fax_number = get_term_meta( $term_id, 'agency_fax_number', true);
$office_number = get_term_meta( $term_id, 'agency_office_number', true);

$agency_facebook_url = get_term_meta( $term_id, 'agency_facebook_url', true);
$agency_pinterest_url = get_term_meta( $term_id, 'agency_pinterest_url', true);
$agency_skype = get_term_meta( $term_id, 'agency_skype', true);
$agency_linkedin_url = get_term_meta( $term_id, 'agency_linkedin_url', true);
$agency_vimeo_url = get_term_meta( $term_id, 'agency_vimeo_url', true);
$agency_twitter_url = get_term_meta( $term_id, 'agency_twitter_url', true);
$agency_instagram_url = get_term_meta( $term_id, 'agency_instagram_url', true);
$agency_youtube_url = get_term_meta( $term_id, 'agency_youtube_url', true);

$desc = get_term_meta( $term_id, 'agency_des', true);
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
                                <div class="ps-section__image"><?php echo finderland_agency_avatar($logo, $name);?></div>
                            </div>
                            <div class="ps-section__information">
                                <div class="ps-block--agent-information">
                                    <div class="ps-block__top">
                                        <div class="ps-block__top-left">
                                            <h3><?php echo esc_html($name); ?></h3>
                                        </div>
                                    </div>

                                    <div class="ps-block__bottom">
                                        <figure>
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <?php if(!empty($email)):?>
                                                        <p><strong><?php esc_html_e('Email:', 'finderland');?></strong> <?php echo esc_html($email);?></p>
                                                    <?php endif;?>

                                                    <?php if(!empty($mobile_number)):?>
                                                        <p><strong><?php esc_html_e('Mobile:', 'finderland');?></strong> <?php echo esc_html($mobile_number);?></p>
                                                    <?php endif;?>
                                                </div>
                                                <div class="col-sm-6">
                                                    <?php if(!empty($office_number)):?>
                                                        <p><strong><?php esc_html_e('Office Number:', 'finderland');?></strong> <?php echo esc_html($office_number);?></p>
                                                    <?php endif;?>

                                                    <?php if(!empty($fax_number)):?>
                                                        <p><strong><?php esc_html_e('Fax Number:', 'finderland');?></strong> <?php echo esc_html($fax_number);?></p>
                                                    <?php endif;?>
                                                </div>
                                            </div>
                                        </figure>
                                        <figure>
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <?php if(!empty($website_url)):?>
                                                        <p><strong><?php esc_html_e('Website:', 'finderland');?></strong> <?php echo esc_html($website_url);?></p>
                                                    <?php endif;?>
                                                    <?php if(!empty($office_address)):?>
                                                        <p><strong><?php esc_html_e('Address:', 'finderland');?></strong> <?php echo esc_html($office_address);?></p>
                                                    <?php endif;?>
                                                </div>
                                                <div class="col-sm-6">
                                                    <?php if(!empty($licenses)):?>
                                                        <p><strong><?php esc_html_e('License:', 'finderland');?></strong><?php echo esc_html($licenses);?></p>
                                                    <?php endif;?>

                                                    <?php if( 
                                                        !empty($agency_facebook_url) || 
                                                        !empty($agency_pinterest_url) || 
                                                        !empty($agency_skype) || 
                                                        !empty($agency_linkedin_url) || 
                                                        !empty($agency_vimeo_url) || 
                                                        !empty($agency_twitter_url) || 
                                                        !empty($agency_instagram_url) || 
                                                        !empty($agency_youtube_url)
                                                    ):?>
                                                        <p class="ps-block__social-links">
                                                            <strong><?php esc_html_e('Social:', 'finderland');?></strong>

                                                            <?php if(!empty($agency_facebook_url)):?>
                                                                <a target="_blank" href="<?php echo esc_url($agency_facebook_url);?>" class="icon-facebook"><i class="fa fa-facebook-f"></i></a>
                                                            <?php endif;?>

                                                            <?php if(!empty($agency_twitter_url)):?>
                                                                <a target="_blank" href="<?php echo esc_url($agency_twitter_url);?>" class="icon-twitter"><i class="fa fa-twitter"></i></a>
                                                            <?php endif;?>

                                                            <?php if(!empty($agency_instagram_url)):?>
                                                                <a target="_blank" href="<?php echo esc_url($agency_instagram_url);?>" class="icon-instagram"><i class="fa fa-instagram"></i></a>
                                                            <?php endif;?>

                                                            <?php if(!empty($agency_vimeo_url)):?>
                                                                <a target="_blank" href="<?php echo esc_url($agency_vimeo_url);?>" class="icon-vimeo"><i class="fa fa-vimeo"></i></a>
                                                            <?php endif;?>

                                                            <?php if(!empty($agency_youtube_url)):?>
                                                                <a target="_blank" href="<?php echo esc_url($agency_youtube_url);?>" class="icon-youtube"><i class="fa fa-youtube-play"></i></a>
                                                            <?php endif;?>

                                                            <?php if(!empty($agency_linkedin_url)):?>
                                                                <a target="_blank" href="<?php echo esc_url($agency_linkedin_url);?>" class="icon-linkedin"><i class="fa fa-linkedin"></i></a>
                                                            <?php endif;?>

                                                            <?php if(!empty($agency_skype)):?>
                                                                <a target="_blank" href="skype:<?php echo esc_attr($agency_skype);?>?chat" class="icon-skype"><i class="fa fa-skype"></i></a>
                                                            <?php endif;?>
                                                        </p>
                                                    <?php endif;?>
                                                    
                                                </div>
                                            </div>
                                        </figure>
                                        <div class="ps-block__actions">
                                            <?php if(!empty($email)):?>
                                                <a class="ps-btn" href="mailto:<?php echo esc_html($email);?>"><?php esc_html_e('Send Email', 'finderland');?></a>
                                            <?php endif;?>
                                            <?php if(!empty($mobile_number)):?>
                                                <a class="ps-btn ps-btn--gray" href="tel:<?php echo esc_html($mobile_number);?>"><?php esc_html_e('Call', 'finderland');?></a>
                                            <?php endif;?>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="ps-section__content">
                            <div class="ps-section__desc">
                                <?php if(!empty($desc)):?>
                                    <h4><?php esc_html_e('About', 'finderland');?> <?php echo esc_html($name);?></h4>
                                    <?php echo wpautop(wp_kses_post($desc));?>
                                <?php endif;?>
                            </div>
                        </div>
                    </div>
                    <div id="agent-archive" class="ps-agents">
                        <input type="hidden" id="field_agency" name="agency" value="<?php echo esc_attr(get_queried_object()->slug);?>" />
                        <div class="ps-section__top">
                            <p><strong v-text="found_posts"></strong> <?php esc_html_e('Agents Found', 'finderland');?></p>
                        </div>
                        <div class="ps-section__content">
                            <div v-if="loading"><?php get_template_part( 'template-parts/listing/loader' );?></div>
                            <div v-else class="ps-section__items ps-grid" data-columns="5">
                                <?php if (function_exists('finderland_get_template')) {finderland_get_template( 'template-parts/agents/item');}?>
                            </div>
                        </div>

                        <div class="ps-section__bottom" v-if="parseInt(totalPages) > 1">
                            <div class="infinite" v-if="pagination === 'infinite'">
                                <vue-eternal-loading :load="infiniteHandler"><?php get_template_part( 'template-parts/listing/infinite-slot' );?></vue-eternal-loading>
                            </div>
                            <ul v-else class="ps-pagination">
                                <li v-bind:class = "(isInFirstPage) ? 'page-item disabled' : 'page-item'"><a @click="onClickFirstPage" class="page-link"><i class="lnil lnil-chevron-left"></i></a></li>
                                <li v-for="page in pages" :key="page.name" v-bind:class = "(page.isDisabled) ? 'page-item active' : 'page-item'">
                                    <a class="page-link" @click="onClickPage(page.name)" href="javascript:;" v-text="page.name"></a>
                                </li>
                                <li v-bind:class = "(isInLastPage) ? 'page-item disabled' : 'page-item'"><a @click="onClickLastPage" class="page-link"><i class="lnil lnil-chevron-right"></i></a></li>
                            </ul>
                        </div>

                    </div>
                </div>
                <div class="ps-layout__right">
                    <?php if (function_exists('finderland_get_template')) { finderland_get_template('template-parts/agents/contact', [ 'id' => $term_id, 'mobile_number' => $mobile_number ]);}?>
                </div>
            </div>
        </div>
    </div>
</div>