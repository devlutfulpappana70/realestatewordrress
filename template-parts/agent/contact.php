<div id="property-agent-form">
    <form class="ps-form--agent-contact" @submit="submitFormPropertyAgent" method="post">
        <input type="hidden" name="agent_id" value="<?php echo esc_attr(get_the_ID());?>"/>
        <div class="ps-form__top">
            <h3><?php esc_html_e('Contact Agent', 'finderland');?></h3>
        </div>
        <div class="ps-form__content">
            <div class="form-group">
                <div class="ps-form underline">
                    <input v-model="name" type="text" name="schedule_name" class="form-control"/>
                    <label><?php esc_html_e('Your Name', 'finderland');?> <span class="required">*</span></label>
                </div>
            </div>
            <div class="form-group">
                <div class="ps-form underline">
                    <input v-model="phone" type="text" name="schedule_phone" class="form-control"/>
                    <label><?php esc_html_e('Your Phone Number', 'finderland');?>
                </div>
            </div>
            <div class="form-group">
                <div class="ps-form underline">
                    <input v-model="email" type="text" name="schedule_email" class="form-control"/>
                    <label><?php esc_html_e('Your Email', 'finderland');?> <span class="required">*</span></label>
                </div>
            </div>
            <div class="form-group">
                <div class="ps-form text-area underline">
                    <textarea v-model="message" class="ps-form form-control underline" name="message" rows="4"></textarea>
                    <label><?php esc_html_e('Your message', 'finderland');?></label>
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
                    </select><i class="lnil lnil-chevron-down"></i>
                </div>
            </div>
            <div class="form-group">
                <div class="ps-checkbox">
                    <input id="contact-agree-term" v-model="privacy_policy" class="form-control" type="checkbox" name="privacy_policy">
                    <label for="contact-agree-term"><?php finderland_terms_of_use();?></label>
                </div>
            </div>
        </div>
        <div class="ps-form__bottom">
            <button type="submit" class="ps-btn">
                <span class="btn-loader" v-if="loading"><i class="fa fa-spinner fa-spin"></i></span> <?php esc_html_e('Send Message', 'finderland');?>
            </button>
            <?php if(!empty($agent['mobile_number'])):?>
                <a target="_blank" href="https://api.whatsapp.com/send?phone=<?php echo esc_html($agent['mobile_number']);?>&text=" class="ps-btn ps-btn--gray"><?php esc_html_e( 'WhatsApp', 'finderland' );?></a>
            <?php endif;?>
        </div>
        <div class="row mt-10" v-if="errors.length > 0 || successMsg.length > 0">
            <div class="col-sm-12 col-xs-12" v-if="errors.length">
                <div class="form-group alert alert-danger" role="alert">
                    <h4 class="alert-heading"><?php esc_html_e('Please correct the following error(s):', 'finderland');?></h4>
                    <hr>
                    <ul><li v-for="error in errors" v-text="error"></li></ul>
                </div>
            </div>
            <div class="col-sm-12 col-xs-12" v-if="successMsg.length">
                <div class="form-group alert alert-success" role="alert">
                    <p v-for="s in successMsg" v-text="s"></p>
                </div>
            </div>
        </div>
    </form>
</div>