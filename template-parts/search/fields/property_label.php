<?php 
if(function_exists('finderland_get_terms')){
    $terms = finderland_get_terms('flre_property_label');
    if (is_array($terms) && count($terms) > 0) {
        $request_term = isset($_GET['label']) ? finderland_clean(wp_unslash($_GET['label'])) : '';
        if(empty($request_city) && is_tax('flre_property_label')){
            $term = get_term_by( 'slug', get_query_var( 'term' ), 'flre_property_label' );
            if($term){
                $request_term = $term->slug;
            }
        }

        $searchForm = isset($searchForm) ? $searchForm : '';
        $id = "{$searchForm}field_label";
        ?>
            <div class="<?php echo esc_attr($class);?>">
                <div class="ps-form underline with-icon select"><i class="lnil lnil-thunderbolt ps-form__icon"></i>
                    <select name="label" class="form-control" id="<?php echo esc_attr($id);?>">
                        <option value=""><?php esc_html_e('Property Label', 'finderland');?></option>
                        <?php foreach ($terms as $term) {?>
                            <option value="<?php echo esc_attr($term['slug']);?>" <?php selected($term['slug'], $request_term);?>><?php echo esc_html($term['name']);?></option>
                        <?php }?>
                    </select><i class="lnil lnil-chevron-down ps-form__select-toggle"></i>
                </div>
            </div>
    <?php }?>
<?php }?>