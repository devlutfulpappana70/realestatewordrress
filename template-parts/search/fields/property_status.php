<?php 
if(function_exists('finderland_get_terms')){
    $property_status = finderland_get_terms('flre_property_status');
    if (is_array($property_status) && count($property_status) > 0) {
        $request_status = isset($_GET['status']) ? finderland_clean(wp_unslash($_GET['status'])) : '';
        if(empty($request_city) && is_tax('flre_property_status')){
            $term = get_term_by( 'slug', get_query_var( 'term' ), 'flre_property_status' );
            if($term){
                $request_status = $term->slug;
            }
        }


        $searchForm = isset($searchForm) ? $searchForm : '';
        ?>
        <?php foreach ($property_status as $term) {?>
            <?php 
                $classStatus = 'ps-btn-status ps-btn ps-btn--gray';
                $selected = '';
                if ( !empty($request_status) && $term['slug'] == $request_status ) {
                    $selected = ' checked';
                    $classStatus = 'ps-btn-status ps-btn';
                }

                $id = "{$searchForm}search_status_" . esc_attr($term['term_id']);
            ?>
            <label class="<?php echo esc_attr($classStatus);?>" for="<?php echo esc_attr($id);?>" data-value="<?php echo esc_attr($term['slug']);?>">
                <input v-model="status" id="<?php echo esc_attr($id);?>" type="radio" class="btn-check" name="status" value="<?php echo esc_attr($term['slug']);?>" autocomplete="off" <?php echo finderland_esc($selected);?>/>
                <?php echo esc_html($term['name']);?>
            </label>
        <?php }?>
    <?php }?>
<?php }?>