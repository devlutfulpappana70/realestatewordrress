<?php 
if(function_exists('finderland_get_terms')){
    $property_features = finderland_get_terms('flre_property_feature');
    if (is_array($property_features) && count($property_features) > 0) {
        $request_features = isset($_GET['feature']) ? finderland_clean(wp_unslash($_GET['feature'])) : [];
        if(!is_array($request_features)){
            $request_features = [];
        }

        $searchForm = isset($searchForm) ? $searchForm : '';
        ?>
        <div class="col-md-12 col-12">
            <div class="features-list-wrap ps-form__features">
                <p><a class="btn-features-list" data-toggle="collapse" href="#advance-search-features-list"><?php esc_html_e('Other Features', 'finderland');?> <i class="lnil lnil-minus"></i></a></p>
                <div id="advance-search-features-list" class="collapse show">
                    <div class="ps-form__feature-items">
                        <?php foreach ($property_features as $term) {?>
                            <?php 
                                $selected = '';
                                if (!empty($request_features) && in_array($term['slug'], $request_features)) {
                                    $selected = ' checked';
                                }

                                $id = "{$searchForm}search_feature_" . esc_attr($term['term_id']);
                            ?>
                            <div class="ps-form__item">
                                <div class="ps-checkbox">
                                    <input class="form-control" id="<?php echo esc_attr($id);?>" name="feature[]" type="checkbox" value="<?php echo esc_attr($term['slug']);?>" <?php echo finderland_esc($selected);?> />
                                    <label for="<?php echo esc_attr($id);?>"><?php echo esc_html($term['name']);?></label>
                                </div>
                            </div>
                        <?php }?>
                    </div>
                </div>
            </div>
        </div>
    <?php }?>
<?php }?>