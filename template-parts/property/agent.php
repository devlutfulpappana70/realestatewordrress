<?php
$agent = $property->get_agent();
if($agent):
    $avatar = get_template_directory_uri() . '/assets/images/avatar.png';
    $image_id = $agent->get_image_id();
    if($image_id){
        $img_url = wp_get_attachment_image_src( $image_id, 'finderland_90x80' );
        if(!empty($img_url)){
            $avatar = $img_url[0];
        }
    }
?>
    <aside class="ps-widget ps-widget--project">
        <h4 class="ps-widget__heading"><?php esc_html_e('Agent Information', 'finderland');?></h4>
        <div class="ps-widget__content">
            <div class="ps-block--agent-quick-info">
                <div class="ps-block__thumbnail">
                    <div class="ps-block__image">
                        <a href="<?php echo esc_url($agent->get_permalink());?>">
                            <img class="finderland-lazy rounded" src="data:image/png;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="<?php echo esc_url($avatar);?>" alt="<?php echo esc_attr($agent->get_name());?>">
                        </a>
                    </div>
                </div>
                <div class="ps-block__wrapper">
                    <div class="ps-block__top">
                        <h4><?php echo esc_html($agent->get_name());?></h4>
                        <p><?php echo esc_html($agent->get_phone());?></p>
                    </div><a class="ps-block__link" href="<?php echo esc_url($agent->get_permalink());?>"><?php esc_html_e('View listings', 'finderland');?></a>
                </div>
            </div>
            <div id="property-agent-form" class="agent-form">
                <form @submit="submitFormPropertyAgent" class="ps-form--agent-contact" method="post">
                    <div class="ps-form__content">
                        <input type="hidden" name="property_id" value="<?php echo esc_attr($property->get_property_identity());?>"/>
                        <input type="hidden" name="property_title" value="<?php echo esc_attr($property->get_title());?>"/>
                        <input type="hidden" name="property_permalink" value="<?php echo esc_attr(get_permalink($property->get_ID()));?>"/>
                        <input type="hidden" name="agent_id" value="<?php echo esc_attr($property->get_agent_id());?>"/>
                        <input type="hidden" name="agent_type" value="<?php echo esc_attr($property->get_agent_type());?>">

                        <div class="form-group">
                            <div class="ps-form underline">
                                <input v-model="name" type="text" name="schedule_name" class="form-control"/>
                                <label><?php esc_html_e('Your Name', 'finderland');?> <span class="required">*</span></label>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="ps-form underline">
                            <input v-model="phone" type="text" name="schedule_phone" class="form-control"/>
                                <label><?php esc_html_e('Your Phone Number', 'finderland');?> <span class="required">*</span></label>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="ps-form underline">
                                <input v-model="email" type="text" name="schedule_email" class="form-control"/>
                                <label><?php esc_html_e('Emaill Address', 'finderland');?> <span class="required">*</span></label>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="ps-form text-area underline">
                                <textarea v-model="message" class="ps-form form-control underline" name="message" rows="4"></textarea>
                                <label><?php esc_html_e('Enter your message here', 'finderland');?></label>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="ps-form select underline">
                                <select v-model="type_tour" name="type_tour" class="form-control" data-placeholder="<?php esc_attr_e('Select Type', 'finderland');?>">
                                    <option value=""><?php esc_html_e('Select Type', 'finderland');?></option>
                                    <option value="<?php esc_attr_e('I\'m a buyer', 'finderland');?>"><?php esc_html_e('I\'m a buyer', 'finderland');?></option>
                                    <option value="<?php esc_attr_e('I\'m a tennant', 'finderland');?>"><?php esc_html_e('I\'m a tennant', 'finderland');?></option>
                                    <option value="<?php esc_attr_e('I\'m an agent', 'finderland');?>"><?php esc_html_e('I\'m an agent', 'finderland');?></option>
                                    <option value="<?php esc_attr_e('Other', 'finderland');?>"><?php esc_html_e('Other', 'finderland');?></option>
                                </select>
                                <i class="lnil lnil-chevron-down"></i>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="ps-checkbox">
                                <input v-model="privacy_policy" id="agree_privacy_policy" type="checkbox" name="privacy_policy">
                                <label for="agree_privacy_policy"><?php finderland_terms_of_use();?></label>
                            </div>
                        </div>
                    </div>
                    <div class="ps-form__bottom">
                        <button type="submit" class="ps-btn"><span class="btn-loader" v-if="loading"><i class="fa fa-spinner fa-spin"></i></span> <?php esc_html_e('Submit', 'finderland');?></button>
                        <a target="_blank" href="https://api.whatsapp.com/send?phone=<?php echo esc_html($agent->get_phone());?>&text=<?php echo esc_html($property->get_title());?>&<?php echo esc_url(get_permalink($property->get_ID()));?>" class="ps-btn ps-btn--gray"><?php esc_html_e( 'WhatsApp', 'finderland' );?></a>
                    </div>

                    <div class="row mt-10" v-if="successMsg.length > 0 || errors.length > 0">
                        <div class="col-sm-12 col-xs-12" v-if="errors.length > 0">
                            <div class="form-group alert alert-danger" role="alert">
                                <h4 class="alert-heading"><?php esc_html_e('Please correct the following error(s):', 'finderland');?></h4>
                                <hr>
                                <ul><li v-for="error in errors" v-text="error"></li></ul>
                            </div>
                        </div>
                        <div class="col-sm-12 col-xs-12" v-if="successMsg.length > 0">
                            <div class="form-group alert alert-success" role="alert">
                                <p v-for="s in successMsg" v-text="s"></p>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </aside>
<?php endif;?>