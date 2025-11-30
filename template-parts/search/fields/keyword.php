<?php 
$keyword = isset($_GET['keyword']) ? finderland_clean(wp_unslash($_GET['keyword'])) : '';
$searchForm = isset($searchForm) ? $searchForm : '';
$id = "{$searchForm}field_keyword";
?>

<div class="<?php echo esc_attr($class);?>">
    <div class="ps-form underline with-icon"><i class="lnil lnil-map-marker ps-form__icon"></i>
        <input id="<?php echo esc_attr($id);?>" class="search-keyword form-control" name="keyword" value="<?php echo esc_attr($keyword);?>" type="text" placeholder="<?php esc_attr_e('Search for city, neighborhood, zipcode ...', 'finderland');?>" />
    </div>
</div>