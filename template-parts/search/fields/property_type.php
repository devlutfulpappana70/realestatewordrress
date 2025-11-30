<?php 
if(function_exists('finderland_get_terms')){
    $terms = finderland_get_terms('flre_property_type');
    if (is_array($terms) && count($terms) > 0) {
        $request_type = isset($_GET['type']) ? finderland_clean(wp_unslash($_GET['type'])) : '';
        if(empty($request_city) && is_tax('flre_property_type')){
            $term = get_term_by( 'slug', get_query_var( 'term' ), 'flre_property_type' );
            if($term){
                $request_type = $term->slug;
            }
        }

        $searchForm = isset($searchForm) ? $searchForm : '';
        $id = "{$searchForm}field_type";
        ?>
            <div class="<?php echo esc_attr($class);?>">
                <div class="ps-form underline with-icon select"><i class="lnil lnil-apartment ps-form__icon"></i>
                    <select name="type" class="form-control" id="<?php echo esc_attr($id);?>">
                        <option value=""><?php esc_html_e('Property type', 'finderland');?></option>
                        <?php foreach ($terms as $term) {?>
                            <option value="<?php echo esc_attr($term['slug']);?>" <?php selected($term['slug'], $request_type);?>><?php echo esc_html($term['name']);?></option>
                        <?php }?>
                    </select><i class="lnil lnil-chevron-down ps-form__select-toggle"></i>
                </div>
            </div>
    <?php }?>
<?php }?>