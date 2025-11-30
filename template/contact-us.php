<?php
/**
 * Template Name: Finderland - Contact Us
 */
get_header();

$offices = finderland_get_option('contact_offices');
$phone = finderland_get_option('phone');
$fax = finderland_get_option('fax');
$email = finderland_get_option('email');
$email_press = finderland_get_option('email_press');
$email_career = finderland_get_option('email_career');
$help_center_page_id = finderland_get_option('help_center_page_id');
?>
    <div class="ps-page--inner" id="contact-us">
        <div class="container">
            <div class="ps-page__header">
                <?php finderland_breadcrumbs();?>
            </div>
        </div>
        <div class="ps-page__content">
            <div class="ps-contact-map">
                <div class="container">
                    <div class="ps-section__map"><div id="map-contact-us"></div></div>
                </div>
                <div class="container">
                    <div class="ps-section__information">
                        <h3><?php echo esc_html(finderland_get_option('contact_address_heading', esc_html__('How Can We Help?', 'finderland')));?></h3>
                        <h5><?php echo esc_html(finderland_get_option('contact_address_subheading', esc_html__('Headquarter', 'finderland')));?></h5>
                        <div class="row">
                            <div class="col-sm-4 col-6">
                                <?php if(!empty($email)):?>
                                    <p>
                                        <?php echo esc_html(finderland_get_option('email_work_title', esc_html__('For work:', 'finderland')));?>
                                        <strong><a href="mailto:<?php echo esc_attr($email);?>"> <?php echo esc_html($email);?></a></strong>
                                    </p>
                                <?php endif;?>

                                <?php if(!empty($email_press)):?>
                                    <p>
                                        <?php echo esc_html(finderland_get_option('email_press_title', esc_html__('For press:', 'finderland')));?>
                                        <strong><a href="mailto:<?php echo esc_attr($email_press);?>"> <?php echo esc_html($email_press);?></a></strong>
                                    </p>
                                <?php endif;?>

                                <?php if(!empty($email_career)):?>
                                    <p>
                                        <?php echo esc_html(finderland_get_option('email_career_title', esc_html__('For career:', 'finderland')));?>
                                        <strong><a href="mailto:<?php echo esc_attr($email_career);?>"> <?php echo esc_html($email_career);?></a></strong>
                                    </p>
                                <?php endif;?>

                            </div>
                            <div class="col-sm-4 col-6">
                                <?php if(!empty($phone)):?>
                                    <p>
                                        <?php esc_html_e('Tel:', 'finderland');?>
                                        <strong><?php echo esc_html($phone);?></strong>
                                    </p>
                                <?php endif;?>

                                <?php if(!empty($fax)):?>
                                    <p>
                                        <?php esc_html_e('Fax:', 'finderland');?>
                                        <strong><?php echo esc_html($fax);?></strong>
                                    </p>
                                <?php endif;?>
                            </div>
                            <div class="col-sm-4 col-6">
                                <?php if(!empty($help_center_page_id)):?>
                                    <a class="ps-section__link" href="<?php echo esc_url(get_permalink($help_center_page_id));?>">
                                        <?php echo esc_html(finderland_get_option('help_center_title', esc_html__('Visit the Finderland Help Center', 'finderland')));?>
                                    </a>
                                <?php endif;?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="ps-contact-information">
                <div class="container">
                    <div class="row">

                        <?php if(!empty($offices)):?>
                            <div class="col-md-6 col-12">
                                <div class="ps-block--contact-offices">
                                    <div class="ps-block__header">
                                        <h4 class="ps-block__heading"><?php echo esc_html(finderland_get_option('contact_offices_heading', esc_html__('Our Offices', 'finderland')));?></h4>
                                    </div>
                                    <div class="ps-block__content">
                                        <div class="ps-block__columns">

                                            <?php foreach($offices as $office):?>
                                                <div class="ps-block__column">
                                                    <figure class="ps-block__item">

                                                        <?php if(!empty($office['name'])):?>
                                                            <figcaption><?php echo esc_html($office['name']);?></figcaption>
                                                        <?php endif;?>

                                                        <p>
                                                            <?php if(!empty($office['address'])):?>
                                                                <span><?php echo esc_html($office['address']);?></span>
                                                            <?php endif;?>

                                                            <?php if(!empty($office['phone'])):?>
                                                                <span><?php echo esc_html($office['phone']);?></span>
                                                            <?php endif;?>

                                                            <?php if(!empty($office['email'])):?>
                                                                <span><a href="mailto:<?php echo esc_attr($office['email']);?>"><?php echo esc_html($office['email']);?></a></span>
                                                            <?php endif;?>
                                                        </p>
                                                    </figure>
                                                </div>
                                            <?php endforeach;?>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif;?>

                        <div id="contact-us-form" class="col-md-6 col-12">
                            <form @submit="submitForm" class="ps-form--contact-us" method="post">
                                <div class="ps-form__top">
                                    <h3 class="ps-form__heading"><?php echo esc_html(finderland_get_option('contact_form_heading', esc_html__('Get in touch', 'finderland')));?></h3>
                                </div>
                                <div class="ps-form__content">
                                    <div class="form-group">
                                        <div class="ps-form underline">
                                            <input v-model="subject" name="subject" id="subject" class="form-control" type="text" placeholder=" "/>
                                            <label for="subject"><?php echo esc_html(finderland_get_option('contact_form_subject', esc_html__('Subject', 'finderland')));?></label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="ps-form text-area underline">
                                            <textarea v-model="message" name="message" id="message" class="ps-form form-control underline" rows="4" placeholder=" "></textarea>
                                            <label for="message"><?php echo esc_html(finderland_get_option('contact_form_message', esc_html__('Enter your message here...', 'finderland')));?> <span class="required">*</span></label>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 col-sm-12 col-12">
                                            <div class="form-group">
                                                <div class="ps-form underline">
                                                    <input v-model="name" name="name" id="name" class="form-control" type="text" placeholder=" "/>
                                                    <label for="name"><?php echo esc_html(finderland_get_option('contact_form_name', esc_html__('Your name', 'finderland')));?> <span class="required">*</span></label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-12 col-12">
                                            <div class="form-group">
                                                <div class="ps-form underline">
                                                    <input v-model="email" name="email" id="email" class="form-control" type="text" placeholder=" " />
                                                    <label for="email"><?php echo esc_html(finderland_get_option('contact_form_email', esc_html__('Your email', 'finderland')));?> <span class="required">*</span></label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-12 col-12">
                                            <div class="form-group">
                                                <div class="ps-form underline">
                                                    <input v-model="phone" name="phone" id="phone" class="form-control" type="text" placeholder=" " />
                                                    <label for="phone"><?php echo esc_html(finderland_get_option('contact_form_phone', esc_html__('Phone number', 'finderland')));?></label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="ps-form__bottom">
                                    <button type="submit" class="ps-btn schedule_contact_form">
                                        <span class="btn-loader" v-if="loading"><i class="fa fa-spinner fa-spin"></i></span> <?php echo esc_html(finderland_get_option('contact_form_submit', esc_html__('Send your message', 'finderland')));?>
                                    </button>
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
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php get_footer();?>