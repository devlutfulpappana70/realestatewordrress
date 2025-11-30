<?php
$advanceSearch = finderland_get_option('enable_advanced_search_form', '1');
$keyword = isset($_GET['keyword']) ? finderland_clean(wp_unslash($_GET['keyword'])) : '';
$fields = finderland_get_option('search_fields', []);
?>
<div class="ps-dialog ps-dialog--search" id="search-extra-dialog">
    <div class="ps-dialog__wrapper">
        <form class="ps-form--projects-search ps-form--projects-search-extra" method="get" autocomplete="off" action="<?php echo esc_url(finderland_get_search_template_link());?>">
            <div class="ps-form__top">
                <?php 
                if (function_exists('finderland_get_template')) { 
                    foreach($fields as $key => $field){
                        if($field == 'property_status'){
                            finderland_get_template( "template-parts/search/fields/{$field}", [ 'class' => '', 'searchForm' => 'modal_' ] );
                        }
                    }
                }
                ?>
            </div>
            <div class="ps-form__extra">
                <div class="ps-form__fields">
                    <div class="ps-form__block">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-6">
                                <div class="form-group">
                                    <div class="ps-form underline with-icon"><i class="lnil lnil-map-marker ps-form__icon"></i>
                                        <input class="field_keyword search-keyword form-control" name="keyword" value="<?php echo esc_attr($keyword);?>" type="text" placeholder="<?php esc_attr_e('Search for city, neighborhood, zipcode ...', 'finderland');?>" />
                                    </div>
                                </div>
                            </div>
                            <?php 
                            if (function_exists('finderland_get_template')) { 
                                foreach($fields as $key => $field){
                                    if($key != 'sort_order' && $field != 'property_status' && $field != 'keyword'){
                                        finderland_get_template( "template-parts/search/fields/{$field}", 
                                            [ 
                                                'class' => 'col-lg-3 col-md-6 col-6' ,
                                                'searchForm' => 'modal_'
                                            ] 
                                        );
                                    }
                                }
                            }
                            ?>
                        </div>
                    </div>

                    <?php 
                    $advanceFields = finderland_get_option('advance_search_fields');
                    if(!empty($advanceFields) && count($advanceFields) > 0):
                    ?>
                        <div class="ps-form__block">
                            <div class="row">
                                <?php 
                                    if (function_exists('finderland_get_template')) { 
                                        foreach($advanceFields as $key => $field){
                                            if($key != 'sort_order' && $field != 'property_feature' && $field != 'property_size' && $field != 'property_price'){
                                                finderland_get_template(
                                                    "template-parts/search/fields/{$field}", 
                                                    [
                                                        'class' => 'col-lg-3 col-md-6 col-6',
                                                        'searchForm' => 'modal_'
                                                    ]
                                                );
                                            }
                                        }
                                    }
                                ?>
                            </div>
                        </div>

                        <div class="ps-form__block">
                            <div class="row">
                                <?php 
                                    if (function_exists('finderland_get_template')) { 
                                        foreach($advanceFields as $key => $field){
                                            if($field == 'property_size' || $field == 'property_price'){
                                                finderland_get_template(
                                                    "template-parts/search/fields/{$field}", 
                                                    [
                                                        'class' => 'col-md-6 col-12',
                                                        'searchForm' => 'modal_'
                                                    ]
                                                );
                                            }
                                        }
                                    }
                                ?>
                            </div>
                        </div>

                        <div class="ps-form__block">
                            <?php 
                                if (function_exists('finderland_get_template')) { 
                                    foreach($advanceFields as $key => $field){
                                        if($field == 'property_feature'){
                                            finderland_get_template(
                                                "template-parts/search/fields/{$field}", 
                                                [
                                                    'class' => 'col-md-6 col-12',
                                                    'searchForm' => 'modal_'
                                                ]
                                            );
                                        }
                                    }
                                }
                            ?>
                        </div>
                    <?php endif;?>

                </div>
                <div class="ps-form__actions">
                    <div class="row">
                        <div class="col-md-3 col-sm-6">
                            <button class="ps-btn ps-btn--fullwidth ps-btn--gray" id="close-search-extra"><?php esc_html_e('Cancel', 'finderland');?></button>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <button class="ps-btn ps-btn--fullwidth ps-btn--gray" type="reset"><?php esc_html_e('Reset', 'finderland');?></button>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <button class="ps-btn ps-btn--fullwidth" type="submit"><?php esc_html_e('Search', 'finderland');?></button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>