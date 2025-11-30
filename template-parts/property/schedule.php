<div id="property-schedule" class="ps-project__block ps-property__schedule">
    <h3 class="ps-project__heading"><?php esc_html_e('Schedule A Tour', 'finderland');?></h3>
    <form @submit="submitFormSchedule" class="ps-form--project-schedule-tour" method="post">
        <div class="ps-form__fields">
            <input type="hidden" name="property_id" value="<?php echo esc_attr($property->get_ID());?>"/>
            <input type="hidden" name="property_title" value="<?php echo esc_attr($property->get_title());?>"/>
            <input type="hidden" name="property_permalink" value="<?php echo esc_attr(get_permalink($property->get_ID()));?>"/>
            <input type="hidden" name="agent_id" value="<?php echo esc_attr($property->get_agent_id());?>"/>
            <input type="hidden" name="agent_type" value="<?php echo esc_attr($property->get_agent_type());?>">

            <div class="row">
                <div class="col-md-4 col-sm-6 col-12">
                    <div class="form-group">
                        <div class="ps-form underline select">
                            <select v-model="type_tour" name="type_tour" id="type_tour" class="form-control" data-placeholder="<?php esc_attr_e('Select Type Tour', 'finderland');?>">
                                <option value=""><?php esc_html_e('Select Type Tour', 'finderland');?></option>
                                <option value="<?php esc_attr_e('In Person', 'finderland');?>"><?php esc_html_e('In Person', 'finderland');?></option>
                                <option value="<?php esc_attr_e('Video Chat', 'finderland');?>"><?php esc_html_e('Video Chat', 'finderland');?></option>
                            </select><i class="ps-form__icon lnil lnil-chevron-down ps-form__select-toggle"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 col-12">
                    <div class="form-group">
                        <div class="ps-form underline with-icon"><i class="ps-form__icon lnil lnil-calender-alt-1"></i>
                            <input v-model="date" type="text" name="schedule_date" id="schedule_date" class="ps-datepicker form-control" placeholder="<?php esc_attr_e('Select Date', 'finderland');?>"/>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 col-12">
                    <div class="form-group">
                        <div class="ps-form underline select with-icon"><i class="ps-form__icon lnil lnil-timer"></i>
                            <select v-model="time" name="schedule_time" id="schedule_time" class="form-control">
                                <option value=""><?php esc_html_e('Select Time', 'finderland');?></option>
                                <option value="<?php esc_attr_e('09:00 am', 'finderland');?>"><?php esc_html_e('09:00 am', 'finderland');?></option>
                                <option value="<?php esc_attr_e('10:00 am', 'finderland');?>"><?php esc_html_e('10:00 am', 'finderland');?></option>
                                <option value="<?php esc_attr_e('10:15 pm', 'finderland');?>"><?php esc_html_e('10:15 pm', 'finderland');?></option>
                                <option value="<?php esc_attr_e('10:30 pm', 'finderland');?>"><?php esc_html_e('10:30 pm', 'finderland');?></option>
                                <option value="<?php esc_attr_e('12:00 pm', 'finderland');?>"><?php esc_html_e('12:00 pm', 'finderland');?></option>
                                <option value="<?php esc_attr_e('12:15 pm', 'finderland');?>"><?php esc_html_e('12:15 pm', 'finderland');?></option>
                                <option value="<?php esc_attr_e('12:30 pm', 'finderland');?>"><?php esc_html_e('12:30 pm', 'finderland');?></option>
                                <option value="<?php esc_attr_e('12:45 pm', 'finderland');?>"><?php esc_html_e('12:45 pm', 'finderland');?></option>
                                <option value="<?php esc_attr_e('01:00 pm', 'finderland');?>"><?php esc_html_e('01:00 pm', 'finderland');?></option>
                                <option value="<?php esc_attr_e('01:15 pm', 'finderland');?>"><?php esc_html_e('01:15 pm', 'finderland');?></option>
                                <option value="<?php esc_attr_e('01:30 pm', 'finderland');?>"><?php esc_html_e('01:30 pm', 'finderland');?></option>
                                <option value="<?php esc_attr_e('01:45 pm', 'finderland');?>"><?php esc_html_e('01:45 pm', 'finderland');?></option>
                                <option value="<?php esc_attr_e('02:00 pm', 'finderland');?>"><?php esc_html_e('02:00 pm', 'finderland');?></option>
                                <option value="<?php esc_attr_e('05:00 pm', 'finderland');?>"><?php esc_html_e('05:00 pm', 'finderland');?></option>    
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 col-12">
                    <div class="form-group">
                        <div class="ps-form underline with-icon"><i class="ps-form__icon lnil lnil-user"></i>
                            <input v-model="name" type="text" name="schedule_name" id="schedule_name" class="form-control" placeholder="<?php esc_attr_e('Name', 'finderland');?>"/>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 col-12">
                    <div class="form-group">
                        <div class="ps-form underline with-icon"><i class="ps-form__icon lnil lnil-mobile-alt-2"></i>
                            <input v-model="phone" type="text" name="schedule_phone" id="schedule_phone" class="form-control" placeholder="<?php esc_attr_e('Phone', 'finderland');?>"/>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 col-12">
                    <div class="form-group">
                        <div class="ps-form underline with-icon"><i class="ps-form__icon lnil lnil-envelope"></i>
                            <input v-model="email" type="text" name="schedule_email" id="schedule_email" class="form-control" placeholder="<?php esc_attr_e('Emaill Address', 'finderland');?>"/>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <div class="ps-form text-area underline">
                    <textarea v-model="message" class="ps-form form-control underline" name="message" id="message" rows="6"></textarea>
                    <label><?php esc_html_e('Your message', 'finderland');?></label>
                </div>
            </div>

            <div class="form-group">
                <div class="ps-checkbox">
                    <input v-model="privacy_policy"  id="agree-term" class="form-control" type="checkbox" name="privacy_policy">
                    <label for="agree-term"><?php finderland_terms_of_use();?></label>
                </div>
            </div>

            <div class="form-group">
                <button type="submit" class="schedule_contact_form ps-btn btn-secondary btn-sm-full-width">
                    <span class="btn-loader" v-if="loading"><i class="fa fa-spinner fa-spin"></i></span> <?php esc_html_e('Submit A Tour Request', 'finderland');?>
                </button>
            </div>
            
            <div class="row" v-if="errors.length > 0 || successMsg.length > 0">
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
    </form>
</div>