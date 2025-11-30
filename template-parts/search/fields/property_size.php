<?php 
$min_size = isset($_GET['min-size']) ? finderland_clean(wp_unslash($_GET['min-size'])) : '';
$max_size = isset($_GET['max-size']) ? finderland_clean(wp_unslash($_GET['max-size'])) : '';
$searchForm = isset($searchForm) ? $searchForm : '';
$idMin = "{$searchForm}field_min_size";
$idMax = "{$searchForm}field_max_size";
?>
<div class="<?php echo esc_attr($class);?>">
    <div class="form-group form-price-range">
        <label><i class="lnil lnil-size"></i><?php esc_html_e('Land Area', 'finderland');?> (<?php echo esc_html(finderland_get_measurement_units());?>)</label>
        <div class="price-range-wrap"><div class="price-range" data-currency-position="after" data-max="<?php echo esc_attr(finderland_get_option('property_size_slider_max'));?>" data-min="<?php echo esc_attr(finderland_get_option('property_size_slider_min'));?>" data-currency=" <?php echo esc_attr(finderland_get_measurement_units());?>"></div></div>
        <div class="range-text">
            <input type="hidden" id="<?php echo esc_attr($idMin);?>" name="min-size" class="input-hidden form-control min-price-range-hidden range-input" value="<?php echo esc_attr($min_size);?>">
            <input type="hidden" id="<?php echo esc_attr($idMax);?>" name="max-size" class="input-hidden form-control max-price-range-hidden range-input" value="<?php echo esc_attr($max_size);?>">
            <span class="range-title range-title-from"><?php esc_html_e('From', 'finderland');?></span> <span class="min-price-range"></span> <span class="range-title range-title-to"><?php esc_html_e('To', 'finderland');?></span> <span class="max-price-range"></span>
        </div>
    </div>
</div>