<aside class="ps-widget ps-widget--project ps-widget--project--caculate">
    <h4 class="ps-widget__heading"><?php esc_html_e('Mortgage Calculator', 'finderland');?></h4>
    <div class="ps-widget__content">
        <div id="mortgage-calculator-form">
            <div class="ps-block--mortgage-chart">
                <div class="ps-block__left">
                    <div class="ps-block__chart">
                        <div id="mortgage-chart"></div>
                        <div class="ps-block__chart-stat"><strong id="m_monthly_val"></strong><span><?php esc_html_e('Monthly', 'finderland');?></span></div>
                    </div>
                </div>
                <div class="ps-block__right">
                    <p class="ps-block__item blue stats-data-1"><span><?php esc_html_e('Principal & Interest', 'finderland');?></span><strong id="principal_interest_val"></strong></p>
                    <p class="ps-block__item blue stats-data-2"><span><?php esc_html_e('Property Tax', 'finderland');?></span><strong id="property_tax_val"></strong></p>
                    <p class="ps-block__item blue stats-data-3"><span><?php esc_html_e('Home Insurance', 'finderland');?></span><strong id="home_insurance_val"></strong></p>
                    <p class="ps-block__item blue stats-data-4"><span><?php esc_html_e('PMI', 'finderland');?></span><strong id="pmi_val"></strong></p>
                </div>
            </div>

            <div class="ps-form--mortgage_caculator">
                <div class="ps-form__fields">
                    <div class="form-group">
                        <div class="ps-form underline with-icon">
                            <input type="text" id="total_amount" name="total_amount" class="form-control" value="<?php echo esc_html($property->get_price_number());?>"/>
                            <label for="total_amount"><?php esc_html_e('Total amount', 'finderland');?></label><i class="ps-form__icon"><?php echo esc_html(finderland_get_option('currency_sign'));?></i>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="ps-form underline with-icon">
                            <input type="text" id="down_payment" name="down_payment" class="form-control" value="<?php echo esc_html($property->get_down_payment());?>"/>
                            <label for="down_payment"><?php esc_html_e('Down Payment', 'finderland');?></label><i class="ps-form__icon"><?php echo esc_html(finderland_get_option('currency_sign'));?></i>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="ps-form underline with-icon">
                            <input type="text" id="interest_rate" name="interest_rate" class="form-control" value="<?php echo esc_attr(finderland_get_option('mcal_interest_rate', '3.5')); ?>"/>
                            <label for="interest_rate"><?php esc_html_e('Interest Rate', 'finderland');?></label><i class="ps-form__icon">%</i>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="ps-form underline with-icon">
                            <input type="text" id="loan_term" name="loan_term" class="form-control" value="<?php echo esc_attr(finderland_get_option('mcal_terms', 12)); ?>"/>
                            <label for="loan_term"><?php esc_html_e('Loan Terms (Years)', 'finderland');?></label><i class="ps-form__icon ln-calendar-full"></i>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="ps-form underline with-icon">
                            <input type="text" id="property_tax" name="property_tax" class="form-control" value="<?php echo esc_attr(finderland_get_option('mcal_prop_tax', 3000)); ?>"/>
                            <label for="property_tax"><?php esc_html_e('Property Tax', 'finderland');?></label><i class="ps-form__icon"><?php echo esc_html(finderland_get_option('currency_sign'));?></i>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="ps-form underline with-icon">
                            <input type="text" id="home_insurance" name="home_insurance" class="form-control" value="<?php echo esc_attr(finderland_get_option('mcal_hi', 1000)); ?>"/>
                            <label for="home_insurance"><?php esc_html_e('Home Insurance', 'finderland');?></label><i class="ps-form__icon"><?php echo esc_html(finderland_get_option('currency_sign'));?></i>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="ps-form underline with-icon">
                        <input type="text" id="pmi" name="pmi" class="form-control" value="<?php echo esc_attr(finderland_get_option('mcal_pmi', 1000)); ?>"/>
                            <label for="pmi"><?php esc_html_e('PMI', 'finderland');?></label><i class="ps-form__icon"><?php echo esc_html(finderland_get_option('currency_sign'));?></i>
                        </div>
                    </div>
                </div>
                <div class="ps-form__bottom">
                    <button id="calculate_loan" class="ps-btn ps-btn--fullwidth"><?php esc_html_e('Calculate', 'finderland');?></button>
                </div>
            </div>
        </div>
    </div>
</div>