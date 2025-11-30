<?php 
$fields = finderland_get_option('search_fields', []);
if(count($fields) > 0):
    $advanceSearch = finderland_get_option('enable_advanced_search_form', '1');
    ?>
    <div class="ps-search__advanced ps-search__advanced-nav">
        <form class="ps-form--projects-search search-form-js" method="get" autocomplete="off" action="<?php echo esc_url(finderland_get_search_template_link());?>">
            <div class="ps-form__top <?php if(isset($fields['property_status'])){echo 'has-status';}else{echo 'no-status';}?>">
                
                <div class="ps-form__top-left">
                    <?php 
                    if (function_exists('finderland_get_template')) { 
                        foreach($fields as $key => $field){
                            if($field == 'property_status'){
                                finderland_get_template( "template-parts/search/fields/{$field}", [ 'class' => '' ] );
                            }
                        }
                    }
                    ?>
                </div>

                <div class="ps-form__top-right">
                    <div class="ps-form__items">
                        <?php 
                        if (function_exists('finderland_get_template')) { 
                            foreach($fields as $key => $field){
                                if($key != 'sort_order' && $field != 'property_status'){
                                    finderland_get_template( "template-parts/search/fields/{$field}", [ 'class' => '' ] );
                                }
                            }
                        }
                        ?>
                    </div>
                    <div class="ps-form__actions">
                        <?php if($advanceSearch):?>
                            <a class="ps-form__toggle ps-btn ps-btn--gray ps-form__toggle-btn" href="#">
                                <?php esc_html_e('Advance Search', 'finderland');?><i class="lnil lnil-chevron-down"></i>
                            </a>
                        <?php endif;?>
                        <button type="submit" class="ps-btn btn-search"><?php esc_html_e('Search', 'finderland');?></button>
                        
                    </div>
                
                </div>
            </div>

            <?php if($advanceSearch):?>
                <div class="ps-form__bottom">
                    <div class="ps-form__block">
                        <div class="row">
                            <?php 
                                $advanceFields = finderland_get_option('advance_search_fields');
                                if(count($advanceFields) > 0):
                                    if (function_exists('finderland_get_template')) { 
                                        foreach($advanceFields as $key => $field){
                                            if($key != 'sort_order'){
                                                finderland_get_template(
                                                    "template-parts/search/fields/{$field}", 
                                                    [
                                                        'class' => ($field == 'property_size' || $field == 'property_price') ? 'col-md-6 col-12' : 'col-lg-3 col-md-6 col-6'
                                                    ]
                                                );
                                            }
                                        }
                                    }
                                endif;
                            ?>
                        </div>
                    </div>
                    <div class="ps-form__submit">
                        <button type="button" class="ps-btn btn-search-reset"><?php esc_html_e('Reset All', 'finderland');?></button>
                    </div>
                </div>
            <?php endif;?>
        </form>
    </div>
<?php endif;?>