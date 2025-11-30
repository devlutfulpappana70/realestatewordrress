<div id="career-form">
    <form @submit="submitFormCareer" enctype="multipart/form-data" method="post">
        <div class="ps-block__bottom">
            <div class="ps-form--join-us">
                <div class="ps-form__top">
                    <h3><?php esc_html_e('Join Us Now', 'finderland');?></h3>
                </div>
                <div class="ps-form__content">
                    <div class="row">
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <div class="ps-form">
                                    <input v-model="name" class="form-control" type="text" />
                                    <label><?php esc_html_e('Your name', 'finderland');?> <span class="required">*</span></label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <div class="ps-form">
                                    <input v-model="phone" class="form-control" type="text" />
                                    <label><?php esc_html_e('Your Phone Number', 'finderland');?> <span class="required">*</span></label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <div class="form-group">
                                    <div class="ps-form">
                                        <input v-model="email" class="form-control" type="text" />
                                        <label><?php esc_html_e('Your Email', 'finderland');?> <span class="required">*</span></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <div class="form-group">
                                    <div class="ps-form">
                                        <input v-model="job" id="job_name" class="form-control" type="text" data-value="<?php the_title();?>"/>
                                        <label><?php esc_html_e('Job Name', 'finderland');?> <span class="required">*</span></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="ps-form text-area">
                            <textarea v-model="message" class="ps-form form-control" rows="4"></textarea>
                            <label><?php esc_html_e('Cover Letter', 'finderland');?> <span class="required">*</span></label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label><?php esc_html_e('Your resume', 'finderland');?></label>
                        <input type="file" class="files-data" name="resumefile" id="applyresume" accept="application/pdf,application/msword,image/jpeg,image/png,application/vnd.openxmlformats-officedocument.wordprocessingml.document" />
                    </div>
                    <div class="form-group">
                        <div class="ps-checkbox">
                            <input v-model="privacy_policy" class="form-control" type="checkbox" id="agree-term-career" name="agree"/>
                            <label for="agree-term-career"><?php finderland_terms_of_use();?></label>
                        </div>
                    </div>
                </div>
                <div class="ps-form__bottom">
                    <button class="ps-btn schedule_contact_form" type="submit">
                        <span class="btn-loader" v-if="loading"><i class="fa fa-spinner fa-spin"></i></span> <?php esc_html_e('Apply Now', 'finderland');?>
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
            </div>
        </div>
    </form>
</div>