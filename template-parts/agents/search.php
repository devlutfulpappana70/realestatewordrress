<form class="ps-form--agent-search search-form-js" method="get" autocomplete="off">
    <div class="row">
        <div class="col-md-5 col-12">
            <div class="ps-form underline">
                <?php $keyword = isset($_GET['keyword']) ? finderland_clean(wp_unslash($_GET['keyword'])) : '';?>
                <input class="form-control" id="field_keyword" type="text" name="keyword" value="<?php echo esc_attr($keyword);?>" />
                <label><?php esc_html_e('Enter agent name...', 'finderland');?></label>
            </div>
        </div>

        <?php 
        if(function_exists('finderland_get_terms')){
            $terms = finderland_get_terms('flre_agency');
            if (is_array($terms) && count($terms) > 0) {
                $request_status = isset($_GET['agency']) ? finderland_clean(wp_unslash($_GET['agency'])) : '';
                if(empty($request_city) && is_tax('flre_agency')){
                    $term = get_term_by( 'slug', get_query_var( 'term' ), 'flre_agency' );
                    if($term){
                        $request_status = $term->slug;
                    }
                }
                ?>
                <div class="col-md-7">
                    <div class="ps-form select underline">
                        <select id="field_agency" class="form-control" name="agency">
                            <option value=""><?php esc_html_e('All Agencies', 'finderland');?></option>
                            <?php foreach ($terms as $term) {?>
                                <option value="<?php echo esc_attr($term['slug']);?>" <?php selected($term['slug'], $request_status);?>><?php echo esc_html($term['name']);?></option>
                            <?php }?>
                        </select><i class="lnil lnil-chevron-down"></i>
                    </div>
                </div>
            <?php }?>
        <?php }?>
            
    </div>
</form>